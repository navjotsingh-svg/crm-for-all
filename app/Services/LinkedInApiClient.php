<?php

namespace App\Services;

use App\Models\Company;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class LinkedInApiClient
{
    public function __construct(
        private LinkedInOAuthService $oauth,
        private LinkedInIntegrationSettingsService $settings
    ) {}

    public function accessTokenForCompany(Company $company): ?string
    {
        $linkedin = $company->settings['linkedin'] ?? [];
        $accessToken = $linkedin['access_token'] ?? null;
        $refreshToken = $linkedin['refresh_token'] ?? null;

        $expiresAt = $linkedin['token_expires_at'] ?? null;
        if ($accessToken && $expiresAt && now()->lt(\Illuminate\Support\Carbon::parse($expiresAt))) {
            return $accessToken;
        }

        if (! $refreshToken) {
            return $accessToken;
        }

        $json = $this->oauth->refreshAccessToken($refreshToken);
        if (! $json || empty($json['access_token'])) {
            return $accessToken;
        }

        $this->settings->persistTokens($company, $json);
        $company->refresh();

        return $json['access_token'];
    }

    /**
     * @return list<array{account_id: string, account_urn: string, name: ?string}>
     */
    public function listAuthenticatedAdAccounts(string $accessToken): array
    {
        $response = $this->get($accessToken, 'adAccountUsers', [
            'q' => 'authenticatedUser',
        ]);

        $accounts = [];
        foreach ($response['elements'] ?? [] as $row) {
            $urn = $row['account'] ?? $row['account~'] ?? null;
            if (! is_string($urn)) {
                continue;
            }
            $id = $this->idFromUrn($urn, 'sponsoredAccount');
            if (! $id) {
                continue;
            }
            $accounts[$id] = [
                'account_id' => $id,
                'account_urn' => $urn,
                'name' => null,
            ];
        }

        return array_values($accounts);
    }

    /**
     * @return array<int, string> questionId => predefinedField or question name
     */
    public function questionFieldMapForAccount(Company $company, string $accessToken, string $accountId): array
    {
        $map = [];
        $start = 0;
        $count = 100;

        do {
            $response = $this->get($accessToken, 'leadForms', [
                'q' => 'owner',
                'owner' => $this->ownerParam($accountId),
                'start' => $start,
                'count' => $count,
            ]);

            foreach ($response['elements'] ?? [] as $form) {
                foreach ($form['content']['questions'] ?? [] as $question) {
                    $qid = $question['questionId'] ?? null;
                    if ($qid === null) {
                        continue;
                    }
                    $map[(int) $qid] = $question['predefinedField']
                        ?? $question['name']
                        ?? (string) $qid;
                }
            }

            $start += $count;
            $total = (int) ($response['paging']['total'] ?? 0);
        } while ($start < $total && ($response['elements'] ?? []) !== []);

        return $map;
    }

    /**
     * @return array{elements: list<array<string, mixed>>, paging: array<string, mixed>}
     */
    public function fetchLeadFormResponses(
        Company $company,
        int $start = 0,
        int $count = 100
    ): array {
        $accountId = $company->settings['linkedin']['sponsored_account_id'] ?? null;
        $accessToken = $this->accessTokenForCompany($company);

        if (! $accountId || ! $accessToken) {
            throw new \RuntimeException('LinkedIn sponsored account ID or access token is missing.');
        }

        return $this->get($accessToken, 'leadFormResponses', [
            'q' => 'owner',
            'owner' => $this->ownerParam($accountId),
            'leadType' => '(leadType:SPONSORED)',
            'limitedToTestLeads' => 'false',
            'start' => $start,
            'count' => $count,
        ]);
    }

    public function sponsoredAccountUrn(string|int $accountId): string
    {
        return 'urn:li:sponsoredAccount:'.preg_replace('/\D/', '', (string) $accountId);
    }

    public function ownerParam(string|int $accountId): string
    {
        return '(sponsoredAccount:'.rawurlencode($this->sponsoredAccountUrn($accountId)).')';
    }

    public function idFromUrn(string $urn, string $entity): ?string
    {
        if (preg_match('/urn:li:'.$entity.':(\d+)/', $urn, $m)) {
            return $m[1];
        }

        return null;
    }

    /**
     * @return array<string, mixed>
     */
    private function get(string $accessToken, string $resource, array $query): array
    {
        $url = 'https://api.linkedin.com/rest/'.$resource;
        $response = Http::withHeaders($this->headers($accessToken))->get($url, $query);

        if (! $response->successful()) {
            Log::error('LinkedIn API GET '.$resource, [
                'status' => $response->status(),
                'query' => $query,
                'body' => $response->json() ?? $response->body(),
            ]);

            throw new \RuntimeException($this->errorMessage($response, $url));
        }

        return $response->json() ?? [];
    }

    private function headers(string $accessToken): array
    {
        return [
            'Authorization' => 'Bearer '.$accessToken,
            'Linkedin-Version' => (string) config('linkedin.api_version', '202506'),
            'X-Restli-Protocol-Version' => '2.0.0',
        ];
    }

    private function errorMessage($response, string $url): string
    {
        $message = $response->json('message')
            ?? $response->json('error_description')
            ?? $response->json('status');

        if (is_string($message) && $message !== '') {
            return $message.' (HTTP '.$response->status().')';
        }

        return 'LinkedIn API request failed (HTTP '.$response->status().'). URL: '.$url;
    }
}
