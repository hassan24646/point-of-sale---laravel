<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\Sale;
use App\Models\Saleitem;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function getProductsByCategory($categoryId)
    {
        $products = Product::where('category_id', $categoryId)->get();
        return response()->json($products);
    }

    public function store(Request $request)
    {
       $request->validate([
       'customer_id' => 'required|exists:customers,id',
    ]);

    $grandTotal = 0;
    foreach ($request->input('total') as $price) {
        $grandTotal += $price;
    }

    // Sale create
    $sale = Sale::create([
        'customer_id' => $request->customer_id[0],
        'customer_name' => Customer::find($request->customer_id[0])->name,
        'total_amount' => $grandTotal,
    ]);

    // Sale items create
    foreach ($request->input('category') as $index => $category) {
        Saleitem::create([
            'category' => $category,
            'sale_id' => $sale->id,
            'product_id' => $request->input('productID')[$index],
            'product' => $request->input('product')[$index],
            'quantity' => $request->input('quantity')[$index],
            'price' => $request->input('price')[$index],
            'total' => $request->input('total')[$index]
        ]);
    }

    // Stock update
    $productIDs = $request->input('productID');
    $quantity = $request->input('quantity');
    $items = Product::whereIn('id', $productIDs)->get();
    foreach ($items as $index => $item) {
        $updatedStock = $item['stock'] - $quantity[$index];
        $item->update(['stock' => $updatedStock]);
    }

    // Load sale with items for invoice
    $pdfData = Sale::with('items')->find($sale->id);

return view('transaction.invoice', ['sale' => $pdfData]);
    }

    public function index()
    {
        $sales = Sale::all(); // this line was missing
        $saleItems = Saleitem::all();
        return view('sale.index', compact('sales', 'saleItems'));
    }
}
