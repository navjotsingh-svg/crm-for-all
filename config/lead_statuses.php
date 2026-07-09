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
        'Qualified',
        'Meeting',
        'Negotiation',
        'Closed Won',
        'On Hold',
        'Dead',
    ],
];
