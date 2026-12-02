<?php

namespace App\Support;

use Illuminate\Support\Facades\Vite;
use Throwable;

final class FontPreload
{
    /**
     * Font di atas lipatan layar: judul (Montserrat 700) dan isi (Inter 400).
     * Dimuat lebih awal supaya teks tidak berganti font setelah halaman tampil.
     */
    private const FONTS = [
        'node_modules/@fontsource/montserrat/files/montserrat-latin-700-normal.woff2',
        'node_modules/@fontsource/inter/files/inter-latin-400-normal.woff2',
    ];

    /**
     * @return array<int, string>
     */
    public static function urls(): array
    {
        // Server dev Vite memakai origin lain yang tidak diizinkan CSP font-src.
        if (Vite::isRunningHot()) {
            return [];
        }

        try {
            return array_map(fn (string $font): string => Vite::asset($font), self::FONTS);
        } catch (Throwable) {
            // Manifest tanpa entri font tidak boleh merusak halaman.
            return [];
        }
    }
}
