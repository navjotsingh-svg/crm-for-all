<?php

/**
 * Simple qualification statuses for raw Data rows (not the full Leads pipeline).
 */
return [
    'default' => 'New',

    'statuses' => [
        'New',
        'Not connected',
        'Interested',
        'Not interested',
    ],

    /** Data rows with these statuses are ready to convert to hot Leads */
    'convertible' => [
        'Interested',
    ],
];
