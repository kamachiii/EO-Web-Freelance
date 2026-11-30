<?php

namespace Tests\Feature;

use App\Models\PortfolioItem;
use App\Models\Post;
use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ImageCleanupTest extends TestCase
{
    use RefreshDatabase;

    public function test_replacing_or_deleting_a_post_removes_its_cover(): void
    {
        Storage::fake('media');
        Storage::disk('media')->put('posts/old.webp', 'x');
        Storage::disk('media')->put('posts/new.webp', 'x');

        $post = Post::create([
            'title' => 'Artikel Uji',
            'slug' => 'artikel-uji',
            'body' => 'Isi.',
            'cover_image' => 'posts/old.webp',
            'published_at' => now(),
            'is_published' => true,
        ]);

        $post->update(['cover_image' => 'posts/new.webp']);

        Storage::disk('media')->assertMissing('posts/old.webp');
        Storage::disk('media')->assertExists('posts/new.webp');

        $post->delete();

        Storage::disk('media')->assertMissing('posts/new.webp');
    }

    public function test_replacing_or_deleting_a_portfolio_item_removes_its_photo(): void
    {
        Storage::fake('media');
        Storage::disk('media')->put('portfolio/old.webp', 'x');
        Storage::disk('media')->put('portfolio/new.webp', 'x');

        $item = PortfolioItem::create([
            'title' => 'Event Uji',
            'slug' => 'event-uji',
            'image' => 'portfolio/old.webp',
            'is_active' => true,
        ]);

        $item->update(['image' => 'portfolio/new.webp']);

        Storage::disk('media')->assertMissing('portfolio/old.webp');
        Storage::disk('media')->assertExists('portfolio/new.webp');

        $item->delete();

        Storage::disk('media')->assertMissing('portfolio/new.webp');
    }

    public function test_replacing_or_deleting_a_service_removes_its_photo(): void
    {
        Storage::fake('media');
        Storage::disk('media')->put('services/old.webp', 'x');
        Storage::disk('media')->put('services/new.webp', 'x');

        $service = Service::create([
            'name' => 'Layanan Uji',
            'slug' => 'layanan-uji',
            'excerpt' => 'Ringkasan.',
            'image_path' => 'services/old.webp',
            'is_active' => true,
        ]);

        $service->update(['image_path' => 'services/new.webp']);

        Storage::disk('media')->assertMissing('services/old.webp');
        Storage::disk('media')->assertExists('services/new.webp');

        $service->delete();

        Storage::disk('media')->assertMissing('services/new.webp');
    }
}
