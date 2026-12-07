<?php

namespace App\Http\Controllers\Tools;

use App\Http\Controllers\Controller;
use App\Services\Tools\DnsResolverService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use InvalidArgumentException;

/**
 * Serves the DNS & Propagation Lookup UI and API endpoint.
 */
class DnsLookupController extends Controller
{
    public function index(): View
    {
        $title = 'DNS & Propagation Lookup Tool — A, AAAA, MX, TXT, CNAME, NS | OpsTools';
        $metaDescription = 'Query live DNS records (A, AAAA, CNAME, MX, TXT, NS) for any public domain with TTLs, MX priorities, and instant copy support.';

        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'WebApplication',
            'name' => 'OpsTools DNS & Propagation Lookup Tool',
            'url' => route('tools.dns'),
            'applicationCategory' => 'DeveloperApplication',
            'operatingSystem' => 'All',
            'description' => $metaDescription,
            'offers' => [
                '@type' => 'Offer',
                'price' => '0',
                'priceCurrency' => 'USD',
            ],
        ];

        return view('tools.dns-lookup', compact('title', 'metaDescription', 'schema'));
    }

    public function lookup(Request $request, DnsResolverService $resolver): JsonResponse
    {
        $validated = $request->validate([
            'domain' => ['required', 'string', 'max:255'],
            'type' => ['nullable', 'string', 'in:ALL,A,AAAA,CNAME,MX,TXT,NS'],
        ]);

        try {
            $result = $resolver->resolve(
                $validated['domain'],
                $validated['type'] ?? 'ALL'
            );

            return response()->json($result);
        } catch (InvalidArgumentException $e) {
            return response()->json([
                'message' => $e->getMessage(),
                'errors' => ['domain' => [$e->getMessage()]],
            ], 422);
        }
    }
}
