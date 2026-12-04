<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\GalleryPhoto;
use App\Models\SeasonalSegment;
use App\Models\Service;
use App\Models\Testimonial;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function __invoke(Request $request): View
    {
        $spotlight = null;
        $isSpotlightPreview = false;
        $previewId = $request->integer('preview');

        // Pratinjau hanya untuk admin atau lingkungan lokal.
        if ($previewId > 0 && (app()->environment('local') || $request->user()?->is_admin)) {
            $spotlight = SeasonalSegment::find($previewId);
            $isSpotlightPreview = $spotlight !== null;
        }

        if (! $spotlight && config('site.features.seasonal_spotlight', true)) {
            $spotlight = SeasonalSegment::current()->first();
        }

        $banners = Banner::active()->get();

        return view('home', [
            'banner' => $banners->first(),
            'banners' => $banners,
            'galleryPhotos' => config('site.features.gallery')
                ? GalleryPhoto::active()->with('service')->where('is_featured', true)->limit(5)->get()
                : collect(),
            'services' => Service::active()->get(),
            'spotlight' => $spotlight,
            'spotlightServices' => $spotlight?->featuredServices() ?? collect(),
            'isSpotlightPreview' => $isSpotlightPreview,
            'testimonials' => config('site.features.testimonials')
                ? Testimonial::active()->get()
                : collect(),
            'seo' => config('site.seo.home'),
        ]);
    }
}
