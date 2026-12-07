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
        $title = 'SSL Certificate & Expiration Checker — Free TLS Diagnostic | OpsTools';
        $metaDescription = 'Inspect SSL/TLS certificates, issuer details, Subject Alternative Names (SANs), signature algorithms, and expiration dates for any public domain.';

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

        return view('tools.ssl-checker', compact('title', 'metaDescription', 'schema'));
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
