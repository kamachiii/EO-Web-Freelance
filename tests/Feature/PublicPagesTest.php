<?php

namespace Tests\Feature;

use App\Models\Package;
use App\Models\PortfolioItem;
use App\Models\Post;
use App\Models\Testimonial;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
    }

    public function test_mobile_menu_close_icon_is_not_permanently_hidden(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        preg_match('/<svg[^>]*data-menu-icon-close[^>]*>/', $html, $icon);

        $this->assertNotEmpty($icon, 'Ikon tutup menu mobile harus ada.');
        $this->assertDoesNotMatchRegularExpression(
            '/class="[^"]*\bhidden\b[^"]*"/',
            $icon[0],
            'Kelas hidden permanen membuat tombol menu kosong saat menu terbuka.',
        );
    }

    public function test_audience_strip_is_focusable_so_keyboard_users_can_stop_it(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('class="audience-marquee min-w-0 flex-1" tabindex="0" role="region"', false);
    }

    public function test_catalog_pages_are_hidden_while_features_are_off(): void
    {
        $this->get('/portofolio')->assertNotFound();
        $this->get('/artikel')->assertNotFound();
        $this->get('/paket')->assertNotFound();
    }

    public function test_portfolio_page_lists_only_active_items(): void
    {
        config(['site.features.portfolio' => true]);

        $visible = $this->portfolio(['title' => 'Event Tampil', 'slug' => 'event-tampil', 'is_active' => true]);
        $this->portfolio(['title' => 'Event Sembunyi', 'slug' => 'event-sembunyi', 'is_active' => false]);

        $this->get('/portofolio')
            ->assertOk()
            ->assertSee('Event Tampil')
            ->assertDontSee('Event Sembunyi');

        $this->get(route('portfolio.show', $visible->slug))
            ->assertOk()
            ->assertSee('Event Tampil')
            ->assertSee('"@type":"BreadcrumbList"', false);

        $this->get('/portofolio/event-sembunyi')->assertNotFound();
    }

    public function test_blog_lists_only_published_posts_and_renders_article(): void
    {
        config(['site.features.blog' => true]);

        $post = Post::create([
            'title' => 'Panduan Outbound',
            'slug' => 'panduan-outbound',
            'excerpt' => 'Ringkasan panduan.',
            'body' => "Paragraf pertama.\n\nParagraf kedua.",
            'published_at' => now()->subDay(),
            'is_published' => true,
        ]);

        Post::create([
            'title' => 'Draf Tersembunyi',
            'slug' => 'draf-tersembunyi',
            'body' => 'Belum terbit.',
            'published_at' => now()->subDay(),
            'is_published' => false,
        ]);

        $this->get('/artikel')
            ->assertOk()
            ->assertSee('Panduan Outbound')
            ->assertDontSee('Draf Tersembunyi');

        $this->get(route('posts.show', $post->slug))
            ->assertOk()
            ->assertSee('Panduan Outbound')
            ->assertSee('Paragraf pertama.')
            ->assertSee('Paragraf kedua.')
            ->assertSee('"@type":"Article"', false)
            ->assertSee('"@type":"BreadcrumbList"', false);

        $this->get('/artikel/draf-tersembunyi')->assertNotFound();
    }

    public function test_packages_page_lists_active_packages_without_inventing_prices(): void
    {
        config(['site.features.packages' => true]);

        Package::create([
            'name' => 'Paket Tampil',
            'slug' => 'paket-tampil',
            'description' => 'Deskripsi paket.',
            'price_label' => 'Hubungi kami',
            'features' => ['Poin satu', 'Poin dua'],
            'is_active' => true,
            'sort_order' => 0,
        ]);

        Package::create([
            'name' => 'Paket Sembunyi',
            'slug' => 'paket-sembunyi',
            'is_active' => false,
        ]);

        $this->get('/paket')
            ->assertOk()
            ->assertSee('Paket Tampil')
            ->assertSee('Hubungi kami')
            ->assertSee('Poin satu')
            ->assertDontSee('Paket Sembunyi');
    }

    public function test_testimonials_only_render_when_enabled_and_active(): void
    {
        Testimonial::create([
            'name' => 'Klien Uji',
            'role' => 'Panitia',
            'quote' => 'Kutipan asli klien.',
            'is_active' => true,
            'sort_order' => 0,
        ]);

        $this->get('/')->assertDontSee('Kutipan asli klien.');

        config(['site.features.testimonials' => true]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Kutipan asli klien.')
            ->assertSee('Klien Uji');
    }

    public function test_enabled_surfaces_are_added_to_sitemap(): void
    {
        config([
            'site.features.portfolio' => true,
            'site.features.blog' => true,
            'site.features.packages' => true,
        ]);

        $portfolio = $this->portfolio(['title' => 'Event Sitemap', 'slug' => 'event-sitemap', 'is_active' => true]);

        $post = Post::create([
            'title' => 'Artikel Sitemap',
            'slug' => 'artikel-sitemap',
            'body' => 'Isi artikel.',
            'published_at' => now()->subDay(),
            'is_published' => true,
        ]);

        Package::create([
            'name' => 'Paket Sitemap',
            'slug' => 'paket-sitemap',
            'is_active' => true,
        ]);

        $content = $this->get('/sitemap.xml')->getContent();

        $this->assertStringContainsString('<loc>'.route('portfolio.index').'</loc>', $content);
        $this->assertStringContainsString('<loc>'.route('portfolio.show', $portfolio->slug).'</loc>', $content);
        $this->assertStringContainsString('<loc>'.route('posts.index').'</loc>', $content);
        $this->assertStringContainsString('<loc>'.route('posts.show', $post->slug).'</loc>', $content);
        $this->assertStringContainsString('<loc>'.route('packages.index').'</loc>', $content);
    }

    public function test_navigation_links_require_an_enabled_feature_and_real_content(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertDontSee('href="'.route('portfolio.index').'"', false)
            ->assertDontSee('href="'.route('posts.index').'"', false)
            ->assertDontSee('href="'.route('packages.index').'"', false);

        config([
            'site.features.portfolio' => true,
            'site.features.blog' => true,
            'site.features.packages' => true,
        ]);

        // Seeder menyimpan contoh nonaktif; tautan tetap tidak boleh muncul.
        $this->get('/')
            ->assertOk()
            ->assertDontSee('href="'.route('portfolio.index').'"', false)
            ->assertDontSee('href="'.route('posts.index').'"', false)
            ->assertDontSee('href="'.route('packages.index').'"', false);

        $this->portfolio(['title' => 'Event Navigasi', 'slug' => 'event-navigasi', 'is_active' => true]);

        Post::create([
            'title' => 'Artikel Navigasi',
            'slug' => 'artikel-navigasi',
            'body' => 'Isi artikel navigasi.',
            'published_at' => now()->subMinute(),
            'is_published' => true,
        ]);

        Package::create([
            'name' => 'Paket Navigasi',
            'slug' => 'paket-navigasi',
            'is_active' => true,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('href="'.route('portfolio.index').'"', false)
            ->assertSee('href="'.route('posts.index').'"', false)
            ->assertSee('href="'.route('packages.index').'"', false);
    }

    public function test_enabled_surface_without_real_content_returns_not_found(): void
    {
        config([
            'site.features.portfolio' => true,
            'site.features.blog' => true,
            'site.features.packages' => true,
        ]);

        $this->get('/portofolio')->assertNotFound();
        $this->get('/artikel')->assertNotFound();
        $this->get('/paket')->assertNotFound();
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function portfolio(array $overrides = []): PortfolioItem
    {
        return PortfolioItem::create([
            'title' => 'Event Uji',
            'slug' => 'event-uji',
            'description' => 'Cerita event uji.',
            'event_date' => now()->subWeek()->toDateString(),
            'is_active' => true,
            'sort_order' => 0,
            ...$overrides,
        ]);
    }
}
