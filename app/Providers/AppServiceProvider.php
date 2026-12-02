<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->lockPublicUrl();
    }

    /**
     * Di produksi, canonical, sitemap, robots.txt, dan tautan reset password
     * memakai APP_URL, bukan header Host dari request. Tanpa ini, Host palsu
     * atau alamat lain yang menunjuk ke hosting (www, IP, domain sementara)
     * membuat canonical dan sitemap menunjuk ke alamat itu.
     */
    private function lockPublicUrl(): void
    {
        $url = config('app.url');

        if (! $this->app->isProduction() || blank($url)) {
            return;
        }

        URL::forceRootUrl($url);

        if (str_starts_with($url, 'https://')) {
            URL::forceScheme('https');
        }
    }
}
