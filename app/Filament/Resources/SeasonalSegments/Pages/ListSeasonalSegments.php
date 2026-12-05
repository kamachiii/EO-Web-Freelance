<?php

namespace App\Filament\Resources\SeasonalSegments\Pages;

use App\Filament\Pages\SeasonalCalendar;
use App\Filament\Resources\SeasonalSegments\SeasonalSegmentResource;
use App\Filament\Support\ListModalRecords;
use App\Filament\Support\ResourceTable;
use App\Filament\Support\SeasonalConflict;
use App\Models\SeasonalSegment;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;

class ListSeasonalSegments extends ListModalRecords
{
    protected static string $resource = SeasonalSegmentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            $this->createAction(),
            ResourceTable::headerMenu([
                Action::make('calendar')
                    ->label('Kalender')
                    ->icon('heroicon-o-calendar-days')
                    ->url(SeasonalCalendar::getUrl()),
            ]),
        ];
    }

    protected function createAction(): CreateAction
    {
        return parent::createAction()
            ->label('Tambah musim')
            ->after(function (CreateAction $action): void {
                $record = $action->getRecord();

                if ($record instanceof SeasonalSegment) {
                    SeasonalConflict::notify($record);
                }
            });
    }
}
