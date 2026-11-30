<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\RedirectResponse;

class LoginController extends Controller
{
    public function aunthenticate(Request $request)
    {
        $credentails = $request->validate([
            'email' => ['required', 'email'],
            'password' => ["required"],
        ]);
        if (Auth::attempt($credentails))
            {
                $request->session()->regenerate();
                return redirect()->intended('login');
            }
        return back()->withErrors([
            'error' => 'The provided credentails do not match our records',
        ])->onlyInput('email', 'password');
    }

    public function login(Request $request)
    {
        return view('login', ['user' => Auth::user()]);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('login');
    }
}