<?php

namespace App\Services\Security;

use InvalidArgumentException;

/**
 * Shared SSRF & domain validation service for server-side network diagnostic tools.
 */
class DomainValidatorService
{
    private const BLOCKED_HOSTNAMES = [
        'localhost',
        'localhost.localdomain',
        'ip6-localhost',
        'ip6-loopback',
        'metadata',
        'metadata.google.internal',
    ];

    private const BLOCKED_SUFFIXES = [
        '.localhost',
        '.local',
        '.internal',
        '.arpa',
        '.home',
        '.lan',
    ];

    /**
     * Strip scheme/paths, validate hostname syntax, resolve IP via gethostbyname(),
     * and reject private, loopback, or reserved IP ranges.
     *
     * @return array{host: string, ip: string}
     */
    public function validateAndResolve(string $input): array
    {
        $host = $this->extractHostname($input);

        if ($this->isBlockedHostname($host)) {
            throw new InvalidArgumentException('Access to local or internal hostnames is not permitted.');
        }

        // If the input is a direct IP literal, validate it directly.
        if (filter_var($host, FILTER_VALIDATE_IP)) {
            if (!$this->isPublicIp($host)) {
                throw new InvalidArgumentException('Access to private, loopback, or reserved IP addresses is not permitted.');
            }

            return [
                'host' => $host,
                'ip' => $host,
            ];
        }

        if (!$this->isValidHostname($host)) {
            throw new InvalidArgumentException('Invalid domain or hostname format.');
        }

        $ip = $this->resolveIp($host);

        if ($ip === $host || !filter_var($ip, FILTER_VALIDATE_IP)) {
            throw new InvalidArgumentException('Unable to resolve hostname to an IP address.');
        }

        if (!$this->isPublicIp($ip)) {
            throw new InvalidArgumentException('Target resolves to a private, loopback, or reserved IP address.');
        }

        return [
            'host' => $host,
            'ip' => $ip,
        ];
    }

    /**
     * Strip http://, https://, ports, and paths from user input to extract the hostname.
     */
    public function extractHostname(string $input): string
    {
        $trimmed = trim($input);
        if ($trimmed === '') {
            throw new InvalidArgumentException('Target domain or URL cannot be empty.');
        }

        $stripped = preg_replace('#^https?://#i', '', $trimmed) ?? $trimmed;
        $parsed = parse_url('https://' . ltrim($stripped, '/'));

        if ($parsed === false || empty($parsed['host'])) {
            throw new InvalidArgumentException('Invalid domain or URL format.');
        }

        $host = strtolower(trim($parsed['host'], '[]'));

        if (function_exists('idn_to_ascii') && !filter_var($host, FILTER_VALIDATE_IP)) {
            $ascii = idn_to_ascii($host, IDNA_DEFAULT, INTL_IDNA_VARIANT_UTS46);
            if ($ascii !== false) {
                $host = strtolower($ascii);
            }
        }

        return rtrim($host, '.');
    }

    /**
     * Check that an IP is strictly public (non-private, non-loopback, non-reserved).
     */
    public function isPublicIp(string $ip): bool
    {
        if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false) {
            return false;
        }

        // Additional guard for CGNAT (100.64.0.0/10) and "this network" (0.0.0.0/8).
        if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
            $ipLong = ip2long($ip);
            if ($ipLong === false) {
                return false;
            }

            if ($this->inIpv4Cidr($ipLong, '0.0.0.0', 8) || $this->inIpv4Cidr($ipLong, '100.64.0.0', 10)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Resolve hostname to IPv4 via gethostbyname() (overridable for testing).
     */
    protected function resolveIp(string $host): string
    {
        return gethostbyname($host);
    }

    private function isBlockedHostname(string $host): bool
    {
        if (in_array($host, self::BLOCKED_HOSTNAMES, true)) {
            return true;
        }

        foreach (self::BLOCKED_SUFFIXES as $suffix) {
            if (str_ends_with($host, $suffix)) {
                return true;
            }
        }

        return false;
    }

    private function isValidHostname(string $host): bool
    {
        if (strlen($host) > 253 || !str_contains($host, '.')) {
            return false;
        }

        return (bool) preg_match(
            '/^(?=.{1,253}$)(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.)+[a-z]{2,63}$/',
            $host
        );
    }

    private function inIpv4Cidr(int $ipLong, string $network, int $maskBits): bool
    {
        $networkLong = ip2long($network);
        if ($networkLong === false) {
            return false;
        }

        $mask = $maskBits === 0 ? 0 : (~0 << (32 - $maskBits));

        return ($ipLong & $mask) === ($networkLong & $mask);
    }
}
