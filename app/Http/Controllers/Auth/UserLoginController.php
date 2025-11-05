<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserLoginController extends Controller
{
    public function showLoginForm()
    {
        return view('login-user.auth');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        if (Auth::guard('user')->attempt(array_merge($credentials, ['role' => 'user']))) {
            return redirect()->intended('/user/dashboard');
        }

        return back()->withErrors(['username' => 'Credenciales invalidas']);

    }

    public function logout()
    {
        Auth::guard('user')->logout();
        return redirect('/login/user');
    }

}
