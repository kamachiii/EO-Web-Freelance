<?php

namespace App\Http\Controllers;

use App\Models\PortfolioItem;
use Illuminate\Contracts\View\View;

class PortfolioController extends Controller
{
    public function __invoke(): View
    {
        abort_unless(config('site.features.portfolio'), 404);

        $items = PortfolioItem::active()->get();

        abort_if($items->isEmpty(), 404);

        return view('portfolio.index', [
            'items' => $items,
            'seo' => config('site.seo.portfolio'),
        ]);
    }
}
