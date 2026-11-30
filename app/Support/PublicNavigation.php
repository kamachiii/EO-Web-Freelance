<?php

namespace App\Support;

use App\Models\Package;
use App\Models\PortfolioItem;
use App\Models\Post;

/**
 * Menentukan tautan publik yang layak ditampilkan. Fitur hanya muncul jika
 * flag di config aktif dan datanya benar-benar ada, sehingga tidak ada tautan
 * ke halaman kosong (docs/AGENTS.md bagian 8).
 */
final class PublicNavigation
{
    public static function portfolio(): bool
    {
        return (bool) config('site.features.portfolio')
            && PortfolioItem::query()->active()->exists();
    }

    public static function posts(): bool
    {
        return (bool) config('site.features.blog')
            && Post::query()->published()->exists();
    }

    public static function packages(): bool
    {
        return (bool) config('site.features.packages')
            && Package::query()->active()->exists();
    }
}
