<?php

namespace Tests\Feature;

use App\Filament\Resources\GalleryPhotos\Pages\ListGalleryPhotos;
use App\Models\Banner;
use App\Models\GalleryPhoto;
use App\Models\Service;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class GalleryTest extends TestCase
{
    use RefreshDatabase;

    private function photo(array $attributes = []): GalleryPhoto
    {
        return GalleryPhoto::create([
            'image' => 'contoh-'.uniqid().'.jpg',
            'caption' => 'Outbound di Puncak',
            ...$attributes,
        ]);
    }

    public function test_gallery_is_hidden_while_empty(): void
    {
        $this->photo(['is_active' => false]);

        $this->get('/galeri')->assertNotFound();
        $this->get('/')->assertOk()->assertDontSee('Momen dari lapangan')->assertDontSee('href="'.url('/galeri').'"', false);
        $this->assertStringNotContainsString('/galeri', $this->get('/sitemap.xml')->getContent());
    }

    public function test_gallery_page_lists_active_photos_and_filters_by_service(): void
    {
        $service = Service::create(['name' => 'Rafting', 'slug' => 'rafting', 'excerpt' => 'x', 'is_active' => true]);
        $this->photo(['caption' => 'Arung jeram Cisadane', 'service_id' => $service->id]);
        $this->photo(['caption' => 'Trekking Sentul']);
        $this->photo(['caption' => 'Foto tersembunyi', 'is_active' => false]);

        $this->get('/galeri')
            ->assertOk()
            ->assertSee('Arung jeram Cisadane')
            ->assertSee('Trekking Sentul')
            ->assertDontSee('Foto tersembunyi');

        $this->get('/galeri?layanan=rafting')
            ->assertOk()
            ->assertSee('Arung jeram Cisadane')
            ->assertDontSee('Trekking Sentul');

        $this->assertStringContainsString('/galeri', $this->get('/sitemap.xml')->getContent());
    }

    public function test_only_featured_photos_appear_on_the_home_strip(): void
    {
        $this->photo(['caption' => 'Unggulan beranda', 'is_featured' => true]);
        $this->photo(['caption' => 'Hanya di galeri']);

        $this->get('/')
            ->assertOk()
            ->assertSee('Momen dari lapangan')
            ->assertSee('Unggulan beranda')
            ->assertDontSee('Hanya di galeri');
    }

    public function test_service_page_shows_its_own_photos(): void
    {
        $service = Service::create(['name' => 'Rafting', 'slug' => 'rafting', 'excerpt' => 'x', 'is_active' => true]);
        $this->photo(['caption' => 'Foto rafting', 'service_id' => $service->id]);
        $this->photo(['caption' => 'Foto lain']);

        $this->get('/layanan/rafting')
            ->assertOk()
            ->assertSee('Foto kegiatan')
            ->assertSee('Foto rafting')
            ->assertDontSee('Foto lain');
    }

    public function test_hero_rotates_between_active_banners_with_photos(): void
    {
        Banner::create(['image_desktop' => 'a.jpg', 'image_alt' => 'Foto A', 'sort_order' => 1, 'is_active' => true]);
        Banner::create(['image_desktop' => 'b.jpg', 'image_alt' => 'Foto B', 'sort_order' => 2, 'is_active' => true]);

        $this->get('/')
            ->assertOk()
            ->assertSee('data-hero-slider', false)
            ->assertSee('images/hero/a.jpg', false)
            ->assertSee('images/hero/b.jpg', false);
    }

    public function test_hero_without_custom_photos_stays_a_single_image(): void
    {
        $this->get('/')->assertOk()->assertDontSee('data-hero-slider', false);
    }

    public function test_admin_form_creates_one_row_per_uploaded_photo(): void
    {
        Storage::fake('media');
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        Livewire::test(ListGalleryPhotos::class)
            ->callAction('create', [
                'images' => [
                    UploadedFile::fake()->image('a.jpg', 900, 700),
                    UploadedFile::fake()->image('b.jpg', 900, 700),
                ],
                'caption' => 'Gathering',
                'is_active' => true,
            ])
            ->assertHasNoActionErrors();

        $this->assertDatabaseCount('gallery_photos', 2);
        $this->assertDatabaseHas('gallery_photos', ['caption' => 'Gathering', 'is_active' => true]);

        // Unggahan dikompres: tersimpan sebagai WebP, bukan berkas asli.
        GalleryPhoto::all()->each(function (GalleryPhoto $photo): void {
            $this->assertStringEndsWith('.webp', $photo->image);
            Storage::disk('media')->assertExists($photo->image);
        });
    }

    public function test_admin_form_rejects_a_photo_that_is_too_small(): void
    {
        Storage::fake('media');
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        Livewire::test(ListGalleryPhotos::class)
            ->callAction('create', ['images' => [UploadedFile::fake()->image('kecil.jpg', 300, 200)]])
            ->assertHasActionErrors();

        $this->assertDatabaseCount('gallery_photos', 0);
    }

    public function test_admin_can_upload_several_photos_at_once(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        $data = ListGalleryPhotos::createPhotos([
            'images' => ['satu.jpg', 'dua.jpg', 'tiga.jpg'],
            'caption' => 'Gathering Bogor',
            'is_active' => true,
            'is_featured' => false,
            'sort_order' => 0,
        ]);

        $this->assertInstanceOf(GalleryPhoto::class, $data);
        $this->assertDatabaseCount('gallery_photos', 3);
        $this->assertDatabaseHas('gallery_photos', ['image' => 'dua.jpg', 'caption' => 'Gathering Bogor', 'sort_order' => 1]);

        Livewire::test(ListGalleryPhotos::class)->assertSuccessful();
        $this->get('/admin/gallery-photos')->assertOk()->assertSee('Galeri foto');
    }
}
