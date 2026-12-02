<?php

namespace Tests\Feature;

use App\Models\Inquiry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InquiryRetentionTest extends TestCase
{
    use RefreshDatabase;

    public function test_command_deletes_only_closed_inquiries_past_retention(): void
    {
        config(['site.inquiry_retention_days' => 30]);

        $oldClosed = $this->inquiry(Inquiry::STATUS_CLOSED, 40);
        $oldNew = $this->inquiry(Inquiry::STATUS_NEW, 40);
        $recentClosed = $this->inquiry(Inquiry::STATUS_CLOSED, 10);

        $this->artisan('inquiries:prune')->assertSuccessful();

        $this->assertDatabaseMissing('inquiries', ['id' => $oldClosed->id]);
        $this->assertDatabaseHas('inquiries', ['id' => $oldNew->id]);
        $this->assertDatabaseHas('inquiries', ['id' => $recentClosed->id]);
    }

    public function test_retention_counts_from_the_last_change_not_from_arrival(): void
    {
        config(['site.inquiry_retention_days' => 30]);

        $closedToday = $this->inquiry(Inquiry::STATUS_CLOSED, 400);
        $closedToday->forceFill(['updated_at' => now()])->save();

        $this->artisan('inquiries:prune')->assertSuccessful();

        $this->assertDatabaseHas('inquiries', ['id' => $closedToday->id]);
    }

    public function test_command_does_nothing_without_a_retention_policy(): void
    {
        config(['site.inquiry_retention_days' => null]);

        $inquiry = $this->inquiry(Inquiry::STATUS_CLOSED, 400);

        $this->artisan('inquiries:prune')->assertSuccessful();

        $this->assertDatabaseHas('inquiries', ['id' => $inquiry->id]);
    }

    public function test_dry_run_keeps_inquiries(): void
    {
        config(['site.inquiry_retention_days' => 30]);

        $inquiry = $this->inquiry(Inquiry::STATUS_CLOSED, 40);

        $this->artisan('inquiries:prune', ['--dry-run' => true])->assertSuccessful();

        $this->assertDatabaseHas('inquiries', ['id' => $inquiry->id]);
    }

    private function inquiry(string $status, int $daysAgo): Inquiry
    {
        $inquiry = Inquiry::create([
            'name' => 'Uji Retensi',
            'whatsapp' => '081234567890',
            'message' => 'Pesan uji retensi.',
            'status' => $status,
        ]);

        $inquiry->forceFill([
            'created_at' => now()->subDays($daysAgo),
            'updated_at' => now()->subDays($daysAgo),
        ])->save();

        return $inquiry;
    }
}
