<?php

namespace App\Http\Controllers;

class HalamanController extends Controller
{
    public function tentang()
    {
        return view('tentang');
    }

    public function kontak()
    {
        return view('kontak');
    }
}
