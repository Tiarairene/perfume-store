@extends('layouts.app')

@section('content')
<style>
    .cart-page {
        padding: 40px 7%;
        background: #fffafb;
        min-height: 65vh;
    }

    .cart-page h1 {
        text-align: center;
        color: #702b42;
        margin-bottom: 30px;
    }

    .cart-box {
        max-width: 950px;
        margin: auto;
        background: white;
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0 3px 15px #00000010;
    }

    .cart-item {
        display: flex;
        align-items: center;
        gap: 20px;
        padding: 18px 0;
        border-bottom: 1px solid #eee;
    }

    .cart-item img {
        width: 110px;
        height: 110px;
        object-fit: cover;
        border-radius: 10px;
    }

    .cart-info {
        flex: 1;
    }

    .cart-info h3 {
        color: #702b42;
        margin-top: 0;
    }

    .cart-info p {
        color: #777;
    }

    .cart-info input {
        width: 65px;
        padding: 7px;
        border: 1px solid #ddd;
        border-radius: 5px;
    }

    .btn-cart {
        padding: 8px 13px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        color: white;
        background: #702b42;
    }

    .btn-delete {
        background: #b33b55;
    }

    .cart-total {
        text-align: right;
        margin-top: 25px;
        color: #702b42;
        font-size: 20px;
        font-weight: bold;
    }

    .empty-cart {
        text-align: center;
        padding: 35px;
        color: #777;
    }

    .empty-cart a {
        color: #702b42;
    }
</style>

<div class="cart-page">
    <h1>Keranjang Belanja</h1>

    <div class="cart-box">

        @if(session('success'))
            <p style="color:green">{{ session('success') }}</p>
        @endif

        @if(session('error'))
            <p style="color:red">{{ session('error') }}</p>
        @endif

        @if($details->count() > 0)

            @foreach($details as $item)
                <div class="cart-item">

                    <img
                        src="{{ asset('storage/produk/' . $item->gambar) }}"
                        alt="{{ $item->nama_produk }}">

                    <div class="cart-info">
                        <h3>{{ $item->nama_produk }}</h3>

                        <p>
                            Rp {{ number_format($item->harga, 0, ',', '.') }}
                        </p>

                        <form action="{{ route('cart.update', $item->id_detail_keranjang) }}"
                            method="POST">
                            @csrf
                            @method('PUT')

                            <input type="number" name="jumlah"
                                value="{{ $item->jumlah }}"
                                min="1" max="{{ $item->stok }}" required>

                            <button class="btn-cart" type="submit">
                                Update
                            </button>
                        </form>

                        <p>
                            Subtotal: Rp
                            {{ number_format($item->harga * $item->jumlah, 0, ',', '.') }}
                        </p>
                    </div>

                    <form action="{{ route('cart.destroy', $item->id_detail_keranjang) }}"
                        method="POST">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn-cart btn-delete">
                            Hapus
                        </button>
                    </form>

                </div>
            @endforeach

            <div class="cart-total">
                Total: Rp
                {{ number_format($details->sum(fn($item) => $item->harga * $item->jumlah), 0, ',', '.') }}
            </div>

            <p style="text-align:right; margin-top:20px;">
                <a href="{{ route('produk.index') }}">Lanjut Belanja</a>
            </p>

        @else
            <div class="empty-cart">
                <h3>Keranjang masih kosong</h3>
                <p>Yuk, temukan parfum favoritmu!</p>
                <a href="{{ route('produk.index') }}">Lihat Produk</a>
            </div>
        @endif

    </div>
</div>
@endsection
