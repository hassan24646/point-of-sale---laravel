<?php

namespace App\Http\Controllers;
use App\Models\Sale;
use App\Models\Saleitem;
use App\Models\Transaction;

use Illuminate\Http\Request;

class SaleController extends Controller
{
    public function delete($saleId){
        $sale = Sale::find($saleId);
        $sale->delete();
        return redirect()->back()->with('success', 'delete successfully');
    }

    public function getSaleData(){

        $sales = Sale::count();

        $totalAmount = Transaction::sum('total');

        return response()->json([
            'sales' => $sales,
            'totalAmount' => $totalAmount,
        ]);
    }

    public function show($id)
{
    $sale = Sale::with(['items.product', 'customer'])->findOrFail($id);

    return view('sale.show', compact('sale'));
}

}

