<?php

namespace Tests\Feature;

use App\Filament\Pages\SeasonalCalendar;
use App\Models\SeasonalSegment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class SeasonalScheduleTest extends TestCase
{
    use RefreshDatabase;

    public function test_overlap_scope_handles_open_start_and_open_ended_campaigns(): void
    {
        $openStart = $this->campaign([
            'name' => 'Mulai Terbuka',
            'starts_at' => null,
            'ends_at' => '2027-06-30',
        ]);

        $openEnd = $this->campaign([
            'name' => 'Akhir Terbuka',
            'starts_at' => '2027-01-01',
            'ends_at' => null,
        ]);

        $evergreen = $this->campaign([
            'name' => 'Tanpa Batas',
            'starts_at' => null,
            'ends_at' => null,
        ]);

        $outside = $this->campaign([
            'name' => 'Di Luar Rentang',
            'starts_at' => '2026-01-01',
            'ends_at' => '2026-02-01',
        ]);

        $ids = SeasonalSegment::query()
            ->overlapping(Carbon::parse('2027-01-01'), Carbon::parse('2027-01-31'))
            ->pluck('id');

        $this->assertTrue($ids->contains($openStart->id));
        $this->assertTrue($ids->contains($openEnd->id));
        $this->assertTrue($ids->contains($evergreen->id));
        $this->assertFalse($ids->contains($outside->id));
    }

    public function test_campaign_without_dates_conflicts_with_every_active_campaign(): void
    {
        $dated = $this->campaign([
            'name' => 'Musim Bertanggal',
            'starts_at' => '2027-01-01',
            'ends_at' => '2027-01-31',
        ]);

        $evergreen = $this->campaign([
            'name' => 'Musim Tanpa Tanggal',
            'starts_at' => null,
            'ends_at' => null,
        ]);

        $this->assertTrue($evergreen->conflictingSegments()->contains('id', $dated->id));
        $this->assertTrue($dated->conflictingSegments()->contains('id', $evergreen->id));
    }

    public function test_period_label_prefers_manual_text_and_falls_back_to_dates(): void
    {
        $manual = $this->campaign([
            'period' => 'Semester Ganjil 2027',
            'starts_at' => '2027-01-01',
            'ends_at' => '2027-01-31',
        ]);

        $automatic = $this->campaign([
            'period' => null,
            'starts_at' => '2027-02-08',
            'ends_at' => '2027-03-09',
        ]);

        $this->assertSame('Semester Ganjil 2027', $manual->periodLabel());
        $this->assertSame('08 Feb 2027 – 09 Mar 2027', $automatic->periodLabel());
        $this->assertNull($automatic->fresh()->period);
    }

    public function test_automatic_period_label_follows_date_changes(): void
    {
        $campaign = $this->campaign([
            'period' => null,
            'starts_at' => '2027-02-08',
            'ends_at' => '2027-03-09',
        ]);

        $campaign->update(['starts_at' => '2027-02-15']);

        $this->assertSame('15 Feb 2027 – 09 Mar 2027', $campaign->fresh()->periodLabel());
    }

    public function test_period_label_without_dates_or_manual_text(): void
    {
        $campaign = $this->campaign([
            'period' => null,
            'starts_at' => null,
            'ends_at' => null,
        ]);

        $this->assertSame('Tanpa tanggal', $campaign->periodLabel());
    }

    public function test_dashboard_does_not_list_a_running_campaign_as_upcoming(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));

        $this->campaign([
            'name' => 'Musim Mulai Hari Ini',
            'label' => 'Musim Mulai Hari Ini',
            'starts_at' => now()->toDateString(),
            'ends_at' => now()->addWeek()->toDateString(),
        ]);

        $this->campaign([
            'name' => 'Musim Setelahnya',
            'label' => 'Musim Setelahnya',
            'starts_at' => now()->addWeeks(2)->toDateString(),
            'ends_at' => now()->addWeeks(3)->toDateString(),
        ]);

        $response = $this->get('/admin');

        $response->assertOk();
        $response->assertDontSee('Musim Mulai Hari Ini');
        $response->assertSee('Musim Setelahnya');
    }

    public function test_calendar_lists_campaigns_that_overlap_the_selected_month(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));

        $this->campaign([
            'name' => 'Melintasi Mei',
            'label' => 'Melintasi Mei',
            'starts_at' => '2027-04-20',
            'ends_at' => '2027-05-10',
        ]);

        $this->campaign([
            'name' => 'Mulai Akhir Mei',
            'label' => 'Mulai Akhir Mei',
            'starts_at' => '2027-05-25',
            'ends_at' => '2027-06-05',
        ]);

        $this->campaign([
            'name' => 'Bulan Lain',
            'label' => 'Bulan Lain',
            'starts_at' => '2027-03-01',
            'ends_at' => '2027-03-10',
        ]);

        Livewire::test(SeasonalCalendar::class, ['month' => '2027-05'])
            ->assertViewHas(
                'monthSegments',
                fn ($segments): bool => $segments->pluck('name')->all() === ['Melintasi Mei', 'Mulai Akhir Mei'],
            );
    }

    public function test_calendar_labels_a_spanning_campaign_once_per_week(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));

        $campaign = $this->campaign([
            'name' => 'Sepanjang Mei',
            'label' => 'Sepanjang Mei',
            'starts_at' => '2027-05-01',
            'ends_at' => '2027-05-31',
        ]);

        Livewire::test(SeasonalCalendar::class, ['month' => '2027-05'])
            ->assertViewHas('days', function ($days) use ($campaign): bool {
                $entries = collect($days)
                    ->flatMap(fn (array $day) => $day['segments'])
                    ->filter(fn (array $entry): bool => $entry['segment']->is($campaign));

                return $entries->count() === 31
                    && $entries->where('show_label', true)->count() === 6;
            });
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function campaign(array $overrides = []): SeasonalSegment
    {
        return SeasonalSegment::create([
            'name' => 'Musim Uji',
            'label' => 'Musim Uji',
            'priority' => 0,
            'sort_order' => 0,
            'is_active' => true,
            ...$overrides,
        ]);
    }
}
