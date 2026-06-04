<?php

return [
    /** Use a supported version — v18/v19 return 404 after sunset. See developers.google.com/google-ads/api/docs/sunset-dates */
    'api_version' => env('GOOGLE_ADS_API_VERSION', 'v23'),

    /** Required for all Google Ads API calls (apply in Google Ads API Center). */
    'developer_token' => env('GOOGLE_ADS_DEVELOPER_TOKEN'),

    /**
     * Optional MCC / manager account ID (no dashes). Sent as login-customer-id header
     * when the OAuth user accesses client accounts through a manager.
     */
    'login_customer_id' => env('GOOGLE_ADS_LOGIN_CUSTOMER_ID'),

    'default_status' => env('GOOGLE_ADS_DEFAULT_LEAD_STATUS', 'New'),

    'default_source' => 'Google Ads',

    'sync_max_leads_per_run' => (int) env('GOOGLE_ADS_SYNC_MAX_LEADS_PER_RUN', 500),
];
