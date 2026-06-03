<?php

return [
    'graph_version' => env('META_GRAPH_VERSION', 'v21.0'),

    'verify_token' => env('META_VERIFY_TOKEN', 'realstate_crm_verify'),

    'access_token' => env('META_PAGE_ACCESS_TOKEN'),

    'default_company_id' => env('META_DEFAULT_COMPANY_ID'),

    'default_status' => env('META_DEFAULT_LEAD_STATUS', 'New'),

    'default_source' => 'Meta (Facebook / Instagram)',

    /** Max leads processed per manual “Sync now” click (across all forms). */
    'sync_max_leads_per_run' => (int) env('META_SYNC_MAX_LEADS_PER_RUN', 500),

    /*
    |--------------------------------------------------------------------------
    | Webhook URLs (SaaS multi-tenant)
    |--------------------------------------------------------------------------
    | Per agency (recommended): {APP_URL}/webhooks/meta/{company_slug}
    | Shared fallback:          {APP_URL}/webhooks/meta  (routes by page_id)
    */
    'webhook_path' => env('META_WEBHOOK_PATH', '/webhooks/meta'),

    'webhook_url' => env('META_WEBHOOK_URL'),
];
