@extends('layouts.app')
@section('content')
<style>
    .detail-container {
        max-width: 1050px;
        margin: 45px auto;
        padding: 25px;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 40px;
        background: white;
        border-radius: 15px;
        box-shadow: 0 3px 15px #00000010;
    }

    .detail-image {
        width: 100%;
        height: 430px;
        object-fit: cover;
        border-radius: 12px;
        background: #f8e9ed;
    }

    .detail-info {
        padding: 15px 5px;
    }

    .detail-info h1 {
        color: #702b42;
        margin-bottom: 12px;
    }

    .detail-brand {
        color: #888;
        margin-bottom: 20px;
    }

    .detail-price {
        color: #8b304e;
        font-size: 25px;
        font-weight: bold;
        margin: 20px 0;
    }

    .detail-description {
        color: #666;
        line-height: 1.8;
        margin-bottom: 20px;
    }

    .detail-stock {
        margin-bottom: 25px;
        color: #555;
    }

    .btn-kembali {
        display: inline-block;
        background: #702b42;
        color: white;
        padding: 12px 25px;
        border-radius: 7px;
        text-decoration: none;
    }

    @media (max-width: 700px) {
        .detail-container {
            grid-template-columns: 1fr;
            margin: 20px;
        }

        .detail-image {
            height: 300px;
        }
    }
</style>

<div class="detail-container">

    <div>
        @if($produk->gambar)
            <img
                src="{{ asset('storage/produk/' . $produk->gambar) }}"
                alt="{{ $produk->nama_produk }}"
                class="detail-image">
        @else
            <img
                src="https://placehold.co/500x500?text=Parfum"
                alt="Gambar parfum"
                class="detail-image">
        @endif
    </div>

    <div class="detail-info">
        <h1>{{ $produk->nama_produk }}</h1>

        <div class="detail-brand">
            Brand: {{ $produk->brand->nama_brand ?? 'Tidak tersedia' }}
        </div>

        <div class="detail-price">
            Rp {{ number_format($produk->harga, 0, ',', '.') }}
        </div>

        <p class="detail-description">
            {{ $produk->deskripsi ?? 'Belum ada deskripsi produk.' }}
        </p>

        <p class="detail-stock">
            Stok tersedia: {{ $produk->stok }}
        </p>

        <p class="detail-stock">
            Kategori: {{ $produk->kategori->nama_kategori ?? 'Tidak tersedia' }}
        </p>

       <form action="{{ route('cart.store', $produk->id_produk) }}" method="POST">
    @csrf
    <button type="submit" class="btn-kembali">
        Tambah ke Keranjang
    </button>
</form>


<hr style="margin:30px 0;">

<h2 style="color:#702b42;">Berikan Review Produk</h2>

@if(session('success'))
    <p style="color:green;">{{ session('success') }}</p>
@endif

@if($errors->any())
    <p style="color:red;">{{ $errors->first() }}</p>
@endif

<form action="{{ route('review.store', $produk->id_produk) }}"
      method="POST">
    @csrf

    <label>Rating</label>
    <select name="rating" required
        style="display:block;width:100%;padding:12px;margin:10px 0 15px;">
        <option value="">Pilih Rating</option>
        <option value="5">5 - Sangat Baik</option>
        <option value="4">4 - Baik</option>
        <option value="3">3 - Cukup</option>
        <option value="2">2 - Kurang</option>
        <option value="1">1 - Sangat Kurang</option>
    </select>

    <label>Komentar</label>
    <textarea name="komentar" rows="3"
        placeholder="Tulis pengalaman kamu menggunakan produk ini..."
        style="display:block;width:100%;padding:12px;margin:10px 0 15px;box-sizing:border-box;"></textarea>

    <button type="submit"
        class="btn-detail">
        Kirim Review
    </button>
</form>


<a href="{{ route('produk.index') }}" class="btn-kembali">
    Kembali ke Produk
</a>
    </div>

</div>
@endsection
