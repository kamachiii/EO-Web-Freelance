<?php

namespace App\Filament\Support;

use Closure;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;

/**
 * Aksi baris dan aksi massal yang sama di semua tabel admin: semua aksi baris
 * masuk satu menu titik tiga supaya tabel tidak melebar ke samping.
 */
final class ResourceTable
{
    /** Lebar modal buat dan ubah di semua resource. */
    public const MODAL_WIDTH = Width::FiveExtraLarge;

    /**
     * Menu titik tiga berisi aksi tambahan, Ubah (modal), dan Hapus.
     *
     * @param  array<int, Action>  $extra  Aksi khas resource, tampil sebelum Ubah.
     * @param  Closure(EditAction): mixed|null  $configureEdit
     * @param  Closure(DeleteAction): mixed|null  $configureDelete
     * @return array<int, ActionGroup>
     */
    public static function recordActions(
        ?string $deleteWarning = null,
        array $extra = [],
        ?Closure $configureEdit = null,
        ?Closure $configureDelete = null,
    ): array {
        $edit = EditAction::make()
            ->modal()
            ->modalWidth(self::MODAL_WIDTH);

        $delete = DeleteAction::make();

        if ($deleteWarning !== null) {
            $delete->modalDescription($deleteWarning);
        }

        if ($configureEdit !== null) {
            $configureEdit($edit);
        }

        if ($configureDelete !== null) {
            $configureDelete($delete);
        }

        return [
            ActionGroup::make([...$extra, $edit, $delete])
                ->icon(Heroicon::OutlinedEllipsisVertical)
                ->tooltip('Aksi')
                ->color('gray'),
        ];
    }

    /**
     * Menu titik tiga untuk header halaman: aksi sekunder dan destruktif.
     * Aksi utama (Buat, Simpan) tetap terbuka di luar menu.
     *
     * @param  array<int, Action>  $actions
     */
    public static function headerMenu(array $actions): ActionGroup
    {
        return ActionGroup::make($actions)
            ->icon(Heroicon::OutlinedEllipsisVertical)
            ->tooltip('Aksi lainnya')
            ->color('gray');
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
