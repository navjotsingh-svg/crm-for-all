<?php

return [
    'graph_version' => env('WHATSAPP_GRAPH_VERSION', env('META_GRAPH_VERSION', 'v21.0')),

    'verify_token' => env('WHATSAPP_VERIFY_TOKEN', env('META_VERIFY_TOKEN', 'realstate_crm_verify')),

    'access_token' => env('WHATSAPP_ACCESS_TOKEN'),

    'default_company_id' => env('WHATSAPP_DEFAULT_COMPANY_ID'),

    'default_status' => env('WHATSAPP_DEFAULT_LEAD_STATUS', 'New'),

    'default_source' => 'WhatsApp',

    'webhook_path' => env('WHATSAPP_WEBHOOK_PATH', '/webhooks/whatsapp'),

    'webhook_url' => env('WHATSAPP_WEBHOOK_URL'),
];
