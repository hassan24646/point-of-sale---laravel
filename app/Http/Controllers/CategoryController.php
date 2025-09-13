<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
 public function store(Request $request){
    Category::create(attributes: $request->only(['name',]));
      return redirect()->back()->with('success', 'Category saved successfully!');
 }

 function index()
    {
      return view('category.index');
    }
    function showProducts($id){
      $category = Category::find($id);
      $products = $category->products;
      return view('category.selected_products')->with('products', $products);
    }
}
