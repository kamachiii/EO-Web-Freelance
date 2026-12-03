<?php

namespace App\Models;

use App\Models\Concerns\DeletesReplacedFiles;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

/**
 * Foto dokumentasi kegiatan. Hanya foto aktif yang tampil di situs.
 */
#[Fillable(['image', 'caption', 'alt', 'service_id', 'is_featured', 'is_active', 'sort_order'])]
class GalleryPhoto extends Model
{
    use DeletesReplacedFiles;

    public function scopeActive(Builder $query): Builder
    {
        return $query
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderByDesc('id');
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function url(): string
    {
        return Storage::disk('media')->url($this->image);
    }

    /**
     * Teks alternatif: isian admin, lalu keterangan, lalu kalimat umum.
     */
    public function altText(): string
    {
        return $this->alt ?: ($this->caption ?: 'Dokumentasi kegiatan MR Global Events & Solutions');
    }

    protected static function fileFields(): array
    {
        return ['image' => 'media'];
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }
}
