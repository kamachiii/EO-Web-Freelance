<?php

namespace App\Filament\Resources\Packages\Pages;

use App\Filament\Resources\Packages\PackageResource;
use App\Filament\Support\ListModalRecords;

class ListPackages extends ListModalRecords
{
    protected static string $resource = PackageResource::class;
}
