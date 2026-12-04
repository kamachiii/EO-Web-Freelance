<?php

namespace App\Filament\Support;

use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

/**
 * Halaman daftar admin dengan tombol "Buat" yang membuka modal. Lebar dan
 * perilaku modal diatur di satu tempat; halaman yang butuh aksi tambahan
 * cukup menimpa createAction() atau getHeaderActions().
 */
abstract class ListModalRecords extends ListRecords
{
    protected function getHeaderActions(): array
    {
        return [$this->createAction()];
    }

    protected function createAction(): CreateAction
    {
        return CreateAction::make()
            ->modal()
            ->modalWidth(ResourceTable::MODAL_WIDTH)
            ->createAnother(false);
    }
}
