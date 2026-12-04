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

    /**
     * @return array<string, string>
     */
    public static function intensityLabels(): array
    {
        return [
            self::INTENSITY_SUBTLE => 'Halus',
            self::INTENSITY_FULL => 'Penuh',
            self::INTENSITY_OFF => 'Mati',
        ];
    }

    /**
     * Warna tiap tema, sama dengan variabel --season-* di app.css. Dipakai
     * pratinjau kecil di pemilih tema admin; ornamen aslinya ada di situs.
     *
     * @return array<string, array{bar: string, gold: string, c1: string, c2: string, c3: string, hint: string}>
     */
    public static function palettes(): array
    {
        return [
            'natal' => ['bar' => '#7a1426', 'gold' => '#f2c14e', 'c1' => '#c8102e', 'c2' => '#1f7a4d', 'c3' => '#f2c14e', 'hint' => 'Bola dan untaian merah-hijau'],
            'ramadan' => ['bar' => '#0c4f3b', 'gold' => '#e8c158', 'c1' => '#0f7b5c', 'c2' => '#e8c158', 'c3' => '#0b4f3a', 'hint' => 'Lentera dan bulan sabit'],
            'agustus' => ['bar' => '#a50f27', 'gold' => '#ffffff', 'c1' => '#d2122e', 'c2' => '#ffffff', 'c3' => '#d2122e', 'hint' => 'Bunting merah putih'],
            'tahun-baru' => ['bar' => '#0b1d3d', 'gold' => '#e8c158', 'c1' => '#e8c158', 'c2' => '#ffffff', 'c3' => '#8fa9d6', 'hint' => 'Kilau emas di malam biru'],
            'imlek' => ['bar' => '#9c0f1b', 'gold' => '#f2c14e', 'c1' => '#c8102e', 'c2' => '#f2c14e', 'c3' => '#a8101c', 'hint' => 'Lampion merah dan emas'],
        ];
    }

    /**
     * Nilai atribut style untuk <html>: palet tema jadi variabel --season-*
     * yang dibaca app.css. Palet hanya hidup di palettes() di atas.
     */
    public static function cssVariables(?string $theme): string
    {
        $palette = self::palettes()[$theme] ?? null;

        if ($palette === null) {
            return '';
        }

        return collect($palette)
            ->except('hint')
            ->map(fn (string $value, string $key): string => '--season-'.$key.':'.$value)
            ->implode(';');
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
