<?php

namespace App\Http\Controllers\Tools;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

/**
 * Serves the client-side Cryptographic Password Generator & Strength Analyzer.
 */
class PasswordGeneratorController extends Controller
{
    public function index(): View
    {
        $title = 'Password Generator & Strength Analyzer — Free Client-Side Tool | OpsTools';
        $metaDescription = 'Generate cryptographically secure passwords locally using Web Crypto API and analyze password entropy, pool size, and brute-force crack time in real time.';

        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'WebApplication',
            'name' => 'OpsTools Password Generator & Strength Analyzer',
            'url' => route('tools.password'),
            'applicationCategory' => 'SecurityApplication',
            'operatingSystem' => 'All',
            'browserRequirements' => 'Requires JavaScript and Web Crypto API',
            'description' => $metaDescription,
            'offers' => [
                '@type' => 'Offer',
                'price' => '0',
                'priceCurrency' => 'USD',
            ],
        ];

        return view('tools.password-generator', compact('title', 'metaDescription', 'schema'));
    }
}
