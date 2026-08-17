<?php

namespace App\Filament\Resources\Orders\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Filters\SelectFilter;

class OrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('order_number')
                    ->label('N° Commande')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('user.name')
                    ->label('Client')
                    ->searchable()
                    ->placeholder('Invité')
                    ->sortable(),

                TextColumn::make('total_amount')
                    ->label('Montant total')
                    ->money('EUR')
                    ->sortable(),

                TextColumn::make('shipping_name')
                    ->label('Destinataire')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('shipping_city')
                    ->label('Ville')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('status')
                    ->label('Statut')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'paid' => 'success',
                        'processing' => 'info',
                        'shipped' => 'info',
                        'completed' => 'success',
                        'cancelled' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'pending' => 'En attente de paiement',
                        'paid' => 'Payé',
                        'processing' => 'En préparation',
                        'shipped' => 'Expédié',
                        'completed' => 'Livré / Terminé',
                        'cancelled' => 'Annulé',
                        default => $state,
                    })
                    ->sortable(),

                TextColumn::make('coupon_code')
                    ->label('Code promo')
                    ->searchable()
                    ->placeholder('-')
                    ->toggleable(),

                TextColumn::make('created_at')
                    ->label('Date d\'achat')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Statut')
                    ->options([
                        'pending' => 'En attente de paiement',
                        'paid' => 'Payé',
                        'processing' => 'En préparation',
                        'shipped' => 'Expédié',
                        'completed' => 'Livré / Terminé',
                        'cancelled' => 'Annulé',
                    ]),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
