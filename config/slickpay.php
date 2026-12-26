<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Slick Pay Algeria API Configuration
    |--------------------------------------------------------------------------
    |
    | Central platform credentials for Slick Pay v2 integration (wallet topup,
    | invoices, and seller/supplier subscriptions). Tenant storefronts use their
    | own per-store public key stored in slick_pay_setting_for_tenants.
    |
    */
    'sandbox' => (bool) env('SLICKPAY_SANDBOX', true),

    'public_key' => env('SLICKPAY_PUBLIC_KEY', ''),

    'timeout' => (int) env('SLICKPAY_TIMEOUT', 20),

    'sandbox_url' => env('SLICKPAY_SANDBOX_URL', 'https://devapi.slick-pay.com/api/v2'),

    'production_url' => env('SLICKPAY_PRODUCTION_URL', 'https://prodapi.slick-pay.com/api/v2'),
];
