<?php

/**
 * Default lead pipeline statuses seeded for each tenant (company).
 * Names are stored in statuses.name and referenced on leads.status.
 */
return [
    'defaults' => [
        'New',
        'Not connected',
        'Cold',
        'Exploring',
        'Interested',
        'Ready to Invest',
        'Site Visit',
        'Negotiation',
        'Booked',
        'On Hold',
        'Dead',
    ],
];
