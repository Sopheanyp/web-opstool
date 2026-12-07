<?php

namespace App\Services\Tools;

use App\Services\Security\DomainValidatorService;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use InvalidArgumentException;
use RuntimeException;

/**
 * Fetches and grades HTTP security headers for a public URL with SSRF protection.
 */
class HeaderAnalyzerService
{
    /**
     * @var array<string, array{label: string, advice: string}>
     */
    private const SECURITY_HEADERS = [
        'strict-transport-security' => [
            'label' => 'Strict-Transport-Security',
            'advice' => 'Add "Strict-Transport-Security: max-age=31536000; includeSubDomains" to enforce HTTPS and prevent protocol downgrade attacks.',
        ],
        'content-security-policy' => [
            'label' => 'Content-Security-Policy',
            'advice' => 'Define a Content-Security-Policy header (e.g., "default-src \'self\';") to mitigate XSS and unauthorized script execution.',
        ],
        'x-frame-options' => [
            'label' => 'X-Frame-Options',
            'advice' => 'Set "X-Frame-Options: SAMEORIGIN" (or use CSP frame-ancestors) to protect against clickjacking attacks.',
        ],
        'x-content-type-options' => [
            'label' => 'X-Content-Type-Options',
            'advice' => 'Set "X-Content-Type-Options: nosniff" to prevent browsers from MIME-sniffing responses away from their declared Content-Type.',
        ],
        'referrer-policy' => [
            'label' => 'Referrer-Policy',
            'advice' => 'Set "Referrer-Policy: strict-origin-when-cross-origin" to control how much referrer information is shared across origins.',
        ],
        'permissions-policy' => [
            'label' => 'Permissions-Policy',
            'advice' => 'Add a Permissions-Policy header (e.g., "camera=(), microphone=(), geolocation=()") to restrict sensitive browser features.',
        ],
    ];

    public function __construct(
        private readonly DomainValidatorService $domainValidator = new DomainValidatorService()
    ) {}

    /**
     * Normalize URL, enforce SSRF protection, fetch headers, and grade security posture.
     *
     * @return array{
     *     url: string,
     *     status_code: int,
     *     response_time_ms: int,
     *     grade: string,
     *     present_count: int,
     *     total_count: int,
     *     headers: list<array{name: string, key: string, status: 'present'|'missing', value: string|null, advice: string}>,
     *     raw_headers: array<string, string>
     * }
     */
    public function analyze(string $input): array
    {
        $url = $this->normalizeUrl($input);
        $this->domainValidator->validateAndResolve($url);

        $startNs = hrtime(true);

        try {
            $response = Http::timeout(6)
                ->withUserAgent('OpsTools-Scanner/1.0')
                ->withOptions(['allow_redirects' => ['max' => 3]])
                ->get($url);
        } catch (ConnectionException $e) {
            throw new RuntimeException('Unable to connect to target URL: ' . $e->getMessage(), 0, $e);
        }

        $elapsedMs = (int) round((hrtime(true) - $startNs) / 1_000_000);

        return $this->evaluateHeaders(
            $url,
            $response->status(),
            $elapsedMs,
            $response->headers()
        );
    }

    /**
     * Grade and normalize raw HTTP response headers.
     *
     * @param array<string, array<int, string>|string> $responseHeaders
     * @return array{
     *     url: string,
     *     status_code: int,
     *     response_time_ms: int,
     *     grade: string,
     *     present_count: int,
     *     total_count: int,
     *     headers: list<array{name: string, key: string, status: 'present'|'missing', value: string|null, advice: string}>,
     *     raw_headers: array<string, string>
     * }
     */
    public function evaluateHeaders(string $url, int $statusCode, int $responseTimeMs, array $responseHeaders): array
    {
        $lowerMap = [];
        $rawFlat = [];

        foreach ($responseHeaders as $name => $values) {
            $joined = is_array($values) ? implode(', ', $values) : (string) $values;
            $rawFlat[(string) $name] = $joined;
            $lowerMap[strtolower((string) $name)] = $joined;
        }

        $evaluated = [];
        $presentCount = 0;

        foreach (self::SECURITY_HEADERS as $key => $meta) {
            $value = $lowerMap[$key] ?? null;
            $isPresent = $value !== null && trim($value) !== '';

            if ($isPresent) {
                $presentCount++;
            }

            $evaluated[] = [
                'name' => $meta['label'],
                'key' => $key,
                'status' => $isPresent ? 'present' : 'missing',
                'value' => $isPresent ? $value : null,
                'advice' => $meta['advice'],
            ];
        }

        $grade = match ($presentCount) {
            6 => 'A+',
            5 => 'A',
            4 => 'B',
            3 => 'C',
            1, 2 => 'D',
            default => 'F',
        };

        return [
            'url' => $url,
            'status_code' => $statusCode,
            'response_time_ms' => $responseTimeMs,
            'grade' => $grade,
            'present_count' => $presentCount,
            'total_count' => count(self::SECURITY_HEADERS),
            'headers' => $evaluated,
            'raw_headers' => $rawFlat,
        ];
    }

    private function normalizeUrl(string $input): string
    {
        $trimmed = trim($input);
        if ($trimmed === '') {
            throw new InvalidArgumentException('Target URL cannot be empty.');
        }

        if (!preg_match('#^https?://#i', $trimmed)) {
            $trimmed = 'https://' . $trimmed;
        }

        if (filter_var($trimmed, FILTER_VALIDATE_URL) === false) {
            throw new InvalidArgumentException('Invalid URL format.');
        }

        return $trimmed;
    }
}
