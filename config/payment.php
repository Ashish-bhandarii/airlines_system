<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Default Payment Gateway
    |--------------------------------------------------------------------------
    |
    | This option controls the default payment gateway that will be used
    | when a user doesn't specify a payment method.
    |
    */
    'default' => env('PAYMENT_DEFAULT', 'khalti'),

    /*
    |--------------------------------------------------------------------------
    | Sandbox Mode
    |--------------------------------------------------------------------------
    |
    | When enabled, payments are simulated locally without calling external APIs.
    | This is useful for development and testing when you don't have valid
    | API credentials yet. Set to false when you have real test credentials.
    |
    */
    'sandbox_mode' => env('PAYMENT_SANDBOX_MODE', true),

    /*
    |--------------------------------------------------------------------------
    | Payment Gateways
    |--------------------------------------------------------------------------
    |
    | Here you may configure the payment gateways for your application.
    | Both Khalti and eSewa are supported with test/sandbox mode.
    |
    */
    'gateways' => [
        'khalti' => [
            'enabled' => env('KHALTI_ENABLED', true),
            'mode' => env('KHALTI_MODE', 'test'), // 'test' or 'live'
            'test' => [
                'public_key' => env('KHALTI_TEST_PUBLIC_KEY', 'test_public_key_dc74e0fd57cb46cd93832aee0a390234'),
                'secret_key' => env('KHALTI_TEST_SECRET_KEY', 'test_secret_key_f01b7c7aafdd44a8b0c7c0de4c43d4db'),
                'base_url' => 'https://a.khalti.com/api/v2/',
            ],
            'live' => [
                'public_key' => env('KHALTI_LIVE_PUBLIC_KEY', ''),
                'secret_key' => env('KHALTI_LIVE_SECRET_KEY', ''),
                'base_url' => 'https://khalti.com/api/v2/',
            ],
        ],
        
        'esewa' => [
            'enabled' => env('ESEWA_ENABLED', true),
            'mode' => env('ESEWA_MODE', 'test'), // 'test' or 'live'
            'test' => [
                'merchant_id' => env('ESEWA_TEST_MERCHANT_ID', 'EPAYTEST'),
                'secret_key' => env('ESEWA_TEST_SECRET_KEY', '8gBm/:&EnhH.1/q'),
                'base_url' => 'https://rc-epay.esewa.com.np/',
            ],
            'live' => [
                'merchant_id' => env('ESEWA_LIVE_MERCHANT_ID', ''),
                'secret_key' => env('ESEWA_LIVE_SECRET_KEY', ''),
                'base_url' => 'https://epay.esewa.com.np/',
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Currency Settings
    |--------------------------------------------------------------------------
    */
    'currency' => 'NPR',
    'currency_symbol' => 'Rs',
];
