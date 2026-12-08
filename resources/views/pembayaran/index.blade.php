
@extends('layouts.app')

@section('content')
<style>
    .payment-box {
        max-width: 750px;
        margin: 45px auto;
        padding: 35px;
        background: white;
        border-radius: 15px;
        box-shadow: 0 3px 15px #00000010;
    }

    .payment-box h1 {
        text-align: center;
        color: #702b42;
        margin-bottom: 25px;
    }

    .payment-info {
        background: #fff3f6;
        padding: 20px;
        border-radius: 10px;
        margin-bottom: 25px;
        line-height: 1.8;
        color: #666;
    }

    .payment-info strong {
        color: #702b42;
    }

    .payment-status {
        color: #b47720;
        font-weight: bold;
    }

    .btn-payment {
        display: block;
        width: 100%;
        padding: 13px;
        background: #702b42;
        color: white;
        border: none;
        border-radius: 7px;
        cursor: pointer;
        text-align: center;
        text-decoration: none;
        box-sizing: border-box;
    }
</style>

<div class="payment-box">
    <h1>Pembayaran</h1>

    @if(session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif

    <div class="payment-info">
        <p><strong>Nomor Pesanan:</strong> #{{ $pesanan->id_pesanan }}</p>

        <p><strong>Total Pembayaran:</strong>
            Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}
        </p>

        <p><strong>Metode Pembayaran:</strong>
            {{ $pesanan->metode_pembayaran }}
        </p>

        <p><strong>Status Pembayaran:</strong>
            <span class="payment-status">
                {{ $pembayaran->status ?? 'Belum diproses' }}
            </span>
        </p>
    </div>

    @if(!$pembayaran)
        <form action="{{ route('pembayaran.store', $pesanan->id_pesanan) }}"
              method="POST">
            @csrf
            <button type="submit" class="btn-payment">
                Konfirmasi Pembayaran
            </button>
        </form>
    @else
        <p style="text-align:center;color:#666;">
            Data pembayaran sudah tercatat dan menunggu konfirmasi.
        </p>
    @endif

    <p style="text-align:center;margin-top:20px;">
        <a href="{{ route('pesanan.index') }}" style="color:#702b42;">
            Kembali ke Riwayat Pesanan
        </a>
    </p>
</div>
@endsection
