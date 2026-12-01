<?php

return [
    'brand' => [
        'name' => env('TEMPLE_BRAND_NAME', 'Cambodia'),
        'legal_name' => env('TEMPLE_LEGAL_NAME', 'Cambodia India Vishnu Statue Organization'),
        'registration_number' => env('TEMPLE_TRUST_REG_NO', 'PENDING-LEGAL-VERIFICATION'),
        'address' => env('TEMPLE_ORG_ADDRESS', 'No. 14, South Mada Street, Mylapore, Chennai, Tamil Nadu 600004'),
        'support_email' => env('TEMPLE_SUPPORT_EMAIL', 'support@cambodia.example'),
        'support_phone' => env('TEMPLE_SUPPORT_PHONE', '+91 44 0000 0000'),
        'privacy_email' => env('TEMPLE_PRIVACY_EMAIL', 'privacy@cambodia.example'),
        'tax_exempt_eligible' => (bool) env('TEMPLE_TAX_EXEMPT_ELIGIBLE', false),
        'tax_disclaimer' => env(
            'TEMPLE_TAX_DISCLAIMER',
            'This receipt acknowledges your voluntary contribution. Tax deduction eligibility (such as 80G) applies only when explicitly approved and stated by the receiving trust.'
        ),
    ],

    'currency' => env('TEMPLE_CURRENCY', 'INR'),
    'timezone' => env('TEMPLE_TIMEZONE', 'Asia/Kolkata'),
    'locales' => ['en', 'ta', 'km'],

    'donation' => [
        'min_amount_inr' => (int) env('DONATION_MIN_INR', 51),
        'max_amount_inr' => (int) env('DONATION_MAX_INR', 500000),
    ],

    'payment' => [
        'default_gateway' => env('PAYMENT_GATEWAY', 'sandbox'),
        'sandbox' => [
            'key_id' => env('SANDBOX_GATEWAY_KEY_ID', 'rzp_test_sample_key'),
            'key_secret' => env('SANDBOX_GATEWAY_KEY_SECRET', 'sandbox_test_secret_change_in_env'),
            'webhook_secret' => env('SANDBOX_WEBHOOK_SECRET', 'whsec_sandbox_test_secret_change_in_env'),
        ],
        'timeout_seconds' => (int) env('PAYMENT_HTTP_TIMEOUT', 15),
    ],

    'admin' => [
        'inactivity_timeout_minutes' => (int) env('ADMIN_INACTIVITY_MINUTES', 30),
    ],

    '3d' => [
        'asset_base_path' => env('THREE_ASSET_BASE_PATH', '/assets/3d'),
    ],
];

