<?php

namespace Tests\Unit;

use App\Services\Security\DomainValidatorService;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class DomainValidatorServiceTest extends TestCase
{
    public function test_strips_scheme_port_and_path_and_resolves_public_ip(): void
    {
        $service = new class extends DomainValidatorService {
            protected function resolveIp(string $host): string
            {
                return '93.184.216.34';
            }
        };

        $result = $service->validateAndResolve('https://Example.COM:8443/some/path?query=1');

        $this->assertSame([
            'host' => 'example.com',
            'ip' => '93.184.216.34',
        ], $result);
    }

    public function test_rejects_private_loopback_and_reserved_resolved_ips(): void
    {
        $blockedIps = ['127.0.0.1', '10.0.0.5', '172.16.0.1', '192.168.1.1', '169.254.169.254', '100.64.0.1'];

        foreach ($blockedIps as $ip) {
            $service = new class($ip) extends DomainValidatorService {
                public function __construct(private readonly string $fakeIp) {}

                protected function resolveIp(string $host): string
                {
                    return $this->fakeIp;
                }
            };

            try {
                $service->validateAndResolve('internal-target.example.com');
                $this->fail("Expected InvalidArgumentException for resolved IP {$ip}");
            } catch (InvalidArgumentException $e) {
                $this->assertStringContainsString('private, loopback, or reserved', $e->getMessage());
            }
        }
    }

    public function test_rejects_localhost_hostname(): void
    {
        $service = new DomainValidatorService();

        $this->expectException(InvalidArgumentException::class);
        $service->validateAndResolve('http://localhost/status');
    }

    public function test_rejects_invalid_hostname_format(): void
    {
        $service = new DomainValidatorService();

        $this->expectException(InvalidArgumentException::class);
        $service->validateAndResolve('not_a_valid_domain');
    }
}
