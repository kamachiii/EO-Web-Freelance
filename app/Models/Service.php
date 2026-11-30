<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

#[Fillable(['name', 'slug', 'excerpt', 'description', 'image_path', 'image_alt', 'sort_order', 'is_active'])]
class Service extends Model
{
    /**
     * Hapus foto unggahan lama saat diganti atau layanan dihapus. Foto bawaan
     * di public/images/services tidak disentuh.
     */
    protected static function booted(): void
    {
        static::updated(function (Service $service): void {
            $old = $service->getOriginal('image_path');

            if ($old && $old !== $service->image_path && ! str_starts_with($old, 'images/')) {
                Storage::disk('media')->delete($old);
            }
        });

        static::deleted(function (Service $service): void {
            if ($service->image_path && ! str_starts_with($service->image_path, 'images/')) {
                Storage::disk('media')->delete($service->image_path);
            }
        });
    }

    /**
     * URL foto layanan: unggahan admin dulu, lalu foto bawaan berbasis slug.
     */
    public function imageUrl(): ?string
    {
        if ($this->image_path) {
            return str_starts_with($this->image_path, 'images/')
                ? asset($this->image_path)
                : Storage::disk('media')->url($this->image_path);
        }

        $fallback = config('site.service_images.'.$this->slug.'.file');

        return $fallback ? asset($fallback) : null;
    }

    /**
     * Srcset hanya untuk foto bawaan yang punya varian lebih kecil. Foto
     * unggahan admin dipakai apa adanya supaya tidak menunjuk file yang tidak ada.
     */
    public function imageSrcset(): ?string
    {
        // Foto unggahan admin tidak punya varian; foto bawaan diawali "images/".
        if ($this->image_path && ! str_starts_with($this->image_path, 'images/')) {
            return null;
        }

        $file = $this->image_path ?: config('site.service_images.'.$this->slug.'.file');

        if (! $file || ! str_ends_with($file, '.webp')) {
            return null;
        }

        $candidates = [];

        foreach (['-480' => 480, '-720' => 720] as $suffix => $width) {
            $variant = preg_replace('/\.webp$/', $suffix.'.webp', $file);

            if (is_string($variant) && file_exists(public_path($variant))) {
                $candidates[] = asset($variant).' '.$width.'w';
            }
        }

        $candidates[] = asset($file).' 800w';

        return implode(', ', $candidates);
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
     * URL detail layanan memakai slug (docs/AGENTS.md bagian 10).
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }
}
