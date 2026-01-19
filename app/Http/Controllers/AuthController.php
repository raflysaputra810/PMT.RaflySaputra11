<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Userr; // 

class AuthController extends Controller
{
    // 1. TAMPILKAN FORM LOGIN
    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('login.login');
    }

    // 2. PROSES LOGIN
    public function login(Request $request)
    {
        // Validasi
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        
        $user = Userr::where('username', $request->username)->first();

  
        if ($user && $user->passwd_user === $request->password) {
            
            // C. Login Manual
            Auth::login($user);
            
            $request->session()->regenerate();
            return redirect()->intended('/dashboard')->with('success', 'Berhasil Login!');
        }

        // Kalau gagal
        return back()->withErrors([
            'username' => 'Username atau password salah!',
        ]);
    }

    // 3. LOGOUT
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}