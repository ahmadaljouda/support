<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return redirect('/admin/tickets');
        }

        return back()->withErrors([
            'email' => __('messages.invalid_login'),
        ]);
    }

    public function logout(Request $request)
    {
        $locale = session('locale', 'ar');

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        session(['locale' => $locale]);

        return redirect('/admin/login');
    }
}