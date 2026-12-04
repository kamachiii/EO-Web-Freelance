<?php

namespace App\Support;

use App\Models\ThemePreset;
use Illuminate\Support\Facades\Schema;

/**
 * Pintu tunggal ke tema musiman. Preset (nama, warna, set ornamen) disimpan
 * di tabel theme_presets dan diubah admin; gambar ornamennya ada di
 * resources/views/season/{ornaments,strips}. Hasil query disimpan selama
 * satu request.
 */
final class SeasonTheme
{
    public const INTENSITY_FULL = 'penuh';

    public const INTENSITY_SUBTLE = 'halus';

    public const INTENSITY_OFF = 'mati';

    /** @var array<string, array<string, mixed>>|null */
    private static ?array $presets = null;

    /**
     * @return array<string, array<string, mixed>>
     */
    public static function all(): array
    {
        if (self::$presets !== null) {
            return self::$presets;
        }

        if (! Schema::hasTable('theme_presets')) {
            return self::$presets = [];
        }

        return self::$presets = ThemePreset::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->keyBy('key')
            ->map(fn (ThemePreset $preset): array => $preset->only(['key', 'name', 'hint', 'bar', 'gold', 'c1', 'c2', 'c3', 'ornament', 'strip']))
            ->all();
    }

    /**
     * Buang hasil query yang tersimpan (dipanggil saat preset berubah).
     */
    public static function flush(): void
    {
        self::$presets = null;
    }

    /**
     * Set ornamen gantung di hero yang tersedia untuk dipilih admin.
     *
     * @return array<string, string>
     */
    public static function ornamentChoices(): array
    {
        return [
            'natal' => 'Bola gantung',
            'ramadan' => 'Lentera dan bulan sabit',
            'agustus' => 'Bunting bendera',
            'tahun-baru' => 'Kilau bintang',
            'imlek' => 'Lampion',
        ];
    }

    /**
     * Pola untaian di bawah bilah musim (intensitas penuh).
     *
     * @return array<string, string>
     */
    public static function stripChoices(): array
    {
        return [
            'natal' => 'Untaian bola',
            'ramadan' => 'Berlian hijau-emas',
            'agustus' => 'Segitiga merah putih',
            'tahun-baru' => 'Bintang berkilau',
            'imlek' => 'Lampion kecil',
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        return array_map(fn (array $preset): string => $preset['name'], self::all());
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
     * @return array<string, mixed>|null
     */
    public static function preset(?string $theme): ?array
    {
        return $theme === null ? null : (self::all()[$theme] ?? null);
    }

    public static function isValid(?string $theme): bool
    {
        return self::preset($theme) !== null;
    }

    public static function label(?string $theme): ?string
    {
        return self::preset($theme)['name'] ?? null;
    }

    public static function ornament(?string $theme): ?string
    {
        $name = self::preset($theme)['ornament'] ?? null;

        return array_key_exists((string) $name, self::ornamentChoices()) ? $name : null;
    }

    public static function strip(?string $theme): ?string
    {
        $name = self::preset($theme)['strip'] ?? null;

        return array_key_exists((string) $name, self::stripChoices()) ? $name : null;
    }

    public static function isHex(mixed $value): bool
    {
        return is_string($value) && preg_match('/^#[0-9a-fA-F]{6}$/', $value) === 1;
    }

    /**
     * Nilai atribut style untuk <html>: warna preset jadi variabel --season-*
     * yang dibaca app.css. Warna yang bukan hex enam digit dilewati supaya
     * isi database tidak bisa menyuntik CSS.
     */
    public static function cssVariables(?string $theme): string
    {
        $preset = self::preset($theme);

        if ($preset === null) {
            return '';
        }

        return collect(['bar', 'gold', 'c1', 'c2', 'c3'])
            ->filter(fn (string $key): bool => self::isHex($preset[$key] ?? null))
            ->map(fn (string $key): string => '--season-'.$key.':'.$preset[$key])
            ->implode(';');
    }
}
