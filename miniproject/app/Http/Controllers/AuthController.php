<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function login(){
        return view('login');
    }
     public function ceklogin(Request $request)
    {
        if (!Auth::attempt(['email'=> $request->email, 'password'=>$request->password])) {
            return redirect('/login');
        } else {
            return redirect('/menu');
        }
    }
        public function logout(){
        Auth::logout();
        return redirect('/login');
    }

}
