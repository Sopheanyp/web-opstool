<?php

namespace Tests\Unit;

use App\Services\NetworkSafetyService;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class NetworkSafetyServiceTest extends TestCase
{
    private NetworkSafetyService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new NetworkSafetyService();
    }

    public function test_blocks_private_and_loopback_ipv4_addresses(): void
    {
        $blocked = [
            '127.0.0.1',
            '127.0.1.1',
            '10.0.0.1',
            '172.16.0.1',
            '192.168.1.1',
            '169.254.169.254',
            '100.64.0.1',
            '0.0.0.0',
        ];

        foreach ($blocked as $ip) {
            $this->assertFalse($this->service->isPublicIp($ip), "Expected {$ip} to be blocked.");
        }
    }

    public function test_blocks_private_and_loopback_ipv6_addresses(): void
    {
        $blocked = [
            '::1',
            'fe80::1',
            'fc00::1',
            'fd12:3456:789a::1',
            '::ffff:127.0.0.1',
            '::ffff:192.168.1.10',
        ];

        foreach ($blocked as $ip) {
            $this->assertFalse($this->service->isPublicIp($ip), "Expected {$ip} to be blocked.");
        }
    }

    public function test_allows_public_ip_addresses(): void
    {
        $this->assertTrue($this->service->isPublicIp('8.8.8.8'));
        $this->assertTrue($this->service->isPublicIp('1.1.1.1'));
        $this->assertTrue($this->service->isPublicIp('2606:4700:4700::1111'));
    }

    public function test_blocks_localhost_and_internal_hostnames(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->service->assertSafePublicTarget('http://localhost:8080/admin');
    }

    public function test_extracts_host_from_url_or_domain(): void
    {
        $this->assertSame('example.com', $this->service->extractHost('https://Example.COM/path?x=1'));
        $this->assertSame('sub.example.com', $this->service->extractHost('sub.example.com:8443'));
    }
}
