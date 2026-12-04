<?php

namespace App\Filament\Resources\ThemePresets\Pages;

use App\Filament\Resources\ThemePresets\ThemePresetResource;
use App\Filament\Support\ListModalRecords;

class ListThemePresets extends ListModalRecords
{
    protected static string $resource = ThemePresetResource::class;
}
