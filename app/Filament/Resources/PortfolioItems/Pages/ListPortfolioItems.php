<?php

namespace App\Filament\Resources\PortfolioItems\Pages;

use App\Filament\Resources\PortfolioItems\PortfolioItemResource;
use App\Filament\Support\ListModalRecords;

class ListPortfolioItems extends ListModalRecords
{
    protected static string $resource = PortfolioItemResource::class;
}
