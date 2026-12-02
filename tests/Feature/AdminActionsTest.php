<?php

namespace Tests\Feature;

use App\Filament\Pages\Dashboard;
use App\Filament\Resources\Banners\Pages\ListBanners;
use App\Filament\Resources\Packages\Pages\ListPackages;
use App\Filament\Resources\PortfolioItems\Pages\ListPortfolioItems;
use App\Filament\Resources\Posts\Pages\ListPosts;
use App\Filament\Resources\SeasonalSegments\Pages\ListSeasonalSegments;
use App\Filament\Resources\Services\Pages\ListServices;
use App\Filament\Resources\Testimonials\Pages\ListTestimonials;
use App\Models\Banner;
use App\Models\Package;
use App\Models\PortfolioItem;
use App\Models\Post;
use App\Models\SeasonalSegment;
use App\Models\Service;
use App\Models\Testimonial;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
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

    public function test_dashboard_counts_match_the_data(): void
    {
        $stats = Livewire::test(Dashboard::class)->viewData('stats');

        $this->assertSame(Service::count(), $stats['total_services']);
        $this->assertSame(Service::where('is_active', true)->count(), $stats['active_services']);
    }
}
