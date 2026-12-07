<?php

namespace App\Services\Tools;

use App\Services\Security\DomainValidatorService;
use InvalidArgumentException;
use RuntimeException;

/**
 * Inspects public SSL/TLS certificates on port 443 with SSRF protection.
 */
class SslInspectorService
{
    public function __construct(
        private readonly DomainValidatorService $domainValidator = new DomainValidatorService()
    ) {}

    /**
     * Validate target domain (SSRF-safe), connect over TLS on port 443, and parse X.509 details.
     *
     * @return array{
     *     domain: string,
     *     valid: bool,
     *     status: 'valid'|'expiring_soon'|'expired',
     *     issuer: string,
     *     subject_cn: string,
     *     sans: list<string>,
     *     valid_from: string,
     *     valid_to: string,
     *     days_remaining: int,
     *     signature_algorithm: string,
     *     serial_number: string
     * }
     */
    public function inspect(string $input): array
    {
        $resolved = $this->domainValidator->validateAndResolve($input);
        $host = $resolved['host'];
        $ip = $resolved['ip'];

        $context = stream_context_create([
            'ssl' => [
                'capture_peer_cert' => true,
                'verify_peer' => false,
                'verify_peer_name' => false,
                'peer_name' => $host,
                'SNI_enabled' => true,
            ],
        ]);

        $target = str_contains($ip, ':') ? "ssl://[{$ip}]:443" : "ssl://{$ip}:443";
        $errno = 0;
        $errstr = '';

        $client = @stream_socket_client(
            $target,
            $errno,
            $errstr,
            5,
            STREAM_CLIENT_CONNECT,
            $context
        );

        if ($client === false) {
            throw new RuntimeException(
                "Could not establish an SSL/TLS connection to {$host}:443" . ($errstr !== '' ? " ({$errstr})." : '.')
            );
        }

        try {
            $params = stream_context_get_params($client);
        } finally {
            fclose($client);
        }

        $certResource = $params['options']['ssl']['peer_certificate'] ?? null;
        if ($certResource === null) {
            throw new RuntimeException("No SSL certificate was returned by {$host}.");
        }

        $parsed = openssl_x509_parse($certResource);
        if (!is_array($parsed)) {
            throw new RuntimeException("Unable to parse the SSL certificate returned by {$host}.");
        }

        return $this->formatCertificateData($host, $parsed);
    }

    /**
     * Format parsed OpenSSL X.509 array into the API response structure.
     *
     * @param array<string, mixed> $parsed
     * @return array{
     *     domain: string,
     *     valid: bool,
     *     status: 'valid'|'expiring_soon'|'expired',
     *     issuer: string,
     *     subject_cn: string,
     *     sans: list<string>,
     *     valid_from: string,
     *     valid_to: string,
     *     days_remaining: int,
     *     signature_algorithm: string,
     *     serial_number: string
     * }
     */
    public function formatCertificateData(string $host, array $parsed): array
    {
        $now = time();
        $validFromTs = (int) ($parsed['validFrom_time_t'] ?? 0);
        $validToTs = (int) ($parsed['validTo_time_t'] ?? 0);

        $isValidNow = $validFromTs > 0 && $validToTs > 0 && $now >= $validFromTs && $now <= $validToTs;
        $daysRemaining = $validToTs > 0 ? (int) floor(($validToTs - $now) / 86400) : 0;

        if (!$isValidNow || $daysRemaining < 0) {
            $status = 'expired';
        } elseif ($daysRemaining < 30) {
            $status = 'expiring_soon';
        } else {
            $status = 'valid';
        }

        $issuerParts = $parsed['issuer'] ?? [];
        $issuerOrg = is_array($issuerParts) ? ($issuerParts['O'] ?? '') : '';
        $issuerCn = is_array($issuerParts) ? ($issuerParts['CN'] ?? '') : '';
        $issuer = trim(implode(' — ', array_filter([$issuerOrg, $issuerCn]))) ?: 'Unknown Issuer';

        $subjectParts = $parsed['subject'] ?? [];
        $subjectCn = is_array($subjectParts) && !empty($subjectParts['CN'])
            ? (string) $subjectParts['CN']
            : $host;

        $sans = $this->parseSans((string) ($parsed['extensions']['subjectAltName'] ?? ''));

        $serial = (string) ($parsed['serialNumberHex'] ?? ($parsed['serialNumber'] ?? 'N/A'));
        $sigAlg = (string) ($parsed['signatureTypeSN'] ?? ($parsed['signatureTypeLN'] ?? 'Unknown'));

        return [
            'domain' => $host,
            'valid' => $isValidNow,
            'status' => $status,
            'issuer' => $issuer,
            'subject_cn' => $subjectCn,
            'sans' => $sans,
            'valid_from' => $validFromTs > 0 ? gmdate('Y-m-d H:i:s', $validFromTs) . ' UTC' : 'Unknown',
            'valid_to' => $validToTs > 0 ? gmdate('Y-m-d H:i:s', $validToTs) . ' UTC' : 'Unknown',
            'days_remaining' => $daysRemaining,
            'signature_algorithm' => $sigAlg,
            'serial_number' => strtoupper($serial),
        ];
    }

    /**
     * @return list<string>
     */
    private function parseSans(string $rawSans): array
    {
        if (trim($rawSans) === '') {
            return [];
        }

        $items = array_map('trim', explode(',', $rawSans));
        $cleaned = [];

        foreach ($items as $item) {
            if ($item === '') {
                continue;
            }
            $cleaned[] = preg_replace('/^(DNS|IP Address):\s*/i', '', $item) ?? $item;
        }

        return array_values(array_unique($cleaned));
    }
}
