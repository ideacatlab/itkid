<?php

namespace App\Filament\Resources\LegalPages\Schemas;

use App\Models\LegalPage;
use Filament\Forms;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class LegalPageForm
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
                            ->live(true)
                            ->afterStateUpdated(function (Get $get, Set $set, ?string $old, ?string $state): void {
                                // Auto-generate the slug only when creating (i.e., when slug is empty).
                                if (filled($get('slug'))) {
                                    return;
                                }

                                $set('slug', Str::slug((string) $state));
                            }),

                        Forms\Components\TextInput::make('slug')
                            ->label(__('Slug'))
                            ->required()
                            ->unique(LegalPage::class, 'slug', fn ($record) => $record)
                            ->rule('alpha_dash')
                            ->helperText(__('Only letters, numbers, and dashes.')),

                        Forms\Components\RichEditor::make('content')
                            ->label(__('Content'))
                            ->required()
                            ->columnSpan([
                                'sm' => 2,
                            ]),

                        Forms\Components\Toggle::make('published')
                            ->label(__('Published'))
                            ->default(false),

                        Forms\Components\TextInput::make('nav_order')
                            ->label(__('Navigation Order'))
                            ->numeric()
                            ->default(0)
                            ->minValue(0)
                            ->step(1)
                            ->helperText(__('Controls order in the navigation.')),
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
                            ->state(fn (?LegalPage $record) => $record?->created_at?->diffForHumans()),
                        TextEntry::make('updated_at')
                            ->default('—')
                            ->label(__('Last Modified'))
                            ->state(fn (?LegalPage $record) => $record?->updated_at?->diffForHumans()),
                    ])
                    ->columnSpan(1),
            ])
            ->columns(3);
    }
}
