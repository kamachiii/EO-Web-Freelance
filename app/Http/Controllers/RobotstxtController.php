<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

class RobotstxtController extends Controller
{
    /**
     * robots.txt memakai route agar alamat sitemap mengikuti domain situs.
     * Di produksi alamatnya dikunci ke APP_URL oleh AppServiceProvider
     * (docs/AGENTS.md bagian 2 dan 10).
     */
    public function __invoke(): Response
    {
        $lines = [
            'User-agent: *',
            'Disallow: /admin',
            '',
            'Sitemap: '.route('sitemap'),
            '',
        ];

        return response(implode("\n", $lines), 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }
}
