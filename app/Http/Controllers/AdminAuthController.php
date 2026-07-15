<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminAuthController extends Controller
{
    public function showLoginForm()
    {
        // Jika sudah terlanjur login, langsung lempar ke dashboard custom
        if (Auth::check()) {
            return redirect('/admin/dashboard');
        }
        
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Coba mencocokkan kredensial dengan database
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            
            // Berhasil login, arahkan langsung ke dashboard custom
            return redirect()->intended('/admin/dashboard');
        }

        // Jika salah, kembali ke form login membawa pesan error
        return back()->with('error', 'Email atau password yang Anda masukkan salah.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        // Setelah logout, tendang kembali ke form login custom
        return redirect('/admin-login');
    }
}