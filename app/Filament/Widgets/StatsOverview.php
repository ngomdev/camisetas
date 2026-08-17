<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $salesStatuses = ['paid', 'processing', 'shipped', 'completed'];

        $revenue = Order::whereIn('status', $salesStatuses)->sum('total_amount');
        $ordersCount = Order::whereIn('status', $salesStatuses)->count();
        $customersCount = User::where('role', 'customer')->count();
        $itemsSold = OrderItem::whereHas('order', fn($q) => $q->whereIn('status', $salesStatuses))->sum('quantity');

        return [
            Stat::make('Facturación Total', '€' . number_format($revenue, 2, ',', '.'))
                ->description('Ventas confirmadas (excluyendo pendientes/cancelados)')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('success')
                ->chart([50, 80, 120, 100, 150, 180, 240]),

            Stat::make('Pedidos Confirmados', $ordersCount)
                ->description('Pedidos listos para procesar o completados')
                ->descriptionIcon('heroicon-m-shopping-bag')
                ->color('info')
                ->chart([3, 5, 8, 7, 10, 12, 15]),

            Stat::make('Clientes Registrados', $customersCount)
                ->description('Total de cuentas de clientes creadas')
                ->descriptionIcon('heroicon-m-users')
                ->color('warning')
                ->chart([1, 2, 4, 3, 5, 5, 8]),

            Stat::make('Camisetas Vendidas', $itemsSold)
                ->description('Total de unidades vendidas')
                ->descriptionIcon('heroicon-m-trophy')
                ->color('success')
                ->chart([10, 20, 30, 25, 40, 50, 65]),
        ];
    }
}
