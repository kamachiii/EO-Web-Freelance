<?php

namespace Tests\Feature;

use App\Filament\Pages\Dashboard;
use App\Filament\Resources\Banners\Pages\ListBanners;
use App\Filament\Resources\Inquiries\Pages\ListInquiries;
use App\Filament\Resources\Packages\Pages\ListPackages;
use App\Filament\Resources\PortfolioItems\Pages\ListPortfolioItems;
use App\Filament\Resources\Posts\Pages\ListPosts;
use App\Filament\Resources\SeasonalSegments\Pages\ListSeasonalSegments;
use App\Filament\Resources\Services\Pages\ListServices;
use App\Filament\Resources\Testimonials\Pages\ListTestimonials;
use App\Models\Banner;
use App\Models\Inquiry;
use App\Models\Package;
use App\Models\PortfolioItem;
use App\Models\Post;
use App\Models\SeasonalSegment;
use App\Models\Service;
use App\Models\Testimonial;
use App\Models\User;
use App\Support\WhatsApp;
use Database\Seeders\DatabaseSeeder;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;
use Tests\TestCase;

class AdminActionsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);

        $this->actingAs(User::factory()->create(['is_admin' => true]));
        Filament::setCurrentPanel(Filament::getPanel('admin'));
    }

    private function inquiry(array $overrides = []): Inquiry
    {
        return Inquiry::create(array_merge([
            'name' => 'Andi Saputra',
            'whatsapp' => '0812 3456 7890',
            'message' => 'Kami ingin outbound untuk 60 peserta.',
            'status' => Inquiry::STATUS_NEW,
        ], $overrides));
    }

    public function test_a_single_service_can_be_deleted_from_its_row(): void
    {
        $service = Service::where('slug', 'trekking-hiking')->firstOrFail();

        Livewire::test(ListServices::class)
            ->callTableAction('delete', $service);

        $this->assertModelMissing($service);
    }

    public function test_every_resource_edit_form_renders_with_its_shared_fields(): void
    {
        $cases = [
            [ListServices::class, Service::first()],
            [ListBanners::class, Banner::first()],
            [ListPosts::class, Post::first()],
            [ListPortfolioItems::class, PortfolioItem::first()],
            [ListPackages::class, Package::first()],
            [ListTestimonials::class, Testimonial::first()],
            [ListSeasonalSegments::class, SeasonalSegment::first()],
        ];

        foreach ($cases as [$page, $record]) {
            $this->assertNotNull($record, "Data contoh untuk {$page} tidak ada.");

            Livewire::test($page)
                ->mountTableAction('edit', $record)
                ->assertSuccessful();
        }
    }

    public function test_the_service_slug_cannot_be_changed_after_creation(): void
    {
        $service = Service::where('slug', 'capacity-building')->firstOrFail();

        Livewire::test(ListServices::class)
            ->callTableAction('edit', $service, data: [
                'name' => 'Capacity Building Baru',
                'slug' => 'slug-yang-dicoba-diubah',
                'excerpt' => $service->excerpt,
                'sort_order' => $service->sort_order,
                'is_active' => true,
            ])
            ->assertHasNoTableActionErrors();

        $service->refresh();

        $this->assertSame('Capacity Building Baru', $service->name);
        $this->assertSame('capacity-building', $service->slug);
    }

    public function test_admin_can_save_program_details_for_a_service(): void
    {
        $service = Service::where('slug', 'trekking-hiking')->firstOrFail();

        Livewire::test(ListServices::class)
            ->callTableAction('edit', $service, data: [
                'name' => $service->name,
                'excerpt' => $service->excerpt,
                'sort_order' => $service->sort_order,
                'is_active' => true,
                'activities' => ['Jalur pendek', 'Jalur panjang'],
                'duration' => 'Sehari penuh',
                'capacity' => '30 peserta',
                'location' => 'Puncak',
            ])
            ->assertHasNoTableActionErrors();

        $service->refresh();

        $this->assertSame(['Jalur pendek', 'Jalur panjang'], $service->activities);
        $this->assertSame('Sehari penuh', $service->duration);
        $this->assertSame('30 peserta', $service->capacity);
        $this->assertSame('Puncak', $service->location);
    }

    public function test_admin_can_open_the_sender_in_whatsapp_from_the_inquiry_row(): void
    {
        $inquiry = $this->inquiry();

        $expected = WhatsApp::linkTo(
            '0812 3456 7890',
            'Halo Andi Saputra, kami dari MR Global Events & Solutions menanggapi pesan Anda di website.',
        );

        $this->assertStringStartsWith('https://wa.me/6281234567890?text=', $expected);

        Livewire::test(ListInquiries::class)
            ->assertTableActionHasUrl('whatsapp', $expected, $inquiry);
    }

    public function test_inquiries_can_be_marked_as_contacted_in_bulk(): void
    {
        $first = $this->inquiry();
        $second = $this->inquiry(['name' => 'Budi Santoso']);
        $closed = $this->inquiry(['name' => 'Citra Lestari', 'status' => Inquiry::STATUS_CLOSED]);

        Livewire::test(ListInquiries::class)
            ->callTableBulkAction('markContacted', [$first, $second]);

        $this->assertSame(Inquiry::STATUS_CONTACTED, $first->fresh()->status);
        $this->assertSame(Inquiry::STATUS_CONTACTED, $second->fresh()->status);
        $this->assertSame(Inquiry::STATUS_CLOSED, $closed->fresh()->status);
    }

    public function test_csv_export_asks_for_confirmation_before_downloading(): void
    {
        $this->inquiry();

        Livewire::test(ListInquiries::class)
            ->mountAction('exportCsv')
            ->assertActionMounted('exportCsv');
    }

    public function test_dashboard_loads_recent_inquiries_without_a_query_per_row(): void
    {
        foreach (range(1, 5) as $number) {
            $this->inquiry([
                'name' => "Pengirim {$number}",
                'service_id' => Service::first()->id,
            ]);
        }

        DB::enableQueryLog();
        DB::flushQueryLog();

        $this->get('/admin')->assertOk()->assertSee('Pengirim 5');

        $serviceQueries = array_filter(
            DB::getQueryLog(),
            fn (array $query): bool => str_contains($query['query'], 'from "services" where "services"."id" in')
                || str_contains($query['query'], 'from `services` where `services`.`id` in'),
        );

        $this->assertCount(1, $serviceQueries, 'Layanan inquiry terbaru harus dimuat dalam satu query.');
    }

    public function test_dashboard_counts_match_the_data(): void
    {
        $this->inquiry();
        $this->inquiry(['status' => Inquiry::STATUS_CLOSED]);

        $stats = Livewire::test(Dashboard::class)->viewData('stats');

        $this->assertSame(2, $stats['total_inquiries']);
        $this->assertSame(1, $stats['new_inquiries']);
        $this->assertSame(Service::count(), $stats['total_services']);
        $this->assertSame(Service::where('is_active', true)->count(), $stats['active_services']);
    }
}
