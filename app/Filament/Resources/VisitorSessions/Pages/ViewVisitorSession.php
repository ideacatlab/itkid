<?php

namespace App\Filament\Resources\VisitorSessions\Pages;

use App\Filament\Resources\VisitorSessions\VisitorSessionResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewVisitorSession extends ViewRecord
{
    protected static string $resource = VisitorSessionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
