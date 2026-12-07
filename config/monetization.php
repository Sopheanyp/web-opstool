<?php

return [
    'adsense' => [
        'enabled' => (bool) env('ADSENSE_ENABLED', false),
        'client_id' => env('ADSENSE_CLIENT_ID', ''),
        'slots' => [
            'top_banner' => env('ADSENSE_SLOT_TOP_BANNER', ''),
            'in_content' => env('ADSENSE_SLOT_IN_CONTENT', ''),
            'bottom_banner' => env('ADSENSE_SLOT_BOTTOM_BANNER', ''),
        ],
    ],

    'affiliates' => [
        'ssl' => [
            'badge' => 'Recommended TLS',
            'title' => 'Automate Wildcard & Multi-Domain SSL',
            'description' => 'Need enterprise EV/OV certificates or automated TLS management across multiple load balancers? Provision and renew certificates in minutes.',
            'cta_text' => 'Explore SSL Plans',
            'url' => 'https://example.com/partners/ssl',
        ],
        'dns' => [
            'badge' => 'Managed DNS',
            'title' => 'Global Anycast DNS with Sub-10ms Latency',
            'description' => 'Upgrade from registrar DNS to Anycast routing with built-in DDoS protection, DNSSEC, and instant record propagation.',
            'cta_text' => 'Compare DNS Providers',
            'url' => 'https://example.com/partners/dns',
        ],
        'headers' => [
            'badge' => 'Edge Security',
            'title' => 'Enforce Security Headers & WAF at the Edge',
            'description' => 'Automatically inject HSTS, CSP, and bot mitigation rules before traffic ever hits your origin server.',
            'cta_text' => 'Try Edge WAF',
            'url' => 'https://example.com/partners/waf',
        ],
        'password' => [
            'badge' => 'Secrets & Vault',
            'title' => 'Zero-Knowledge Team Password & Secret Manager',
            'description' => 'Store API keys, SSH credentials, and generated passwords securely with end-to-end encryption and audit logs.',
            'cta_text' => 'Secure Your Team',
            'url' => 'https://example.com/partners/vault',
        ],
        'server_config' => [
            'badge' => 'Cloud Hosting',
            'title' => 'Deploy Nginx & Cron Jobs on NVMe Cloud VPS',
            'description' => 'Spin up high-frequency cloud instances with private networking, automated backups, and predictable monthly pricing.',
            'cta_text' => 'Launch a Cloud Server',
            'url' => 'https://example.com/partners/cloud-vps',
        ],
    ],
];
