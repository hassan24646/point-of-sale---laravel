<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function store(Request $request)
   {
      Customer::create([
         
         'name' => $request->name,
         'phone' => $request->phone,
         'address' => $request->address,


      ]);

      return redirect()->back()->with('success', 'customers saved successfully!');
   }

    public function delete($id){
        $customer = Customer::find($id);
        $customer->delete();
        return redirect()->back();
    }


    public function update(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'phone' => 'nullable|string',
        'address' => 'nullable|string',
    ]);

    $customer = Customer::findOrFail($request->id);
    $customer->update([
        'name' => $request->name,
        'phone' => $request->phone,
        'address' => $request->address,
    ]);

    return redirect()->back()->with('success', 'Customer updated successfully.');
}

public function edit($id)
{
    $customer = Customer::findOrFail($id);
    return view('customer.edit', compact('customer'));
}

 
}
