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
        $title = 'Nginx Server Block & Cron Job Generator — Free DevOps Tool | OpsTools';
        $metaDescription = 'Generate production-ready Laravel/PHP Nginx server blocks with HTTPS, Gzip, and security headers, plus human-readable Linux Cron job expressions in your browser.';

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

        return view('tools.server-config', compact('title', 'metaDescription', 'schema'));
    }
}
