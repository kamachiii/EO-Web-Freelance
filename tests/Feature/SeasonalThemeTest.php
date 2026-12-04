<?php

namespace Tests\Feature;

use App\Models\SeasonalSegment;
use App\Models\Service;
use App\Support\SeasonTheme;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeasonalThemeTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_season_without_a_theme_shows_no_bar_or_ornament(): void
    {
        $this->season(['theme' => null]);

        $this->get('/')
            ->assertOk()
            ->assertDontSee('data-season-bar', false)
            ->assertDontSee('data-season-theme', false)
            ->assertDontSee('season-ornament', false);
    }

    public function test_a_themed_season_marks_the_page_and_shows_the_bar_on_every_page(): void
    {
        $this->season(['theme' => 'natal', 'label' => 'Gathering Natal Uji', 'cta_label' => 'Rencanakan Natal']);

        foreach (['/', '/layanan', '/tentang'] as $path) {
            $this->get($path)
                ->assertOk()
                ->assertSee('data-season-theme="natal"', false)
                ->assertSee('data-season-intensity="halus"', false)
                ->assertSee('data-season-bar', false)
                ->assertSee('Gathering Natal Uji')
                ->assertSee('Rencanakan Natal');
        }
    }

    public function test_subtle_intensity_has_a_hero_ornament_but_no_strip(): void
    {
        $this->season(['theme' => 'imlek', 'theme_intensity' => 'halus']);

        $this->get('/')
            ->assertSee('season-ornament', false)
            ->assertDontSee('season-strip', false)
            ->assertDontSee('is-animated', false);
    }

    public function test_full_intensity_adds_the_strip_and_gentle_motion(): void
    {
        $this->season(['theme' => 'ramadan', 'theme_intensity' => 'penuh']);

        $this->get('/')
            ->assertSee('season-strip', false)
            ->assertSee('is-animated', false);
    }

    public function test_off_intensity_shows_no_decoration_but_keeps_the_spotlight_text(): void
    {
        $this->season(['theme' => 'agustus', 'theme_intensity' => 'mati', 'spotlight_title' => 'Sorotan Tanpa Hias']);

        $this->get('/')
            ->assertOk()
            ->assertSee('Sorotan Tanpa Hias')
            ->assertDontSee('data-season-bar', false)
            ->assertDontSee('data-season-theme', false)
            ->assertDontSee('season-ornament', false);
    }

    public function test_an_unknown_theme_or_intensity_is_handled_safely(): void
    {
        $season = $this->season(['theme' => 'tidak-ada']);

        $this->assertFalse($season->hasTheme());

        $season->update(['theme' => 'natal', 'theme_intensity' => 'aneh']);

        $this->assertTrue($season->fresh()->hasTheme());
        $this->assertSame('halus', $season->fresh()->themeIntensity());
    }

    public function test_an_inactive_or_finished_themed_season_shows_nothing(): void
    {
        $this->season(['theme' => 'natal', 'is_active' => false]);
        $this->season(['theme' => 'imlek', 'name' => 'Selesai', 'ends_at' => now()->subDay()->toDateString()]);

        $this->get('/')
            ->assertOk()
            ->assertDontSee('data-season-bar', false)
            ->assertDontSee('data-season-theme', false);
    }

    public function test_the_feature_flag_turns_the_theme_off(): void
    {
        config(['site.features.seasonal_spotlight' => false]);
        $this->season(['theme' => 'natal']);

        $this->get('/')->assertDontSee('data-season-bar', false);
    }

    public function test_preview_is_ignored_for_visitors(): void
    {
        $draft = $this->season(['theme' => 'natal', 'is_active' => false]);

        $this->get('/?preview='.$draft->id)
            ->assertOk()
            ->assertDontSee('data-season-bar', false);
    }

    public function test_preview_works_locally_on_any_page_and_is_noindex(): void
    {
        $this->app['env'] = 'local';
        $draft = $this->season(['theme' => 'natal', 'is_active' => false]);

        $this->get('/layanan?preview='.$draft->id)
            ->assertOk()
            ->assertSee('data-season-theme="natal"', false)
            ->assertSee('noindex, nofollow', false);
    }

    public function test_themed_season_with_two_programs_shows_a_carousel(): void
    {
        $a = $this->service('Program A', 'program-a');
        $b = $this->service('Program B', 'program-b');
        $this->season(['theme' => 'natal', 'featured_service_ids' => [$a->id, $b->id]]);

        $this->get('/')
            ->assertSee('data-carousel-track', false)
            ->assertSee('Program A')
            ->assertSee('Program B')
            ->assertSee('Program untuk musim ini');
    }

    public function test_unthemed_season_keeps_the_numbered_list(): void
    {
        $a = $this->service('Program A', 'program-a');
        $b = $this->service('Program B', 'program-b');
        $this->season(['theme' => null, 'featured_service_ids' => [$a->id, $b->id]]);

        $this->get('/')
            ->assertSee('Program A')
            ->assertDontSee('data-carousel-track', false);
    }

    public function test_every_theme_renders_its_ornament(): void
    {
        foreach (array_keys(SeasonTheme::options()) as $theme) {
            SeasonalSegment::query()->delete();
            $this->season(['theme' => $theme, 'theme_intensity' => 'penuh']);

            $this->get('/')
                ->assertOk()
                ->assertSee('data-season-theme="'.$theme.'"', false)
                ->assertSee('season-ornament', false);
        }
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function season(array $overrides = []): SeasonalSegment
    {
        return SeasonalSegment::create([
            'name' => 'Musim Tema Uji',
            'label' => 'Musim Tema Uji',
            'theme' => 'natal',
            'theme_intensity' => 'halus',
            'starts_at' => now()->subDay()->toDateString(),
            'ends_at' => now()->addDay()->toDateString(),
            'spotlight_title' => 'Sorotan Tema Uji',
            'priority' => 0,
            'sort_order' => 0,
            'is_active' => true,
            ...$overrides,
        ]);
    }

    private function service(string $name, string $slug): Service
    {
        return Service::create([
            'name' => $name,
            'slug' => $slug,
            'excerpt' => 'Ringkasan '.$name,
            'description' => 'Deskripsi '.$name,
            'sort_order' => 1,
            'is_active' => true,
        ]);
    }
}
