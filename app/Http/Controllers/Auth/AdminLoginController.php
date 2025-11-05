<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminLoginController extends Controller
{
    public function showLoginForm()
    {
        return view('login-admin.auth');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        if (Auth::guard('admin')->attempt(array_merge($credentials, ['role' => 'admin']))) {
            return redirect()->intended('/admin/dashboard');
        }

        return back()->withErrors(['username' => 'Credenciales invalidas']);

    }

    public function logout(){
        Auth::guard('admin')->logout();
        return redirect('/login/admin');
    }

}
