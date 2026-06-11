<?php

return [
  /*
  |--------------------------------------------------------------------------
  | Lead list columns (Zoho-style column picker)
  |--------------------------------------------------------------------------
  |
  | manager_only: only offered when user canManageAllLeads()
  | required: always visible, cannot be hidden
  | mobile: hide on small screens (crm-hide-mobile class)
  |
  */
    'columns' => [
        'name' => [
            'label' => 'Lead name',
            'required' => true,
            'mobile' => false,
        ],
        'contact' => [
            'label' => 'Phone',
            'mobile' => false,
        ],
        'email' => [
            'label' => 'Email',
            'mobile' => true,
        ],
        'alternate_phone' => [
            'label' => 'Alternate phone',
            'mobile' => true,
        ],
        'city' => [
            'label' => 'City',
            'mobile' => true,
        ],
        'state' => [
            'label' => 'State',
            'mobile' => true,
        ],
        'location' => [
            'label' => 'Location',
            'mobile' => true,
        ],
        'project' => [
            'label' => 'Project',
            'manager_only' => true,
            'mobile' => true,
        ],
        'status' => [
            'label' => 'Status',
            'mobile' => false,
        ],
        'stage' => [
            'label' => 'Stage',
            'mobile' => true,
        ],
        'score' => [
            'label' => 'Score',
            'mobile' => true,
        ],
        'source' => [
            'label' => 'Source',
            'mobile' => true,
        ],
        'origin' => [
            'label' => 'Origin',
            'mobile' => true,
        ],
        'budget' => [
            'label' => 'Budget',
            'mobile' => true,
        ],
        'property_type' => [
            'label' => 'Property type',
            'mobile' => true,
        ],
        'business_name' => [
            'label' => 'Business name',
            'mobile' => true,
        ],
        'meta_campaign' => [
            'label' => 'Meta campaign',
            'mobile' => true,
        ],
        'owner' => [
            'label' => 'Owner',
            'manager_only' => true,
            'mobile' => true,
        ],
        'added' => [
            'label' => 'Added on',
            'mobile' => true,
        ],
        'updated' => [
            'label' => 'Last updated',
            'mobile' => true,
        ],
        'notes' => [
            'label' => 'Notes',
            'mobile' => true,
        ],
        'actions' => [
            'label' => 'Actions',
            'required' => true,
            'mobile' => false,
        ],
    ],

    'defaults' => [
        'agent' => ['name', 'contact', 'status', 'score', 'added', 'actions'],
        'manager' => ['name', 'contact', 'project', 'status', 'score', 'owner', 'added', 'actions'],
    ],
];
