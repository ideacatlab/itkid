<?php

namespace App\Filament\Resources\TrackingCodes\Pages;

use App\Filament\Resources\TrackingCodes\TrackingCodeResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditTrackingCode extends EditRecord
{
    protected static string $resource = TrackingCodeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
