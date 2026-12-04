<?php

namespace App\Filament\Support;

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
}
