<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;

class ServiceDetailController extends Controller
{
    public function __invoke(Service $service): View
    {
        abort_unless($service->is_active, 404);

        $description = $service->description ?: $service->excerpt;
        $callToAction = ' Konsultasi gratis dan minta penawaran melalui WhatsApp.';

        return view('services.show', [
            'service' => $service,
            'galleryPhotos' => config('site.features.gallery')
                ? $service->galleryPhotos()->active()->with('service')->get()
                : collect(),
            'otherServices' => Service::active()->whereKeyNot($service->getKey())->get(),
            'seo' => [
                'title' => $service->name.' | EO Bogor | MR Global',
                // Deskripsi meta dijaga di bawah 160 karakter; ajakan WhatsApp selalu utuh.
                'description' => Str::limit(
                    str($description)->squish()->toString(),
                    158 - strlen($callToAction),
                    '...',
                    preserveWords: true,
                ).$callToAction,
            ],
        ]);
    }
}
