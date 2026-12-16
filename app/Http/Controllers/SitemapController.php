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
        $baseUrl = 'https://opstools.site';

        $urls = [
            ['loc' => $baseUrl . route('home', [], false), 'changefreq' => 'weekly', 'priority' => '1.0'],
            ['loc' => $baseUrl . route('tools.ssl', [], false), 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['loc' => $baseUrl . route('tools.dns', [], false), 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['loc' => $baseUrl . route('tools.headers', [], false), 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['loc' => $baseUrl . route('tools.password', [], false), 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['loc' => $baseUrl . route('tools.server-config', [], false), 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['loc' => $baseUrl . route('guides.index', [], false), 'changefreq' => 'weekly', 'priority' => '0.8'],
        ];

        foreach (GuideController::catalog() as $guide) {
            $urls[] = [
                'loc' => $baseUrl . route('guides.show', $guide['slug'], false),
                'changefreq' => 'monthly',
                'priority' => '0.8',
                'lastmod' => now()->parse($guide['updated_at'])->toAtomString(),
            ];
        }

        $urls = array_merge($urls, [
            ['loc' => $baseUrl . route('pages.about', [], false), 'changefreq' => 'monthly', 'priority' => '0.5'],
            ['loc' => $baseUrl . route('pages.contact', [], false), 'changefreq' => 'monthly', 'priority' => '0.5'],
            ['loc' => $baseUrl . route('pages.privacy', [], false), 'changefreq' => 'monthly', 'priority' => '0.5'],
            ['loc' => $baseUrl . route('pages.terms', [], false), 'changefreq' => 'monthly', 'priority' => '0.5'],
        ]);

        $xml = ['<?xml version="1.0" encoding="UTF-8"?>'];
        $xml[] = '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

        foreach ($urls as $item) {
            $loc = htmlspecialchars($item['loc'], ENT_XML1 | ENT_COMPAT, 'UTF-8');
            $itemLastmod = $item['lastmod'] ?? $lastmod;
            $xml[] = '  <url>';
            $xml[] = "    <loc>{$loc}</loc>";
            $xml[] = "    <lastmod>{$itemLastmod}</lastmod>";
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
