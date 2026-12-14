<?php

namespace App\Http\Controllers\Tools;

use App\Http\Controllers\Controller;
use App\Services\Tools\HeaderAnalyzerService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use InvalidArgumentException;
use RuntimeException;

/**
 * Serves the HTTP Security Headers & Status Checker UI and API endpoint.
 */
class SecurityHeadersController extends Controller
{
    public function index(): View
    {
        $title = 'HTTP Security Headers Checker & Website Audit Tool | OpsTools';
        $metaDescription = 'Analyze HTTP response headers including HSTS, CSP, X-Frame-Options, and Referrer-Policy to harden your web server security.';

        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'WebApplication',
            'name' => 'OpsTools HTTP Security Headers & Status Checker',
            'url' => route('tools.headers'),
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
                    'name' => 'How is the Security Grade (A+ to F) calculated?',
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => 'We evaluate 6 core security headers: Strict-Transport-Security, Content-Security-Policy, X-Frame-Options, X-Content-Type-Options, Referrer-Policy, and Permissions-Policy. Sites with all 6 earn an A+, 5 earn an A, 4 earn a B, 3 earn a C, 1-2 earn a D, and 0 earn an F.',
                    ],
                ],
                [
                    '@type' => 'Question',
                    'name' => 'Will adding Content-Security-Policy break my existing site?',
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => 'A strict CSP can block inline scripts or third-party analytics if not whitelisted. Start by deploying Content-Security-Policy-Report-Only in staging to identify required origins before enforcing the policy in production.',
                    ],
                ],
                [
                    '@type' => 'Question',
                    'name' => 'Where should I add security headers in a Laravel + Nginx stack?',
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => 'You can add them directly inside your Nginx server block using add_header ... always; or via Laravel middleware. Configuring them in Nginx ensures static files and error pages also receive the headers.',
                    ],
                ],
            ],
        ];

        return view('tools.security-headers', compact('title', 'metaDescription', 'schema', 'faqSchema'));
    }

    public function scan(Request $request, HeaderAnalyzerService $analyzer): JsonResponse
    {
        $validated = $request->validate([
            'url' => ['required', 'string', 'max:500'],
        ]);

        try {
            $result = $analyzer->analyze($validated['url']);

            return response()->json($result);
        } catch (InvalidArgumentException $e) {
            return response()->json([
                'message' => $e->getMessage(),
                'errors' => ['url' => [$e->getMessage()]],
            ], 422);
        } catch (RuntimeException $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 502);
        }
    }
}
