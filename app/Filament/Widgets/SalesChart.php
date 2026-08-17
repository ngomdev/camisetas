<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use Filament\Widgets\ChartWidget;

class SalesChart extends ChartWidget
{
    protected ?string $heading = 'Ventas Mensuales (Año Actual)';

    protected function getData(): array
    {
        $data = [];
        $labels = ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'];
        $salesStatuses = ['paid', 'processing', 'shipped', 'completed'];

        for ($i = 1; $i <= 12; $i++) {
            $data[] = (float) Order::whereIn('status', $salesStatuses)
                ->whereYear('created_at', now()->year)
                ->whereMonth('created_at', $i)
                ->sum('total_amount');
        }

        return [
            'datasets' => [
                [
                    'label' => 'Ventas (€)',
                    'data' => $data,
                    'borderColor' => '#D4AF37', // Acento Dorado
                    'backgroundColor' => 'rgba(212, 175, 55, 0.1)',
                    'fill' => 'start',
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
