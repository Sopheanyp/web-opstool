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
        $title = 'Cryptographically Strong Random Password Generator | OpsTools';
        $metaDescription = 'Generate high-entropy, cryptographically secure random passwords and passphrases locally in your browser with customizable length and character rules.';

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

        $faqSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => [
                [
                    '@type' => 'Question',
                    'name' => 'What is the minimum recommended password length?',
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => 'For general accounts, aim for at least 14 to 16 characters with a mixed character pool (around 90+ bits of entropy). For high-value targets such as root SSH keys, database master passwords, or password manager vaults, use 20 to 32 characters.',
                    ],
                ],
                [
                    '@type' => 'Question',
                    'name' => 'Why should I exclude ambiguous characters like l, 1, I, O, and 0?',
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => 'When configuring servers over a terminal, reading recovery codes from a phone, or typing credentials into a BIOS/KVM console without copy-paste, visually similar glyphs (l vs 1 vs I, and O vs 0) frequently cause lockouts. Excluding those 5 characters improves human readability.',
                    ],
                ],
                [
                    '@type' => 'Question',
                    'name' => 'Does the Strength Analyzer send my password to your server?',
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => 'No. All password generation (via window.crypto.getRandomValues), entropy calculations, pool size checks, and crack-time estimates run strictly in client-side JavaScript inside your browser tab.',
                    ],
                ],
            ],
        ];

        return view('tools.password-generator', compact('title', 'metaDescription', 'schema', 'faqSchema'));
    }
}
