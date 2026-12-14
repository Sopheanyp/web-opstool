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
        $title = 'Free DNS Record Lookup & Propagation Checker Tool | OpsTools';
        $metaDescription = 'Query A, AAAA, CNAME, MX, TXT, and NS DNS records instantly. Verify domain propagation and nameserver configuration with OpsTools.';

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

        $faqSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => [
                [
                    '@type' => 'Question',
                    'name' => 'Why does my CNAME record not appear on the root domain?',
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => 'Per DNS RFC standards, a CNAME cannot coexist with other records (such as NS or MX) at the zone apex (root domain). Modern DNS providers work around this using ALIAS or ANAME flattening that returns A and AAAA records to clients.',
                    ],
                ],
                [
                    '@type' => 'Question',
                    'name' => 'How do MX priority numbers work?',
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => 'Lower priority numbers indicate higher preference. For example, an MX record with priority 10 is tried before a backup mail server with priority 20.',
                    ],
                ],
                [
                    '@type' => 'Question',
                    'name' => 'What is a good TTL value for production domains?',
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => 'For stable records, 3600 seconds (1 hour) to 14400 seconds (4 hours) balances fast failover with low DNS query overhead. Use 300 seconds (5 minutes) before planned migrations or if you rely on automated DNS-based failover.',
                    ],
                ],
            ],
        ];

        return view('tools.dns-lookup', compact('title', 'metaDescription', 'schema', 'faqSchema'));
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
