<?php

namespace App\Filament\Widgets;

use App\Models\SaleItem;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class WeeklySalesChart extends ChartWidget
{
    protected ?string $heading = 'Weekly Sales Overview';

    protected string $color = 'info';

    protected function getData(): array
    {
        $sales = SaleItem::select(
                DB::raw('YEAR(created_at) as year'),
                DB::raw('WEEK(created_at) as week'),
                DB::raw('SUM(total) as total_sales')
            )
            ->groupBy('year', 'week')
            ->orderBy('year')
            ->orderBy('week')
            ->get();

        $labels = $sales->map(fn($s) => 'Week ' . $s->week . ' ' . $s->year);
        $data = $sales->pluck('total_sales');

        return [
            'datasets' => [
                [
                    'label' => 'Total Sales (Weekly)',
                    'data' => $data,
                    'backgroundColor' => '#2196F3',
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line'; // weekly looks better as line chart, can keep 'bar' if you want
    }
}

