<?php

namespace App\Models;

use App\Models\Concerns\DeletesReplacedFiles;
use App\Support\Versioned;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

#[Fillable(['name', 'slug', 'excerpt', 'description', 'activities', 'duration', 'capacity', 'location', 'image_path', 'image_alt', 'sort_order', 'is_active'])]
class Service extends Model
{
    use DeletesReplacedFiles;

    protected static function fileFields(): array
    {
        return ['image_path' => 'media'];
    }

    public function galleryPhotos(): HasMany
    {
        return $this->hasMany(GalleryPhoto::class);
    }

    /**
     * Foto bawaan di public/images/services diawali "images/" dan tidak disentuh.
     */
    protected static function isReplaceableFile(string $field, string $path): bool
    {
        return ! str_starts_with($path, 'images/');
    }

    /**
     * URL foto layanan: unggahan admin dulu, lalu foto bawaan berbasis slug.
     */
    public function imageUrl(): ?string
    {
        if ($this->image_path) {
            return str_starts_with($this->image_path, 'images/')
                ? Versioned::asset($this->image_path)
                : Storage::disk('media')->url($this->image_path);
        }

        $fallback = config('site.service_images.'.$this->slug.'.file');

        return $fallback ? Versioned::asset($fallback) : null;
    }

    /**
     * Srcset hanya untuk foto bawaan yang punya varian lebih kecil. Lebar
     * variannya dicatat di config('site.service_images') supaya disk tidak
     * diperiksa di setiap render. Foto unggahan admin dipakai apa adanya
     * supaya tidak menunjuk file yang tidak ada.
     */
    public function imageSrcset(): ?string
    {
        // Foto unggahan admin tidak punya varian; foto bawaan diawali "images/".
        if ($this->image_path && ! str_starts_with($this->image_path, 'images/')) {
            return null;
        }

        $file = $this->image_path ?: config('site.service_images.'.$this->slug.'.file');
        $widths = config('site.service_images.'.$this->slug.'.variants', []);

        if (! $file || ! str_ends_with($file, '.webp') || $widths === []) {
            return null;
        }

        $candidates = [];

        foreach ($widths as $width) {
            $candidates[] = Versioned::asset(substr($file, 0, -5)."-{$width}.webp").' '.$width.'w';
        }

        $candidates[] = Versioned::asset($file).' 800w';

        return implode(', ', $candidates);
    }

    /**
     * Rincian program yang tampil di halaman detail: durasi, kapasitas, dan
     * lokasi hanya ikut jika sudah diisi.
     *
     * @return array<string, string>
     */
    public function programFacts(): array
    {
        return array_filter([
            'Durasi' => $this->duration,
            'Kapasitas' => $this->capacity,
            'Lokasi' => $this->location,
        ], filled(...));
    }

    public function hasProgramDetails(): bool
    {
        return filled($this->activities) || $this->programFacts() !== [];
    }

    public function imageAlt(): string
    {
        return $this->image_alt
            ?: config('site.service_images.'.$this->slug.'.alt')
            ?: $this->name;
    }

    /**
     * Layanan yang tampil ke pengunjung, urut sesuai sort_order.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name');
    }

    /**
     * URL detail layanan memakai slug.
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'activities' => 'array',
            'is_active' => 'boolean',
        ];
    }
}
