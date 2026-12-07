<?php

namespace App\Services\Tools;

use App\Services\Security\DomainValidatorService;
use InvalidArgumentException;

/**
 * Queries and normalizes public DNS records with SSRF protection.
 */
class DnsResolverService
{
    private const RECORD_TYPE_MAP = [
        'A' => DNS_A,
        'AAAA' => DNS_AAAA,
        'CNAME' => DNS_CNAME,
        'MX' => DNS_MX,
        'TXT' => DNS_TXT,
        'NS' => DNS_NS,
    ];

    public function __construct(
        private readonly DomainValidatorService $domainValidator = new DomainValidatorService()
    ) {}

    /**
     * Validate domain (SSRF-safe) and query requested DNS records.
     *
     * @return array{
     *     domain: string,
     *     type: string,
     *     count: int,
     *     records: list<array{type: string, host: string, value: string, ttl: int, priority: int|string}>
     * }
     */
    public function resolve(string $input, string $type = 'ALL'): array
    {
        $normalizedType = strtoupper(trim($type));
        if ($normalizedType !== 'ALL' && !array_key_exists($normalizedType, self::RECORD_TYPE_MAP)) {
            throw new InvalidArgumentException('Unsupported DNS record type requested.');
        }

        $validated = $this->domainValidator->validateAndResolve($input);
        $host = $validated['host'];

        $rawRecords = $this->queryRecords($host, $normalizedType);
        $normalized = $this->normalizeRecords($rawRecords);

        return [
            'domain' => $host,
            'type' => $normalizedType,
            'count' => count($normalized),
            'records' => $normalized,
        ];
    }

    /**
     * Normalize raw dns_get_record() output into a uniform list.
     *
     * @param array<int, array<string, mixed>> $rawRecords
     * @return list<array{type: string, host: string, value: string, ttl: int, priority: int|string}>
     */
    public function normalizeRecords(array $rawRecords): array
    {
        $records = [];

        foreach ($rawRecords as $record) {
            if (!is_array($record) || empty($record['type'])) {
                continue;
            }

            $type = strtoupper((string) $record['type']);
            if (!array_key_exists($type, self::RECORD_TYPE_MAP)) {
                continue;
            }

            $value = match ($type) {
                'A' => (string) ($record['ip'] ?? ''),
                'AAAA' => (string) ($record['ipv6'] ?? ''),
                'CNAME', 'NS', 'MX' => (string) ($record['target'] ?? ''),
                'TXT' => (string) ($record['txt'] ?? (is_array($record['entries'] ?? null) ? implode('', $record['entries']) : '')),
                default => '',
            };

            if ($value === '') {
                continue;
            }

            $records[] = [
                'type' => $type,
                'host' => (string) ($record['host'] ?? ''),
                'value' => $value,
                'ttl' => (int) ($record['ttl'] ?? 0),
                'priority' => $type === 'MX' ? (int) ($record['pri'] ?? 0) : '-',
            ];
        }

        usort($records, static function (array $a, array $b): int {
            $typeCmp = strcmp($a['type'], $b['type']);
            if ($typeCmp !== 0) {
                return $typeCmp;
            }

            if ($a['type'] === 'MX' && is_int($a['priority']) && is_int($b['priority'])) {
                return $a['priority'] <=> $b['priority'];
            }

            return strcmp($a['value'], $b['value']);
        });

        return $records;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    protected function queryRecords(string $host, string $type): array
    {
        if ($type !== 'ALL') {
            $result = @dns_get_record($host, self::RECORD_TYPE_MAP[$type]);
            return is_array($result) ? $result : [];
        }

        // Query each supported type individually so one unsupported/empty type never blocks others.
        $all = [];
        foreach (self::RECORD_TYPE_MAP as $flag) {
            $result = @dns_get_record($host, $flag);
            if (is_array($result) && $result !== []) {
                array_push($all, ...$result);
            }
        }

        return $all;
    }
}
