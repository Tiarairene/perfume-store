@extends('layouts.app')

@section('content')
<style>
    .tentang-page {
        background: #fffafb;
        padding: 55px 7%;
    }

    .tentang-hero {
        text-align: center;
        margin-bottom: 45px;
    }

    .tentang-hero h1 {
        color: #702b42;
        font-size: 34px;
        margin-bottom: 12px;
    }

    .tentang-hero p {
        color: #777;
        font-size: 16px;
    }

    .tentang-content {
        max-width: 950px;
        margin: auto;
        background: white;
        padding: 40px;
        border-radius: 15px;
        box-shadow: 0 3px 15px #0000000d;
        text-align: center;
    }

    .tentang-content h2 {
        color: #702b42;
        margin-bottom: 18px;
    }

    .tentang-content p {
        color: #666;
        line-height: 1.9;
        margin-bottom: 18px;
    }

    .tentang-highlight {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin-top: 35px;
    }

    .highlight-card {
        background: #fff3f6;
        padding: 25px 15px;
        border-radius: 12px;
    }

    .highlight-card h3 {
        color: #702b42;
        margin-bottom: 10px;
    }

    .highlight-card p {
        font-size: 14px;
        margin: 0;
    }

    @media(max-width: 650px) {
        .tentang-highlight {
            grid-template-columns: 1fr;
        }

        .tentang-content {
            padding: 25px;
        }
    }
</style>

<div class="tentang-page">

    <div class="tentang-hero">
        <h1>Tentang Kami</h1>
        <p>Mengenal lebih dekat Perfume Store</p>
    </div>

    <div class="tentang-content">
        <h2>Selamat Datang di Perfume Store</h2>

        <p>
            Perfume Store merupakan toko parfum online yang menyediakan
            berbagai pilihan aroma untuk melengkapi aktivitas dan gaya
            setiap pelanggan. Kami menghadirkan koleksi parfum dengan
            karakter aroma yang beragam agar pelanggan dapat menemukan
            parfum yang sesuai dengan selera mereka.
        </p>

        <p>
            Melalui website ini, pelanggan dapat melihat koleksi produk,
            mengetahui informasi parfum, dan melakukan pemesanan dengan
            lebih mudah dan praktis.
        </p>

        <div class="tentang-highlight">

            <div class="highlight-card">
                <h3>Koleksi Pilihan</h3>
                <p>Menyediakan beragam pilihan parfum dengan aroma menarik.</p>
            </div>

            <div class="highlight-card">
                <h3>Mudah Diakses</h3>
                <p>Memudahkan pelanggan mencari dan melihat produk secara online.</p>
            </div>

            <div class="highlight-card">
                <h3>Pelayanan</h3>
                <p>Memberikan pengalaman berbelanja yang nyaman dan praktis.</p>
            </div>

        </div>
    </div>

</div>
@endsection
