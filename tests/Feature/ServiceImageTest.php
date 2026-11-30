<?php

namespace Tests\Feature;

use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ServiceImageTest extends TestCase
{
    use RefreshDatabase;

    public function test_uploaded_image_and_alt_text_take_precedence(): void
    {
        $service = Service::create([
            'name' => 'Layanan Foto',
            'slug' => 'layanan-foto',
            'excerpt' => 'Ringkasan.',
            'image_path' => 'services/foto.webp',
            'image_alt' => 'Peserta mengikuti permainan tim di lapangan.',
            'is_active' => true,
        ]);

        $this->assertSame(Storage::disk('media')->url('services/foto.webp'), $service->imageUrl());
        $this->assertSame('Peserta mengikuti permainan tim di lapangan.', $service->imageAlt());
    }

    public function test_fallback_image_uses_the_service_slug(): void
    {
        $service = Service::create([
            'name' => 'Outbound Uji',
            'slug' => 'outbound-fun-games-team-building',
            'excerpt' => 'Ringkasan.',
            'is_active' => true,
        ]);

        $this->assertSame(
            asset('images/services/outbound-fun-games-team-building.webp'),
            $service->imageUrl(),
        );
        $this->assertSame(
            config('site.service_images.outbound-fun-games-team-building.alt'),
            $service->imageAlt(),
        );
    }

    public function test_alt_text_falls_back_to_the_service_name(): void
    {
        $service = Service::create([
            'name' => 'Layanan Tanpa Foto',
            'slug' => 'layanan-tanpa-foto',
            'excerpt' => 'Ringkasan.',
            'is_active' => true,
        ]);

        $this->assertNull($service->imageUrl());
        $this->assertNull($service->imageSrcset());
        $this->assertSame('Layanan Tanpa Foto', $service->imageAlt());
    }

    public function test_fallback_image_exposes_a_480px_srcset_candidate(): void
    {
        $service = Service::create([
            'name' => 'Outbound Uji',
            'slug' => 'outbound-fun-games-team-building',
            'excerpt' => 'Ringkasan.',
            'is_active' => true,
        ]);

        $this->assertSame(
            asset('images/services/outbound-fun-games-team-building-480.webp').' 480w, '
                .asset('images/services/outbound-fun-games-team-building-720.webp').' 720w, '
                .asset('images/services/outbound-fun-games-team-building.webp').' 800w',
            $service->imageSrcset(),
        );
    }

    public function test_uploaded_image_has_no_srcset(): void
    {
        $service = Service::create([
            'name' => 'Layanan Foto',
            'slug' => 'layanan-foto',
            'excerpt' => 'Ringkasan.',
            'image_path' => 'services/foto.webp',
            'is_active' => true,
        ]);

        $this->assertNull($service->imageSrcset());
    }
}
