<?php

namespace Tests\Unit;

use App\Services\Tools\SslInspectorService;
use PHPUnit\Framework\TestCase;

class SslInspectorServiceTest extends TestCase
{
    public function test_formats_valid_certificate_data(): void
    {
        $service = new SslInspectorService();
        $now = time();

        $result = $service->formatCertificateData('example.com', [
            'validFrom_time_t' => $now - 86400 * 10,
            'validTo_time_t' => $now + 86400 * 60 + 3600,
            'issuer' => ['O' => "Let's Encrypt", 'CN' => 'R10'],
            'subject' => ['CN' => 'example.com'],
            'extensions' => ['subjectAltName' => 'DNS:example.com, DNS:www.example.com'],
            'signatureTypeSN' => 'RSA-SHA256',
            'serialNumberHex' => '0abc123def',
        ]);

        $this->assertTrue($result['valid']);
        $this->assertSame('valid', $result['status']);
        $this->assertSame("Let's Encrypt — R10", $result['issuer']);
        $this->assertSame('example.com', $result['subject_cn']);
        $this->assertSame(['example.com', 'www.example.com'], $result['sans']);
        $this->assertSame('0ABC123DEF', $result['serial_number']);
        $this->assertGreaterThanOrEqual(60, $result['days_remaining']);
    }

    public function test_flags_expiring_soon_when_under_30_days(): void
    {
        $service = new SslInspectorService();
        $now = time();

        $result = $service->formatCertificateData('example.com', [
            'validFrom_time_t' => $now - 86400 * 80,
            'validTo_time_t' => $now + 86400 * 10 + 3600,
            'issuer' => ['CN' => 'Test CA'],
            'subject' => ['CN' => 'example.com'],
        ]);

        $this->assertTrue($result['valid']);
        $this->assertSame('expiring_soon', $result['status']);
    }

    public function test_flags_expired_certificate(): void
    {
        $service = new SslInspectorService();
        $now = time();

        $result = $service->formatCertificateData('expired.example.com', [
            'validFrom_time_t' => $now - 86400 * 100,
            'validTo_time_t' => $now - 86400 * 5,
            'issuer' => ['CN' => 'Test CA'],
            'subject' => ['CN' => 'expired.example.com'],
        ]);

        $this->assertFalse($result['valid']);
        $this->assertSame('expired', $result['status']);
        $this->assertLessThan(0, $result['days_remaining']);
    }
}
