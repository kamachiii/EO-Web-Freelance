<?php

namespace App\Support;

/**
 * Mengubah isi TRUSTED_PROXIES menjadi nilai yang diterima middleware
 * TrustProxies. Satu tempat supaya format env tidak tersebar di bootstrap.
 */
final class TrustedProxies
{
    /**
     * @return string|array<int, string>|null
     */
    public static function parse(?string $value): string|array|null
    {
        $value = trim((string) $value);

        if ($value === '') {
            return null;
        }

        if ($value === '*') {
            return '*';
        }

        $proxies = array_values(array_filter(
            array_map('trim', explode(',', $value)),
            fn (string $proxy): bool => $proxy !== '',
        ));

        return $proxies === [] ? null : $proxies;
    }
}
