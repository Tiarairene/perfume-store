<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        if (!session()->has('user_id')) {
            return redirect()->route('login');
        }

        $pesanans = DB::table('pesanan')
            ->where('id_user', session('user_id'))
            ->orderBy('tanggal_pesanan', 'desc')
            ->get();

        return view('pesanan.index', compact('pesanans'));
    }

    public function show($id)
    {
        $pesanan = DB::table('pesanan')
            ->where('id_pesanan', $id)
            ->where('id_user', session('user_id'))
            ->first();

        if (!$pesanan) {
            abort(404);
        }

        $details = DB::table('detail_pesanan')
            ->join('produk', 'detail_pesanan.id_produk', '=', 'produk.id_produk')
            ->where('id_pesanan', $id)
            ->select('detail_pesanan.*', 'produk.nama_produk')
            ->get();

        return view('pesanan.detail', compact('pesanan', 'details'));
    }
}
