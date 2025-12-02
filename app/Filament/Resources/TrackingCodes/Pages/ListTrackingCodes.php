<?php

namespace App\Filament\Resources\TrackingCodes\Pages;

use App\Filament\Resources\TrackingCodes\TrackingCodeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTrackingCodes extends ListRecords
{
    protected static string $resource = TrackingCodeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
