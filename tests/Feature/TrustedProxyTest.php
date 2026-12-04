<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TrustedProxyTest extends TestCase
{
    use RefreshDatabase;

    public function test_asset_urls_follow_the_proxy_scheme_when_the_proxy_is_trusted(): void
    {
        config(['app.trusted_proxies' => '*']);

        $this->withHeaders(['X-Forwarded-Proto' => 'https', 'X-Forwarded-Host' => 'situs.example'])
            ->get('/')
            ->assertOk()
            ->assertSee('https://situs.example/images/hero/hero-desktop-720.webp?v=', false)
            ->assertDontSee('http://situs.example/', false);
    }

    public function test_forwarded_headers_are_ignored_when_no_proxy_is_trusted(): void
    {
        config(['app.trusted_proxies' => '']);

        $this->withHeaders(['X-Forwarded-Proto' => 'https', 'X-Forwarded-Host' => 'situs.example'])
            ->get('/')
            ->assertOk()
            ->assertDontSee('situs.example', false);
    }
}
