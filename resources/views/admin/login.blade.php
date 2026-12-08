
@extends('layouts.app')

@section('content')
<style>
    .admin-login {
        max-width: 430px;
        margin: 60px auto;
        padding: 35px;
        background: white;
        border-radius: 15px;
        box-shadow: 0 3px 15px #00000010;
    }

    .admin-login h2 {
        text-align: center;
        color: #702b42;
        margin-bottom: 25px;
    }

    .admin-login input {
        width: 100%;
        padding: 12px;
        margin-bottom: 16px;
        border: 1px solid #e5d5da;
        border-radius: 7px;
        box-sizing: border-box;
    }

    .admin-login button {
        width: 100%;
        padding: 12px;
        background: #702b42;
        color: white;
        border: none;
        border-radius: 7px;
        cursor: pointer;
    }
</style>

<div class="admin-login">
    <h2>Login Administrator</h2>

    @if($errors->any())
        <p style="color:red">{{ $errors->first() }}</p>
    @endif

    <form action="{{ route('admin.login.process') }}" method="POST">
        @csrf

        <input type="email" name="email_admin"
            placeholder="Email Admin" required>

        <input type="password" name="password"
            placeholder="Password" required>

        <button type="submit">Login Admin</button>
    </form>
</div>
@endsection
