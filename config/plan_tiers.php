<?php

/**
 * Default staff-tier packages (super admin can change prices in Plans).
 * max_users is ignored when unlimited_users is true.
 */
return [
    'defaults' => [
        [
            'name' => '5 Staff',
            'slug' => 'staff-5',
            'description' => 'Up to 5 active staff agents · unlimited leads & projects',
            'max_users' => 5,
            'unlimited_users' => false,
            'price_monthly' => 2499,
            'price_yearly' => 24990,
            'price_per_user' => 499,
            'is_featured' => false,
            'sort_order' => 1,
        ],
        [
            'name' => '10 Staff',
            'slug' => 'staff-10',
            'description' => 'Up to 10 active staff agents · unlimited leads & projects',
            'max_users' => 10,
            'unlimited_users' => false,
            'price_monthly' => 4499,
            'price_yearly' => 44990,
            'price_per_user' => 449,
            'is_featured' => true,
            'sort_order' => 2,
        ],
        [
            'name' => '25 Staff',
            'slug' => 'staff-25',
            'description' => 'Up to 25 active staff agents · unlimited leads & projects',
            'max_users' => 25,
            'unlimited_users' => false,
            'price_monthly' => 9999,
            'price_yearly' => 99990,
            'price_per_user' => 399,
            'is_featured' => false,
            'sort_order' => 3,
        ],
        [
            'name' => '50 Staff',
            'slug' => 'staff-50',
            'description' => 'Up to 50 active staff agents · unlimited leads & projects',
            'max_users' => 50,
            'unlimited_users' => false,
            'price_monthly' => 17999,
            'price_yearly' => 179990,
            'price_per_user' => 359,
            'is_featured' => false,
            'sort_order' => 4,
        ],
        [
            'name' => 'Unlimited Staff',
            'slug' => 'staff-unlimited',
            'description' => 'Unlimited staff agents · unlimited leads & projects',
            'max_users' => 9999,
            'unlimited_users' => true,
            'price_monthly' => 29999,
            'price_yearly' => 299990,
            'price_per_user' => null,
            'is_featured' => false,
            'sort_order' => 5,
        ],
    ],
];
