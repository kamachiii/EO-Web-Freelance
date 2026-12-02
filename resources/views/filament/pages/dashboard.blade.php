<x-filament-panels::page>
    <div class="admin-page admin-dashboard">
        <section class="admin-hero">
            <div class="admin-hero-main">
                <p class="admin-eyebrow is-light">Dasbor</p>
                <h2 class="admin-hero-title">{{ $greeting }}, {{ auth()->user()?->name }}</h2>
                <p class="admin-hero-text">
                    Semua yang perlu Anda kelola ada di sini. Mulai dari layanan,
                    banner beranda, sampai jadwal musim berikutnya.
                </p>

                <div class="admin-hero-actions">
                    <a href="{{ $urls['site'] }}" target="_blank" rel="noopener" class="admin-hero-btn is-ghost">
                        <x-filament::icon icon="heroicon-o-arrow-top-right-on-square" class="h-4 w-4" />
                        Lihat situs
                    </a>
                    <a href="{{ $urls['banners'] }}" class="admin-hero-btn is-signal">
                        <x-filament::icon icon="heroicon-o-photo" class="h-4 w-4" />
                        Kelola banner
                    </a>
                </div>
            </div>

            <div class="admin-hero-meta">
                <span class="admin-hero-date">{{ $todayLabel }}</span>
            </div>
        </section>

        <div class="admin-stat-grid admin-stat-grid-3">
            <a href="{{ $urls['services'] }}" class="admin-kpi">
                <span class="admin-kpi-icon is-navy">
                    <x-filament::icon icon="heroicon-o-briefcase" class="h-5 w-5" />
                </span>
                <span class="admin-kpi-body">
                    <span class="admin-kpi-label">Layanan aktif</span>
                    <strong class="admin-kpi-value">{{ $stats['active_services'] }}</strong>
                    <span class="admin-kpi-note">dari {{ $stats['total_services'] }} layanan</span>
                </span>
                <x-filament::icon icon="heroicon-o-arrow-up-right" class="admin-kpi-arrow" />
            </a>

            <a href="{{ $urls['banners'] }}" class="admin-kpi">
                <span class="admin-kpi-icon is-forest">
                    <x-filament::icon icon="heroicon-o-photo" class="h-5 w-5" />
                </span>
                <span class="admin-kpi-body">
                    <span class="admin-kpi-label">Banner aktif</span>
                    <strong class="admin-kpi-value">{{ $stats['active_banners'] }}</strong>
                    <span class="admin-kpi-note">hanya yang pertama tampil di beranda</span>
                </span>
                <x-filament::icon icon="heroicon-o-arrow-up-right" class="admin-kpi-arrow" />
            </a>

            <a href="{{ $urls['seasons'] }}" class="admin-kpi">
                <span class="admin-kpi-icon is-mist">
                    <x-filament::icon icon="heroicon-o-calendar-days" class="h-5 w-5" />
                </span>
                <span class="admin-kpi-body">
                    <span class="admin-kpi-label">Musim berjalan</span>
                    <strong class="admin-kpi-value">{{ $stats['current_seasons'] }}</strong>
                    <span class="admin-kpi-note">{{ $stats['flagged_seasons'] }} ditandai aktif</span>
                </span>
                <x-filament::icon icon="heroicon-o-arrow-up-right" class="admin-kpi-arrow" />
            </a>
        </div>

        <div class="admin-dashboard-grid">
            <section class="admin-panel admin-panel-wide">
                <div class="admin-panel-heading">
                    <div>
                        <p class="admin-eyebrow">Jadwal</p>
                        <h3>Musim mendatang</h3>
                    </div>
                    <a href="{{ $urls['calendar'] }}" class="admin-link">Kalender</a>
                </div>

                @forelse ($upcomingSeasons as $season)
                    <a
                        href="{{ \App\Filament\Resources\SeasonalSegments\SeasonalSegmentResource::getUrl('edit', ['record' => $season]) }}"
                        class="admin-season-card"
                    >
                        <span class="admin-season-card-date">
                            <strong>{{ $season->starts_at?->translatedFormat('d') }}</strong>
                            <span>{{ $season->starts_at?->translatedFormat('M') }}</span>
                        </span>
                        <span class="min-w-0 flex-1">
                            <span class="admin-season-name">{{ $season->label }}</span>
                            <span class="admin-season-date">{{ $season->periodLabel() }}</span>
                        </span>
                        <x-filament::badge :color="$season->statusColor()" size="sm">
                            {{ $season->statusLabel() }}
                        </x-filament::badge>
                    </a>
                @empty
                    <p class="admin-empty">Belum ada musim yang dijadwalkan.</p>
                @endforelse
            </section>

            <div class="admin-dashboard-side">
                <section class="admin-panel">
                    <div class="admin-panel-heading">
                        <div>
                            <p class="admin-eyebrow">Pintasan</p>
                            <h3>Aksi cepat</h3>
                        </div>
                    </div>

                    <div class="admin-quick-actions">
                        <a href="{{ $urls['banners'] }}" class="admin-quick-action">
                            <x-filament::icon icon="heroicon-o-photo" class="h-4 w-4" />
                            Kelola banner
                        </a>
                        <a href="{{ $urls['services'] }}" class="admin-quick-action">
                            <x-filament::icon icon="heroicon-o-briefcase" class="h-4 w-4" />
                            Kelola layanan
                        </a>
                        <a href="{{ $urls['seasons'] }}" class="admin-quick-action">
                            <x-filament::icon icon="heroicon-o-calendar-days" class="h-4 w-4" />
                            Kelola musim
                        </a>
                        <a href="{{ $urls['portfolio'] }}" class="admin-quick-action">
                            <x-filament::icon icon="heroicon-o-squares-2x2" class="h-4 w-4" />
                            Kelola portofolio
                        </a>
                        <a href="{{ $urls['posts'] }}" class="admin-quick-action">
                            <x-filament::icon icon="heroicon-o-newspaper" class="h-4 w-4" />
                            Kelola artikel
                        </a>
                    </div>
                </section>
            </div>
        </div>
    </div>
</x-filament-panels::page>
