<?php

namespace App\Filament\Resources\SeasonalSegments\Pages;

use App\Filament\Resources\SeasonalSegments\SeasonalSegmentResource;
use App\Filament\Support\ResourceTable;
use App\Filament\Support\SeasonalConflict;
use App\Models\SeasonalSegment;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditSeasonalSegment extends EditRecord
{
    protected static string $resource = SeasonalSegmentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ResourceTable::headerMenu([DeleteAction::make()]),
        ];
    }

    protected function afterSave(): void
    {
        /** @var SeasonalSegment $segment */
        $segment = $this->record;

        SeasonalConflict::notify($segment);
    }
}
