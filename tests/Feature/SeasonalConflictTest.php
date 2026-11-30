<?php

namespace Tests\Feature;

use App\Filament\Resources\SeasonalSegments\Pages\ListSeasonalSegments;
use App\Models\SeasonalSegment;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class SeasonalConflictTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);

        Filament::setCurrentPanel(Filament::getPanel('admin'));
        $this->actingAs(User::factory()->create(['is_admin' => true]));
    }

    public function test_creating_an_overlapping_season_from_the_modal_warns_the_admin(): void
    {
        SeasonalSegment::create([
            'name' => 'Musim Lama',
            'label' => 'Musim Lama',
            'starts_at' => '2027-01-01',
            'ends_at' => '2027-01-31',
            'priority' => 1,
            'is_active' => true,
        ]);

        Livewire::test(ListSeasonalSegments::class)
            ->callAction('create', data: [
                'name' => 'Musim Baru',
                'label' => 'Musim Baru',
                'starts_at' => '2027-01-15',
                'ends_at' => '2027-02-10',
                'priority' => 2,
                'sort_order' => 0,
                'is_active' => true,
            ])
            ->assertNotified('Jadwal musim bertumpuk');

        $this->assertDatabaseHas('seasonal_segments', ['name' => 'Musim Baru']);
    }

    public function test_editing_an_overlapping_season_from_the_modal_warns_the_admin(): void
    {
        SeasonalSegment::create([
            'name' => 'Musim Lama',
            'label' => 'Musim Lama',
            'starts_at' => '2027-01-01',
            'ends_at' => '2027-01-31',
            'priority' => 1,
            'is_active' => true,
        ]);

        $edited = SeasonalSegment::create([
            'name' => 'Musim Sunting',
            'label' => 'Musim Sunting',
            'starts_at' => '2027-02-01',
            'ends_at' => '2027-02-10',
            'priority' => 2,
            'is_active' => true,
        ]);

        $component = Livewire::test(ListSeasonalSegments::class)
            ->mountTableAction('edit', $edited->getKey())
            ->fillForm([
                'name' => 'Musim Sunting',
                'label' => 'Musim Sunting',
                'starts_at' => '2027-01-20',
                'ends_at' => '2027-02-10',
                'priority' => 2,
                'sort_order' => 0,
                'is_active' => true,
            ]);

        $component->callMountedAction();

        $this->assertSame('2027-01-20', $edited->fresh()->starts_at->toDateString());

        $component->assertNotified('Jadwal musim bertumpuk');
    }

    public function test_activating_an_overlapping_season_from_the_table_toggle_warns_the_admin(): void
    {
        SeasonalSegment::create([
            'name' => 'Musim Lama',
            'label' => 'Musim Lama',
            'starts_at' => '2027-01-01',
            'ends_at' => '2027-01-31',
            'priority' => 1,
            'is_active' => true,
        ]);

        $inactive = SeasonalSegment::create([
            'name' => 'Musim Nonaktif',
            'label' => 'Musim Nonaktif',
            'starts_at' => '2027-01-15',
            'ends_at' => '2027-02-10',
            'priority' => 2,
            'is_active' => false,
        ]);

        $component = Livewire::test(ListSeasonalSegments::class);

        $component->call('updateTableColumnState', 'is_active', $inactive->getKey(), true);

        $this->assertTrue($inactive->fresh()->is_active);

        $component->assertNotified('Jadwal musim bertumpuk');
    }
}
