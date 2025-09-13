<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
 { 
       public function register(Request $request)
        {  
       
          User::create([
            'name' => $request->name,
            'email' => $request->email,
               'password' =>Hash::make($request->password)
              ]);
        return redirect()->route('auth.login');
     }
    //  function login(Request $request)
    //    { 
        
    //  $credentials = [
    //         'email' => $request->email,
    //         'password' =>$request->password ,
    // ];
    //   if (Auth::attempt($credentials)) {
    //       return redirect()->route('dashboard'); 
    //   } else {
    //       return redirect()->back()->withErrors(['error' => 'Invalid credentials']);
    //   }
    // }
public function login(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    $credentials = $request->only('email', 'password');

    if (Auth::attempt($credentials)) {
        return redirect()->route('dashboard');
    } else {
        return redirect()->back()->withErrors(['error' => 'Invalid credentials']);
    }
}


    public function logout(Request $request)
    {
        Auth::logout();
        return redirect()->route('auth.login');
    }

}


