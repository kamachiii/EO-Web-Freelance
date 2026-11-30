<?php

namespace App\Filament\Support;

use App\Models\SeasonalSegment;
use Filament\Notifications\Notification;

/**
 * Peringatan jadwal musim yang bertumpuk (docs/SEASONAL.md bagian 5).
 * Dipakai oleh halaman create/edit dan oleh aksi modal di tabel, karena
 * form musim dibuka sebagai modal, bukan halaman penuh.
 */
class SeasonalConflict
{
    public static function notify(SeasonalSegment $segment): void
    {
        if (! $segment->is_active) {
            return;
        }

        $conflicts = $segment->conflictingSegments();

        if ($conflicts->isEmpty()) {
            return;
        }

        $names = $conflicts
            ->map(fn (SeasonalSegment $conflict): string => ($conflict->label ?: $conflict->name).' (prioritas '.$conflict->priority.')')
            ->implode(', ');

        Notification::make()
            ->warning()
            ->title('Jadwal musim bertumpuk')
            ->body('Musim ini bertumpuk dengan '.$names.'. Sistem hanya menampilkan satu musim; prioritas tertinggi menang.')
            ->persistent()
            ->send();
    }
}
