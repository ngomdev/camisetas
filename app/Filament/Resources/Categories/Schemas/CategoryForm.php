<?php

namespace App\Filament\Resources\Categories\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Forms\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informations de la Catégorie')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nom')
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug($state))),
                        
                        TextInput::make('slug')
                            ->label('Slug / URL simplifiée')
                            ->required()
                            ->unique(ignoreRecord: true),

                        Select::make('parent_id')
                            ->label('Catégorie parente')
                            ->relationship('parent', 'name')
                            ->placeholder('Aucune (Catégorie principale)'),

                        TextInput::make('order')
                            ->label('Ordre d\'affichage')
                            ->numeric()
                            ->default(0)
                            ->required(),

                        FileUpload::make('image')
                            ->label('Image de bannière / icône')
                            ->image()
                            ->directory('categories')
                            ->columnSpanFull(),
                    ])->columns(2),

                Section::make('Configuration SEO')
                    ->schema([
                        TextInput::make('seo_title')
                            ->label('Meta Titre (SEO)')
                            ->placeholder('Laisser vide pour utiliser le nom')
                            ->columnSpanFull(),
                        
                        Textarea::make('seo_description')
                            ->label('Meta Description (SEO)')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
