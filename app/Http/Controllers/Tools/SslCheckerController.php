<?php

namespace App\Http\Controllers\Tools;

use App\Http\Controllers\Controller;
use App\Services\Tools\SslInspectorService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use InvalidArgumentException;
use RuntimeException;

/**
 * Serves the SSL Certificate & Expiration Checker UI and API endpoint.
 */
class SslCheckerController extends Controller
{
    public function index(): View
    {
        $title = 'Free SSL Certificate Checker & Expiry Check Tool | OpsTools';
        $metaDescription = 'Run an instant SSL certificate test and expiry check for any domain. Inspect TLS protocol versions, cipher suites, and certificate chains free with no login required.';

        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'WebApplication',
            'name' => 'OpsTools SSL Certificate & Expiration Checker',
            'url' => route('tools.ssl'),
            'applicationCategory' => 'SecurityApplication',
            'operatingSystem' => 'All',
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
                    'name' => 'How do I check when my SSL certificate expires?',
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => 'Enter your domain name above and click Check SSL. OpsTools connects directly to port 443, reads the live X.509 certificate, and displays the exact Valid From, Valid To, and remaining days before expiration—flagging certificates under 30 days as Expiring Soon.',
                    ],
                ],
                [
                    '@type' => 'Question',
                    'name' => 'What causes an incomplete SSL certificate chain?',
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => 'An incomplete chain occurs when a web server serves only the leaf domain certificate without bundling the intermediate Certificate Authority (CA) certificates. While some desktop browsers cache intermediates, mobile clients, curl, and API consumers will reject the connection until the full chain is configured.',
                    ],
                ],
                [
                    '@type' => 'Question',
                    'name' => 'Does this SSL check store my domain data?',
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => 'No. Lookups are executed on demand against the public TLS endpoint and returned directly to your browser without persisting submitted domain names or certificate results to a database.',
                    ],
                ],
            ],
        ];

        return view('tools.ssl-checker', compact('title', 'metaDescription', 'schema', 'faqSchema'));
    }

    public function check(Request $request, SslInspectorService $inspector): JsonResponse
    {
        $validated = $request->validate([
            'domain' => ['required', 'string', 'max:255'],
        ]);

        try {
            $result = $inspector->inspect($validated['domain']);

            return response()->json($result);
        } catch (InvalidArgumentException $e) {
            return response()->json([
                'message' => $e->getMessage(),
                'errors' => ['domain' => [$e->getMessage()]],
            ], 422);
        } catch (RuntimeException $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 502);
        }
    }
}
