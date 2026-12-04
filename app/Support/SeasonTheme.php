<?php

namespace App\Support;

/**
 * Daftar tema tampilan musiman. Warna dan ornamen tiap tema ada di
 * resources/css/app.css (data-season-theme) dan components/season-ornament.
 */
final class SeasonTheme
{
    public const INTENSITY_FULL = 'penuh';

    public const INTENSITY_SUBTLE = 'halus';

    public const INTENSITY_OFF = 'mati';

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        return [
            'natal' => 'Natal',
            'ramadan' => 'Ramadan & Lebaran',
            'agustus' => '17 Agustus',
            'tahun-baru' => 'Tahun Baru',
            'imlek' => 'Tahun Baru Imlek',
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function intensities(): array
    {
        return [
            self::INTENSITY_SUBTLE => 'Halus: bilah pengumuman, warna aksen, satu ornamen di hero',
            self::INTENSITY_FULL => 'Penuh: ditambah untaian ornamen dan gerak lembut',
            self::INTENSITY_OFF => 'Mati: tanpa dekorasi, hanya teks sorotan',
        ];
    }

    public static function isValid(?string $theme): bool
    {
        return $theme !== null && array_key_exists($theme, self::options());
    }

    public static function label(?string $theme): ?string
    {
        return self::options()[$theme] ?? null;
    }
}
