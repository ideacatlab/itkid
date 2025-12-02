<?php

namespace App\Filament\Resources\TrackingCodes\Schemas;

use App\Enums\TrackingPosition;
use App\Enums\TrackingStatus;
use App\Models\TrackingCode;
use Filament\Forms;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class TrackingCodeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make()
                    ->schema([
                        Forms\Components\TextInput::make('title')
                            ->label(__('Title'))
                            ->required()
                            ->maxLength(255),

                        Forms\Components\Textarea::make('content')
                            ->label(__('Tracking Snippet (HTML / JS)'))
                            ->rows(10)
                            ->autosize()
                            ->required()
                            ->helperText(__('Paste the exact tracking code provided by the vendor. It will be injected as-is in the selected position.'))
                            ->extraAttributes(['class' => 'font-mono text-sm']),

                        Forms\Components\Select::make('status')
                            ->label(__('Status'))
                            ->required()
                            ->options(self::statusOptions())
                            ->default(TrackingStatus::Inactive->value)
                            ->native(false),

                        Forms\Components\Radio::make('position')
                            ->label(__('Position'))
                            ->required()
                            ->options(self::positionOptions())
                            ->inline(),
                    ])
                    ->columns([
                        'sm' => 2,
                    ])
                    ->columnSpan(2),

                Section::make()
                    ->schema([
                        TextEntry::make('created_at')
                            ->default('—')
                            ->label(__('Created'))
                            ->state(fn (?TrackingCode $record) => $record?->created_at?->diffForHumans()),
                        TextEntry::make('updated_at')
                            ->default('—')
                            ->label(__('Last Modified'))
                            ->state(fn (?TrackingCode $record) => $record?->updated_at?->diffForHumans()),
                    ])
                    ->columnSpan(1),
            ])
            ->columns(3);
    }

    /**
     * @return array<string,string>
     */
    protected static function statusOptions(): array
    {
        $options = [];
        foreach (TrackingStatus::cases() as $case) {
            $options[$case->value] = $case->label();
        }

        return $options;
    }

    /**
     * @return array<string,string>
     */
    protected static function positionOptions(): array
    {
        $options = [];
        foreach (TrackingPosition::cases() as $case) {
            $options[$case->value] = $case->label();
        }

        return $options;
    }
}
