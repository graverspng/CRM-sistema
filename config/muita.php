<?php

return [
    'data_url' => env('MUITA_DATA_URL', 'https://deskplan.lv/muita/app.json'),
    'webhook_url' => env('MUITA_WEBHOOK_URL'),
    'webhook_secret' => env('MUITA_WEBHOOK_SECRET'),
    'webhook_timeout' => env('MUITA_WEBHOOK_TIMEOUT', 5),
    'risk' => [
        'high_risk_countries' => ['BY', 'RU', 'IR', 'KP', 'SY'],
        'high_risk_hs' => ['2709000000', '2710000000', '9301000000', '9302000000'],
        'value_threshold' => 100000,
        'inspection_threshold' => 50,
    ],
];
