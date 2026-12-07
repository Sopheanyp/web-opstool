<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

/**
 * Serves the home page and AdSense compliance pages.
 */
class PageController extends Controller
{
    /**
     * Render the main toolkit directory home page.
     */
    public function home(): View
    {
        $tools = [
            [
                'name' => 'SSL Checker',
                'slug' => 'tools.ssl',
                'badge' => 'TLS / PKI',
                'description' => 'Inspect SSL/TLS certificate chains, expiration dates, SANs, issuer details, and protocol support.',
                'icon' => 'shield-check',
            ],
            [
                'name' => 'DNS Lookup',
                'slug' => 'tools.dns',
                'badge' => 'Records',
                'description' => 'Query A, AAAA, MX, TXT, CNAME, NS, and SOA records in real time for any public domain.',
                'icon' => 'globe',
            ],
            [
                'name' => 'Security Headers',
                'slug' => 'tools.headers',
                'badge' => 'HTTP Audit',
                'description' => 'Audit HSTS, CSP, X-Frame-Options, Referrer-Policy, and Permissions-Policy response headers.',
                'icon' => 'lock',
            ],
            [
                'name' => 'Password Generator',
                'slug' => 'tools.password',
                'badge' => 'Client-Side',
                'description' => 'Generate cryptographically strong passwords and passphrases locally using Web Crypto API.',
                'icon' => 'key',
            ],
            [
                'name' => 'Nginx & Cron Generator',
                'slug' => 'tools.server-config',
                'badge' => 'Config',
                'description' => 'Build production-ready Nginx server blocks and human-readable Cron schedule expressions.',
                'icon' => 'terminal',
            ],
        ];

        return view('home', compact('tools'));
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function privacy(): View
    {
        return view('pages.privacy');
    }

    public function terms(): View
    {
        return view('pages.terms');
    }
}
