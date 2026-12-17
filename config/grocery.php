<?php

return [
    'shipping_base_fee' => env('SHIPPING_BASE_FEE', 1.50),
    'shipping_per_km' => env('SHIPPING_PER_KM', 0.10),
    'free_shipping_minimum' => env('FREE_SHIPPING_MINIMUM', 50),
    'currency' => env('SHOP_CURRENCY', 'USD'),
    'currency_symbol' => env('SHOP_CURRENCY_SYMBOL', '$'),

    'telegram' => [
        'bot_token' => env('TELEGRAM_BOT_TOKEN'),
        'chat_id' => env('TELEGRAM_CHAT_ID'),
        'enabled' => env('TELEGRAM_ENABLED', false),
    ],

    'google_maps' => [
        'api_key' => env('GOOGLE_MAPS_API_KEY'),
    ],

    'payway' => [
        'link' => env('ABA_PAYWAY_LINK', 'https://link.payway.com.kh/ABAPAYfC601613N'),
        'account_name' => env('ABA_PAYWAY_ACCOUNT_NAME', 'SOAVERDY SOR'),
        'accounts' => [
            'usd' => env('ABA_PAYWAY_ACCOUNT_USD', '005 660 103'),
            'khr' => env('ABA_PAYWAY_ACCOUNT_KHR', '005 660 104'),
        ],
    ],

    'khqr' => [
        'bakong_account_id' => env('KHQR_BAKONG_ACCOUNT_ID', 'soaverdy_sor2@bkrt'),
        'merchant_name' => env('KHQR_MERCHANT_NAME', 'SOAVERDY SOR'),
        'merchant_city' => env('KHQR_MERCHANT_CITY', 'Phnom Penh'),
        'merchant_mobile' => env('KHQR_MERCHANT_MOBILE', '855966679230'),
        'expiration_seconds' => env('KHQR_EXPIRATION_SECONDS', 3600),
        'bakong_api_token' => env('KHQR_BAKONG_API_TOKEN'),
        'bakong_api_url' => env('KHQR_BAKONG_API_URL', 'https://api-bakong.nbc.gov.kh/v1'),
        // Legacy keys (fallback)
        'aba_merchant_id' => env('KHQR_BAKONG_ACCOUNT_ID', 'soaverdy_sor2@bkrt'),
        'aba_merchant_name' => env('KHQR_MERCHANT_NAME', 'SOAVERDY SOR'),
        'acleda_merchant_id' => env('KHQR_BAKONG_ACCOUNT_ID', 'soaverdy_sor2@bkrt'),
        'acleda_merchant_name' => env('KHQR_MERCHANT_NAME', 'SOAVERDY SOR'),
        'bank_apps' => [
            'Bakong' => [
                'id' => 'bakong',
                'label' => 'Bakong',
                'scheme' => 'bakong',
                'uri_path' => 'pay?data=',
                'package' => 'jp.co.soramitsu.bakong',
                'play_store' => 'https://play.google.com/store/apps/details?id=jp.co.soramitsu.bakong',
                'app_store' => 'https://apps.apple.com/app/bakong/id1440829141',
            ],
            'ABA' => [
                'id' => 'aba',
                'label' => 'ABA',
                'scheme' => 'abamobilebank',
                'uri_path' => 'ababank.com?type=payway&qrcode=',
                'package' => 'com.paygo24.ibank',
                'direct_open' => false,
                'launch_only' => true,
                'play_store' => 'https://play.google.com/store/apps/details?id=com.paygo24.ibank',
                'app_store' => 'https://apps.apple.com/app/aba-mobile-banking/id692811994',
            ],
            'ACLEDA' => [
                'id' => 'acleda',
                'label' => 'ACLEDA',
                'scheme' => 'acleda',
                'uri_path' => 'pay?data=',
                'package' => 'com.domain.acledabankqr',
                'direct_open' => true,
                'play_store' => 'https://play.google.com/store/apps/details?id=com.domain.acledabankqr',
                'app_store' => 'https://apps.apple.com/app/acleda-mobile/id444529907',
            ],
        ],
    ],
];
