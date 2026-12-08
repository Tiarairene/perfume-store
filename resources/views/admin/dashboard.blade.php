
@extends('layouts.app')

@section('content')
<style>
    .admin-dashboard {
        padding: 40px 6%;
        min-height: 65vh;
    }

    .admin-dashboard h1 {
        color: #702b42;
        margin-bottom: 10px;
    }

    .admin-dashboard p {
        color: #777;
    }

    .dashboard-cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin: 30px 0;
    }

    .dashboard-card {
        background: white;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 3px 12px #00000010;
    }

    .dashboard-card h3 {
        color: #702b42;
    }

    .dashboard-card h2 {
        color: #8b304e;
        font-size: 28px;
    }

    .admin-logout {
        background: #702b42;
        color: white;
        border: none;
        padding: 11px 20px;
        border-radius: 7px;
        cursor: pointer;
    }
</style>

<div class="admin-dashboard">
    <h1>Dashboard Admin</h1>
    <p>Selamat datang, {{ session('admin_name') }}!</p>

    <div class="dashboard-cards">
        <div class="dashboard-card">
            <h3>Total Produk</h3>
            <h2>{{ $jumlahProduk }}</h2>
        </div>

        <div class="dashboard-card">
            <h3>Total Pesanan</h3>
            <h2>{{ $jumlahPesanan }}</h2>
        </div>

        <div class="dashboard-card">
            <h3>Total Pelanggan</h3>
            <h2>{{ $jumlahPelanggan }}</h2>
        </div>

        <div class="dashboard-card">
            <h3>Total Penjualan</h3>
            <h2>Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</h2>
        </div>
    </div>

    <form action="{{ route('admin.logout') }}" method="POST">
        @csrf
        <button type="submit" class="admin-logout">Logout Admin</button>
    </form>
</div>
@endsection
