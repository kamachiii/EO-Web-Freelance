<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityHeadersTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
    }

    public function test_public_pages_send_security_headers(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $this->assertStringContainsString("default-src 'self'", $response->headers->get('Content-Security-Policy'));
        $this->assertStringContainsString("object-src 'none'", $response->headers->get('Content-Security-Policy'));
        $this->assertStringContainsString("frame-ancestors 'self'", $response->headers->get('Content-Security-Policy'));
        $this->assertStringContainsString("script-src 'self' 'nonce-", $response->headers->get('Content-Security-Policy'));
        $this->assertStringContainsString('camera=()', $response->headers->get('Permissions-Policy'));
        $response->assertHeaderMissing('X-Powered-By');
    }

    public function test_inline_scripts_use_the_same_nonce_as_the_header(): void
    {
        $response = $this->get('/');

        preg_match("/'nonce-([^']+)'/", $response->headers->get('Content-Security-Policy'), $matches);

        $this->assertNotEmpty($matches[1] ?? null, 'CSP harus memuat nonce.');
        $this->assertStringContainsString('<script nonce="'.$matches[1].'">', $response->getContent());
    }

    public function test_admin_panel_uses_frame_only_csp_and_is_not_indexed(): void
    {
        $response = $this->get('/admin/login');

        $response->assertOk();
        $response->assertHeader('Content-Security-Policy', "frame-ancestors 'self'");
        $response->assertHeader('X-Robots-Tag', 'noindex, nofollow');
    }

    public function test_https_requests_send_hsts(): void
    {
        $response = $this->get('https://localhost/');

        $response->assertOk();
        $response->assertHeader('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
    }
}
