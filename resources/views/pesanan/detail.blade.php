
@extends('layouts.app')

@section('content')
<style>
    .detail-pesanan {
        max-width: 850px;
        margin: 40px auto;
        padding: 30px;
        background: white;
        border-radius: 15px;
        box-shadow: 0 3px 15px #00000010;
    }

    .detail-pesanan h1,
    .detail-pesanan h3 {
        color: #702b42;
    }

    .detail-pesanan p {
        color: #666;
        line-height: 1.8;
    }

    .item-pesanan {
        padding: 15px 0;
        border-bottom: 1px solid #eee;
    }

    .total-pesanan {
        text-align: right;
        color: #702b42 !important;
        font-size: 20px;
        font-weight: bold;
    }

    .btn-kembali {
        display: inline-block;
        background: #702b42;
        color: white;
        padding: 10px 18px;
        border-radius: 7px;
        text-decoration: none;
    }
</style>

<div class="detail-pesanan">
    <h1>Detail Pesanan</h1>

    <p>Nomor Pesanan: #{{ $pesanan->id_pesanan }}</p>
    <p>Tanggal: {{ $pesanan->tanggal_pesanan }}</p>
    <p>Alamat: {{ $pesanan->alamat_pengiriman }}</p>
    <p>Metode Pembayaran: {{ $pesanan->metode_pembayaran }}</p>
    <p>Status: {{ $pesanan->status }}</p>

    <h3>Produk yang Dipesan</h3>

    @foreach($details as $item)
        <div class="item-pesanan">
            <strong>{{ $item->nama_produk }}</strong>
            <p>Jumlah: {{ $item->jumlah }}</p>
            <p>Harga: Rp {{ number_format($item->harga, 0, ',', '.') }}</p>
            <p>Subtotal: Rp {{ number_format($item->subtotal, 0, ',', '.') }}</p>
        </div>
    @endforeach

    <p class="total-pesanan">
        Total: Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}
    </p>

    <a href="{{ route('pesanan.index') }}" class="btn-kembali">
        Kembali
    </a>
</div>
@endsection
