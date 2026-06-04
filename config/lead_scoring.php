<?php

return [
    /** Statuses counted as successful / high-quality outcome */
    'won_statuses' => ['Booked', 'Ready to Invest'],

    /** Strong pipeline — likely to close */
    'hot_statuses' => ['Negotiation', 'Site Visit', 'Interested', 'Ready to Invest'],

    /** Low intent */
    'cold_statuses' => ['Dead', 'Cold', 'Not connected', 'On Hold'],

    /** Points from current pipeline status (max ~55) */
    'status_points' => [
        'New' => 5,
        'Not connected' => 3,
        'Cold' => 8,
        'Exploring' => 18,
        'Interested' => 32,
        'Ready to Invest' => 48,
        'Site Visit' => 40,
        'Negotiation' => 45,
        'Booked' => 55,
        'On Hold' => 12,
        'Dead' => 0,
    ],

    /** Platform quality grade thresholds (% conversion to won) */
    'quality_grades' => [
        'A' => 15,
        'B' => 8,
        'C' => 3,
    ],
];
