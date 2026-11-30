<?php

namespace App\Http\Controllers;

use App\Models\Package;
use Illuminate\Contracts\View\View;

class PackageController extends Controller
{
    public function __invoke(): View
    {
        abort_unless(config('site.features.packages'), 404);

        $packages = Package::active()->get();

        abort_if($packages->isEmpty(), 404);

        return view('packages.index', [
            'packages' => $packages,
            'seo' => config('site.seo.packages'),
        ]);
    }
}
