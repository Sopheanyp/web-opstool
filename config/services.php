<?php

return [
    'adsense' => [
        'enabled' => (bool) env('ADSENSE_ENABLED', false),
        'client_id' => env('ADSENSE_CLIENT_ID', ''),
    ],
    'contact' => [
        'email' => env('CONTACT_EMAIL', 'admin@opstools.site'),
    ],
    'affiliates' => [
        'ssl' => env('AFFILIATE_SSL_URL', 'https://namecheap.pxf.io/c/8412576/1632743/5618'),
        'dns' => env('AFFILIATE_DNS_URL', 'https://namecheap.pxf.io/c/8412576/1632743/5618'),
        'security_headers' => env('AFFILIATE_SECURITY_URL', ''),
        'password' => env('AFFILIATE_PASSWORD_URL', ''),
        'nginx_cron' => env('AFFILIATE_VPS_URL', ''),
    ],
];
