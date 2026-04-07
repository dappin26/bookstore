<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Toko Buku</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f8f9fa;
            overflow-x: hidden;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Navbar Styles */
        .navbar {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            color: white;
            padding: 1rem 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 4px 15px rgba(30, 60, 114, 0.2);
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1.5rem;
            font-weight: bold;
            color: white;
            text-decoration: none;
        }

        .navbar-menu {
            display: flex;
            align-items: center;
            gap: 5px;
            list-style: none;
        }

        .navbar-menu li a {
            color: rgba(255, 255, 255, 0.85);
            text-decoration: none;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 500;
        }

        .navbar-menu li a:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white;
        }

        .navbar-menu li a.active {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            font-weight: 600;
        }

        .navbar-user {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-greeting {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 500;
        }

        .user-avatar {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            padding: 2rem;
            max-width: 1200px;
            width: 100%;
            margin: 0 auto;
        }

        .btn {
            padding: 0.6rem 1.2rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            text-decoration: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(30, 60, 114, 0.4);
        }

        .btn-danger {
            background: #e74c3c;
            color: white;
        }

        .btn-danger:hover {
            background: #c0392b;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(231, 76, 60, 0.4);
        }

        .btn-logout {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: white;
            padding: 0.4rem 0.8rem;
            border-radius: 6px;
            font-size: 0.9rem;
        }

        .btn-logout:hover {
            background: rgba(231, 76, 60, 0.8);
            border-color: transparent;
        }

        .btn-success {
            background: linear-gradient(135deg, #2ecc71, #27ae60);
            color: white;
        }

        .btn-warning {
            background: linear-gradient(135deg, #f39c12, #e67e22);
            color: white;
        }

        .alert {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .wa-float-button {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 60px;
            height: 60px;
            background: #25D366;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            box-shadow: 0 4px 12px rgba(37, 211, 102, 0.4);
            cursor: pointer;
            transition: all 0.3s ease;
            z-index: 1000;
            text-decoration: none;
        }

        .wa-float-button:hover {
            background: #20BA5A;
            transform: scale(1.1);
            box-shadow: 0 6px 20px rgba(37, 211, 102, 0.6);
        }

        /* Mobile Responsive */
        .mobile-menu-btn {
            display: none;
            background: transparent;
            border: none;
            color: white;
            font-size: 1.5rem;
            cursor: pointer;
        }

        @media (max-width: 992px) {
            .navbar {
                flex-wrap: wrap;
                padding: 1rem;
            }

            .mobile-menu-btn {
                display: block;
            }

            .navbar-menu {
                display: none;
                flex-direction: column;
                width: 100%;
                margin-top: 1rem;
                align-items: flex-start;
                gap: 10px;
                padding-top: 1rem;
                border-top: 1px solid rgba(255, 255, 255, 0.1);
            }

            .navbar-menu.show {
                display: flex;
            }

            .navbar-menu li {
                width: 100%;
            }

            .navbar-menu li a {
                padding: 0.8rem;
                width: 100%;
            }

            .navbar-user {
                display: none;
                width: 100%;
                padding-top: 10px;
                margin-top: 10px;
                border-top: 1px solid rgba(255, 255, 255, 0.1);
                justify-content: space-between;
            }

            .navbar-user.show {
                display: flex;
            }
        }
    </style>
    @yield('styles')
</head>

<body>
    <!-- Navbar -->
    <header class="navbar">
        <a href="{{ route('pelanggan.dashboard') }}" class="navbar-brand">
            <i class="fas fa-book-open"></i>
            Toko Buku
        </a>

        <button class="mobile-menu-btn" id="mobileMenuBtn">
            <i class="fas fa-bars"></i>
        </button>

        <ul class="navbar-menu" id="navbarMenu">
            <li>
                <a href="{{ route('pelanggan.dashboard') }}" class="{{ Request::routeIs('pelanggan.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-home"></i> Dashboard
                </a>
            </li>
            <li>
                <a href="{{ route('pelanggan.katalog') }}" class="{{ Request::routeIs('pelanggan.katalog') ? 'active' : '' }}">
                    <i class="fas fa-book"></i> Katalog Buku
                </a>
            </li>
            <li>
                <a href="{{ route('pelanggan.keranjang') }}" class="{{ Request::routeIs('pelanggan.keranjang') ? 'active' : '' }}">
                    <i class="fas fa-shopping-cart"></i> Keranjang
                </a>
            </li>
            <li>
                <a href="{{ route('pelanggan.pesanan') }}" class="{{ Request::routeIs('pelanggan.pesanan') ? 'active' : '' }}">
                    <i class="fas fa-shopping-bag"></i> Pesanan Saya
                </a>
            </li>
            <li>
                <a href="{{ route('pelanggan.profil') }}" class="{{ Request::routeIs('pelanggan.profil') ? 'active' : '' }}">
                    <i class="fas fa-user-circle"></i> Profil
                </a>
            </li>
            <li>
                <a href="{{ route('pelanggan.bantuan') }}" class="{{ Request::routeIs('pelanggan.bantuan') ? 'active' : '' }}">
                    <i class="fas fa-question-circle"></i> Bantuan
                </a>
            </li>
        </ul>

        <div class="navbar-user" id="navbarUser">
            <div class="user-greeting">
                <div class="user-avatar">
                    <i class="fas fa-user"></i>
                </div>
                <span>Hai, {{ Auth::guard('pengguna')->user()->nama }}</span>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-logout" title="Logout">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </form>
        </div>
    </header>

    <!-- Main Content -->
    <main class="main-content">
        @if(session('success'))
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
        @endif

        @if(session('error'))
        <div class="alert alert-error">
            <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
        </div>
        @endif

        @yield('content')
    </main>

    <!-- Floating WhatsApp Button -->
    <a href="https://wa.me/6283878678160?text=Halo%20Admin%20Toko%20Buku,%20saya%20ingin%20bertanya%20tentang..."
        target="_blank"
        class="wa-float-button"
        title="Hubungi Admin via WhatsApp">
        <i class="fab fa-whatsapp"></i>
    </a>

    <script>
        // Mobile menu toggle
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const navbarMenu = document.getElementById('navbarMenu');
        const navbarUser = document.getElementById('navbarUser');

        if (mobileMenuBtn) {
            mobileMenuBtn.addEventListener('click', () => {
                navbarMenu.classList.toggle('show');
                navbarUser.classList.toggle('show');
            });
        }
    </script>

    <!-- Widget Chat In-App -->
    @include('pelanggan.chat_widget')

    @yield('scripts')
</body>

</html>