<?php

namespace App\Http\Controllers;

use App\Helpers\ImageHelper;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
   public function store(Request $request)
   {
      Product::create([
         'category_id' => $request->category_id,
         'name' => $request->name,
         'barcode' => $request->barcode,
         'price' => $request->price,
         'stock' => $request->stock,


      ]);

      return redirect()->route('products')->with('success', 'Product saved successfully!');
   }

   public function index()
   {
      $products = Product::all();
      return view('product.index', compact('products'));
   }

   public function delete($id)
   {
      $product = Product::find($id);
      $product->delete();
      return redirect()->back()->with('success', 'delete successfully');
   }
   public  function edit($id)
   {
      $product = Product::find($id);
      return view('product.edit')->with('product', $product);
   }

   public function update(Request $request)
   {
      $product = Product::find($request->id);
      $product->update([
         'category_id' => $request->category_id,
         'name' => $request->name,
         'price' => $request->price,
         'stock' => $request->stock,

      ]);
      return redirect()->route('name_table');
   }

//    public function getByCategory($categoryId)
// {
//     $products = Product::where('category_id', $categoryId)->get();
//     return response()->json($products);
// }

}
