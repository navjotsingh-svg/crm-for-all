<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Staff types (single choice on add/edit staff form)
    |--------------------------------------------------------------------------
    */
    'types' => [
        'sales_agent' => [
            'label' => 'Sales Agent',
            'description' => 'Works on leads assigned to them. Standard sales executive.',
            'role' => 'staff',
            'staff_level' => 'agent',
        ],
        'senior_agent' => [
            'label' => 'Senior Agent',
            'description' => 'Can view, filter, bulk-assign, and manage all company leads.',
            'role' => 'staff',
            'staff_level' => 'senior',
        ],
        'receptionist' => [
            'label' => 'Receptionist',
            'description' => 'Front desk only — check in walk-in visitors and assign to agents.',
            'role' => 'staff',
            'staff_level' => 'receptionist',
        ],
        'sales_manager' => [
            'label' => 'Sales Manager',
            'description' => 'Full team access — all leads, data pool conversion, and reports.',
            'role' => 'sales_manager',
            'staff_level' => 'agent',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Staff levels (internal — mapped from staff types above)
    |--------------------------------------------------------------------------
    */
    'levels' => [
        'agent' => 'Agent',
        'senior' => 'Senior (manage all leads)',
        'receptionist' => 'Receptionist (front desk)',
    ],

    'default_level' => 'agent',
    'default_type' => 'sales_agent',
];
