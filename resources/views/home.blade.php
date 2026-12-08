@extends('layouts.app')

@section('title', 'Beranda - Perfume Store')

@section('content')

<style>
    .hero {
        min-height: 330px;
        padding: 55px;
        border-radius: 18px;
        background: linear-gradient(100deg, #f9dfe5, #fceef0);
        display: flex;
        align-items: center;
        justify-content: space-between;
        overflow: hidden;
    }

    .hero-content {
        max-width: 480px;
    }

    .hero h1 {
        font-family: Georgia, serif;
        font-size: 38px;
        color: #72132d;
        margin-bottom: 15px;
    }

    .hero p {
        color: #68434d;
        line-height: 1.7;
        margin-bottom: 22px;
    }

    .btn-primary {
        display: inline-block;
        background: #790d2e;
        color: white;
        padding: 12px 22px;
        border-radius: 7px;
        text-decoration: none;
        font-size: 14px;
    }

    .hero-decoration {
        font-size: 115px;
        margin-right: 50px;
    }

    .section {
        margin-top: 45px;
    }

    .section-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .section-heading h2 {
        font-family: Georgia, serif;
        color: #72132d;
        font-size: 25px;
    }

    .section-heading a {
        color: #790d2e;
        text-decoration: none;
        font-size: 13px;
    }

    .product-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 18px;
    }

    .product-card {
        background: white;
        border: 1px solid #f3dce2;
        border-radius: 12px;
        padding: 12px;
        transition: .2s;
    }

    .product-card:hover {
        transform: translateY(-4px);
    }

    .product-image {
        height: 175px;
        background: #f9e7eb;
        border-radius: 9px;
        display: flex;
        justify-content: center;
        align-items: center;
        overflow: hidden;
    }

    .product-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .product-image span {
        font-size: 65px;
    }

    .product-card h3 {
        margin-top: 12px;
        font-size: 15px;
        color: #421522;
    }

    .product-card p {
        font-size: 12px;
        color: #92717a;
        margin: 5px 0;
    }

    .price {
        color: #790d2e;
        font-weight: bold;
        font-size: 14px;
    }

    .category-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 18px;
    }

    .category-card {
        background: #f8e3e8;
        border-radius: 12px;
        padding: 25px 12px;
        text-align: center;
        color: #72132d;
    }

    .category-card span {
        font-size: 35px;
    }

    .category-card h3 {
        margin-top: 10px;
        font-size: 15px;
    }

    .empty {
        color: #92717a;
        background: white;
        padding: 25px;
        border-radius: 10px;
    }

    @media (max-width: 768px) {
        .hero {
            padding: 30px;
        }

        .hero h1 {
            font-size: 28px;
        }

        .hero-decoration {
            display: none;
        }

        .product-grid,
        .category-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }
</style>

<section class="hero">
    <div class="hero-content">
        <h1>Temukan Parfume Favoritmu</h1>

        <p>
            Pilihan parfum berkualitas dengan aroma elegan
            untuk menemani setiap kesempatan.
        </p>

        <a href="{{ url('/produk') }}" class="btn-primary">
            Belanja Sekarang →
        </a>
    </div>

    <div class="hero-decoration">🌸</div>
</section>

<section class="section">
    <div class="section-heading">
        <h2>Produk Terbaru</h2>
        <a href="{{ url('/produk') }}">Lihat Semua →</a>
    </div>

    @if($produks->count() > 0)
        <div class="product-grid">
            @foreach($produks as $produk)
                <div class="product-card">
                    <div class="product-image">
                        @if($produk->gambar)
                            <img
                                src="{{ asset('storage/produk/'.$produk->gambar) }}"
                                alt="{{ $produk->nama_produk }}"
                            >
                        @else
                            <span>🌸</span>
                        @endif
                    </div>

                    <h3>{{ $produk->nama_produk }}</h3>

                    <p>Eau de Parfum</p>

                    <div class="price">
                        Rp {{ number_format($produk->harga, 0, ',', '.') }}
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <p class="empty">Belum ada produk yang tersedia.</p>
    @endif
</section>

<section class="section">
    <div class="section-heading">
        <h2>Kategori Parfume</h2>
    </div>

    @if($kategoris->count() > 0)
        <div class="category-grid">
            @foreach($kategoris as $kategori)
                <div class="category-card">
                    <span>✿</span>
                    <h3>{{ $kategori->nama_kategori }}</h3>
                </div>
            @endforeach
        </div>
    @else
        <p class="empty">Belum ada kategori parfum.</p>
    @endif
</section>

@endsection
