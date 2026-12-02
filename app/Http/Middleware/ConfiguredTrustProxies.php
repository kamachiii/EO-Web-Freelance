<?php

namespace App\Http\Middleware;

use App\Support\TrustedProxies;
use Illuminate\Http\Middleware\TrustProxies;

/**
 * Proxy tepercaya dibaca dari config pada setiap request. Membaca env()
 * di bootstrap/app.php terlalu awal: file .env belum dimuat, sehingga
 * TRUSTED_PROXIES yang hanya ada di .env diabaikan dan URL aset memakai
 * http di belakang Cloudflare atau tunnel.
 */
class ConfiguredTrustProxies extends TrustProxies
{
    /**
     * @return string|array<int, string>|null
     */
    protected function proxies(): string|array|null
    {
        return TrustedProxies::parse((string) config('app.trusted_proxies'));
    }
}
