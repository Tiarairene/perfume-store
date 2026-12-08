<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReviewController extends Controller
{
    public function store(Request $request, $id)
    {
        if (!session()->has('user_id')) {
            return redirect()->route('login');
        }

        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'komentar' => 'nullable|string|max:1000',
        ]);

        DB::table('review')->insert([
            'id_user' => session('user_id'),
            'id_produk' => $id,
            'rating' => $request->rating,
            'komentar' => $request->komentar,
            'tanggal_review' => now(),
        ]);

        return back()->with('success', 'Review berhasil dikirim.');
    }
}
