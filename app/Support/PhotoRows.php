<?php

namespace App\Support;

/**
 * Membagi sejumlah foto ke baris-baris bergantian tiga dan dua foto supaya
 * susunan galeri berirama dan tidak pernah menyisakan ruang kosong. Satu foto
 * sendirian (hanya bila total foto satu) menjadi baris lebar penuh.
 */
final class PhotoRows
{
    /**
     * @return list<int> jumlah foto per baris, berurutan dari atas
     */
    public static function sizes(int $count, int $first = 3): array
    {
        $sizes = [];
        $next = $first === 2 ? 2 : 3;

        while ($count > 0) {
            $take = min($next, $count);

            // Hindari satu foto sendirian di baris terakhir kecuali memang hanya ada satu.
            if ($count - $take === 1) {
                $take = $take === 3 ? 2 : 3;
            }

            $sizes[] = $take;
            $count -= $take;
            $next = $next === 3 ? 2 : 3;
        }

        return $sizes;
    }
}
