<?php

namespace App\Filament\Widgets;

use App\Models\SaleItem;
use Carbon\Carbon;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class MonthlySalesChart extends ChartWidget
{
    protected ?string $heading = 'Monthly Sales Overview';

    protected string $color = 'warning';

    protected function getData(): array
    {
        $sales = SaleItem::select(
                DB::raw('YEAR(created_at) as year'),
                DB::raw('MONTH(created_at) as month'),
                DB::raw('SUM(total) as total_sales')
            )
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        $labels = $sales->map(fn($s) => Carbon::create($s->year, $s->month, 1)->format('M Y'));
        $data = $sales->pluck('total_sales');

        return [
            'datasets' => [
                [
                    'label' => 'Total Sales (Monthly)',
                    'data' => $data,
                    'backgroundColor' => '#FFC107',
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
