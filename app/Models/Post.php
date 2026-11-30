<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

/**
 * Artikel blog. Draft dan artikel tanpa tanggal terbit tidak tampil.
 */
#[Fillable(['title', 'slug', 'excerpt', 'body', 'cover_image', 'published_at', 'is_published'])]
class Post extends Model
{
    /**
     * Artikel yang sudah terbit dan boleh dibaca pengunjung.
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query
            ->where('is_published', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->latest('published_at');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Hapus sampul lama saat diganti atau artikel dihapus, supaya unggahan
     * tidak menumpuk di disk media.
     */
    protected static function booted(): void
    {
        static::updated(function (Post $post): void {
            $old = $post->getOriginal('cover_image');

            if ($old && $old !== $post->cover_image) {
                Storage::disk('media')->delete($old);
            }
        });

        static::deleted(function (Post $post): void {
            if ($post->cover_image) {
                Storage::disk('media')->delete($post->cover_image);
            }
        });
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'is_published' => 'boolean',
        ];
    }
}
