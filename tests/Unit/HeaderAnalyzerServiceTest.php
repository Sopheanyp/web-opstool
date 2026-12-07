<?php

namespace Tests\Unit;

use App\Services\Tools\HeaderAnalyzerService;
use PHPUnit\Framework\TestCase;

class HeaderAnalyzerServiceTest extends TestCase
{
    public function test_grades_a_plus_when_all_six_headers_present_case_insensitively(): void
    {
        $service = new HeaderAnalyzerService();

        $result = $service->evaluateHeaders('https://example.com', 200, 42, [
            'strict-transport-security' => ['max-age=31536000'],
            'Content-Security-Policy' => ["default-src 'self'"],
            'X-Frame-Options' => ['SAMEORIGIN'],
            'x-content-type-options' => ['nosniff'],
            'Referrer-Policy' => ['strict-origin-when-cross-origin'],
            'Permissions-Policy' => ['camera=()'],
        ]);

        $this->assertSame('A+', $result['grade']);
        $this->assertSame(6, $result['present_count']);
        $this->assertSame(200, $result['status_code']);
        $this->assertSame(42, $result['response_time_ms']);
    }

    public function test_grades_f_and_returns_advice_when_no_security_headers_present(): void
    {
        $service = new HeaderAnalyzerService();

        $result = $service->evaluateHeaders('https://example.com', 200, 15, [
            'Content-Type' => ['text/html'],
        ]);

        $this->assertSame('F', $result['grade']);
        $this->assertSame(0, $result['present_count']);
        $this->assertSame('missing', $result['headers'][0]['status']);
        $this->assertNotEmpty($result['headers'][0]['advice']);
    }
}
