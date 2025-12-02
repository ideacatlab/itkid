<?php

namespace App\Filament\Resources\VisitorSessions;

use App\Filament\Resources\VisitorSessions\Pages\ListVisitorSessions;
use App\Filament\Resources\VisitorSessions\Pages\ViewVisitorSession;
use App\Filament\Resources\VisitorSessions\Schemas\VisitorSessionInfolist;
use App\Filament\Resources\VisitorSessions\Tables\VisitorSessionsTable;
use App\Models\VisitorSession;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Hexters\HexaLite\HasHexaLite;
use Illuminate\Auth\Access\Response;
use Illuminate\Database\Eloquent\Model;

class VisitorSessionResource extends Resource
{
    use HasHexaLite;

    protected static ?string $model = VisitorSession::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCursorArrowRays;

    protected static string|\UnitEnum|null $navigationGroup = 'Tracking';

    protected static ?string $navigationLabel = 'Visitor Sessions';

    protected static ?int $navigationSort = 20;

    protected static ?string $recordTitleAttribute = 'id';

    public static function getModelLabel(): string
    {
        return __('Visitor Session');
    }

    public static function getPluralModelLabel(): string
    {
        return __('Visitor Sessions');
    }

    public static function getNavigationLabel(): string
    {
        return __('Visitor Sessions');
    }

    public static function getNavigationGroup(): ?string
    {
        return __('Tracking');
    }

    /* ---- HexaLite gates for this resource ---- */
    public function defineGates(): array
    {
        return [
            'visitor-session.index' => __('Allows viewing visitor sessions list'),
            'visitor-session.view' => __('Allows viewing a visitor session details'),
        ];
    }

    public function defineGateDescriptions(): array
    {
        return [
            'visitor-session.index' => __('Access and view the visitor sessions list'),
            'visitor-session.view' => __('View details of a visitor session'),
        ];
    }

    // v4 authorization responses
    public static function getViewAnyAuthorizationResponse(): Response
    {
        return hexa()->can('visitor-session.index') ? Response::allow() : Response::deny();
    }

    public static function getViewAuthorizationResponse(Model $record): Response
    {
        return hexa()->can('visitor-session.view') ? Response::allow() : Response::deny();
    }

    // No create/edit/delete for sessions
    public static function getCreateAuthorizationResponse(): Response
    {
        return Response::deny();
    }

    public static function getEditAuthorizationResponse(Model $record): Response
    {
        return Response::deny();
    }

    public static function getDeleteAuthorizationResponse(Model $record): Response
    {
        return Response::deny();
    }

    public static function getDeleteAnyAuthorizationResponse(): Response
    {
        return Response::deny();
    }

    public static function infolist(Schema $schema): Schema
    {
        return VisitorSessionInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return VisitorSessionsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListVisitorSessions::route('/'),
            'view' => ViewVisitorSession::route('/{record}'),
        ];
    }
}
