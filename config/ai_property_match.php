<?php

return [
    'max_suggestions' => 5,

    /** Minimum match score (0–100) to include in results. */
    'min_score' => 35,

    /** Only match active projects unless false. */
    'active_only' => true,

    'weights' => [
        'budget' => 35,
        'location' => 30,
        'unit_type' => 25,
        'keywords' => 10,
    ],

    /** Budget overlap tolerance when lead gives a single figure (e.g. 60L). */
    'budget_tolerance_percent' => 15,
];
