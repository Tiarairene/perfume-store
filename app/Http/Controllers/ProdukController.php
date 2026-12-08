<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Brand;
use App\Models\Kategori;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        $query = Produk::with(['brand', 'kategori'])
            ->where('status', 'aktif');

        // Pencarian produk
        if ($request->filled('search')) {
            $query->where(
                'nama_produk',
                'like',
                '%' . $request->search . '%'
            );
        }

        // Filter brand
        if ($request->filled('brand')) {
            $query->where('id_brand', $request->brand);
        }

        // Filter kategori
        if ($request->filled('kategori')) {
            $query->where('id_kategori', $request->kategori);
        }

        // Filter harga minimum
        if ($request->filled('min_harga')) {
            $query->where('harga', '>=', $request->min_harga);
        }

        // Filter harga maksimum
        if ($request->filled('max_harga')) {
            $query->where('harga', '<=', $request->max_harga);
        }

        $produks = $query->orderBy('id_produk', 'desc')
            ->paginate(8)
            ->withQueryString();

        $brands = Brand::all();
        $kategoris = Kategori::all();

        return view('produk.index', compact(
            'produks',
            'brands',
            'kategoris'
        ));
    }

    public function show($id)
    {
        $produk = Produk::with(['brand', 'kategori'])
            ->findOrFail($id);

        return view('produk.detail', compact('produk'));
    }
}
