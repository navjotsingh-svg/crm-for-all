<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Staff levels (role = staff)
    |--------------------------------------------------------------------------
    |
    | agent  — only leads assigned to them
    | senior — can manage all company leads (assign, filters, bulk actions)
    |
    */
    'levels' => [
        'agent' => 'Agent',
        'senior' => 'Senior (manage all leads)',
    ],

    'default_level' => 'agent',
];
