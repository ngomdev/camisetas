<?php

namespace App\Filament\Resources\Faqs\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class FaqForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Question Fréquente (FAQ)')
                    ->schema([
                        TextInput::make('question')
                            ->label('Question')
                            ->required()
                            ->columnSpanFull(),

                        Textarea::make('answer')
                            ->label('Réponse')
                            ->required()
                            ->rows(5)
                            ->columnSpanFull(),

                        TextInput::make('order')
                            ->label('Ordre de classement')
                            ->numeric()
                            ->default(0)
                            ->required(),
                    ]),
            ]);
    }
}
