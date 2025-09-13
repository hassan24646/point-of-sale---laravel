<?php
namespace App\Http\Controllers;

use App\Models\Saleitem;
use Carbon\Carbon;
use Carbon\CarbonPeriod;

class ChartController extends Controller
{
    public function allSalesData()
    {
        
        // DAILY SALES (Current Month)
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();

        $rawDailySales = Saleitem::selectRaw('DATE(created_at) as date, SUM(total) as total')
            ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
            ->groupBy('date')
            ->pluck('total', 'date');

        $period = CarbonPeriod::create($startOfMonth, $endOfMonth);
        $dailySales = [];

        foreach ($period as $date) {
            $formattedDate = $date->toDateString();
            $dailySales[] = [
                'date' => $formattedDate,
                'total' => $rawDailySales[$formattedDate] ?? 0
            ];
        }

        $dailyGrandTotal = array_sum(array_column($dailySales, 'total'));

        
        // WEEKLY SALES (Current Week)
        $weeklySales = Saleitem::selectRaw('DATE(created_at) as date, SUM(total) as total')
            ->whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        $weeklyGrandTotal = $weeklySales->sum('total');
        //   Monthly Sales
        $currentYear = now()->year;

        $allSales = Saleitem::selectRaw('DATE(created_at) as date, SUM(total) as total')
            ->whereYear('created_at', $currentYear)
            ->groupBy('date')
            ->get();

        $monthlySalesMap = $allSales->groupBy(function ($sale) {
            return Carbon::parse($sale->date)->format('n'); // 1 to 12
        });

        $monthlySales = [];

        for ($month = 1; $month <= 12; $month++) {
            $sales = $monthlySalesMap->get($month, collect());
            $monthlySales[] = [
                'date' => Carbon::createFromDate($currentYear, $month, 1)->format('Y-m-d'),
                'total' => $sales->sum('total'),
            ];
        }

        $monthlyGrandTotal = collect($monthlySales)->sum('total');

        // -----------------------------
        // ✅ JSON Response
        // -----------------------------
        return response()->json([
            'daily' => [
                'sales' => $dailySales,
                'grand_total' => $dailyGrandTotal,
            ],
            'weekly' => [
                'sales' => $weeklySales,
                'grand_total' => $weeklyGrandTotal,
            ],
            'monthly' => [
                'sales' => $monthlySales,
                'grand_total' => $monthlyGrandTotal,
            ],
        ]);
    }

    public function showSalesChart()
    {
        return view('sale.sales_chart');
    }
}

