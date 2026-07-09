<?php

return [
    /** Statuses counted as successful / high-quality outcome */
    'won_statuses' => ['Closed Won', 'Qualified'],

    /** Strong pipeline — likely to close */
    'hot_statuses' => ['Negotiation', 'Meeting', 'Interested', 'Qualified'],

    /** Low intent */
    'cold_statuses' => ['Dead', 'Cold', 'Not connected', 'On Hold'],

    /** Points from current pipeline status (max ~55) */
    'status_points' => [
        'New' => 5,
        'Not connected' => 3,
        'Cold' => 8,
        'Exploring' => 18,
        'Interested' => 32,
        'Qualified' => 48,
        'Meeting' => 40,
        'Negotiation' => 45,
        'Closed Won' => 55,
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
