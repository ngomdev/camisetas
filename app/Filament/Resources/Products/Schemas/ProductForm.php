<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('ProductDetails')
                    ->tabs([
                        Tab::make('Informations Générales')
                            ->schema([
                                TextInput::make('name')
                                    ->label('Nom du produit')
                                    ->required()
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug($state))),
                                
                                TextInput::make('slug')
                                    ->label('Slug / URL simplifiée')
                                    ->required()
                                    ->unique(ignoreRecord: true),

                                Select::make('category_id')
                                    ->label('Catégorie')
                                    ->relationship('category', 'name')
                                    ->searchable()
                                    ->preload()
                                    ->required(),

                                Select::make('status')
                                    ->label('Statut')
                                    ->options([
                                        'published' => 'Publié',
                                        'draft' => 'Brouillon',
                                    ])
                                    ->default('published')
                                    ->required(),

                                TextInput::make('price')
                                    ->label('Prix de vente')
                                    ->required()
                                    ->numeric()
                                    ->prefix('€'),

                                TextInput::make('compare_at_price')
                                    ->label('Prix d\'origine (barré)')
                                    ->numeric()
                                    ->prefix('€'),

                                TextInput::make('brand')
                                    ->label('Marque (ex. Nike, Adidas)'),

                                TextInput::make('team')
                                    ->label('Équipe (ex. Real Madrid, Espagne)'),

                                TextInput::make('championship')
                                    ->label('Compétition (ex. La Liga)'),

                                TextInput::make('season')
                                    ->label('Saison (ex. 2025/2026)'),

                                RichEditor::make('description')
                                    ->label('Description complète')
                                    ->required()
                                    ->columnSpanFull(),

                                Textarea::make('short_description')
                                    ->label('Description courte')
                                    ->rows(3)
                                    ->columnSpanFull(),
                            ])->columns(2),

                        Tab::make('Images et Galerie')
                            ->schema([
                                FileUpload::make('cover_image')
                                    ->label('Image de couverture')
                                    ->image()
                                    ->directory('products/covers')
                                    ->required(),

                                FileUpload::make('images')
                                    ->label('Galerie d\'images')
                                    ->image()
                                    ->multiple()
                                    ->reorderable()
                                    ->directory('products/gallery')
                                    ->columnSpanFull(),
                            ]),

                        Tab::make('Inventaire et Tailles')
                            ->schema([
                                TextInput::make('sku')
                                    ->label('SKU (Code-barres / Réf)')
                                    ->unique(ignoreRecord: true),

                                Repeater::make('sizes')
                                    ->label('Tailles disponibles et Stock')
                                    ->relationship('sizes')
                                    ->schema([
                                        Select::make('size')
                                            ->label('Taille')
                                            ->options([
                                                'S' => 'S',
                                                'M' => 'M',
                                                'L' => 'L',
                                                'XL' => 'XL',
                                                'XXL' => 'XXL',
                                            ])
                                            ->required(),
                                        TextInput::make('stock')
                                            ->label('Stock')
                                            ->numeric()
                                            ->default(0)
                                            ->required(),
                                    ])
                                    ->columns(2)
                                    ->defaultItems(5)
                                    ->columnSpanFull(),
                            ]),

                        Tab::make('SEO et Paramètres Spéciaux')
                            ->schema([
                                Toggle::make('is_new')
                                    ->label('Marquer comme nouveauté')
                                    ->default(false),
                                Toggle::make('is_best_seller')
                                    ->label('Marquer comme best-seller')
                                    ->default(false),
                                Toggle::make('is_featured')
                                    ->label('Mettre en avant sur la page d\'accueil')
                                    ->default(false),

                                TextInput::make('seo_title')
                                    ->label('Meta Titre (SEO)')
                                    ->placeholder('Laisser vide pour utiliser le nom du produit')
                                    ->columnSpanFull(),

                                Textarea::make('seo_description')
                                    ->label('Meta Description (SEO)')
                                    ->rows(3)
                                    ->columnSpanFull(),

                                TextInput::make('seo_keywords')
                                    ->label('Mots-clés (séparés par des virgules)')
                                    ->columnSpanFull(),
                            ])->columns(2),
                    ])
                    ->columnSpanFull()
            ]);
    }
}
