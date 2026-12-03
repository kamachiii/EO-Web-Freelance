<?php

namespace App\Support;

use App\Models\GalleryPhoto;
use App\Models\Package;
use App\Models\PortfolioItem;
use App\Models\Post;

/**
 * Menentukan tautan publik yang layak ditampilkan. Fitur hanya muncul jika
 * flag di config aktif dan datanya benar-benar ada, sehingga tidak ada tautan
 * ke halaman kosong.
 */
final class PublicNavigation
{
    public static function portfolio(): bool
    {
        return (bool) config('site.features.portfolio')
            && PortfolioItem::query()->active()->exists();
    }

    public static function gallery(): bool
    {
        return (bool) config('site.features.gallery')
            && GalleryPhoto::query()->active()->exists();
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

    /**
     * Menu header.
     *
     * @return array<int, array{label: string, route: string, pattern: string, active: bool}>
     */
    public static function header(): array
    {
        return self::compose(withSupporting: false, withPackages: false);
    }

    /**
     * Menu footer: sama dengan header ditambah layanan pendukung dan paket.
     *
     * @return array<int, array{label: string, route: string, pattern: string, active: bool}>
     */
    public static function footer(): array
    {
        return self::compose(withSupporting: true, withPackages: true);
    }

    /**
     * @return array<int, array{label: string, route: string, pattern: string, active: bool}>
     */
    private static function compose(bool $withSupporting, bool $withPackages): array
    {
        $items = [
            ['label' => 'Beranda', 'route' => 'home', 'pattern' => 'home'],
            ['label' => 'Tentang', 'route' => 'about', 'pattern' => 'about'],
            ['label' => 'Layanan', 'route' => 'services.index', 'pattern' => 'services.*'],
        ];

        if ($withSupporting) {
            $items[] = ['label' => 'Layanan Pendukung', 'route' => 'supporting-services.index', 'pattern' => 'supporting-services.*'];
        }

        if (self::portfolio()) {
            $items[] = ['label' => 'Portofolio', 'route' => 'portfolio.index', 'pattern' => 'portfolio.*'];
        }

        if (self::gallery()) {
            $items[] = ['label' => 'Galeri', 'route' => 'gallery.index', 'pattern' => 'gallery.*'];
        }

        if (self::posts()) {
            $items[] = ['label' => 'Artikel', 'route' => 'posts.index', 'pattern' => 'posts.*'];
        }

        if ($withPackages && self::packages()) {
            $items[] = ['label' => 'Paket', 'route' => 'packages.index', 'pattern' => 'packages.*'];
        }

        $items[] = ['label' => 'Kontak', 'route' => 'contact', 'pattern' => 'contact*'];

        return array_map(
            fn (array $item): array => [...$item, 'active' => request()->routeIs($item['pattern'])],
            $items,
        );
    }
}
