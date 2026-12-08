<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Brand - Perfume Store</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 1000px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        h2 {
            color: #333;
        }

        .btn {
            display: inline-block;
            padding: 10px 15px;
            background: #222;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            border: none;
            cursor: pointer;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #eee;
        }

        .success {
            background: #d4edda;
            padding: 12px;
            margin: 15px 0;
            color: #155724;
        }
    </style>
</head>
<body>

<div class="container">

    <h2>Data Brand Parfum</h2>

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('brands.create') }}" class="btn">
        + Tambah Brand
    </a>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Brand</th>
                <th>Logo</th>
                <th>Deskripsi</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($brands as $brand)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $brand->nama_brand }}</td>
                    <td>
                        @if($brand->logo)
                            <img src="{{ asset('storage/'.$brand->logo) }}"
                                 width="60" alt="Logo Brand">
                        @else
                            -
                        @endif
                    </td>
                    <td>{{ $brand->deskripsi ?? '-' }}</td>
                    <td>
                        <a href="{{ route('brands.edit', $brand->id_brand) }}">
                            Edit
                        </a>

                        <form action="{{ route('brands.destroy', $brand->id_brand) }}"
                              method="POST"
                              onsubmit="return confirm('Yakin ingin menghapus brand ini?')"
                              style="display:inline;">
                            @csrf
                            @method('DELETE')

                            <button type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Belum ada data brand.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>

</body>
</html>
