<?php

namespace App\Support;

final class Versioned
{
    /**
     * @var array<string, int|false>
     */
    private static array $versions = [];

    /**
     * URL aset di folder public dengan penanda versi dari waktu ubah file,
     * jadi mengganti foto yang namanya sama langsung menembus cache browser
     * dan CDN.
     */
    public static function asset(string $path): string
    {
        $version = self::$versions[$path] ??= @filemtime(public_path($path));

        return asset($path).($version ? '?v='.$version : '');
    }
}
