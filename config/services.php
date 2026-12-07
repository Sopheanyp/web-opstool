<?php

return [
    'adsense' => [
        'enabled' => (bool) env('ADSENSE_ENABLED', false),
        'client_id' => env('ADSENSE_CLIENT_ID', ''),
    ],
    'contact' => [
        'email' => env('CONTACT_EMAIL', 'support@opstools.example'),
    ],
];
