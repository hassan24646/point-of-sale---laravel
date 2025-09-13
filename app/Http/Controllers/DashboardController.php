<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Sale;
use App\Models\Saleitem;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    // public function index()
    
    // {
    //     $totalSales = SaleItem::sum('total'); // assuming 'total' is the column storing line item total
    //     // dd($totalSales);
    //     $customers = Customer::latest()->take(5)->get();
    //     return view('dashboard.index', compact('totalSales' , 'customers'));
    // }
    public function index()
{
    $totalSales = SaleItem::sum('total');
    $customers = Customer::latest()->take(5)->get();
    
    // Fetch latest 5 sales (adjust as needed)
    $sales = Sale::latest()->take(5)->get();

    return view('dashboard.index', compact('totalSales', 'customers', 'sales'));
}

     

}
