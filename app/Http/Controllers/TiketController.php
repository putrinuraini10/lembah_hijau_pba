<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TiketController extends Controller
{
    public function showLogin()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/');
        }

        return back()->withErrors(['email' => 'Email atau password salah.']);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

    public function pesan(Request $request)
    {
        $request->validate([
            'tanggal_kunjungan' => 'required|date|after_or_equal:today',
            'jumlah_tiket' => 'required|integer|min:1',
        ]);

        $jumlah = $request->input('jumlah_tiket');
        $total = $jumlah * 15000;

        DB::table('tikets')->insert([
            'user_id' => Auth::id(),
            'tanggal_kunjungan' => $request->input('tanggal_kunjungan'),
            'jumlah_tiket' => $jumlah,
            'total_harga' => $total,
            'status' => 'Lunas (E-Tiket Aktif)',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('tiket.sukses');
    }

    public function sukses()
    {
        return view('sukses_tiket');
    }
}