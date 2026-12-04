<?php

namespace App\Filament\Support;

use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Text;
use Filament\Support\Icons\Heroicon;

/**
 * Kerangka form admin yang sama di semua modal: tab beribu ikon, tiap tab
 * dibuka dengan satu kalimat pengantar. Isian panjang jadi beberapa tab
 * pendek, bukan satu kolom yang harus digulir.
 */
final class FormLayout
{
    /**
     * @param  array<int, Tab>  $tabs
     */
    public static function tabs(array $tabs): Tabs
    {
        return Tabs::make()
            ->tabs($tabs)
            ->contained(false)
            ->columnSpanFull()
            ->extraAttributes(['class' => 'mr-form-tabs']);
    }

    /**
     * @param  array<int, Component>  $fields
     */
    public static function tab(string $label, Heroicon $icon, array $fields, ?string $intro = null, int $columns = 2): Tab
    {
        $schema = $intro === null
            ? $fields
            : [Text::make($intro)->columnSpanFull()->extraAttributes(['class' => 'mr-tab-intro']), ...$fields];

        return Tab::make($label)
            ->icon($icon)
            ->columns($columns)
            ->schema($schema);
    }

    /**
     * Tab status yang sama di hampir semua form: tampil di situs, sorot, urutan.
     * Isian tambahan khas resource masuk lewat $extra, sebelum urutan.
     *
     * @param  array<int, Component>  $extra
     */
    public static function statusTab(
        bool $activeDefault = true,
        ?string $activeHelp = null,
        string $activeLabel = 'Aktif',
        ?string $featuredLabel = null,
        ?string $featuredHelp = null,
        ?string $sortHelp = null,
        array $extra = [],
        string $label = 'Status',
        Heroicon $icon = Heroicon::OutlinedCog6Tooth,
        ?string $intro = null,
    ): Tab {
        $fields = [
            Toggle::make('is_active')
                ->label($activeLabel)
                ->default($activeDefault)
                ->helperText($activeHelp),
        ];

        if ($featuredLabel !== null) {
            $fields[] = Toggle::make('is_featured')
                ->label($featuredLabel)
                ->default(false)
                ->helperText($featuredHelp);
        }

        return self::tab($label, $icon, [...$fields, ...$extra, FormFields::sortOrder($sortHelp)], $intro);
    }
}
