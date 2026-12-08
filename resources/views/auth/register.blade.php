
@extends('layouts.app')

@section('content')
<style>
    .auth-container {
        max-width: 450px;
        margin: 45px auto;
        padding: 35px;
        background: white;
        border-radius: 15px;
        box-shadow: 0 3px 15px #00000010;
    }

    .auth-container h2 {
        text-align: center;
        color: #702b42;
        margin-bottom: 25px;
    }

    .auth-container input,
    .auth-container textarea {
        width: 100%;
        padding: 12px;
        margin-bottom: 14px;
        border: 1px solid #e5d5da;
        border-radius: 7px;
        box-sizing: border-box;
    }

    .auth-container button {
        width: 100%;
        padding: 12px;
        background: #702b42;
        color: white;
        border: none;
        border-radius: 7px;
        cursor: pointer;
    }

    .auth-container p {
        text-align: center;
        color: #666;
        margin-top: 20px;
    }

    .auth-container a {
        color: #8b304e;
    }
</style>

<div class="auth-container">
    <h2>Registrasi Pelanggan</h2>

    @if($errors->any())
        <div style="color:red; margin-bottom:15px;">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('register.process') }}" method="POST">
        @csrf

        <input type="text" name="nama_user"
            placeholder="Nama Lengkap" value="{{ old('nama_user') }}" required>

        <input type="email" name="email_user"
            placeholder="Email" value="{{ old('email_user') }}" required>

        <input type="text" name="telepon"
            placeholder="Nomor Telepon">

        <input type="password" name="password"
            placeholder="Password (minimal 8 karakter)" required>

        <input type="password" name="password_confirmation"
            placeholder="Konfirmasi Password" required>

        <textarea name="alamat" placeholder="Alamat"></textarea>

        <button type="submit">Daftar Sekarang</button>
    </form>

    <p>Sudah punya akun? <a href="{{ route('login') }}">Login di sini</a></p>
</div>
@endsection
