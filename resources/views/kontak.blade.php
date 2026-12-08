
@extends('layouts.app')

@section('content')
<style>
    .kontak-page {
        background: #fffafb;
        padding: 50px 7%;
        min-height: 70vh;
    }

    .kontak-heading {
        text-align: center;
        margin-bottom: 40px;
    }

    .kontak-heading h1 {
        color: #702b42;
        font-size: 34px;
        margin-bottom: 10px;
    }

    .kontak-heading p {
        color: #777;
    }

    .kontak-content {
        max-width: 1000px;
        margin: auto;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 25px;
    }

    .kontak-card {
        background: white;
        padding: 30px;
        border-radius: 14px;
        box-shadow: 0 3px 15px #0000000d;
    }

    .kontak-card h2 {
        color: #702b42;
        margin-bottom: 22px;
    }

    .kontak-item {
        margin-bottom: 20px;
        color: #666;
        line-height: 1.7;
    }

    .kontak-item strong {
        display: block;
        color: #702b42;
        margin-bottom: 4px;
    }

    .kontak-item a {
        color: #8b304e;
        text-decoration: none;
    }

    .kontak-item a:hover {
        text-decoration: underline;
    }

    .kontak-note {
        background: #fff1f5;
        padding: 18px;
        border-radius: 10px;
        color: #702b42;
        line-height: 1.7;
        margin-top: 20px;
    }

    @media(max-width: 700px) {
        .kontak-content {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="kontak-page">

    <div class="kontak-heading">
        <h1>Hubungi Kami</h1>
        <p>Kami siap membantu dan menjawab pertanyaan Anda.</p>
    </div>

    <div class="kontak-content">

        <div class="kontak-card">
            <h2>Informasi Kontak</h2>

            <div class="kontak-item">
                <strong>Alamat</strong>
                Yogyakarta, Indonesia
            </div>

            <div class="kontak-item">
                <strong>Email</strong>
                <a href="mailto:perfumestore@email.com">
                    perfumestore@email.com
                </a>
            </div>

            <div class="kontak-item">
                <strong>WhatsApp</strong>
                <a href="https://wa.me/6281234567890" target="_blank">
                    0812-3456-7890
                </a>
            </div>
        </div>

        <div class="kontak-card">
            <h2>Media Sosial</h2>

            <div class="kontak-item">
                <strong>Instagram</strong>
                <a href="https://instagram.com/" target="_blank">
                    @perfumestore
                </a>
            </div>

            <div class="kontak-item">
                <strong>TikTok</strong>
                <a href="https://tiktok.com/" target="_blank">
                    @perfumestore
                </a>
            </div>

            <div class="kontak-note">
                Terima kasih telah mengunjungi Perfume Store.
                Jangan ragu untuk menghubungi kami jika membutuhkan
                informasi mengenai produk dan pemesanan.
            </div>
        </div>

    </div>
</div>
@endsection
