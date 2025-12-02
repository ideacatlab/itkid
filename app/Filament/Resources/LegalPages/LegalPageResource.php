<?php

namespace App\Filament\Resources\LegalPages;

use App\Filament\Resources\LegalPages\Pages\CreateLegalPage;
use App\Filament\Resources\LegalPages\Pages\EditLegalPage;
use App\Filament\Resources\LegalPages\Pages\ListLegalPages;
use App\Filament\Resources\LegalPages\Schemas\LegalPageForm;
use App\Filament\Resources\LegalPages\Tables\LegalPagesTable;
use App\Models\LegalPage;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Hexters\HexaLite\HasHexaLite;
use Illuminate\Auth\Access\Response;
use Illuminate\Database\Eloquent\Model;

class LegalPageResource extends Resource
{
    use HasHexaLite;

    protected static ?string $model = LegalPage::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|null|\UnitEnum $navigationGroup = 'Content';

    protected static ?int $navigationSort = 16;

    protected static ?string $recordTitleAttribute = 'title';

    public static function getModelLabel(): string
    {
        return __('Legal Page');
    }

    public static function getPluralModelLabel(): string
    {
        return __('Legal Pages');
    }

    public static function getNavigationLabel(): string
    {
        return __('Legal Pages');
    }

    // Hexa Lite gates
    public function defineGates(): array
    {
        return [
            'legal.index' => __('Allows viewing legal pages'),
            'legal.create' => __('Allows creating legal pages'),
            'legal.update' => __('Allows editing legal pages'),
            'legal.delete' => __('Allows deleting legal pages'),
        ];
    }

    public function defineGateDescriptions(): array
    {
        return [
            'legal.index' => __('Access the list of legal pages'),
            'legal.create' => __('Create a new legal page'),
            'legal.update' => __('Edit an existing legal page'),
            'legal.delete' => __('Delete legal pages'),
        ];
    }

    public static function getViewAnyAuthorizationResponse(): Response
    {
        return hexa()->can('legal.index') ? Response::allow() : Response::deny();
    }

    public static function getCreateAuthorizationResponse(): Response
    {
        return hexa()->can('legal.create') ? Response::allow() : Response::deny();
    }

    public static function getEditAuthorizationResponse(Model $record): Response
    {
        return hexa()->can('legal.update') ? Response::allow() : Response::deny();
    }

    public static function getDeleteAuthorizationResponse(Model $record): Response
    {
        return hexa()->can('legal.delete') ? Response::allow() : Response::deny();
    }

    public static function getDeleteAnyAuthorizationResponse(): Response
    {
        return hexa()->can('legal.delete') ? Response::allow() : Response::deny();
    }

    public static function form(Schema $schema): Schema
    {
        return LegalPageForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return LegalPagesTable::configure($table);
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
            'index' => ListLegalPages::route('/'),
            'create' => CreateLegalPage::route('/create'),
            'edit' => EditLegalPage::route('/{record}/edit'),
        ];
    }
}
