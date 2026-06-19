<?php

return [
    /** Start showing AI reminders after this many days without contact. */
    'min_days_without_contact' => 5,

    /** Used in copy: "conversion drops after N days". */
    'conversion_drop_days' => 10,

    /** Critical urgency threshold (days). */
    'critical_days' => 14,

    'max_suggestions' => 8,

    'exclude_statuses' => [
        'Dead',
        'Booked',
        'On Hold',
        'Closed won',
        'Closed lost',
    ],
];
