<?php

namespace App\Filament\Pages;

use App\Filament\Resources\Banners\BannerResource;
use App\Filament\Resources\Inquiries\InquiryResource;
use App\Filament\Resources\PortfolioItems\PortfolioItemResource;
use App\Filament\Resources\Posts\PostResource;
use App\Filament\Resources\SeasonalSegments\SeasonalSegmentResource;
use App\Filament\Resources\Services\ServiceResource;
use App\Models\Banner;
use App\Models\Inquiry;
use App\Models\SeasonalSegment;
use App\Models\Service;
use Filament\Pages\Dashboard as BaseDashboard;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Dashboard extends BaseDashboard
{
    protected static ?string $navigationLabel = 'Dasbor';

    protected static ?string $title = 'Dasbor';

    protected string $view = 'filament.pages.dashboard';

    protected function getViewData(): array
    {
        $hour = (int) now()->format('G');
        $today = now()->toDateString();

        return [
            'greeting' => match (true) {
                $hour < 11 => 'Selamat pagi',
                $hour < 15 => 'Selamat siang',
                $hour < 19 => 'Selamat sore',
                default => 'Selamat malam',
            },
            'todayLabel' => now()->locale('id')->translatedFormat('l, d F Y'),
            'stats' => [
                ...$this->counts(Inquiry::query(), 'status = ?', [Inquiry::STATUS_NEW], 'total_inquiries', 'new_inquiries'),
                ...$this->counts(Service::query(), 'is_active = ?', [true], 'total_services', 'active_services'),
                'active_banners' => Banner::query()->where('is_active', true)->count(),
                'current_seasons' => SeasonalSegment::query()->current()->count(),
                'flagged_seasons' => SeasonalSegment::query()->where('is_active', true)->count(),
            ],
            'recentInquiries' => Inquiry::query()
                ->with('service')
                ->latest()
                ->limit(5)
                ->get(),
            'upcomingSeasons' => SeasonalSegment::query()
                ->where('is_active', true)
                ->whereNotNull('starts_at')
                ->whereDate('starts_at', '>', $today)
                ->orderBy('starts_at')
                ->limit(3)
                ->get(),
            'urls' => [
                'inquiries' => InquiryResource::getUrl('index'),
                'services' => ServiceResource::getUrl('index'),
                'banners' => BannerResource::getUrl('index'),
                'seasons' => SeasonalSegmentResource::getUrl('index'),
                'calendar' => SeasonalCalendar::getUrl(),
                'portfolio' => PortfolioItemResource::getUrl('index'),
                'posts' => PostResource::getUrl('index'),
                'site' => url('/'),
            ],
        ];
    }

    /**
     * Total baris dan jumlah yang cocok dengan kondisi, dalam satu query.
     *
     * @param  Builder<Model>  $query
     * @param  array<int, mixed>  $bindings
     * @return array<string, int>
     */
    private function counts(Builder $query, string $condition, array $bindings, string $totalKey, string $matchKey): array
    {
        $row = $query
            ->selectRaw("count(*) as total, coalesce(sum(case when {$condition} then 1 else 0 end), 0) as matched", $bindings)
            ->toBase()
            ->first();

        return [
            $totalKey => (int) $row->total,
            $matchKey => (int) $row->matched,
        ];
    }
}
