<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\TestCase;

class FoundationalRoutesTest extends TestCase
{
    public function test_home_and_compliance_pages_return_ok(): void
    {
        foreach (['/', '/about', '/contact', '/privacy-policy', '/terms'] as $uri) {
            $this->get($uri)->assertStatus(200);
        }
    }

    public function test_tool_pages_return_ok(): void
    {
        $toolRoutes = [
            '/ssl-checker',
            '/dns-lookup',
            '/security-headers',
            '/password-generator',
            '/server-config-generator',
        ];

        foreach ($toolRoutes as $uri) {
            $this->get($uri)->assertStatus(200);
        }

        $this->get('/tools/ssl-checker')->assertRedirect('/ssl-checker');
        $this->get('/tools/dns-lookup')->assertRedirect('/dns-lookup');
        $this->get('/tools/security-headers')->assertRedirect('/security-headers');
        $this->get('/tools/password-generator')->assertRedirect('/password-generator');
        $this->get('/tools/nginx-cron-generator')->assertRedirect('/server-config-generator');
    }

    public function test_security_headers_blocks_ssrf_targets(): void
    {
        $this->postJson('/api/security-headers', ['url' => 'http://127.0.0.1'])->assertStatus(422);
        $this->postJson('/api/security-headers', ['url' => 'http://169.254.169.254/latest/meta-data/'])->assertStatus(422);
    }

    public function test_sitemap_xml_returns_all_public_routes(): void
    {
        $response = $this->get('/sitemap.xml');

        $response->assertStatus(200);
        $this->assertStringContainsString('application/xml', (string) $response->headers->get('Content-Type'));

        $expectedPaths = [
            '/ssl-checker',
            '/dns-lookup',
            '/security-headers',
            '/password-generator',
            '/server-config-generator',
            '/about',
            '/contact',
            '/privacy-policy',
            '/terms',
        ];

        foreach ($expectedPaths as $path) {
            $response->assertSee($path, false);
        }

        $response->assertSee('<priority>1.0</priority>', false)
            ->assertSee('<priority>0.9</priority>', false)
            ->assertSee('<priority>0.5</priority>', false);
    }

    public function test_ad_slots_render_nothing_when_adsense_disabled(): void
    {
        config(['monetization.adsense.enabled' => false]);

        $this->get('/')
            ->assertStatus(200)
            ->assertDontSee('Ad Space')
            ->assertDontSee('adsbygoogle');
    }

    public function test_dns_lookup_blocks_ssrf_targets(): void
    {
        $this->postJson('/api/dns-lookup', ['domain' => '127.0.0.1', 'type' => 'ALL'])->assertStatus(422);
        $this->postJson('/api/dns-lookup', ['domain' => 'http://192.168.1.1', 'type' => 'A'])->assertStatus(422);
    }

    public function test_ssl_checker_blocks_ssrf_targets(): void
    {
        $this->postJson('/api/ssl-checker', ['domain' => '127.0.0.1'])->assertStatus(422);
        $this->postJson('/api/ssl-checker', ['domain' => 'http://192.168.1.1'])->assertStatus(422);
        $this->postJson('/api/ssl-checker', ['domain' => 'http://localhost:8080'])->assertStatus(422);
    }

    public function test_server_config_generator_contains_expected_sections(): void
    {
        $this->get('/server-config-generator')
            ->assertStatus(200)
            ->assertSee('Nginx Server Block')
            ->assertSee('Cron Job Expression')
            ->assertSee('Best Practices for Production Nginx Configuration');
    }

    public function test_password_generator_contains_expected_sections(): void
    {
        $this->get('/password-generator')
            ->assertStatus(200)
            ->assertSee('Cryptographic Password Generator')
            ->assertSee('Real-Time Strength Analyzer')
            ->assertSee('How Password Entropy Works');
    }

    public function test_api_blocks_ssrf_private_targets(): void
    {
        $this->postJson('/api/tools/validate-target', ['target' => '127.0.0.1'])
            ->assertStatus(422);

        $this->postJson('/api/tools/validate-target', ['target' => 'http://192.168.1.1'])
            ->assertStatus(422);

        $this->postJson('/api/tools/validate-target', ['target' => 'http://169.254.169.254/latest/meta-data/'])
            ->assertStatus(422);
    }
}
