<?php

namespace Tests\Feature;

use App\Filament\Resources\ThemePresets\Pages\ListThemePresets;
use App\Models\SeasonalSegment;
use App\Models\ThemePreset;
use App\Models\User;
use App\Support\SeasonTheme;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ThemePresetTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_five_builtin_presets_exist_after_migration(): void
    {
        $this->assertSame(
            ['natal', 'ramadan', 'agustus', 'tahun-baru', 'imlek'],
            array_keys(SeasonTheme::options())
        );
        $this->assertSame('Ramadan & Lebaran', SeasonTheme::label('ramadan'));
    }

    public function test_editing_a_preset_changes_the_colors_on_the_site(): void
    {
        $this->season('natal');

        $this->get('/')->assertSee('--season-bar:#7a1426', false);

        ThemePreset::where('key', 'natal')->update(['bar' => '#123456']);
        SeasonTheme::flush();

        $this->get('/')
            ->assertSee('--season-bar:#123456', false)
            ->assertDontSee('--season-bar:#7a1426', false);
    }

    public function test_a_custom_preset_renders_with_its_own_colors_and_ornament(): void
    {
        ThemePreset::create([
            'key' => 'hari-guru',
            'name' => 'Hari Guru',
            'bar' => '#0a6c5b',
            'gold' => '#ffd24d',
            'c1' => '#ff5a5f',
            'c2' => '#ffd24d',
            'c3' => '#ffffff',
            'ornament' => 'tahun-baru',
            'strip' => 'natal',
        ]);

        $this->season('hari-guru', 'penuh');

        $this->get('/')
            ->assertOk()
            ->assertSee('data-season-theme="hari-guru"', false)
            ->assertSee('--season-bar:#0a6c5b', false)
            ->assertSee('season-ornament', false)
            ->assertSee('season-strip', false);
    }

    public function test_a_season_pointing_at_a_deleted_preset_shows_no_theme(): void
    {
        $this->season('imlek');
        ThemePreset::where('key', 'imlek')->delete();

        $this->get('/')
            ->assertOk()
            ->assertDontSee('data-season-theme', false)
            ->assertDontSee('data-season-bar', false);
    }

    public function test_colors_that_are_not_hex_never_reach_the_page(): void
    {
        ThemePreset::where('key', 'natal')->update(['bar' => 'red;background:url(x)', 'gold' => '#abcdef']);
        SeasonTheme::flush();

        $css = SeasonTheme::cssVariables('natal');

        $this->assertStringNotContainsString('url(', $css);
        $this->assertStringNotContainsString('--season-bar', $css);
        $this->assertStringContainsString('--season-gold:#abcdef', $css);
    }

    public function test_admin_can_create_a_preset_and_bad_input_is_rejected(): void
    {
        $this->asAdmin();

        $valid = [
            'name' => 'Hari Guru',
            'key' => 'hari-guru',
            'bar' => '#0a6c5b',
            'gold' => '#ffd24d',
            'c1' => '#ff5a5f',
            'c2' => '#ffd24d',
            'c3' => '#ffffff',
            'ornament' => 'natal',
            'strip' => 'natal',
        ];

        Livewire::test(ListThemePresets::class)
            ->callAction('create', [...$valid, 'bar' => 'merah'])
            ->assertHasActionErrors(['bar']);

        Livewire::test(ListThemePresets::class)
            ->callAction('create', [...$valid, 'ornament' => 'tidak-ada'])
            ->assertHasActionErrors(['ornament']);

        Livewire::test(ListThemePresets::class)
            ->callAction('create', $valid)
            ->assertHasNoActionErrors();

        $this->assertDatabaseHas('theme_presets', ['key' => 'hari-guru', 'bar' => '#0a6c5b']);
        $this->assertTrue(SeasonTheme::isValid('hari-guru'));
        $this->get('/admin/theme-presets')->assertOk()->assertSee('Tema musim');
    }

    public function test_a_preset_in_use_cannot_be_deleted_but_an_unused_one_can(): void
    {
        $this->asAdmin();
        $this->season('natal');

        $natal = ThemePreset::where('key', 'natal')->firstOrFail();
        $imlek = ThemePreset::where('key', 'imlek')->firstOrFail();

        Livewire::test(ListThemePresets::class)
            ->callTableAction('delete', $natal);

        $this->assertDatabaseHas('theme_presets', ['key' => 'natal']);

        Livewire::test(ListThemePresets::class)
            ->callTableAction('delete', $imlek);

        $this->assertDatabaseMissing('theme_presets', ['key' => 'imlek']);
    }

    private function asAdmin(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        Filament::setCurrentPanel(Filament::getPanel('admin'));
    }

    private function season(string $theme, string $intensity = 'halus'): SeasonalSegment
    {
        return SeasonalSegment::create([
            'name' => 'Musim Preset Uji',
            'label' => 'Musim Preset Uji',
            'theme' => $theme,
            'theme_intensity' => $intensity,
            'starts_at' => now()->subDay()->toDateString(),
            'ends_at' => now()->addDay()->toDateString(),
            'spotlight_title' => 'Sorotan Uji',
            'priority' => 0,
            'sort_order' => 0,
            'is_active' => true,
        ]);
    }
}
