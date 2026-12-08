<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Brand - Perfume Store</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            padding: 30px;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        input, textarea {
            width: 100%;
            padding: 10px;
            margin: 8px 0 18px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }

        label {
            font-weight: bold;
        }

        button, .back {
            padding: 10px 15px;
            background: #222;
            color: white;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            cursor: pointer;
        }

        .error {
            color: red;
            margin-bottom: 12px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Tambah Brand Parfum</h2>

    @if ($errors->any())
        <div class="error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('brands.store') }}" method="POST"
          enctype="multipart/form-data">
        @csrf

        <label>Nama Brand</label>
        <input type="text" name="nama_brand"
               value="{{ old('nama_brand') }}" required>

        <label>Logo Brand</label>
        <input type="file" name="logo" accept="image/*">

        <label>Deskripsi</label>
        <textarea name="deskripsi" rows="4">{{ old('deskripsi') }}</textarea>

        <button type="submit">Simpan Brand</button>
        <a href="{{ route('brands.index') }}" class="back">Kembali</a>
    </form>
</div>

</body>
</html>
