
@extends('layouts.app')

@section('content')
<style>
    .admin-produk {
        padding: 40px 5%;
    }

    .admin-produk h1 {
        color: #702b42;
        margin-bottom: 20px;
    }

    .btn-tambah {
        display: inline-block;
        background: #702b42;
        color: white;
        padding: 11px 18px;
        border-radius: 7px;
        text-decoration: none;
        margin-bottom: 20px;
    }

    .tabel-produk {
        width: 100%;
        border-collapse: collapse;
        background: white;
        border-radius: 10px;
        overflow: hidden;
    }

    .tabel-produk th,
    .tabel-produk td {
        padding: 13px;
        border-bottom: 1px solid #eee;
        text-align: left;
    }

    .tabel-produk th {
        background: #702b42;
        color: white;
    }

    .tabel-produk img {
        width: 65px;
        height: 65px;
        object-fit: cover;
        border-radius: 7px;
    }

    .btn-edit, .btn-hapus {
        padding: 7px 11px;
        border: none;
        border-radius: 5px;
        color: white;
        cursor: pointer;
        text-decoration: none;
    }

    .btn-edit {
        background: #b47720;
    }

    .btn-hapus {
        background: #b33b55;
    }
</style>

<div class="admin-produk">
    <h1>Kelola Produk</h1>

    @if(session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif

    <a href="{{ route('admin.produk.create') }}" class="btn-tambah">
        + Tambah Produk
    </a>

    <table class="tabel-produk">
        <thead>
            <tr>
                <th>No</th>
                <th>Gambar</th>
                <th>Nama Produk</th>
                <th>Brand</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($produks as $produk)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        @if($produk->gambar)
                            <img src="{{ asset('storage/produk/' . $produk->gambar) }}">
                        @endif
                    </td>
                    <td>{{ $produk->nama_produk }}</td>
                    <td>{{ $produk->brand->nama_brand ?? '-' }}</td>
                    <td>{{ $produk->kategori->nama_kategori ?? '-' }}</td>
                    <td>Rp {{ number_format($produk->harga, 0, ',', '.') }}</td>
                    <td>{{ $produk->stok }}</td>
                    <td>
                        <a href="{{ route('admin.produk.edit', $produk->id_produk) }}"
                           class="btn-edit">Edit</a>

                        <form action="{{ route('admin.produk.destroy', $produk->id_produk) }}"
                              method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-hapus"
                                onclick="return confirm('Yakin ingin menghapus produk ini?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align:center;">
                        Belum ada produk.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
