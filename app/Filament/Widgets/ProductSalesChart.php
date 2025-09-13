<?php

namespace App\Filament\Widgets;

use App\Models\SaleItem;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class ProductSalesChart extends ChartWidget
{
    protected ?string $heading = 'Product Sales Distribution';

    protected string $color = 'primary';

    protected function getData(): array
    {
        // Group sales by product and calculate total sales
        $sales = SaleItem::select(
                'product_id',
                DB::raw('SUM(total) as total_sales')
            )
            ->groupBy('product_id')
            ->with('product') // assumes SaleItem belongsTo Product
            ->get();

        // Labels = Product names with total sales
        $labels = $sales->map(fn($s) => ($s->product->name ?? 'Unknown') . ' ($' . number_format($s->total_sales, 2) . ')');

        // Data = total sales amount
        $data = $sales->pluck('total_sales');

        return [
            'datasets' => [
                [
                    'label' => 'Total Sales',
                    'data' => $data,
                    'backgroundColor' => [
                        '#4CAF50', // green
                        '#2196F3', // blue
                        '#FFC107', // amber
                        '#FF5722', // orange
                        '#9C27B0', // purple
                        '#00BCD4', // cyan
                        '#E91E63', // pink
                        '#8BC34A', // light green
                    ],
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'pie'; // or 'doughnut'
    }
}
