<?php

namespace Tests\Feature;

use App\Models\SeasonalSegment;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeasonalTimezoneTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    public function test_application_uses_jakarta_timezone(): void
    {
        $this->assertSame('Asia/Jakarta', config('app.timezone'));
    }

    public function test_campaign_ends_at_jakarta_midnight_not_utc_midnight(): void
    {
        $campaign = SeasonalSegment::create([
            'name' => 'Musim Batas Hari',
            'label' => 'Musim Batas Hari',
            'starts_at' => '2026-11-20',
            'ends_at' => '2026-11-27',
            'is_active' => true,
        ]);

        Carbon::setTestNow(Carbon::parse('2026-11-27 23:59:00', 'Asia/Jakarta'));

        $this->assertTrue(SeasonalSegment::current()->whereKey($campaign->id)->exists());
        $this->assertSame('active', $campaign->fresh()->status());

        Carbon::setTestNow(Carbon::parse('2026-11-28 00:30:00', 'Asia/Jakarta'));

        $this->assertFalse(SeasonalSegment::current()->whereKey($campaign->id)->exists());
        $this->assertSame('finished', $campaign->fresh()->status());
    }

    public function test_current_campaign_prefers_priority_then_latest_start(): void
    {
        $low = SeasonalSegment::create([
            'name' => 'Musim Prioritas Rendah',
            'label' => 'Musim Prioritas Rendah',
            'starts_at' => '2026-11-01',
            'ends_at' => '2026-12-31',
            'priority' => 1,
            'is_active' => true,
        ]);

        $high = SeasonalSegment::create([
            'name' => 'Musim Prioritas Tinggi',
            'label' => 'Musim Prioritas Tinggi',
            'starts_at' => '2026-11-15',
            'ends_at' => '2026-12-15',
            'priority' => 5,
            'is_active' => true,
        ]);

        Carbon::setTestNow(Carbon::parse('2026-11-20 12:00:00', 'Asia/Jakarta'));

        $this->assertSame($high->id, SeasonalSegment::current()->first()?->id);
        $this->assertNotSame($low->id, SeasonalSegment::current()->first()?->id);
    }

    public function test_overlap_detection_ignores_inactive_and_non_overlapping_campaigns(): void
    {
        $first = SeasonalSegment::create([
            'name' => 'Musim Pertama',
            'label' => 'Musim Pertama',
            'starts_at' => '2027-01-01',
            'ends_at' => '2027-01-31',
            'is_active' => true,
        ]);

        $second = SeasonalSegment::create([
            'name' => 'Musim Kedua',
            'label' => 'Musim Kedua',
            'starts_at' => '2027-01-15',
            'ends_at' => '2027-02-10',
            'is_active' => true,
        ]);

        $inactive = SeasonalSegment::create([
            'name' => 'Musim Nonaktif',
            'label' => 'Musim Nonaktif',
            'starts_at' => '2027-01-10',
            'ends_at' => '2027-01-20',
            'is_active' => false,
        ]);

        $outside = SeasonalSegment::create([
            'name' => 'Musim Luar Rentang',
            'label' => 'Musim Luar Rentang',
            'starts_at' => '2027-03-01',
            'ends_at' => '2027-03-10',
            'is_active' => true,
        ]);

        $conflicts = $first->conflictingSegments();

        $this->assertTrue($conflicts->contains('id', $second->id));
        $this->assertFalse($conflicts->contains('id', $inactive->id));
        $this->assertFalse($conflicts->contains('id', $outside->id));
    }

    public function test_home_stops_showing_campaign_after_jakarta_midnight(): void
    {
        SeasonalSegment::create([
            'name' => 'Musim Hero',
            'label' => 'Musim Hero',
            'starts_at' => '2026-11-20',
            'ends_at' => '2026-11-27',
            'spotlight_description' => 'Sorotan musim hero.',
            'is_active' => true,
        ]);

        Carbon::setTestNow(Carbon::parse('2026-11-28 00:30:00', 'Asia/Jakarta'));

        $this->get('/')
            ->assertOk()
            ->assertDontSee('id="sorotan-musim"', false);
    }
}
