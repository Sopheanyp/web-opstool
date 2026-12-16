<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

/**
 * Serves the /guides technical documentation index and individual SEO guides.
 */
class GuideController extends Controller
{
    /**
     * Metadata catalog for all published technical guides.
     *
     * @return array<string, array<string, string>>
     */
    public static function catalog(): array
    {
        return [
            'check-ssl-certificate-expiry-and-chain' => [
                'slug' => 'check-ssl-certificate-expiry-and-chain',
                'title' => 'How to Check SSL Certificate Expiry & Fix Chain Errors',
                'meta_title' => 'How to Check SSL Certificate Expiry & Fix Chain Errors | OpsTools',
                'meta_description' => 'Learn how to inspect SSL/TLS certificate expiration dates with OpenSSL, diagnose incomplete intermediate chains, and prevent HTTPS outages.',
                'category' => 'TLS & PKI',
                'reading_time' => '5 min read',
                'updated_at' => '2026-12-16',
                'summary' => 'Step-by-step instructions to verify X.509 certificate expiration, inspect SAN hostnames via OpenSSL, and resolve missing intermediate CA chains.',
                'tool_route' => 'tools.ssl',
                'tool_name' => 'SSL Certificate Checker',
                'tool_cta' => 'Run Live SSL Check',
                'tool_blurb' => 'Verify your live certificate expiration date, issuer, and SAN coverage on port 443 in seconds.',
            ],
            'dns-propagation-and-record-lookup-guide' => [
                'slug' => 'dns-propagation-and-record-lookup-guide',
                'title' => 'DNS Propagation Explained: How to Check A, MX & TXT Records',
                'meta_title' => 'DNS Propagation Explained: Check A, MX & TXT Records | OpsTools',
                'meta_description' => 'Understand DNS TTL caching, verify global propagation with dig, and troubleshoot A, AAAA, CNAME, MX, TXT, and NS record changes.',
                'category' => 'DNS & Networking',
                'reading_time' => '6 min read',
                'updated_at' => '2026-12-16',
                'summary' => 'Practical guide to DNS record types, TTL-based resolver caching, dig CLI diagnostics, and zero-downtime migration strategies.',
                'tool_route' => 'tools.dns',
                'tool_name' => 'DNS & Propagation Lookup',
                'tool_cta' => 'Query DNS Records Now',
                'tool_blurb' => 'Inspect live A, AAAA, CNAME, MX, TXT, and NS records with TTL values and MX priorities.',
            ],
            'essential-http-security-headers-guide' => [
                'slug' => 'essential-http-security-headers-guide',
                'title' => 'Essential HTTP Security Headers Every Website Needs',
                'meta_title' => 'Essential HTTP Security Headers Guide for Nginx & Laravel | OpsTools',
                'meta_description' => 'Harden your web server with HSTS, Content-Security-Policy, X-Frame-Options, X-Content-Type-Options, and Referrer-Policy copy-paste Nginx snippets.',
                'category' => 'Web Security',
                'reading_time' => '6 min read',
                'updated_at' => '2026-12-16',
                'summary' => 'Configure HSTS, CSP, X-Frame-Options, and Referrer-Policy in Nginx to defend against XSS, clickjacking, and MIME-sniffing attacks.',
                'tool_route' => 'tools.headers',
                'tool_name' => 'HTTP Security Headers Checker',
                'tool_cta' => 'Audit Your Headers',
                'tool_blurb' => 'Scan any public URL to get an instant A+ to F security grade and header-by-header recommendations.',
            ],
            'linux-crontab-syntax-cheatsheet' => [
                'slug' => 'linux-crontab-syntax-cheatsheet',
                'title' => 'Linux Crontab Syntax Cheatsheet & Common Examples',
                'meta_title' => 'Linux Crontab Syntax Cheatsheet & Production Examples | OpsTools',
                'meta_description' => 'Master the 5-field Linux crontab format with copy-paste scheduling examples, Laravel scheduler setup, and production logging best practices.',
                'category' => 'Linux & DevOps',
                'reading_time' => '5 min read',
                'updated_at' => '2026-12-16',
                'summary' => 'Complete 5-field cron expression reference with real-world scheduling examples, PATH/environment gotchas, and output redirection tips.',
                'tool_route' => 'tools.server-config',
                'tool_name' => 'Nginx & Cron Generator',
                'tool_cta' => 'Open Cron Generator',
                'tool_blurb' => 'Build human-readable Linux crontab schedules and production-ready Nginx server blocks in your browser.',
            ],
        ];
    }

    public function index(): View
    {
        $guides = array_values(self::catalog());
        $title = 'Technical Guides & DevOps Cheatsheets | OpsTools';
        $metaDescription = 'Practical SysAdmin and DevOps guides covering SSL certificate chains, DNS propagation, HTTP security headers, and Linux crontab syntax.';

        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'CollectionPage',
            'name' => 'OpsTools Technical Guides',
            'url' => route('guides.index'),
            'description' => $metaDescription,
        ];

        return view('guides.index', compact('guides', 'title', 'metaDescription', 'schema'));
    }

    public function show(string $slug): View
    {
        $catalog = self::catalog();
        abort_unless(isset($catalog[$slug]), 404);

        $guide = $catalog[$slug];
        $relatedGuides = array_values(array_filter(
            $catalog,
            fn (array $item): bool => $item['slug'] !== $slug
        ));

        $title = $guide['meta_title'];
        $metaDescription = $guide['meta_description'];

        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'TechArticle',
            'headline' => $guide['title'],
            'description' => $guide['meta_description'],
            'url' => route('guides.show', $guide['slug']),
            'datePublished' => $guide['updated_at'],
            'dateModified' => $guide['updated_at'],
            'author' => [
                '@type' => 'Organization',
                'name' => 'OpsTools Diagnostics',
                'url' => 'https://opstools.site',
            ],
            'publisher' => [
                '@type' => 'Organization',
                'name' => 'OpsTools Diagnostics',
                'url' => 'https://opstools.site',
            ],
        ];

        return view('guides.show', compact('guide', 'relatedGuides', 'title', 'metaDescription', 'schema'));
    }
}
