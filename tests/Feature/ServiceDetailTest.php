<?php

namespace Tests\Feature;

use App\Models\Service;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServiceDetailTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
    }

    public function test_every_active_service_has_a_detail_page(): void
    {
        foreach (Service::active()->get() as $service) {
            $response = $this->get(route('services.show', $service));

            $response->assertOk();
            $response->assertSee($service->name);
            $response->assertSee($service->description);
            $response->assertSee('Minta Penawaran');
            $response->assertSee('Konsultasi gratis');
        }
    }

    public function test_detail_page_has_unique_seo_and_whatsapp_link(): void
    {
        $service = Service::where('slug', 'extreme-water-adventure')->firstOrFail();

        $response = $this->get(route('services.show', $service));

        $response->assertOk();
        $response->assertSee('<title>'.e($service->name.' | EO Bogor | MR Global').'</title>', false);
        $response->assertSee('<meta name="description" content="'.e($service->description), false);
        $response->assertSee('<link rel="canonical"', false);
        $response->assertSee('https://wa.me/6285771239861', false);
    }

    public function test_detail_page_has_breadcrumb_structured_data(): void
    {
        $service = Service::where('slug', 'outbound-fun-games-team-building')->firstOrFail();

        $response = $this->get(route('services.show', $service));

        $response->assertOk();
        $response->assertSee('"@type":"BreadcrumbList"', false);
        $response->assertSee('"position":1', false);
        $response->assertSee('"position":3', false);
        $response->assertSee('"name":"Beranda"', false);
        $response->assertSee('"name":"Layanan"', false);
        $response->assertSee('"item":"'.route('services.show', $service).'"', false);
    }

    public function test_inactive_service_returns_not_found(): void
    {
        $service = Service::active()->firstOrFail();
        $service->update(['is_active' => false]);

        $this->get(route('services.show', $service))->assertNotFound();
    }

    public function test_unknown_service_slug_returns_not_found(): void
    {
        $this->get('/layanan/layanan-yang-tidak-ada')->assertNotFound();
    }

    public function test_detail_page_lists_the_program_activities_from_the_client_text(): void
    {
        $this->get(route('services.show', 'extreme-water-adventure'))
            ->assertOk()
            ->assertSee('Isi program')
            ->assertSee('Offroad 4x4')
            ->assertSee('Paintball Battle')
            ->assertSee('Rafting (arung jeram)');
    }

    public function test_duration_capacity_and_location_only_show_when_filled(): void
    {
        $service = Service::where('slug', 'capacity-building')->firstOrFail();

        $this->get(route('services.show', $service))
            ->assertOk()
            ->assertDontSee('>Durasi</dt>', false)
            ->assertDontSee('>Kapasitas</dt>', false)
            ->assertDontSee('>Lokasi</dt>', false);

        $service->update(['duration' => '2 hari 1 malam', 'capacity' => '40 sampai 100 peserta']);

        $this->get(route('services.show', $service))
            ->assertSee('>Durasi</dt>', false)
            ->assertSee('2 hari 1 malam')
            ->assertSee('>Kapasitas</dt>', false)
            ->assertSee('40 sampai 100 peserta')
            ->assertDontSee('>Lokasi</dt>', false);
    }

    public function test_service_without_details_still_explains_how_to_get_a_quote(): void
    {
        $service = Service::create([
            'name' => 'Layanan Baru',
            'slug' => 'layanan-baru',
            'excerpt' => 'Ringkasan.',
            'is_active' => true,
        ]);

        $this->get(route('services.show', $service))
            ->assertOk()
            ->assertDontSee('Isi program')
            ->assertSee('Menyusun penawaran')
            ->assertSee('Jumlah peserta')
            ->assertSee('Perkiraan anggaran')
            ->assertSee(route('supporting-services.index'), false);
    }
}
