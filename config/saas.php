<?php

return [
    'name' => env('SAAS_NAME', 'GenalCRM'),
    'logo_path' => env('SAAS_LOGO_PATH', 'img/realtyiq-logo.png'),
    'logo_url' => env('SAAS_LOGO_URL'),
    'tagline' => env('SAAS_TAGLINE', 'Sales CRM for Every Industry'),
    'trial_days' => (int) env('SAAS_TRIAL_DAYS', 14),
    'support_email' => env('SAAS_SUPPORT_EMAIL', 'support@example.com'),
];
