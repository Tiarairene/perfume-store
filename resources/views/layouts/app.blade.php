<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Perfume Store')</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #fff7f8;
            color: #421522;
        }

        header {
            background: #ffffff;
            padding: 18px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #f2dce1;
        }

        .logo {
            font-size: 22px;
            font-weight: bold;
            color: #760d2c;
            text-decoration: none;
        }

        nav {
            display: flex;
            align-items: center;
            gap: 22px;
        }

        nav a {
            text-decoration: none;
            color: #421522;
            font-size: 14px;
            font-weight: 600;
        }

        nav a:hover {
            color: #a51b43;
        }

        .login-btn {
            background: #790d2e;
            color: white !important;
            padding: 9px 17px;
            border-radius: 7px;
        }

        main {
            min-height: 65vh;
            padding: 30px 7%;
        }

        footer {
            background: #790d2e;
            color: white;
            padding: 30px 7%;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 25px;
        }

        footer h3 {
            margin-bottom: 12px;
            font-size: 16px;
        }

        footer p,
        footer a {
            color: #f8dfe6;
            font-size: 13px;
            line-height: 1.8;
            text-decoration: none;
        }

        @media (max-width: 768px) {
            header {
                flex-direction: column;
                gap: 18px;
            }

            nav {
                flex-wrap: wrap;
                justify-content: center;
                gap: 14px;
            }

            footer {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    <header>
        <a href="{{ url('/') }}" class="logo">
            ♡ PERFUME STORE
        </a>

        <nav>
            <a href="{{ url('/') }}">Beranda</a>
            <a href="{{ url('/produk') }}">Produk</a>
            <a href="{{ url('/tentang-kami') }}">Tentang Kami</a>
            <a href="{{ url('/kontak') }}">Kontak</a>
            <a href="{{ url('/keranjang') }}">Keranjang</a>
            <a href="{{ url('/login') }}" class="login-btn">Login</a>
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

    <footer>
        <div>
            <h3>♡ PERFUME STORE</h3>
            <p>Toko parfum terpercaya dengan berbagai pilihan aroma berkualitas.</p>
        </div>

        <div>
            <h3>Informasi</h3>
            <p><a href="{{ url('/tentang-kami') }}">Tentang Kami</a></p>
            <p>Cara Belanja</p>
            <p>Kebijakan Privasi</p>
        </div>

        <div>
            <h3>Layanan</h3>
            <p>Bantuan</p>
            <p>Pengembalian</p>
            <p>FAQ</p>
        </div>

        <div>
            <h3>Ikuti Kami</h3>
            <p>Instagram · TikTok · YouTube</p>
        </div>
    </footer>

    @stack('scripts')

</body>
</html>
