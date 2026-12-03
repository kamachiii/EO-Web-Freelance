<?php

namespace App\Support;

use GdImage;
use Throwable;

/**
 * Mengecilkan dan mengubah foto unggahan menjadi WebP memakai GD, supaya
 * foto 5-8 MB dari ponsel tidak membebani halaman. Bekerja pada isi berkas
 * (bukan path) agar mudah diuji dan dipakai ulang oleh unggahan admin maupun
 * perintah `images:optimize`.
 */
final class ImageOptimizer
{
    public const MAX_EDGE = 1600;

    public const QUALITY = 82;

    /** Foto di atas batas piksel ini tidak diproses supaya memori server aman. */
    private const MAX_PIXELS = 50_000_000;

    public static function isAvailable(): bool
    {
        return function_exists('imagecreatefromstring')
            && function_exists('imagewebp')
            && (gd_info()['WebP Support'] ?? false);
    }

    /**
     * Kembalikan isi WebP hasil kompres, atau null bila foto harus dipakai apa
     * adanya: GD tidak tersedia, format tidak terbaca, terlalu besar untuk
     * diproses, atau hasilnya justru tidak lebih kecil dari aslinya.
     */
    public static function optimize(string $binary, int $maxEdge = self::MAX_EDGE, int $quality = self::QUALITY): ?string
    {
        if (! self::isAvailable()) {
            return null;
        }

        $info = @getimagesizefromstring($binary);

        if ($info === false || $info[0] * $info[1] > self::MAX_PIXELS) {
            return null;
        }

        try {
            $image = @imagecreatefromstring($binary);

            if (! $image instanceof GdImage) {
                return null;
            }

            $image = self::orient($image, $binary);
            $image = self::fit($image, $maxEdge);

            imagepalettetotruecolor($image);
            imagealphablending($image, false);
            imagesavealpha($image, true);

            ob_start();
            imagewebp($image, null, $quality);
            $webp = (string) ob_get_clean();
        } catch (Throwable) {
            if (ob_get_level() > 0) {
                ob_end_clean();
            }

            return null;
        }

        $resized = isset($info[0]) && max($info[0], $info[1]) > $maxEdge;

        // Foto kecil yang sudah efisien tidak perlu diganti hasil yang lebih besar.
        if ($webp === '' || (! $resized && strlen($webp) >= strlen($binary))) {
            return null;
        }

        return $webp;
    }

    /**
     * Putar foto sesuai orientasi EXIF; foto ponsel sering disimpan miring
     * dengan penanda rotasi yang hilang saat dikodekan ulang.
     */
    private static function orient(GdImage $image, string $binary): GdImage
    {
        if (! function_exists('exif_read_data')) {
            return $image;
        }

        $exif = @exif_read_data('data://image/jpeg;base64,'.base64_encode($binary));
        $angle = match ($exif['Orientation'] ?? 1) {
            3 => 180,
            6 => -90,
            8 => 90,
            default => 0,
        };

        if ($angle === 0) {
            return $image;
        }

        return imagerotate($image, $angle, 0) ?: $image;
    }

    private static function fit(GdImage $image, int $maxEdge): GdImage
    {
        $width = imagesx($image);
        $height = imagesy($image);

        if (max($width, $height) <= $maxEdge) {
            return $image;
        }

        $scale = $maxEdge / max($width, $height);
        $scaled = imagescale($image, max(1, (int) round($width * $scale)), max(1, (int) round($height * $scale)), IMG_BICUBIC);

        return $scaled ?: $image;
    }
}
