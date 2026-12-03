<?php

namespace App\Http\Controllers;

use App\Models\GalleryPhoto;
use App\Models\Service;
use App\Support\PublicNavigation;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function __invoke(Request $request): View
    {
        abort_unless(PublicNavigation::gallery(), 404);

        // Hanya layanan yang punya foto aktif yang muncul sebagai filter.
        $services = Service::active()
            ->whereHas('galleryPhotos', fn ($query) => $query->where('is_active', true))
            ->get();

        $current = $services->firstWhere('slug', $request->query('layanan'));

        $photos = GalleryPhoto::active()
            ->when($current, fn ($query) => $query->where('service_id', $current->getKey()))
            ->get();

        return view('gallery', [
            'photos' => $photos,
            'services' => $services,
            'current' => $current,
            'seo' => config('site.seo.gallery'),
        ]);
    }
}
