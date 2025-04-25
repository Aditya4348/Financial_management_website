<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class Auth extends Controller
{
    public function index()
    {
        return view("welcome");
    }

    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        
        // Cek apakah username ada di database
        $user = User::where('email', $request->email)->first();
        

        // Jika username tidak ditemukan
        if (!$user) {
            return redirect()->back()->with('error', 'Email salah');
        }

        // Cek apakah password sesuai
        if (!password_verify($request->password, $user->password)) {
            return redirect()->back()->with('error', 'Password salah');
        }

        // Autentikasi user
        auth()->login($user);

        // Redirect berdasarkan role user
        if ($user->role === 'Admin') {
            
            return redirect()->route('admin.index');
        }

        return redirect()->route('user.dashboard');
    }

    public function logout(Request $request)
{
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('login.index')->with('success', 'Anda telah logout.');
}
}
