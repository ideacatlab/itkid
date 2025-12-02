<?php

namespace App\Filament\Resources\VisitorSessions\Pages;

use App\Filament\Resources\VisitorSessions\VisitorSessionResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditVisitorSession extends EditRecord
{
    protected static string $resource = VisitorSessionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
