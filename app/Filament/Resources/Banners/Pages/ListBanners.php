<?php

namespace App\Filament\Resources\Banners\Pages;

use App\Filament\Resources\Banners\BannerResource;
use App\Filament\Support\ListModalRecords;

class ListBanners extends ListModalRecords
{
    protected static string $resource = BannerResource::class;
}
