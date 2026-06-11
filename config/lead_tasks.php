<?php

return [
    'statuses' => [
        'not_started' => 'Not Started',
        'in_progress' => 'In Progress',
        'deferred' => 'Deferred',
        'completed' => 'Completed',
    ],

    'priorities' => [
        'low' => 'Low',
        'normal' => 'Normal',
        'high' => 'High',
    ],

    'reminder_options' => [
        5 => '5 minutes before',
        10 => '10 minutes before',
        15 => '15 minutes before',
        30 => '30 minutes before',
        60 => '1 hour before',
        120 => '2 hours before',
        1440 => '1 day before',
    ],

    'default_reminder_minutes' => 10,
];
