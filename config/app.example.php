<?php

return [
    'name'            => 'UniMarket',
    'url'             => 'http://localhost/Student%20App/public',
    'version'         => '1.0.0',
    'debug'           => true,
    'timezone'        => 'Africa/Accra',
    'currency_symbol' => 'GH₵',
    'currency_code'   => 'GHS',
    'locale'          => 'en-GH',

    'jwt' => [
        'secret'     => 'replace-with-a-long-random-jwt-secret',
        'expiry'     => 86400,   // 24 hours
        'algorithm'  => 'HS256',
    ],

    'upload' => [
        'products_path'  => __DIR__ . '/../public/uploads/products/',
        'documents_path' => __DIR__ . '/../public/uploads/documents/',
        'max_size'       => 5 * 1024 * 1024, // 5MB
        'allowed_images' => ['jpg', 'jpeg', 'png', 'gif', 'webp'],
        'allowed_docs'   => ['pdf', 'jpg', 'jpeg', 'png'],
    ],

    'pagination' => [
        'per_page' => 12,
    ],

    'google_maps_key' => 'replace-with-google-maps-key',

    'stripe' => [
        'public_key'     => 'replace-with-stripe-public-key',
        'secret_key'     => 'replace-with-stripe-secret-key',
        'webhook_secret' => 'replace-with-stripe-webhook-secret',
    ],

    'paystack' => [
        'public_key'     => 'replace-with-paystack-public-key',
        'secret_key'     => 'replace-with-paystack-secret-key',
        'webhook_secret' => 'replace-with-paystack-webhook-secret',
    ],

    'commission_rate' => 0.05, // 5% platform commission

    'rate_limit' => [
        'login_attempts' => 5,
        'window_seconds' => 300, // 5 minutes
    ],
];
