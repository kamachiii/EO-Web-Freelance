<?php

namespace App\Support;

final class PhoneNumber
{
    /**
     * Nomor dalam format wa.me (62812...), hanya angka. Kosong bila isian
     * tidak berisi angka sama sekali.
     */
    public static function forWhatsApp(?string $value): string
    {
        $digits = preg_replace('/\D+/', '', (string) $value) ?? '';

        if ($digits === '') {
            return '';
        }

        if (str_starts_with($digits, '00')) {
            return substr($digits, 2);
        }

        return str_starts_with($digits, '0') ? '62'.substr($digits, 1) : $digits;
    }
}
