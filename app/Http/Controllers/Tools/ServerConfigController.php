<?php

namespace App\Http\Controllers\Tools;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

/**
 * Serves the client-side Nginx Server Block & Cron Job Generator.
 */
class ServerConfigController extends Controller
{
    public function index(): View
    {
        $title = 'Nginx Config & Crontab Syntax Generator for SysAdmins | OpsTools';
        $metaDescription = 'Build clean Nginx server blocks with SSL and reverse proxy rules, or validate cron schedule expressions in seconds.';

        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'WebApplication',
            'name' => 'OpsTools Nginx Server Block & Cron Job Generator',
            'url' => route('tools.server-config'),
            'applicationCategory' => 'DeveloperApplication',
            'operatingSystem' => 'All',
            'browserRequirements' => 'Requires JavaScript',
            'description' => $metaDescription,
            'offers' => [
                '@type' => 'Offer',
                'price' => '0',
                'priceCurrency' => 'USD',
            ],
        ];

        $faqSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => [
                [
                    '@type' => 'Question',
                    'name' => 'How do I test an Nginx configuration before reloading?',
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => 'Always run sudo nginx -t after saving your server block. It validates syntax and file paths without interrupting live traffic. If it reports syntax is ok, apply changes gracefully with sudo systemctl reload nginx.',
                    ],
                ],
                [
                    '@type' => 'Question',
                    'name' => 'Why does the Cron line end with >> /dev/null 2>&1?',
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => 'By default, cron emails any stdout or stderr output to the local user mailbox. Redirecting both standard output (>> /dev/null) and standard error (2>&1) prevents local mail spools from filling up disk space on production servers.',
                    ],
                ],
                [
                    '@type' => 'Question',
                    'name' => 'Should I update PHP upload_max_filesize in addition to Nginx?',
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => 'Yes. Setting client_max_body_size in Nginx allows the request body through the proxy, but PHP-FPM also enforces upload_max_filesize and post_max_size in php.ini. Match all three values to avoid 413 or upload truncation errors.',
                    ],
                ],
            ],
        ];

        return view('tools.server-config', compact('title', 'metaDescription', 'schema', 'faqSchema'));
    }
}
