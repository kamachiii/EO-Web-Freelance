<?php

namespace App\Models;

use App\Support\SeasonTheme;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

#[Fillable([
    'name',
    'label',
    'theme',
    'theme_intensity',
    'period',
    'starts_at',
    'ends_at',
    'internal_notes',
    'hero_subheadline',
    'spotlight_title',
    'spotlight_description',
    'audiences',
    'cta_label',
    'whatsapp_message',
    'featured_service_ids',
    'priority',
    'sort_order',
    'is_active',
])]
class SeasonalSegment extends Model
{
    /**
     * Segmen yang boleh ditampilkan ke pengunjung.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query
            ->where('is_active', true)
            ->orderBy('sort_order');
    }

    /**
     * Satu musim yang sedang berjalan pada tanggal tertentu.
     * Prioritas terbesar menang, lalu tanggal mulai terbaru, lalu id terbaru.
     */
    public function scopeCurrent(Builder $query, ?CarbonInterface $date = null): Builder
    {
        // Kolom tanggal dibandingkan dengan batas hari penuh (bukan whereDate)
        // agar indeks dipakai di MySQL dan hasilnya sama di SQLite yang menyimpan
        // jam 00:00:00.
        $day = $date ?? now();
        $startOfDay = $day->copy()->startOfDay()->toDateTimeString();
        $endOfDay = $day->copy()->endOfDay()->toDateTimeString();

        return $query
            ->where('is_active', true)
            ->where(function (Builder $query) use ($endOfDay): void {
                $query->whereNull('starts_at')
                    ->orWhere('starts_at', '<=', $endOfDay);
            })
            ->where(function (Builder $query) use ($startOfDay): void {
                $query->whereNull('ends_at')
                    ->orWhere('ends_at', '>=', $startOfDay);
            })
            ->orderByDesc('priority')
            ->orderByDesc('starts_at')
            ->orderByDesc('id');
    }

    /**
     * Segmen yang beririsan dengan rentang tanggal tertentu. Batas yang kosong
     * berarti terbuka: `starts_at` kosong sudah dimulai, `ends_at` kosong belum
     * berakhir. Keduanya kosong berarti berjalan tanpa batas.
     */
    public function scopeOverlapping(Builder $query, CarbonInterface $start, CarbonInterface $end): Builder
    {
        return $query
            ->where(function (Builder $query) use ($end): void {
                $query->whereNull('starts_at')
                    ->orWhere('starts_at', '<=', $end->copy()->endOfDay()->toDateTimeString());
            })
            ->where(function (Builder $query) use ($start): void {
                $query->whereNull('ends_at')
                    ->orWhere('ends_at', '>=', $start->copy()->startOfDay()->toDateTimeString());
            });
    }

    /**
     * Status untuk badge admin.
     */
    public function status(): string
    {
        if (! $this->is_active) {
            return 'inactive';
        }

        $today = now()->toDateString();

        if ($this->starts_at && $this->starts_at->toDateString() > $today) {
            return 'scheduled';
        }

        if ($this->ends_at && $this->ends_at->toDateString() < $today) {
            return 'finished';
        }

        return 'active';
    }

    public function statusLabel(): string
    {
        return match ($this->status()) {
            'scheduled' => 'Terjadwal',
            'finished' => 'Selesai',
            'active' => 'Aktif',
            default => 'Nonaktif',
        };
    }

    public function statusColor(): string
    {
        return match ($this->status()) {
            'scheduled' => 'info',
            'finished' => 'gray',
            'active' => 'success',
            default => 'gray',
        };
    }

    /**
     * Label tanggal yang dipakai di tabel dan kalender.
     */
    public function dateRangeLabel(): ?string
    {
        if ($this->starts_at && $this->ends_at) {
            return $this->starts_at->translatedFormat('d M Y').' – '.$this->ends_at->translatedFormat('d M Y');
        }

        if ($this->starts_at) {
            return 'Mulai '.$this->starts_at->translatedFormat('d M Y');
        }

        if ($this->ends_at) {
            return 'Sampai '.$this->ends_at->translatedFormat('d M Y');
        }

        return null;
    }

    /**
     * Label periode yang tampil ke admin dan pengunjung. Label manual dari
     * admin menang; rentang tanggal menjadi fallback otomatis.
     */
    public function periodLabel(): string
    {
        return $this->period ?: $this->dateRangeLabel() ?: 'Tanpa tanggal';
    }

    /**
     * Judul band sorotan. Fallback ke label publik.
     */
    public function spotlightTitle(): string
    {
        return $this->spotlight_title ?: $this->label;
    }

    /**
     * Deskripsi band sorotan. Hanya memakai kolom publik; catatan internal
     * tidak pernah menjadi fallback.
     */
    public function spotlightDescription(): ?string
    {
        return $this->spotlight_description ?: null;
    }

    /**
     * Musim aktif lain yang rentang tanggalnya bertumpuk. Dipakai untuk
     * peringatan admin, bukan untuk memblokir penyimpanan. Musim tanpa tanggal
     * dianggap berjalan tanpa batas, sehingga bertumpuk dengan semua musim.
     *
     * @return Collection<int, self>
     */
    public function conflictingSegments(): Collection
    {
        $start = $this->starts_at ?? Carbon::create(1900, 1, 1);
        $end = $this->ends_at ?? Carbon::create(2999, 12, 31);

        return static::query()
            ->whereKeyNot($this->getKey())
            ->where('is_active', true)
            ->overlapping($start, $end)
            ->orderByDesc('priority')
            ->orderByDesc('starts_at')
            ->get();
    }

    /**
     * Siapa yang cocok memakai momen ini (kantor, guru, jamaah masjid, dan seterusnya).
     *
     * @return array<int, string>
     */
    public function audienceList(): array
    {
        return collect($this->audiences ?? [])
            ->map(fn (mixed $item): string => trim((string) $item))
            ->filter()
            ->unique()
            ->take(6)
            ->values()
            ->all();
    }

    /**
     * Intensitas dekorasi yang sah; nilai asing dianggap "halus".
     */
    public function themeIntensity(): string
    {
        return in_array($this->theme_intensity, [
            SeasonTheme::INTENSITY_FULL,
            SeasonTheme::INTENSITY_SUBTLE,
            SeasonTheme::INTENSITY_OFF,
        ], true) ? $this->theme_intensity : SeasonTheme::INTENSITY_SUBTLE;
    }

    /**
     * Musim ini punya tema dekorasi yang boleh tampil.
     */
    public function hasTheme(): bool
    {
        return SeasonTheme::isValid($this->theme)
            && $this->themeIntensity() !== SeasonTheme::INTENSITY_OFF;
    }

    public function hasFullTheme(): bool
    {
        return $this->hasTheme() && $this->themeIntensity() === SeasonTheme::INTENSITY_FULL;
    }

    /**
     * Tautan ke form Kontak dengan kebutuhan awal dan momen sudah terisi.
     */
    public function contactUrl(): string
    {
        return route('contact', ['musim' => $this->id]).'#formulir';
    }

    /**
     * Label tombol utama. Fallback ke teks bawaan situs.
     */
    public function ctaLabel(): string
    {
        return $this->cta_label ?: 'Konsultasi Gratis Sekarang';
    }

    /**
     * Program unggulan sesuai urutan ID di JSON. Hanya layanan aktif yang dipakai.
     *
     * @return Collection<int, Service>
     */
    public function featuredServices(): Collection
    {
        $ids = collect($this->featured_service_ids ?? [])
            ->map(fn (mixed $id): int => (int) $id)
            ->filter()
            ->unique()
            ->take(6)
            ->values();

        if ($ids->isEmpty()) {
            return collect();
        }

        $services = Service::active()
            ->whereIn('id', $ids)
            ->get()
            ->keyBy('id');

        return $ids
            ->map(fn (int $id): ?Service => $services->get($id))
            ->filter()
            ->values();
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'starts_at' => 'date',
            'ends_at' => 'date',
            'is_active' => 'boolean',
            'priority' => 'integer',
            'featured_service_ids' => 'array',
            'audiences' => 'array',
        ];
    }
}
