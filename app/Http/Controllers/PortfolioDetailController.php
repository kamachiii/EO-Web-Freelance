<?php

namespace App\Http\Controllers;

use App\Models\PortfolioItem;
use Illuminate\Contracts\View\View;

class PortfolioDetailController extends Controller
{
    public function __invoke(string $slug): View
    {
        abort_unless(config('site.features.portfolio'), 404);

        $item = PortfolioItem::active()->where('slug', $slug)->firstOrFail();

        return view('portfolio.show', [
            'item' => $item,
            'seo' => [
                'title' => $item->title.' | Portofolio MR Global',
                'description' => $item->description
                    ? str($item->description)->squish()->limit(155)->toString()
                    : 'Cerita event '.$item->title.' dari MR Global Events & Solutions.',
            ],
        ]);
    }
}
