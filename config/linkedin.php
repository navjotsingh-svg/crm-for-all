<?php

return [
    /** LinkedIn-Version header (YYYYMM). See developers.linkedin.com marketing API versioning. */
    'api_version' => env('LINKEDIN_API_VERSION', '202506'),

    'scopes' => array_values(array_filter(array_map(
        'trim',
        explode(' ', (string) env('LINKEDIN_SCOPES', 'r_marketing_leadgen_automation r_ads rw_ads'))
    ))),

    'default_status' => env('LINKEDIN_DEFAULT_LEAD_STATUS', 'New'),

    'default_source' => 'LinkedIn',

    'sync_max_leads_per_run' => (int) env('LINKEDIN_SYNC_MAX_LEADS_PER_RUN', 500),
];
