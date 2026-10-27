<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class Authcontroller extends Controller
{
    public function login(Request $request)
    {
        return view("index");
    }
    public function signin(Request $request)
    {
        // dd($request->all());     
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required']
        ]);
        if (!Auth::attempt($credentials)) {

            return response()->json([
                'success' => false,
                'message' => "invalid credentials"
            ], 401);
        }    
        $user = Auth::user();   
        if ($user->role == 'admin') {
        $redirect = '/admin/dashboard';
    } elseif ($user->role == 'teachers') {
        $redirect = '/teacher/dashboard';
    } else {
        $redirect = '/';
    }

        // $request->session()->regenerate();
        return response()->json([
            'success' => true,
            'message' => 'Login successful.',
            'redirect' => $redirect,
            // 'user' => Auth::user()
        ]);
       

}
}