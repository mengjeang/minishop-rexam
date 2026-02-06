<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function login()
    {
        // Check if user is already authenticated
        if (Auth::check()) {
            return redirect('/admin/products');
        }

        // Show login form if not authenticated
        return response()->view('admin.login')->header('Cache-Control', 'no-cache, no-store, must-revalidate');
    }

    public function authenticate(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Store remember me flag in session if checked
            if ($request->has('remember') && $request->remember) {
                $request->session()->put('remember_me', true);
            }

            return redirect()->intended('/admin/products');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/admin')->header('Cache-Control', 'no-cache, no-store, must-revalidate');
    }
}