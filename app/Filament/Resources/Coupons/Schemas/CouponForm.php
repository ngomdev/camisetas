<?php

namespace App\Filament\Resources\Coupons\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CouponForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Détails du bon de réduction')
                    ->schema([
                        TextInput::make('code')
                            ->label('Code promo')
                            ->required()
                            ->placeholder('ex. ETE20')
                            ->unique(ignoreRecord: true),

                        TextInput::make('discount_percent')
                            ->label('Pourcentage de réduction (%)')
                            ->required()
                            ->numeric()
                            ->minValue(1)
                            ->maxValue(100)
                            ->suffix('%'),

                        DateTimePicker::make('starts_at')
                            ->label('Date de début')
                            ->required()
                            ->default(now()),

                        DateTimePicker::make('ends_at')
                            ->label('Date de fin')
                            ->required()
                            ->default(now()->addMonth()),

                        Toggle::make('is_active')
                            ->label('Actif')
                            ->default(true)
                            ->required(),
                    ])->columns(2),
            ]);
    }
}
