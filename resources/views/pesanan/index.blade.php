
@extends('layouts.app')

@section('content')
<style>
    .pesanan-page {
        max-width: 950px;
        margin: 40px auto;
        padding: 30px;
        background: white;
        border-radius: 15px;
        box-shadow: 0 3px 15px #00000010;
    }

    .pesanan-page h1 {
        text-align: center;
        color: #702b42;
        margin-bottom: 30px;
    }

    .pesanan-item {
        padding: 20px;
        border-bottom: 1px solid #eee;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
    }

    .pesanan-item h3 {
        color: #702b42;
    }

    .pesanan-item p {
        color: #666;
    }

    .status {
        color: #8b304e;
        font-weight: bold;
    }

    .btn-detail {
        background: #702b42;
        color: white;
        padding: 10px 15px;
        border-radius: 7px;
        text-decoration: none;
    }
</style>

<div class="pesanan-page">
    <h1>Riwayat Pesanan</h1>

    @forelse($pesanans as $pesanan)
        <div class="pesanan-item">
            <div>
                <h3>Pesanan #{{ $pesanan->id_pesanan }}</h3>
                <p>{{ $pesanan->tanggal_pesanan }}</p>
                <p>
                    Total: Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}
                </p>
                <p class="status">Status: {{ $pesanan->status }}</p>
            </div>

            <a href="{{ route('pesanan.detail', $pesanan->id_pesanan) }}"
                class="btn-detail">
                Lihat Detail
            </a>
        </div>
    @empty
        <p style="text-align:center;color:#777;">
            Belum ada riwayat pesanan.
        </p>
    @endforelse
</div>
@endsection
