<?php

namespace Tests\Feature;

use App\Models\Banner;
use App\Models\Package;
use App\Models\PortfolioItem;
use App\Models\Post;
use App\Models\SeasonalSegment;
use App\Models\Service;
use App\Models\SupportingServiceCategory;
use App\Models\SupportingServiceItem;
use App\Models\Testimonial;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\LaunchContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContentSeedersTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeders_fill_the_site_content_from_content_md(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(7, Service::count());
        $this->assertSame('Outbound Fun Games & Team Building', Service::active()->first()->name);
        $this->assertSame(
            'amazing-race-treasure-hunt',
            Service::where('name', 'Amazing Race / Treasure Hunt')->value('slug'),
        );

        $this->assertSame(5, SupportingServiceCategory::count());
        $this->assertSame(8, SupportingServiceItem::count());

        $this->assertSame(3, SeasonalSegment::count());
        $this->assertNull(SeasonalSegment::active()->first());
        $this->assertSame(1, SeasonalSegment::where('name', 'like', 'Contoh:%')->count());

        $banner = Banner::active()->first();
        $this->assertNotNull($banner);
        $this->assertNull($banner->seasonal_label);
        $this->assertNull($banner->image_desktop, 'Foto hero belum ada dari klien.');
    }

    public function test_seeders_can_be_run_twice_without_duplicates(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(7, Service::count());
        $this->assertSame(5, SupportingServiceCategory::count());
        $this->assertSame(8, SupportingServiceItem::count());
        $this->assertSame(3, PortfolioItem::count());
        $this->assertSame(2, Testimonial::count());
        $this->assertSame(2, Package::count());
        $this->assertSame(2, Post::count());
        $this->assertSame(1, Banner::count());
    }

    public function test_rerunning_seeders_keeps_edits_made_in_admin(): void
    {
        $this->seed(DatabaseSeeder::class);

        $banner = Banner::first();
        $banner->update(['image_desktop' => 'klien-desktop.webp', 'subheadline' => 'Teks klien']);

        $service = Service::where('slug', 'capacity-building')->first();
        $service->update(['name' => 'Nama Baru', 'is_active' => false, 'sort_order' => 99]);

        $ramadan = SeasonalSegment::where('name', 'Ramadan')->first();
        $ramadan->update(['is_active' => true]);

        $testimonial = Testimonial::first();
        $testimonial->update(['quote' => 'Kutipan klien', 'is_active' => true]);

        $this->seed(DatabaseSeeder::class);

        $this->assertSame('klien-desktop.webp', $banner->fresh()->image_desktop);
        $this->assertSame('Teks klien', $banner->fresh()->subheadline);
        $this->assertSame('Nama Baru', $service->fresh()->name);
        $this->assertFalse($service->fresh()->is_active);
        $this->assertSame(99, $service->fresh()->sort_order);
        $this->assertTrue($ramadan->fresh()->is_active);
        $this->assertSame('Kutipan klien', $testimonial->fresh()->quote);
        $this->assertTrue($testimonial->fresh()->is_active);
    }

    public function test_launch_content_seeder_fills_real_content_without_sample_data(): void
    {
        $this->seed(LaunchContentSeeder::class);

        $this->assertSame(7, Service::count());
        $this->assertSame(5, SupportingServiceCategory::count());
        $this->assertSame(8, SupportingServiceItem::count());
        $this->assertSame(1, Banner::count());

        $this->assertSame(0, SeasonalSegment::count());
        $this->assertSame(0, Testimonial::count());
        $this->assertSame(0, Package::count());
        $this->assertSame(0, PortfolioItem::count());
        $this->assertSame(0, Post::count());
    }

    public function test_database_seeder_adds_no_sample_data_in_production(): void
    {
        $this->app['env'] = 'production';

        // db:seed menolak jalan di produksi tanpa --force, jadi seeder dipanggil langsung.
        $this->app->make(DatabaseSeeder::class)->setContainer($this->app)->run();

        $this->assertSame(7, Service::count());
        $this->assertSame(0, SeasonalSegment::count());
        $this->assertSame(0, Testimonial::count());
        $this->assertSame(0, Package::count());
        $this->assertSame(0, PortfolioItem::count());
        $this->assertSame(0, Post::count());
    }

    public function test_site_copy_matches_the_official_text_in_content_md(): void
    {
        $path = base_path('docs/CONTENT.md');

        // Folder docs tidak dilacak git, jadi di clone bersih (atau CI) tesnya dilewati.
        if (! is_file($path)) {
            $this->markTestSkipped('docs/CONTENT.md tidak ada di checkout ini.');
        }

        $content = (string) file_get_contents($path);
        $site = config('site');

        $official = [
            ...$site['about']['intro'],
            $site['vision'],
            ...array_column($site['mission'], 'text'),
            ...array_column($site['pillars'], 'text'),
        ];

        foreach ($official as $text) {
            $this->assertStringContainsString($text, $content, 'Teks tidak sama dengan docs/CONTENT.md: '.$text);
        }
    }

    public function test_site_copy_contains_no_unconfirmed_claims(): void
    {
        $site = config('site');

        $copy = implode(' ', [
            ...$site['about']['intro'],
            $site['vision'],
            ...array_column($site['mission'], 'text'),
            ...array_column($site['pillars'], 'text'),
        ]);

        $this->assertStringNotContainsString('PT Mitra Raya Global', $copy);
        $this->assertStringNotContainsString('bersertifikat', $copy);
        $this->assertStringNotContainsString('masyarakat lokal', $copy);
    }
}
