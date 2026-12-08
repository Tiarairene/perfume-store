<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function index($id)
    {
        if (!session()->has('user_id')) {
            return redirect()->route('login');
        }

        $pesanan = DB::table('pesanan')
            ->where('id_pesanan', $id)
            ->where('id_user', session('user_id'))
            ->first();

        if (!$pesanan) {
            abort(404);
        }

        $pembayaran = DB::table('pembayaran')
            ->where('id_pesanan', $id)
            ->first();

        return view('pembayaran.index', compact('pesanan', 'pembayaran'));
    }

    public function store(Request $request, $id)
    {
        $pesanan = DB::table('pesanan')
            ->where('id_pesanan', $id)
            ->where('id_user', session('user_id'))
            ->first();

        if (!$pesanan) {
            abort(404);
        }

        DB::table('pembayaran')->updateOrInsert(
            ['id_pesanan' => $id],
            [
                'metode' => $pesanan->metode_pembayaran,
                'status' => 'pending',
                'tanggal_bayar' => now(),
            ]
        );

        return redirect()->route('pembayaran.index', $id)
            ->with('success', 'Data pembayaran berhasil disimpan.');
    }
}
