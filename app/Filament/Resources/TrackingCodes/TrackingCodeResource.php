<?php

namespace App\Filament\Resources\TrackingCodes;

use App\Filament\Resources\TrackingCodes\Pages\CreateTrackingCode;
use App\Filament\Resources\TrackingCodes\Pages\EditTrackingCode;
use App\Filament\Resources\TrackingCodes\Pages\ListTrackingCodes;
use App\Filament\Resources\TrackingCodes\Schemas\TrackingCodeForm;
use App\Filament\Resources\TrackingCodes\Tables\TrackingCodesTable;
use App\Models\TrackingCode;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Hexters\HexaLite\HasHexaLite;
use Illuminate\Auth\Access\Response;
use Illuminate\Database\Eloquent\Model;

class TrackingCodeResource extends Resource
{
    use HasHexaLite;

    protected static ?string $model = TrackingCode::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|null|\UnitEnum $navigationGroup = 'Settings';

    protected static ?int $navigationSort = 90;

    protected static ?string $recordTitleAttribute = 'title';

    public static function getModelLabel(): string
    {
        return __('Tracking Code');
    }

    public static function getPluralModelLabel(): string
    {
        return __('Tracking Codes');
    }

    public static function getNavigationLabel(): string
    {
        return __('Tracking Codes');
    }

    // Hexa Lite gates
    public function defineGates(): array
    {
        return [
            'tracking.index' => __('Allows viewing tracking codes'),
            'tracking.create' => __('Allows creating tracking codes'),
            'tracking.update' => __('Allows editing tracking codes'),
            'tracking.delete' => __('Allows deleting tracking codes'),
        ];
    }

    public function defineGateDescriptions(): array
    {
        return [
            'tracking.index' => __('Access the list of tracking codes'),
            'tracking.create' => __('Create a new tracking code'),
            'tracking.update' => __('Edit an existing tracking code'),
            'tracking.delete' => __('Delete tracking codes'),
        ];
    }

    public static function getViewAnyAuthorizationResponse(): Response
    {
        return hexa()->can('tracking.index') ? Response::allow() : Response::deny();
    }

    public static function getCreateAuthorizationResponse(): Response
    {
        return hexa()->can('tracking.create') ? Response::allow() : Response::deny();
    }

    public static function getEditAuthorizationResponse(Model $record): Response
    {
        return hexa()->can('tracking.update') ? Response::allow() : Response::deny();
    }

    public static function getDeleteAuthorizationResponse(Model $record): Response
    {
        return hexa()->can('tracking.delete') ? Response::allow() : Response::deny();
    }

    public static function getDeleteAnyAuthorizationResponse(): Response
    {
        return hexa()->can('tracking.delete') ? Response::allow() : Response::deny();
    }

    public static function form(Schema $schema): Schema
    {
        return TrackingCodeForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TrackingCodesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTrackingCodes::route('/'),
            'create' => CreateTrackingCode::route('/create'),
            'edit' => EditTrackingCode::route('/{record}/edit'),
        ];
    }
}
