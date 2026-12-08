<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function showLogin()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email_admin' => 'required|email',
            'password' => 'required',
        ]);

        $admin = DB::table('admin')
            ->where('email_admin', $request->email_admin)
            ->first();

        if (!$admin || !Hash::check($request->password, $admin->password)) {
            return back()->withErrors([
                'email_admin' => 'Email atau password admin salah.',
            ]);
        }

        session([
            'admin_id' => $admin->id_admin,
            'admin_name' => $admin->nama_admin,
        ]);

        return redirect()->route('admin.dashboard');
    }

    public function dashboard()
    {
        if (!session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        $jumlahProduk = DB::table('produk')->count();
        $jumlahPesanan = DB::table('pesanan')->count();
        $jumlahPelanggan = DB::table('users')->count();
        $totalPenjualan = DB::table('pesanan')
            ->where('status', 'selesai')
            ->sum('total_harga');

        return view('admin.dashboard', compact(
            'jumlahProduk',
            'jumlahPesanan',
            'jumlahPelanggan',
            'totalPenjualan'
        ));
    }

    public function logout()
    {
        session()->forget(['admin_id', 'admin_name']);

        return redirect()->route('admin.login');
    }
}
