<?php

namespace App\Filament\Support;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Support\Enums\Width;

/**
 * Aksi baris dan aksi massal yang sama di semua tabel admin: edit lewat modal,
 * hapus satu baris dengan konfirmasi, dan hapus massal.
 */
final class ResourceTable
{
    /** Lebar modal buat dan ubah di semua resource. */
    public const MODAL_WIDTH = Width::FiveExtraLarge;

    /**
     * @return array<int, EditAction|DeleteAction>
     */
    public static function recordActions(?string $deleteWarning = null): array
    {
        $delete = DeleteAction::make();

        if ($deleteWarning !== null) {
            $delete->modalDescription($deleteWarning);
        }

        return [
            EditAction::make()
                ->modal()
                ->modalWidth(self::MODAL_WIDTH),
            $delete,
        ];
    }

    /**
     * @return array<int, BulkActionGroup>
     */
    public static function toolbarActions(): array
    {
        return [
            BulkActionGroup::make([
                DeleteBulkAction::make(),
            ]),
        ];
    }
}
