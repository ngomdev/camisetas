<?php

namespace App\Filament\Resources\Orders\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Repeater;
use Filament\Schemas\Schema;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Statut et détails de la commande')
                    ->schema([
                        TextInput::make('order_number')
                            ->label('Numéro de commande')
                            ->disabled(),

                        Select::make('status')
                            ->label('Statut de livraison / paiement')
                            ->options([
                                'pending' => 'En attente de paiement',
                                'paid' => 'Payé',
                                'processing' => 'En cours de préparation',
                                'shipped' => 'Expédié',
                                'completed' => 'Livré / Terminé',
                                'cancelled' => 'Annulé',
                            ])
                            ->required(),

                        Select::make('user_id')
                            ->label('Client enregistré')
                            ->relationship('user', 'name')
                            ->disabled()
                            ->placeholder('Invité (Sans compte)'),

                        TextInput::make('stripe_session_id')
                            ->label('ID de session Stripe')
                            ->disabled(),

                        TextInput::make('total_amount')
                            ->label('Montant total')
                            ->numeric()
                            ->prefix('€')
                            ->disabled(),

                        TextInput::make('shipping_cost')
                            ->label('Frais de livraison')
                            ->numeric()
                            ->prefix('€')
                            ->disabled(),

                        TextInput::make('coupon_code')
                            ->label('Code promo utilisé')
                            ->disabled()
                            ->placeholder('Aucun'),
                    ])->columns(2),

                Section::make('Adresse de livraison')
                    ->schema([
                        TextInput::make('shipping_name')
                            ->label('Nom du destinataire')
                            ->required(),

                        TextInput::make('shipping_phone')
                            ->label('Téléphone de contact')
                            ->tel(),

                        TextInput::make('shipping_address')
                            ->label('Adresse')
                            ->required()
                            ->columnSpanFull(),

                        TextInput::make('shipping_city')
                            ->label('Ville')
                            ->required(),

                        TextInput::make('shipping_postal_code')
                            ->label('Code postal')
                            ->required(),

                        TextInput::make('shipping_country')
                            ->label('Pays')
                            ->required()
                            ->default('Espagne'),
                    ])->columns(2),

                Section::make('Articles commandés')
                    ->schema([
                        Repeater::make('items')
                            ->label('Maillots achetés')
                            ->relationship('items')
                            ->schema([
                                Select::make('product_id')
                                    ->label('Produit')
                                    ->relationship('product', 'name')
                                    ->disabled()
                                    ->columnSpan(2),
                                TextInput::make('size')
                                    ->label('Taille')
                                    ->disabled(),
                                TextInput::make('quantity')
                                    ->label('Qté')
                                    ->disabled(),
                                TextInput::make('price')
                                    ->label('Prix unitaire')
                                    ->prefix('€')
                                    ->disabled(),
                                TextInput::make('custom_name')
                                    ->label('Nom personnalisé')
                                    ->disabled()
                                    ->placeholder('-'),
                                TextInput::make('custom_number')
                                    ->label('Numéro personnalisé')
                                    ->disabled()
                                    ->placeholder('-'),
                            ])
                            ->columns(7)
                            ->disabled()
                            ->deletable(false)
                            ->addable(false)
                            ->columnSpanFull()
                    ])
            ]);
    }
}
