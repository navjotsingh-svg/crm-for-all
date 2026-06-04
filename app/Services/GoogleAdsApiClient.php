<?php

namespace App\Services;

use App\Models\Company;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GoogleAdsApiClient
{
    public function __construct(
        private GoogleAdsOAuthService $oauth
    ) {}

    public function platformConfigured(): bool
    {
        return (bool) config('google_ads.developer_token')
            && (bool) config('services.google.client_id')
            && (bool) config('services.google.client_secret');
    }

    public function accessTokenForCompany(Company $company): ?string
    {
        $refreshToken = $company->settings['google_ads']['refresh_token'] ?? null;
        if (! $refreshToken) {
            return null;
        }

        $json = $this->oauth->refreshAccessToken($refreshToken);

        return $json['access_token'] ?? null;
    }

    /**
     * @return list<string> Customer resource names, e.g. customers/1234567890
     */
    public function listAccessibleCustomers(string $accessToken): array
    {
        $response = $this->request($accessToken, 'GET', 'customers:listAccessibleCustomers');

        if (! $response->successful()) {
            $this->logError('listAccessibleCustomers', $response);

            throw new \RuntimeException($this->errorMessage($response));
        }

        return $response->json('resourceNames') ?? [];
    }

    /**
     * @return array{results: list<array<string, mixed>>, nextPageToken: ?string}
     */
    public function searchLeadSubmissions(Company $company, int $limit = 500, ?string $pageToken = null): array
    {
        $customerId = $this->customerIdForCompany($company);
        $accessToken = $this->accessTokenForCompany($company);

        if (! $customerId || ! $accessToken) {
            throw new \RuntimeException('Google Ads customer ID or refresh token is missing.');
        }

        $query = 'SELECT lead_form_submission_data.resource_name, lead_form_submission_data.id, '
            .'lead_form_submission_data.asset, lead_form_submission_data.campaign, '
            .'lead_form_submission_data.ad_group, lead_form_submission_data.ad_group_ad, '
            .'lead_form_submission_data.submission_date_time, '
            .'lead_form_submission_data.lead_form_submission_fields '
            .'FROM lead_form_submission_data '
            .'ORDER BY lead_form_submission_data.submission_date_time DESC '
            .'LIMIT '.$limit;

        $body = ['query' => $query];
        if ($pageToken) {
            $body['pageToken'] = $pageToken;
        }

        $response = $this->request(
            $accessToken,
            'POST',
            "customers/{$customerId}/googleAds:search",
            $body,
            $company
        );

        if (! $response->successful()) {
            $this->logError('search lead_form_submission_data', $response);
            throw new \RuntimeException($this->errorMessage($response));
        }

        $json = $response->json();

        return [
            'results' => $json['results'] ?? [],
            'nextPageToken' => $json['nextPageToken'] ?? null,
        ];
    }

    public function customerIdFromResourceName(string $resourceName): ?string
    {
        if (preg_match('/customers\/(\d+)/', $resourceName, $m)) {
            return $m[1];
        }

        return preg_replace('/\D/', '', $resourceName) ?: null;
    }

    private function customerIdForCompany(Company $company): ?string
    {
        $id = $company->settings['google_ads']['customer_id'] ?? null;

        return $id ? preg_replace('/\D/', '', (string) $id) : null;
    }

    private function request(
        string $accessToken,
        string $method,
        string $path,
        array $body = [],
        ?Company $company = null
    ) {
        $version = config('google_ads.api_version', 'v18');
        $url = "https://googleads.googleapis.com/{$version}/{$path}";

        $headers = [
            'Authorization' => 'Bearer '.$accessToken,
            'developer-token' => (string) config('google_ads.developer_token'),
        ];

        $loginCustomerId = $company?->settings['google_ads']['login_customer_id']
            ?? config('google_ads.login_customer_id');
        if ($loginCustomerId) {
            $headers['login-customer-id'] = preg_replace('/\D/', '', (string) $loginCustomerId);
        }

        $pending = Http::withHeaders($headers);

        if ($method === 'GET') {
            return $pending->get($url);
        }

        return $pending->post($url, $body);
    }

    private function errorMessage($response): string
    {
        $message = $response->json('error.message')
            ?? $response->json('error.details.0.message')
            ?? $response->json('message');

        if (is_string($message) && $message !== '') {
            return $message;
        }

        return 'Google Ads API request failed (HTTP '.$response->status().').';
    }

    private function logError(string $context, $response): void
    {
        Log::error('Google Ads API: '.$context, [
            'status' => $response->status(),
            'body' => $response->json(),
        ]);
    }
}
