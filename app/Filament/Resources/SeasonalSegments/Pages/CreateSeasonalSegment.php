<?php

namespace App\Filament\Resources\SeasonalSegments\Pages;

use App\Filament\Resources\SeasonalSegments\SeasonalSegmentResource;
use App\Filament\Support\SeasonalConflict;
use App\Models\SeasonalSegment;
use Filament\Resources\Pages\CreateRecord;

class CreateSeasonalSegment extends CreateRecord
{
    protected static string $resource = SeasonalSegmentResource::class;

    protected function afterCreate(): void
    {
        /** @var SeasonalSegment $segment */
        $segment = $this->record;

        SeasonalConflict::notify($segment);
    }
}
