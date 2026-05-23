<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin() { return view('auth.login'); }
    
    public function login(Request $request) {
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);
        
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('dashboard');
        }
        
        return back()->with('error', 'Login gagal. Periksa username dan password.');
    }
    
    public function showRegister() { return view('auth.register'); }
    
    public function register(Request $request) {
        $request->validate([
            'nama_pengguna' => 'required',
            'nama_toko' => 'required',
            'no_whatsapp' => 'required',
            'email' => 'required|email|unique:tb_pengguna',
            'username' => 'required|unique:tb_pengguna',
            'password' => 'required|confirmed',
        ]);
        
        $user = User::create([
            'nama_pengguna' => $request->nama_pengguna,
            'nama_toko' => $request->nama_toko,
            'no_whatsapp' => $request->no_whatsapp,
            'email' => $request->email,
            'username' => $request->username,
            'password' => Hash::make($request->password),
        ]);
        
        Auth::login($user);
        return redirect()->route('dashboard')->with('success', 'Email berhasil didaftarkan dan Anda otomatis masuk.');
    }
    
    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
