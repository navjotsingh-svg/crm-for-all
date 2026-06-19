<?php

return [
    'default_source' => 'Website',
    'default_status' => 'New',

    'field_catalog' => [
        'email' => ['label' => 'Email', 'default' => true],
        'city' => ['label' => 'City', 'default' => true],
        'location' => ['label' => 'Location / area', 'default' => true],
        'budget' => ['label' => 'Budget', 'default' => true],
        'property_type' => ['label' => 'Property type', 'default' => true],
        'project' => ['label' => 'Interested project', 'default' => false],
        'notes' => ['label' => 'Message / requirements', 'default' => true],
    ],

    'source_options' => [
        'Website',
        'Landing Page',
    ],
];
