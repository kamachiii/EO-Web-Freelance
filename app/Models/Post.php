<?php

namespace App\Models;

use App\Models\Concerns\DeletesReplacedFiles;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * Artikel blog. Draft dan artikel tanpa tanggal terbit tidak tampil.
 */
#[Fillable(['title', 'slug', 'excerpt', 'body', 'cover_image', 'published_at', 'is_published'])]
class Post extends Model
{
    use DeletesReplacedFiles;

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

    protected static function fileFields(): array
    {
        return ['cover_image' => 'media'];
    }

    /**
     * Artikel yang dinyatakan terbit tanpa tanggal langsung mendapat tanggal
     * sekarang; tanpa tanggal, scope `published` menyembunyikannya dan klien
     * mengira artikelnya sudah tayang.
     */
    protected static function booted(): void
    {
        static::saving(function (Post $post): void {
            if ($post->is_published && $post->published_at === null) {
                $post->published_at = now();
            }
        });
    }

    /**
     * Isi artikel dari Markdown menjadi HTML. HTML mentah dibuang dan tautan
     * berbahaya (javascript:) ditolak, jadi aman ditampilkan tanpa escape.
     */
    public function bodyHtml(): string
    {
        return Str::markdown((string) $this->body, [
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
            'renderer' => ['soft_break' => "<br>\n"],
        ]);
    }

    /**
     * Isi artikel tanpa markup, untuk deskripsi meta dan data terstruktur.
     */
    public function plainText(): string
    {
        return str(strip_tags($this->bodyHtml()))->squish()->toString();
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
