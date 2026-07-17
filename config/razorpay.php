<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Razorpay API credentials (Test mode for sandbox)
    |--------------------------------------------------------------------------
    | Get keys from https://dashboard.razorpay.com/app/keys
    | Test card: 4111 1111 1111 1111, any future expiry, any CVV.
    */
    'key_id' => env('RAZORPAY_KEY', 'rzp_test_1DP5mmOlF5G5ag'),
    'key_secret' => env('RAZORPAY_SECRET', ''),
    'currency' => env('RAZORPAY_CURRENCY', 'INR'),
    'company_name' => env('RAZORPAY_COMPANY_NAME', env('SAAS_NAME', 'Girafe IQ')),
];
