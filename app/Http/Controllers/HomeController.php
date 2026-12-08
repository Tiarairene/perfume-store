<?php
namespace App\Http\Controllers;
use App\Models\Produk;
use App\Models\Kategori;

class HomeController extends Controller
{
    public function index()
    {
        $produks = Produk::where('status', 'aktif')
            ->orderBy('id_produk', 'desc')
            ->take(4)
            ->get();

        $kategoris = Kategori::all();

        return view('home', compact('produks', 'kategoris'));
    }
}
