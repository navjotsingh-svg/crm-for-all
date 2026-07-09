<?php

return [
    'name' => 'Bella',
    'tagline' => 'Your CRM intelligence assistant',
    'model' => env('BELLA_OPENAI_MODEL', 'gpt-4o-mini'),
    'max_history' => 20,

    'suggestions' => [
        'How many leads today?',
        'Unassigned leads count',
        'Top agent today',
        'Overdue follow-ups',
        'Calls & WhatsApp today',
        'Leads by status',
        'Reception visitors today',
        'Open tasks',
    ],
];
