<?php

namespace App\Filament\Resources\ThemePresets;

use App\Filament\Resources\ThemePresets\Pages\ListThemePresets;
use App\Filament\Resources\ThemePresets\Schemas\ThemePresetForm;
use App\Filament\Resources\ThemePresets\Tables\ThemePresetsTable;
use App\Models\ThemePreset;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class ThemePresetResource extends Resource
{
    protected static ?string $model = ThemePreset::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSwatch;

    protected static ?string $navigationLabel = 'Tema musim';

    protected static string|UnitEnum|null $navigationGroup = 'Konten';

    protected static ?int $navigationSort = 5;

    protected static ?string $modelLabel = 'Tema musim';

    protected static ?string $pluralModelLabel = 'Tema musim';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return ThemePresetForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ThemePresetsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListThemePresets::route('/'),
        ];
    }
}
