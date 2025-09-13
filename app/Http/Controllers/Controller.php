<?php

namespace App\Http\Controllers;

abstract class Controller
{
    //grand total ky sath
}
// use Carbon\Carbon;
// use Illuminate\Support\Facades\DB;

// public function allSalesData()
// {
//     // 1. Daily Sales
//     $dailySales = Saleitem::selectRaw('DATE(created_at) as date, SUM(total) as total')
//         ->whereDate('created_at', Carbon::today())
//         ->groupBy('date')
//         ->orderBy('date', 'asc')
//         ->get();

//     $dailyGrandTotal = $dailySales->sum('total');

//     // 2. Weekly Sales
//     $weeklySales = Saleitem::selectRaw('DATE(created_at) as date, SUM(total) as total')
//         ->whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])
//         ->groupBy('date')
//         ->orderBy('date', 'asc')
//         ->get();

//     $weeklyGrandTotal = $weeklySales->sum('total');

//     // 3. Monthly Sales
//     $monthlySales = Saleitem::selectRaw('DATE(created_at) as date, SUM(total) as total')
//         ->whereMonth('created_at', Carbon::now()->month)
//         ->whereYear('created_at', Carbon::now()->year)
//         ->groupBy('date')
//         ->orderBy('date', 'asc')
//         ->get();

//     $monthlyGrandTotal = $monthlySales->sum('total');

//     // Final Response
//     return response()->json([
//         'daily' => [
//             'sales' => $dailySales,
//             'grand_total' => $dailyGrandTotal,
//         ],
//         'weekly' => [
//             'sales' => $weeklySales,
//             'grand_total' => $weeklyGrandTotal,
//         ],
//         'monthly' => [
//             'sales' => $monthlySales,
//             'grand_total' => $monthlyGrandTotal,
//         ],
//     ]);
// }
