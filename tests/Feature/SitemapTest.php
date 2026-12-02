<?php

namespace Tests\Feature;

use App\Models\Service;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SitemapTest extends TestCase
{
    use RefreshDatabase;

    public function test_sitemap_lists_visitor_pages(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->get('/sitemap.xml');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/xml; charset=UTF-8');

        $content = $response->getContent();

        $this->assertStringContainsString('http://www.sitemaps.org/schemas/sitemap/0.9', $content);

        $services = Service::active()->get();
        $this->assertSame(5 + $services->count(), substr_count($content, '<loc>'));
        $this->assertStringContainsString('<loc>'.route('home').'</loc>', $content);
        $this->assertStringContainsString('<loc>'.route('about').'</loc>', $content);
        $this->assertStringContainsString('<loc>'.route('services.index').'</loc>', $content);
        $this->assertStringContainsString('<loc>'.route('supporting-services.index').'</loc>', $content);
        $this->assertStringContainsString('<loc>'.route('contact').'</loc>', $content);
        $this->assertStringNotContainsString('<loc>'.route('privacy').'</loc>', $content, 'Halaman noindex tidak boleh masuk sitemap.');
        $this->assertStringContainsString('<lastmod>', $content);

        // Google hanya menerima W3C Datetime, bukan "Y-m-d H:i:s".
        preg_match_all('/<lastmod>([^<]+)<\/lastmod>/', $content, $lastmods);
        $this->assertNotEmpty($lastmods[1]);

        foreach ($lastmods[1] as $lastmod) {
            $this->assertMatchesRegularExpression(
                '/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}[+-]\d{2}:\d{2}$/',
                $lastmod,
                'Format lastmod harus ISO 8601.',
            );
        }

        foreach ($services as $service) {
            $this->assertStringContainsString('<loc>'.route('services.show', $service).'</loc>', $content);
        }
    }

    public function test_sitemap_skips_inactive_services(): void
    {
        $this->seed(DatabaseSeeder::class);

        $service = Service::active()->firstOrFail();
        $service->update(['is_active' => false]);

        $content = $this->get('/sitemap.xml')->getContent();

        $this->assertStringNotContainsString('<loc>'.route('services.show', $service).'</loc>', $content);
    }

    public function test_robots_txt_allows_crawlers_and_references_sitemap(): void
    {
        $response = $this->get('/robots.txt');

        $response->assertOk();

        $content = $response->getContent();

        $this->assertStringContainsString('User-agent: *', $content);
        $this->assertStringContainsString('Disallow: /admin', $content);
        $this->assertStringContainsString('Sitemap: '.route('sitemap'), $content);
    }

    public function test_crawler_routes_do_not_start_a_session_or_set_cookies(): void
    {
        foreach (['/sitemap.xml', '/robots.txt'] as $path) {
            $response = $this->get($path)->assertOk();

            $this->assertSame([], $response->headers->getCookies(), "{$path} tidak boleh menyetel cookie.");
            $this->assertStringContainsString('public', $response->headers->get('Cache-Control'));
        }
    }
}
