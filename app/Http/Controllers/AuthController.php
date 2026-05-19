<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{

    public function dashboard()
    {
        $user = Auth::user();

        return view('index', [
            'name' => $user->name,
            'email' => $user->email,
        ]);
    }
    
    public function login()
    {
        return view('loginNregistrations.login');
    }

    public function registration()
    {
        return view('loginNregistrations.registration');
    }

    public function register(Request $request)
    {
        // Validate input
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // Create user in users table
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Redirect to login
        return redirect()->route('login')->with('success', 'Registration successful!');
    }

    public function authenticate(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('dashboard.index')->with('success', 'Welcome back!');
        }

        return back()->withErrors([
            'login_error' => 'Invalid email or password.'
        ]);
    }
}