<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index()
    {
        if (!session()->has('user_id')) {
            return redirect()->route('login');
        }

        $keranjang = DB::table('keranjang')
            ->where('id_user', session('user_id'))
            ->first();

        if (!$keranjang) {
            return redirect()->route('cart.index');
        }

        $details = DB::table('detail_keranjang')
            ->join('produk', 'detail_keranjang.id_produk', '=', 'produk.id_produk')
            ->where('id_keranjang', $keranjang->id_keranjang)
            ->select('detail_keranjang.*', 'produk.nama_produk',
                'produk.harga', 'produk.stok')
            ->get();

        if ($details->isEmpty()) {
            return redirect()->route('cart.index');
        }

        $total = $details->sum(fn($item) => $item->harga * $item->jumlah);

        return view('checkout.index', compact('details', 'total'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'alamat_pengiriman' => 'required|string',
            'metode_pembayaran' => 'required|string',
        ]);

        $userId = session('user_id');

        if (!$userId) {
            return redirect()->route('login');
        }

        try {
            DB::transaction(function () use ($request, $userId) {
                $keranjang = DB::table('keranjang')
                    ->where('id_user', $userId)
                    ->first();

                if (!$keranjang) {
                    throw new \Exception('Keranjang kosong.');
                }

                $details = DB::table('detail_keranjang')
                    ->join('produk', 'detail_keranjang.id_produk', '=', 'produk.id_produk')
                    ->where('id_keranjang', $keranjang->id_keranjang)
                    ->select('detail_keranjang.*', 'produk.harga', 'produk.stok')
                    ->get();

                if ($details->isEmpty()) {
                    throw new \Exception('Keranjang kosong.');
                }

                $total = 0;

                foreach ($details as $item) {
                    if ($item->jumlah > $item->stok) {
                        throw new \Exception('Stok produk tidak mencukupi.');
                    }

                    $total += $item->harga * $item->jumlah;
                }

                $idPesanan = DB::table('pesanan')->insertGetId([
                    'id_user' => $userId,
                    'tanggal_pesanan' => now(),
                    'total_harga' => $total,
                    'alamat_pengiriman' => $request->alamat_pengiriman,
                    'metode_pembayaran' => $request->metode_pembayaran,
                    'status' => 'menunggu',
                ]);

                foreach ($details as $item) {
                    DB::table('detail_pesanan')->insert([
                        'id_pesanan' => $idPesanan,
                        'id_produk' => $item->id_produk,
                        'jumlah' => $item->jumlah,
                        'harga' => $item->harga,
                        'subtotal' => $item->harga * $item->jumlah,
                    ]);

                    DB::table('produk')
                        ->where('id_produk', $item->id_produk)
                        ->decrement('stok', $item->jumlah);
                }

                DB::table('detail_keranjang')
                    ->where('id_keranjang', $keranjang->id_keranjang)
                    ->delete();
            });

        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('home')
            ->with('success', 'Pesanan berhasil dibuat.');
    }
}
