<?php

namespace Tests\Feature;

use App\Filament\Resources\Inquiries\Pages\ListInquiries;
use App\Models\Inquiry;
use App\Models\Service;
use App\Models\User;
use App\Support\InquiryCsv;
use Database\Seeders\DatabaseSeeder;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class InquiryCsvTest extends TestCase
{
    use RefreshDatabase;

    public function test_rows_include_header_and_sanitize_spreadsheet_formulas(): void
    {
        $this->seed(DatabaseSeeder::class);

        $service = Service::firstOrFail();

        $inquiry = Inquiry::create([
            'name' => '=SUM(1,2)',
            'whatsapp' => '+62 812-3456-7890',
            'email' => '@example.com',
            'service_id' => $service->id,
            'message' => '-10 + 20',
            'status' => Inquiry::STATUS_NEW,
        ]);

        $rows = iterator_to_array(InquiryCsv::rows(Inquiry::with('service')->get()));

        $this->assertSame(InquiryCsv::HEADER, $rows[0]);
        $this->assertSame("'=SUM(1,2)", $rows[1][1]);
        $this->assertSame("'+62 812-3456-7890", $rows[1][2]);
        $this->assertSame("'@example.com", $rows[1][3]);
        $this->assertSame($service->name, $rows[1][4]);
        $this->assertSame("'-10 + 20", $rows[1][5]);
        $this->assertSame('Baru', $rows[1][6]);
        $this->assertSame($inquiry->created_at->format('Y-m-d H:i:s'), $rows[1][7]);
    }

    public function test_filename_is_safe_for_windows_and_contains_timestamp(): void
    {
        $this->assertMatchesRegularExpression(
            '/^inquiry-\d{4}-\d{2}-\d{2}_\d{6}\.csv$/',
            InquiryCsv::filename(),
        );
    }

    public function test_admin_can_download_csv_export(): void
    {
        $this->seed(DatabaseSeeder::class);

        Inquiry::create([
            'name' => 'Andi Saputra',
            'whatsapp' => '0812 3456 7890',
            'email' => 'andi@example.com',
            'message' => 'Kami ingin outbound team building untuk 60 peserta.',
            'status' => Inquiry::STATUS_NEW,
        ]);

        $this->actingAs(User::factory()->create(['is_admin' => true]));
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        Livewire::test(ListInquiries::class)
            ->callAction('exportCsv')
            ->assertFileDownloaded();
    }
}
