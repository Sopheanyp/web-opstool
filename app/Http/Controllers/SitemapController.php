<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

/**
 * Generates a dynamic XML sitemap for all public pages and diagnostic tools.
 */
class SitemapController extends Controller
{
    public function index(): Response
    {
        $lastmod = now()->toAtomString();

        $urls = [
            ['loc' => route('home'), 'changefreq' => 'weekly', 'priority' => '1.0'],
            ['loc' => route('tools.ssl'), 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['loc' => route('tools.dns'), 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['loc' => route('tools.headers'), 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['loc' => route('tools.password'), 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['loc' => route('tools.server-config'), 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['loc' => route('pages.about'), 'changefreq' => 'monthly', 'priority' => '0.5'],
            ['loc' => route('pages.contact'), 'changefreq' => 'monthly', 'priority' => '0.5'],
            ['loc' => route('pages.privacy'), 'changefreq' => 'monthly', 'priority' => '0.5'],
            ['loc' => route('pages.terms'), 'changefreq' => 'monthly', 'priority' => '0.5'],
        ];

        $xml = ['<?xml version="1.0" encoding="UTF-8"?>'];
        $xml[] = '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

        foreach ($urls as $item) {
            $loc = htmlspecialchars($item['loc'], ENT_XML1 | ENT_COMPAT, 'UTF-8');
            $xml[] = '  <url>';
            $xml[] = "    <loc>{$loc}</loc>";
            $xml[] = "    <lastmod>{$lastmod}</lastmod>";
            $xml[] = "    <changefreq>{$item['changefreq']}</changefreq>";
            $xml[] = "    <priority>{$item['priority']}</priority>";
            $xml[] = '  </url>';
        }

        $xml[] = '</urlset>';

        return response(implode("\n", $xml) . "\n", 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }
}
