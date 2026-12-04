<?php

namespace Tests\Feature;

use App\Models\Banner;
use App\Models\Package;
use App\Models\PortfolioItem;
use App\Models\Post;
use App\Models\Testimonial;
use App\Support\HeroImage;
use App\Support\PublicNavigation;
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

    public function test_a_post_marked_published_without_a_date_gets_one(): void
    {
        $post = Post::create([
            'title' => 'Artikel Tanpa Tanggal',
            'slug' => 'artikel-tanpa-tanggal',
            'body' => 'Isi artikel.',
            'is_published' => true,
            'published_at' => null,
        ]);

        $this->assertNotNull($post->fresh()->published_at);
        $this->assertTrue(Post::published()->whereKey($post->getKey())->exists());
    }

    public function test_audience_strip_scrolls_and_pauses_on_hover(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        $this->assertStringContainsString('class="audience-marquee min-w-0 flex-1"', $html);
        $this->assertStringContainsString('audience-track', $html);

        $css = (string) file_get_contents(resource_path('css/app.css'));

        $this->assertStringContainsString('.audience-marquee:hover .audience-track', $css);
        $this->assertStringContainsString('animation-play-state: paused', $css);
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

    public function test_blog_renders_markdown_and_strips_unsafe_html(): void
    {
        config(['site.features.blog' => true]);

        $post = Post::create([
            'title' => 'Panduan Markdown',
            'slug' => 'panduan-markdown',
            'body' => "## Subjudul Penting\n\nIsi dengan [tautan](https://contoh.test) dan **huruf tebal**.\n\n- Butir satu\n- Butir dua\n\n<script>alert('x')</script>\n\n[jahat](javascript:alert(1))",
            'published_at' => now()->subDay(),
            'is_published' => true,
        ]);

        $html = $this->get(route('posts.show', $post->slug))->assertOk()->getContent();

        $this->assertStringContainsString('<h2>Subjudul Penting</h2>', $html);
        $this->assertStringContainsString('<a href="https://contoh.test">tautan</a>', $html);
        $this->assertStringContainsString('<strong>huruf tebal</strong>', $html);
        $this->assertStringContainsString('<li>Butir satu</li>', $html);
        $this->assertStringNotContainsString("<script>alert('x')</script>", $html);
        $this->assertStringNotContainsString('href="javascript:', $html);
        $this->assertStringNotContainsString('##', $post->plainText());
        $this->assertStringContainsString('Subjudul Penting', $post->plainText());
    }

    public function test_whatsapp_links_open_in_a_new_tab(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        preg_match_all('/<a\b[^>]*href="https:\/\/wa\.me\/[^"]*"[^>]*>/', $html, $links);

        $this->assertNotEmpty($links[0]);

        foreach ($links[0] as $link) {
            $this->assertStringContainsString('target="_blank"', $link);
            $this->assertStringContainsString('rel="noopener"', $link);
        }
    }

    public function test_header_and_footer_menus_come_from_one_definition(): void
    {
        $header = array_column(PublicNavigation::header(), 'label');
        $footer = array_column(PublicNavigation::footer(), 'label');

        $this->assertSame(['Beranda', 'Tentang', 'Layanan', 'Kontak'], $header);
        $this->assertSame(['Beranda', 'Tentang', 'Layanan', 'Layanan Pendukung', 'Kontak'], $footer);

        $this->get('/tentang')->assertSee('aria-current="page"', false);
    }

    public function test_hero_image_prefers_banner_uploads_over_the_bundled_photo(): void
    {
        $bundled = HeroImage::resolve(null);

        $this->assertMatchesRegularExpression('#hero-mobile-720\.webp\?v=\d+ 720w#', $bundled['mobile_srcset']);
        $this->assertMatchesRegularExpression('#images/hero/hero-desktop\.webp\?v=\d+$#', $bundled['desktop']);

        $banner = new Banner(['image_desktop' => 'unggahan.webp', 'image_alt' => 'Alt khusus']);
        $custom = HeroImage::resolve($banner);

        $this->assertStringEndsWith('images/hero/unggahan.webp', $custom['desktop']);
        $this->assertStringEndsWith('images/hero/unggahan.webp', $custom['mobile']);
        $this->assertNull($custom['desktop_srcset']);
        $this->assertSame('Alt khusus', $custom['alt']);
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

        config(['site.features.testimonials' => false]);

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
