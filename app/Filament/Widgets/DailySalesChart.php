<?php

namespace App\Filament\Widgets;

use App\Models\SaleItem;
use Carbon\Carbon;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class DailySalesChart extends ChartWidget
{
    protected ?string $heading = 'Daily Sales Overview';

    protected string $color = 'success';

    protected function getData(): array
    {
        $sales = SaleItem::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(total) as total_sales')
            )
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        $labels = $sales->pluck('date')->map(fn($d) => Carbon::parse($d)->format('d M Y'));
        $data = $sales->pluck('total_sales');

        return [
            'datasets' => [
                [
                    'label' => 'Total Sales (Daily)',
                    'data' => $data,
                    'backgroundColor' => '#4CAF50',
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

