<?php

return [
    'name' => env('SAAS_NAME', 'RealEstate CRM'),
    'logo_url' => env('SAAS_LOGO_URL'),
    'tagline' => env('SAAS_TAGLINE', 'Multi-tenant CRM for real estate agencies'),
    'trial_days' => (int) env('SAAS_TRIAL_DAYS', 14),
    'support_email' => env('SAAS_SUPPORT_EMAIL', 'support@realtylq.com'),
];
