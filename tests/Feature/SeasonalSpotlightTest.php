<?php

namespace Tests\Feature;

use App\Models\SeasonalSegment;
use App\Models\Service;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeasonalSpotlightTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_does_not_show_a_spotlight_without_an_active_campaign(): void
    {
        $this->campaign([
            'is_active' => false,
        ]);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertDontSee('id="sorotan-musim"', false);
        $response->assertSee('Konsultasi Gratis Sekarang');
    }

    public function test_home_shows_the_active_campaign_and_featured_services_in_order(): void
    {
        $first = $this->service('Outbound Uji', 'outbound-uji', 1);
        $second = $this->service('Amazing Race Uji', 'amazing-race-uji', 2);
        $third = $this->service('MICE Uji', 'mice-uji', 3);

        $this->campaign([
            'is_active' => true,
            'label' => 'Musim Uji',
            'hero_subheadline' => 'Sub-headline musim uji.',
            'spotlight_title' => 'Sorotan Musim Uji',
            'spotlight_description' => 'Deskripsi sorotan uji.',
            'cta_label' => 'Minta Proposal Uji',
            'whatsapp_message' => 'Halo musim uji',
            'audiences' => ['Kantor', 'Guru', 'Jamaah masjid'],
            'featured_service_ids' => [$third->id, $first->id],
        ]);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('id="sorotan-musim"', false);
        $response->assertSee('Musim Uji');
        $response->assertSee('Sub-headline musim uji.');
        $response->assertSee('Sorotan Musim Uji');
        $response->assertSee('Deskripsi sorotan uji.');
        // assertDontSee tidak punya argumen pesan; argumen kedua adalah flag escape.
        $this->assertStringNotContainsString('Deskripsi internal uji.', $response->getContent(), 'Catatan internal tidak boleh bocor ke halaman publik.');
        $response->assertSee('Minta Proposal Uji');
        $response->assertSee('/kontak?musim=', false);
        $response->assertSee('Sedang dicari saat ini');
        $response->assertSee('Cocok untuk');
        $response->assertSee('Jamaah masjid');

        $band = $this->spotlightHtml($response->getContent());

        $this->assertStringContainsString($third->name, $band);
        $this->assertStringContainsString($first->name, $band);
        $this->assertStringNotContainsString($second->name, $band);
        $this->assertLessThan(
            strpos($band, $first->name),
            strpos($band, $third->name),
        );
    }

    public function test_home_uses_the_highest_priority_campaign_when_dates_overlap(): void
    {
        $this->campaign([
            'name' => 'Musim Prioritas Rendah',
            'label' => 'Musim Prioritas Rendah',
            'priority' => 1,
        ]);

        $this->campaign([
            'name' => 'Musim Prioritas Tinggi',
            'label' => 'Musim Prioritas Tinggi',
            'priority' => 10,
        ]);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Musim Prioritas Tinggi');
        $response->assertDontSee('Musim Prioritas Rendah');
    }

    public function test_expired_campaign_is_not_shown(): void
    {
        $this->campaign([
            'starts_at' => now()->subMonth()->toDateString(),
            'ends_at' => now()->subDay()->toDateString(),
        ]);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertDontSee('id="sorotan-musim"', false);
    }

    public function test_preview_is_only_available_to_an_admin(): void
    {
        $campaign = $this->campaign([
            'is_active' => false,
        ]);

        $guest = $this->get('/?preview='.$campaign->id);
        $guest->assertOk();
        $guest->assertDontSee('id="sorotan-musim"', false);

        $this->actingAs(User::factory()->create(['is_admin' => true]));

        $admin = $this->get('/?preview='.$campaign->id);
        $admin->assertOk();
        $admin->assertSee('id="sorotan-musim"', false);
        $admin->assertSee('<meta name="robots" content="noindex, nofollow">', false);
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    public function test_the_season_button_opens_the_form_with_the_need_prefilled(): void
    {
        $season = $this->campaign([
            'label' => 'Bukber Kantor',
            'whatsapp_message' => 'Kami ingin bukber kantor untuk sekitar 50 orang.',
        ]);

        $this->get('/kontak?musim='.$season->id)
            ->assertOk()
            ->assertSee('Momen: Bukber Kantor')
            ->assertSee('name="season" value="'.$season->id.'"', false)
            ->assertSee('Kami ingin bukber kantor untuk sekitar 50 orang.');
    }

    public function test_an_inactive_or_unknown_season_is_ignored_by_the_form(): void
    {
        $inactive = $this->campaign(['is_active' => false, 'whatsapp_message' => 'Teks nonaktif uji.']);

        foreach ([$inactive->id, 999999] as $id) {
            $this->get('/kontak?musim='.$id)
                ->assertOk()
                ->assertDontSee('Momen:')
                ->assertDontSee('Teks nonaktif uji.');
        }
    }

    public function test_the_whatsapp_message_names_the_occasion(): void
    {
        $this->seed(DatabaseSeeder::class);
        $season = $this->campaign(['label' => 'Bukber Kantor']);

        $response = $this->post('/kontak', [
            'name' => 'Rina',
            'season' => $season->id,
            'message' => 'Kami ingin bukber kantor untuk 50 orang.',
        ]);

        parse_str((string) parse_url((string) $response->getSession()->get('whatsapp_url'), PHP_URL_QUERY), $query);

        $this->assertStringContainsString('Momen: Bukber Kantor', $query['text']);
    }

    private function campaign(array $overrides = []): SeasonalSegment
    {
        return SeasonalSegment::create([
            'name' => 'Musim Uji',
            'label' => 'Musim Uji',
            'period' => 'Periode Uji',
            'starts_at' => now()->subDay()->toDateString(),
            'ends_at' => now()->addDay()->toDateString(),
            'internal_notes' => 'Deskripsi internal uji.',
            'spotlight_title' => 'Sorotan Uji',
            'spotlight_description' => 'Deskripsi sorotan uji.',
            'cta_label' => 'Minta Proposal',
            'whatsapp_message' => 'Halo musim uji',
            'priority' => 0,
            'sort_order' => 0,
            'is_active' => true,
            ...$overrides,
        ]);
    }

    private function service(string $name, string $slug, int $sortOrder): Service
    {
        return Service::create([
            'name' => $name,
            'slug' => $slug,
            'excerpt' => 'Ringkasan '.$name,
            'description' => 'Deskripsi '.$name,
            'sort_order' => $sortOrder,
            'is_active' => true,
        ]);
    }

    private function spotlightHtml(string $html): string
    {
        $start = strpos($html, 'id="sorotan-musim"');

        $this->assertNotFalse($start);

        return substr($html, $start, 8000);
    }
}
