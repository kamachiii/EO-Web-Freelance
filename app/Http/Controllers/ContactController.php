<?php

namespace App\Http\Controllers;

use App\Models\SeasonalSegment;
use App\Models\Service;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function __invoke(Request $request): View
    {
        // Halaman detail layanan menautkan ke form dengan ?service=slug,
        // supaya pilihan layanan langsung terisi.
        $slug = $request->query('service');
        $selectedService = is_string($slug)
            ? Service::active()->where('slug', $slug)->first()
            : null;

        // Tombol sorotan musim menautkan ke form dengan ?musim=id: kebutuhan awal
        // dan momennya langsung terisi. Hanya musim aktif yang dipakai.
        $season = $request->integer('musim') > 0
            ? SeasonalSegment::query()->where('is_active', true)->find($request->integer('musim'))
            : null;

        return view('contact', [
            'services' => Service::active()->get(),
            'selectedServiceId' => $selectedService?->id,
            'season' => $season,
            'seo' => config('site.seo.contact'),
        ]);
    }
}
