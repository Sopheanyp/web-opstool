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
        $title = 'HTTP Security Headers & Status Checker — Free Security Audit | OpsTools';
        $metaDescription = 'Analyze HTTP response status, latency, HSTS, Content-Security-Policy, X-Frame-Options, X-Content-Type-Options, Referrer-Policy, and Permissions-Policy headers.';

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

        return view('tools.security-headers', compact('title', 'metaDescription', 'schema'));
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
