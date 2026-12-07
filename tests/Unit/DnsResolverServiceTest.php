<?php

namespace Tests\Unit;

use App\Services\Tools\DnsResolverService;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class DnsResolverServiceTest extends TestCase
{
    public function test_normalizes_dns_records_uniformly(): void
    {
        $service = new DnsResolverService();

        $normalized = $service->normalizeRecords([
            ['type' => 'A', 'host' => 'example.com', 'ip' => '93.184.216.34', 'ttl' => 3600],
            ['type' => 'MX', 'host' => 'example.com', 'target' => 'mail.example.com', 'pri' => 10, 'ttl' => 1800],
            ['type' => 'TXT', 'host' => 'example.com', 'txt' => 'v=spf1 -all', 'ttl' => 300],
            ['type' => 'NS', 'host' => 'example.com', 'target' => 'ns1.example.com', 'ttl' => 86400],
        ]);

        $this->assertCount(4, $normalized);

        // Sorted alphabetically by type: A, MX, NS, TXT
        $this->assertSame('A', $normalized[0]['type']);
        $this->assertSame('-', $normalized[0]['priority']);
        $this->assertSame('93.184.216.34', $normalized[0]['value']);

        $this->assertSame('MX', $normalized[1]['type']);
        $this->assertSame(10, $normalized[1]['priority']);
        $this->assertSame('mail.example.com', $normalized[1]['value']);

        $this->assertSame('NS', $normalized[2]['type']);
        $this->assertSame('-', $normalized[2]['priority']);

        $this->assertSame('TXT', $normalized[3]['type']);
        $this->assertSame('v=spf1 -all', $normalized[3]['value']);
    }

    public function test_rejects_unsupported_record_type(): void
    {
        $service = new DnsResolverService();

        $this->expectException(InvalidArgumentException::class);
        $service->resolve('example.com', 'INVALID');
    }
}
