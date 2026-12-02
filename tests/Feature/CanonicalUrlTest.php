<?php

namespace Tests\Feature;

use App\Providers\AppServiceProvider;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class CanonicalUrlTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        URL::forceRootUrl(null);
        URL::forceScheme(null);

        parent::tearDown();
    }

    private function lockToProduction(): void
    {
        $this->seed(DatabaseSeeder::class);

        config(['app.url' => 'https://mrglobal.example']);
        $this->app['env'] = 'production';
        $this->app->getProvider(AppServiceProvider::class)->boot();
    }

    public function test_production_ignores_a_spoofed_host_header(): void
    {
        $this->lockToProduction();

        $html = $this->get('http://evil.example/tentang')->assertOk()->getContent();

        $this->assertStringContainsString('<link rel="canonical" href="https://mrglobal.example/tentang">', $html);
        $this->assertStringNotContainsString('evil.example', $html);
    }

    public function test_production_sitemap_and_robots_use_app_url(): void
    {
        $this->lockToProduction();

        $sitemap = $this->get('http://evil.example/sitemap.xml')->assertOk()->getContent();
        $robots = $this->get('http://evil.example/robots.txt')->assertOk()->getContent();

        $this->assertStringContainsString('<loc>https://mrglobal.example</loc>', $sitemap);
        $this->assertStringNotContainsString('evil.example', $sitemap);
        $this->assertStringContainsString('Sitemap: https://mrglobal.example/sitemap.xml', $robots);
    }

    public function test_outside_production_urls_follow_the_request_host(): void
    {
        $this->seed(DatabaseSeeder::class);
        config(['app.url' => 'https://mrglobal.example']);
        $this->app->getProvider(AppServiceProvider::class)->boot();

        $this->get('http://preview.test/tentang')
            ->assertSee('<link rel="canonical" href="http://preview.test/tentang">', false);
    }
}
