
@extends('layouts.app')

@section('content')
<style>
    .checkout-page {
        max-width: 850px;
        margin: 40px auto;
        padding: 30px;
        background: white;
        border-radius: 15px;
        box-shadow: 0 3px 15px #00000010;
    }

    .checkout-page h1 {
        text-align: center;
        color: #702b42;
        margin-bottom: 25px;
    }

    .checkout-page h3 {
        color: #702b42;
        margin-top: 25px;
    }

    .checkout-item {
        display: flex;
        justify-content: space-between;
        padding: 12px 0;
        border-bottom: 1px solid #eee;
        color: #666;
    }

    .checkout-page label {
        display: block;
        margin: 15px 0 7px;
        color: #702b42;
        font-weight: bold;
    }

    .checkout-page textarea,
    .checkout-page select {
        width: 100%;
        padding: 12px;
        border: 1px solid #e5d5da;
        border-radius: 7px;
        box-sizing: border-box;
    }

    .checkout-total {
        text-align: right;
        color: #702b42;
        font-size: 21px;
        font-weight: bold;
        margin: 25px 0;
    }

    .btn-checkout {
        width: 100%;
        padding: 13px;
        background: #702b42;
        color: white;
        border: none;
        border-radius: 7px;
        cursor: pointer;
    }
</style>

<div class="checkout-page">
    <h1>Checkout</h1>

    @if(session('error'))
        <p style="color:red">{{ session('error') }}</p>
    @endif

    @if($errors->any())
        <p style="color:red">{{ $errors->first() }}</p>
    @endif

    <h3>Ringkasan Pesanan</h3>

    @foreach($details as $item)
        <div class="checkout-item">
            <span>{{ $item->nama_produk }} ({{ $item->jumlah }}x)</span>
            <span>
                Rp {{ number_format($item->harga * $item->jumlah, 0, ',', '.') }}
            </span>
        </div>
    @endforeach

    <div class="checkout-total">
        Total: Rp {{ number_format($total, 0, ',', '.') }}
    </div>

    <form action="{{ route('checkout.store') }}" method="POST">
        @csrf

        <h3>Informasi Pengiriman</h3>

        <label>Alamat Pengiriman</label>
        <textarea name="alamat_pengiriman" rows="4"
            placeholder="Masukkan alamat lengkap pengiriman"
            required>{{ old('alamat_pengiriman') }}</textarea>

        <label>Metode Pembayaran</label>
        <select name="metode_pembayaran" required>
            <option value="">Pilih Metode Pembayaran</option>
            <option value="Transfer Bank">Transfer Bank</option>
            <option value="COD">Cash on Delivery (COD)</option>
        </select>

        <button type="submit" class="btn-checkout">
            Buat Pesanan
        </button>
    </form>
</div>
@endsection
