<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\GalleryPhoto;
use App\Models\Package;
use App\Models\PortfolioItem;
use App\Models\Post;
use App\Models\SeasonalSegment;
use App\Models\Service;
use App\Models\SupportingServiceCategory;
use App\Models\SupportingServiceItem;
use App\Models\Testimonial;
use App\Support\PublicNavigation;
use Carbon\CarbonInterface;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;

class SitemapController extends Controller
{
    /**
     * Sitemap XML untuk halaman pengunjung.
     * Halaman noindex seperti Penanganan Data sengaja tidak dimasukkan.
     */
    public function __invoke(): Response
    {
        $urls = [];

        $add = function (string $loc, ?string $lastmod = null) use (&$urls): void {
            $urls[] = ['loc' => $loc, 'lastmod' => $lastmod];
        };

        // lastmod beranda hanya mengikuti konten yang benar-benar tampil.
        $homeDates = [
            Banner::query()->where('is_active', true)->max('updated_at'),
            Service::query()->where('is_active', true)->max('updated_at'),
            SeasonalSegment::query()->current()->max('updated_at'),
        ];

        if (config('site.features.testimonials')) {
            $homeDates[] = Testimonial::query()->where('is_active', true)->max('updated_at');
        }

        if (PublicNavigation::portfolio()) {
            $homeDates[] = PortfolioItem::query()->where('is_active', true)->max('updated_at');
        }

        if (PublicNavigation::gallery()) {
            $homeDates[] = GalleryPhoto::query()->where('is_active', true)->max('updated_at');
        }

        if (PublicNavigation::posts()) {
            $homeDates[] = Post::query()->where('is_published', true)->max('updated_at');
        }

        if (PublicNavigation::packages()) {
            $homeDates[] = Package::query()->where('is_active', true)->max('updated_at');
        }

        $add(route('home'), $this->latest($homeDates));

        $add(route('about'));
        $add(route('services.index'), $this->latest([Service::max('updated_at')]));

        foreach (Service::active()->get() as $service) {
            $add(route('services.show', $service), $service->updated_at?->toAtomString());
        }

        $add(route('supporting-services.index'), $this->latest([
            SupportingServiceCategory::max('updated_at'),
            SupportingServiceItem::max('updated_at'),
        ]));

        if (PublicNavigation::portfolio()) {
            $add(route('portfolio.index'), $this->latest([PortfolioItem::max('updated_at')]));

            foreach (PortfolioItem::active()->get() as $item) {
                $add(route('portfolio.show', $item->slug), $item->updated_at?->toAtomString());
            }
        }

        if (PublicNavigation::gallery()) {
            $add(route('gallery.index'), $this->latest([GalleryPhoto::query()->where('is_active', true)->max('updated_at')]));
        }

        if (PublicNavigation::posts()) {
            $add(route('posts.index'), $this->latest([Post::max('updated_at')]));

            foreach (Post::published()->get() as $post) {
                $add(route('posts.show', $post->slug), $post->updated_at?->toAtomString());
            }
        }

        if (PublicNavigation::packages()) {
            $add(route('packages.index'), $this->latest([Package::max('updated_at')]));
        }

        $add(route('contact'));

        return response()
            ->view('sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml; charset=UTF-8')
            ->header('Cache-Control', 'public, max-age=3600');
    }

    /**
     * @param  array<int, CarbonInterface|string|null>  $dates
     */
    private function latest(array $dates): ?string
    {
        $dates = array_filter($dates, fn (mixed $date): bool => $date !== null);

        if ($dates === []) {
            return null;
        }

        // W3C Datetime (ISO 8601) agar diterima Google; nilai dari query
        // builder masih berupa string "Y-m-d H:i:s" sehingga perlu di-parse.
        return max(array_map(
            fn (CarbonInterface|string $date): string => Carbon::parse($date)->toAtomString(),
            $dates,
        ));
    }
}
