<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Produk;

class CartController extends Controller
{
    public function index()
    {
        if (!session()->has('user_id')) {
            return redirect()->route('login');
        }

        $keranjang = DB::table('keranjang')
            ->where('id_user', session('user_id'))
            ->first();

        $details = collect();

        if ($keranjang) {
            $details = DB::table('detail_keranjang')
                ->join('produk', 'detail_keranjang.id_produk', '=', 'produk.id_produk')
                ->where('id_keranjang', $keranjang->id_keranjang)
                ->select('detail_keranjang.*', 'produk.nama_produk',
                         'produk.harga', 'produk.gambar', 'produk.stok')
                ->get();
        }

        return view('cart.index', compact('details'));
    }

    public function store(Request $request, $id)
    {
        if (!session()->has('user_id')) {
            return redirect()->route('login');
        }

        $produk = Produk::findOrFail($id);

        if ($produk->stok < 1) {
            return back()->with('error', 'Stok produk habis.');
        }

        $keranjang = DB::table('keranjang')
            ->where('id_user', session('user_id'))
            ->first();

        if (!$keranjang) {
            $idKeranjang = DB::table('keranjang')->insertGetId([
                'id_user' => session('user_id'),
                'tanggal_keranjang' => now(),
            ]);
        } else {
            $idKeranjang = $keranjang->id_keranjang;
        }

        $detail = DB::table('detail_keranjang')
            ->where('id_keranjang', $idKeranjang)
            ->where('id_produk', $id)
            ->first();

        if ($detail) {
            if ($detail->jumlah >= $produk->stok) {
                return back()->with('error', 'Jumlah melebihi stok tersedia.');
            }

            DB::table('detail_keranjang')
                ->where('id_detail_keranjang', $detail->id_detail_keranjang)
                ->increment('jumlah');
        } else {
            DB::table('detail_keranjang')->insert([
                'id_keranjang' => $idKeranjang,
                'id_produk' => $id,
                'jumlah' => 1,
            ]);
        }

        return redirect()->route('cart.index')
            ->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'jumlah' => 'required|integer|min:1',
        ]);

        $detail = DB::table('detail_keranjang')
            ->join('keranjang', 'detail_keranjang.id_keranjang', '=', 'keranjang.id_keranjang')
            ->where('id_detail_keranjang', $id)
            ->where('id_user', session('user_id'))
            ->select('detail_keranjang.*')
            ->first();

        if (!$detail) {
            abort(404);
        }

        $produk = Produk::findOrFail($detail->id_produk);

        if ($request->jumlah > $produk->stok) {
            return back()->with('error', 'Jumlah melebihi stok tersedia.');
        }

        DB::table('detail_keranjang')
            ->where('id_detail_keranjang', $id)
            ->update(['jumlah' => $request->jumlah]);

        return back()->with('success', 'Jumlah produk berhasil diperbarui.');
    }

    public function destroy($id)
    {
        DB::table('detail_keranjang')
            ->join('keranjang', 'detail_keranjang.id_keranjang', '=', 'keranjang.id_keranjang')
            ->where('id_detail_keranjang', $id)
            ->where('id_user', session('user_id'))
            ->delete();

        return back()->with('success', 'Produk berhasil dihapus dari keranjang.');
    }
}
