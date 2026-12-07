<?php

namespace App\Services;

use InvalidArgumentException;

/**
 * Validates hostnames and URLs against SSRF by blocking private, loopback,
 * link-local, carrier-grade NAT, and reserved IPv4/IPv6 ranges.
 */
class NetworkSafetyService
{
    private const BLOCKED_HOSTNAMES = [
        'localhost',
        'localhost.localdomain',
        'ip6-localhost',
        'ip6-loopback',
        'metadata.google.internal',
        'metadata',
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
     * Extract a normalized hostname from a domain, IP, or URL string.
     */
    public function extractHost(string $input): string
    {
        $trimmed = trim($input);
        if ($trimmed === '') {
            throw new InvalidArgumentException('Target host or URL cannot be empty.');
        }

        // Prepend scheme if missing so parse_url reliably extracts the host.
        $toParse = preg_match('#^https?://#i', $trimmed) ? $trimmed : 'https://' . $trimmed;
        $parts = parse_url($toParse);

        if ($parts === false || empty($parts['host'])) {
            throw new InvalidArgumentException('Invalid hostname or URL format.');
        }

        $host = strtolower(trim($parts['host'], '[]'));

        if (function_exists('idn_to_ascii') && !filter_var($host, FILTER_VALIDATE_IP)) {
            $ascii = idn_to_ascii($host, IDNA_DEFAULT, INTL_IDNA_VARIANT_UTS46);
            if ($ascii !== false) {
                $host = strtolower($ascii);
            }
        }

        return rtrim($host, '.');
    }

    /**
     * Validate that a target host/URL is public and safe for server-side lookup.
     *
     * @return array{host: string, ips: list<string>}
     */
    public function assertSafePublicTarget(string $input): array
    {
        $host = $this->extractHost($input);

        if ($this->isBlockedHostname($host)) {
            throw new InvalidArgumentException('Access to local or internal hostnames is not permitted.');
        }

        // Direct IP literal provided.
        if (filter_var($host, FILTER_VALIDATE_IP)) {
            if (!$this->isPublicIp($host)) {
                throw new InvalidArgumentException('Access to private, loopback, or reserved IP addresses is not permitted.');
            }

            return ['host' => $host, 'ips' => [$host]];
        }

        if (!$this->isValidDomainSyntax($host)) {
            throw new InvalidArgumentException('Invalid domain name format.');
        }

        $ips = $this->resolveHostIps($host);
        if ($ips === []) {
            throw new InvalidArgumentException('Unable to resolve hostname to an IP address.');
        }

        foreach ($ips as $ip) {
            if (!$this->isPublicIp($ip)) {
                throw new InvalidArgumentException('Target resolves to a private, loopback, or reserved IP address.');
            }
        }

        return ['host' => $host, 'ips' => $ips];
    }

    /**
     * Check whether an IPv4 or IPv6 address is strictly routable on the public internet.
     */
    public function isPublicIp(string $ip): bool
    {
        if (!filter_var($ip, FILTER_VALIDATE_IP)) {
            return false;
        }

        // Unwrap IPv4-mapped IPv6 addresses (e.g., ::ffff:127.0.0.1)
        if (str_contains($ip, ':')) {
            $packed = @inet_pton($ip);
            if ($packed === false) {
                return false;
            }
            if (substr($packed, 0, 12) === "\x00\x00\x00\x00\x00\x00\x00\x00\x00\x00\xff\xff") {
                $mappedIpv4 = inet_ntop(substr($packed, 12));
                return $mappedIpv4 !== false && $this->isPublicIp($mappedIpv4);
            }
        }

        $flags = FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE;
        if (filter_var($ip, FILTER_VALIDATE_IP, $flags) === false) {
            return false;
        }

        // Explicitly block CGNAT (100.64.0.0/10), "this network" (0.0.0.0/8), and link-local (169.254.0.0/16).
        if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
            $blockedCidrs = [
                '0.0.0.0/8',
                '10.0.0.0/8',
                '100.64.0.0/10',
                '127.0.0.0/8',
                '169.254.0.0/16',
                '172.16.0.0/12',
                '192.0.0.0/24',
                '192.0.2.0/24',
                '192.168.0.0/16',
                '198.18.0.0/15',
                '198.51.100.0/24',
                '203.0.113.0/24',
                '224.0.0.0/4',
                '240.0.0.0/4',
            ];

            foreach ($blockedCidrs as $cidr) {
                if ($this->ipv4InCidr($ip, $cidr)) {
                    return false;
                }
            }
        }

        return true;
    }

    /**
     * Resolve A and AAAA records for a domain.
     *
     * @return list<string>
     */
    protected function resolveHostIps(string $host): array
    {
        $ips = [];

        $records = @dns_get_record($host, DNS_A | DNS_AAAA);
        if (is_array($records)) {
            foreach ($records as $record) {
                if (!empty($record['ip'])) {
                    $ips[] = $record['ip'];
                } elseif (!empty($record['ipv6'])) {
                    $ips[] = $record['ipv6'];
                }
            }
        }

        if ($ips === []) {
            $fallback = @gethostbynamel($host);
            if (is_array($fallback)) {
                $ips = $fallback;
            }
        }

        return array_values(array_unique($ips));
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

    private function isValidDomainSyntax(string $host): bool
    {
        if (strlen($host) > 253 || !str_contains($host, '.')) {
            return false;
        }

        return (bool) preg_match(
            '/^(?=.{1,253}$)(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.)+[a-z]{2,63}$/',
            $host
        );
    }

    private function ipv4InCidr(string $ip, string $cidr): bool
    {
        [$subnet, $mask] = explode('/', $cidr, 2);
        $ipLong = ip2long($ip);
        $subnetLong = ip2long($subnet);
        if ($ipLong === false || $subnetLong === false) {
            return false;
        }

        $maskBits = (int) $mask;
        $maskLong = $maskBits === 0 ? 0 : (~0 << (32 - $maskBits));

        return ($ipLong & $maskLong) === ($subnetLong & $maskLong);
    }
}
