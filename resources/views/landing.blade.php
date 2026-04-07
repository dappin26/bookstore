<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Toko Buku Online - Temukan koleksi buku terbaik dengan harga terjangkau">
    <title>Toko Buku Online - Temukan Buku Favoritmu</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #1e3c72;
            --primary-dark: #152d5a;
            --primary-light: #2a5298;
            --secondary-color: #3498db;
            --accent-color: #e74c3c;
            --success-color: #27ae60;
            --text-dark: #2c3e50;
            --text-light: #7f8c8d;
            --bg-light: #f8f9fa;
            --white: #ffffff;
            --shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            --shadow-lg: 0 10px 30px rgba(30, 60, 114, 0.15);
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: var(--bg-light);
            color: var(--text-dark);
            line-height: 1.6;
            overflow-x: hidden;
        }

        /* Navbar */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background: var(--white);
            box-shadow: var(--shadow);
            z-index: 1000;
            transition: var(--transition);
        }

        .navbar.scrolled {
            box-shadow: var(--shadow-lg);
        }

        .navbar-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none;
            color: var(--primary-color);
            font-size: 1.5rem;
            font-weight: 700;
            transition: var(--transition);
        }

        .navbar-brand i {
            font-size: 1.8rem;
        }

        .navbar-brand:hover {
            transform: scale(1.05);
        }

        .navbar-menu {
            display: flex;
            align-items: center;
            gap: 2rem;
            list-style: none;
        }

        .navbar-menu a {
            text-decoration: none;
            color: var(--text-dark);
            font-weight: 500;
            transition: var(--transition);
            position: relative;
        }

        .navbar-menu a::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--primary-color);
            transition: var(--transition);
        }

        .navbar-menu a:hover::after {
            width: 100%;
        }

        .navbar-menu a:hover {
            color: var(--primary-color);
        }

        .navbar-actions {
            display: flex;
            gap: 1rem;
        }

        .btn {
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            font-size: 0.95rem;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            text-decoration: none;
            text-align: center;
        }

        .btn:focus {
            outline: 3px solid rgba(30, 60, 114, 0.3);
            outline-offset: 2px;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
            color: var(--white);
        }

        .btn-primary:hover {
            transform: translateY(-2px) scale(1.03);
            box-shadow: 0 8px 20px rgba(30, 60, 114, 0.3);
        }

        .btn-primary:active {
            transform: scale(0.98);
        }

        .btn-outline {
            background: transparent;
            color: var(--primary-color);
            border: 2px solid var(--primary-color);
        }

        .btn-outline:hover {
            background: var(--primary-color);
            color: var(--white);
            transform: translateY(-2px);
        }

        .mobile-toggle {
            display: none;
            flex-direction: column;
            gap: 5px;
            cursor: pointer;
            padding: 0.5rem;
            background: none;
            border: none;
        }

        .mobile-toggle span {
            width: 25px;
            height: 3px;
            background: var(--primary-color);
            border-radius: 2px;
            transition: var(--transition);
        }

        /* Hero Section */
        .hero {
            margin-top: 80px;
            padding: 5rem 2rem;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-light) 100%);
            color: var(--white);
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
            opacity: 0.1;
        }

        .hero-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            align-items: center;
            position: relative;
            z-index: 1;
        }

        .hero-content {
            animation: fadeInUp 0.8s ease-out;
        }

        .hero h1 {
            font-size: 3.5rem;
            font-weight: 700;
            line-height: 1.2;
            margin-bottom: 1.5rem;
        }

        .hero p {
            font-size: 1.25rem;
            opacity: 0.95;
            margin-bottom: 2rem;
            line-height: 1.7;
        }

        .hero-actions {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .btn-hero {
            padding: 1rem 2rem;
            font-size: 1.1rem;
        }

        .btn-white {
            background: var(--white);
            color: var(--primary-color);
        }

        .btn-white:hover {
            transform: translateY(-3px) scale(1.03);
            box-shadow: 0 10px 25px rgba(255, 255, 255, 0.3);
        }

        .hero-illustration {
            position: relative;
            animation: fadeIn 1s ease-out 0.3s both;
        }

        .hero-illustration svg {
            width: 100%;
            height: auto;
            filter: drop-shadow(0 20px 40px rgba(0, 0, 0, 0.2));
        }

        /* Search Section */
        .search-section {
            background: var(--white);
            padding: 3rem 2rem;
            box-shadow: var(--shadow);
            margin-top: -3rem;
            position: relative;
            z-index: 10;
        }

        .search-container {
            max-width: 900px;
            margin: 0 auto;
        }

        .search-box {
            display: flex;
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .search-input {
            flex: 1;
            padding: 1rem 1.5rem;
            border: 2px solid #e0e6ed;
            border-radius: 8px;
            font-size: 1rem;
            transition: var(--transition);
        }

        .search-input:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(30, 60, 114, 0.1);
        }

        .filter-buttons {
            display: flex;
            gap: 0.75rem;
            flex-wrap: wrap;
            justify-content: center;
        }

        .filter-btn {
            padding: 0.6rem 1.2rem;
            background: var(--bg-light);
            color: var(--text-dark);
            border: 2px solid transparent;
            border-radius: 20px;
            cursor: pointer;
            font-weight: 500;
            transition: var(--transition);
        }

        .filter-btn:hover,
        .filter-btn.active {
            background: var(--primary-color);
            color: var(--white);
            border-color: var(--primary-color);
            transform: translateY(-2px);
        }

        /* Catalog Section */
        .catalog-section {
            padding: 5rem 2rem;
            background: var(--bg-light);
        }

        .section-header {
            text-align: center;
            margin-bottom: 3rem;
            animation: fadeInUp 0.8s ease-out;
        }

        .section-header h2 {
            font-size: 2.5rem;
            color: var(--primary-color);
            margin-bottom: 0.5rem;
        }

        .section-header p {
            font-size: 1.1rem;
            color: var(--text-light);
        }

        .catalog-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .book-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 2rem;
        }

        /* Skeleton Loading */
        .skeleton-card {
            background: var(--white);
            border-radius: 15px;
            padding: 1rem;
            animation: pulse 1.5s ease-in-out infinite;
        }

        .skeleton-cover {
            width: 100%;
            height: 350px;
            background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
            background-size: 200% 100%;
            animation: shimmer 1.5s ease-in-out infinite;
            border-radius: 10px;
            margin-bottom: 1rem;
        }

        .skeleton-text {
            height: 20px;
            background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
            background-size: 200% 100%;
            animation: shimmer 1.5s ease-in-out infinite;
            border-radius: 4px;
            margin-bottom: 0.5rem;
        }

        @keyframes shimmer {
            0% {
                background-position: -200% 0;
            }

            100% {
                background-position: 200% 0;
            }
        }

        /* Book Card */
        .book-card {
            background: var(--white);
            border-radius: 15px;
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: var(--transition);
            animation: fadeInUp 0.6s ease-out both;
            position: relative;
        }

        .book-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-lg);
        }

        .book-cover {
            width: 100%;
            height: 350px;
            object-fit: cover;
            background: var(--bg-light);
            transition: var(--transition);
        }

        .book-card:hover .book-cover {
            transform: scale(1.05);
        }

        .book-cover-wrapper {
            overflow: hidden;
            position: relative;
        }

        .book-badge {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: var(--accent-color);
            color: var(--white);
            padding: 0.4rem 0.8rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            z-index: 2;
        }

        .book-info {
            padding: 1.5rem;
        }

        .book-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .book-author {
            font-size: 0.9rem;
            color: var(--text-light);
            margin-bottom: 1rem;
        }

        .book-price {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 1rem;
        }

        .book-actions {
            display: flex;
            gap: 0.75rem;
        }

        .btn-icon {
            flex: 1;
            justify-content: center;
        }

        .btn-secondary {
            background: var(--secondary-color);
            color: var(--white);
        }

        .btn-secondary:hover {
            background: #2980b9;
            transform: translateY(-2px) scale(1.03);
            box-shadow: 0 6px 15px rgba(52, 152, 219, 0.3);
        }

        .btn-success {
            background: var(--success-color);
            color: var(--white);
        }

        .btn-success:hover {
            background: #229954;
            transform: translateY(-2px) scale(1.03);
            box-shadow: 0 6px 15px rgba(39, 174, 96, 0.3);
        }

        /* Features Section */
        .features-section {
            padding: 5rem 2rem;
            background: var(--white);
        }

        .features-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .feature-card {
            text-align: center;
            padding: 2rem;
            border-radius: 15px;
            background: var(--bg-light);
            transition: var(--transition);
            animation: fadeInUp 0.6s ease-out both;
        }

        .feature-card:nth-child(1) {
            animation-delay: 0.1s;
        }

        .feature-card:nth-child(2) {
            animation-delay: 0.2s;
        }

        .feature-card:nth-child(3) {
            animation-delay: 0.3s;
        }

        .feature-card:nth-child(4) {
            animation-delay: 0.4s;
        }

        .feature-card:nth-child(5) {
            animation-delay: 0.5s;
        }

        .feature-card:nth-child(6) {
            animation-delay: 0.6s;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }

        .feature-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 1.5rem;
            background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: var(--white);
            transition: var(--transition);
        }

        .feature-card:hover .feature-icon {
            transform: scale(1.1) rotate(5deg);
        }

        .feature-card h3 {
            font-size: 1.3rem;
            color: var(--primary-color);
            margin-bottom: 0.75rem;
        }

        .feature-card p {
            color: var(--text-light);
            line-height: 1.6;
        }

        /* About Section */
        .about-section {
            padding: 5rem 2rem;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-light) 100%);
            color: var(--white);
        }

        .about-container {
            max-width: 900px;
            margin: 0 auto;
            text-align: center;
        }

        .about-container h2 {
            font-size: 2.5rem;
            margin-bottom: 1.5rem;
        }

        .about-container p {
            font-size: 1.2rem;
            line-height: 1.8;
            opacity: 0.95;
        }

        /* Login Section */
        .login-section {
            padding: 5rem 2rem;
            background: var(--bg-light);
        }

        .login-container {
            max-width: 900px;
            margin: 0 auto;
        }

        .login-tabs {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .tab-btn {
            padding: 1rem 3rem;
            background: var(--white);
            border: 2px solid #e0e6ed;
            border-radius: 10px 10px 0 0;
            cursor: pointer;
            font-weight: 600;
            font-size: 1.1rem;
            transition: var(--transition);
            color: var(--text-dark);
        }

        .tab-btn:hover {
            border-color: var(--primary-color);
            color: var(--primary-color);
        }

        .tab-btn.active {
            background: var(--primary-color);
            color: var(--white);
            border-color: var(--primary-color);
        }

        .tab-content {
            display: none;
            background: var(--white);
            padding: 3rem;
            border-radius: 15px;
            box-shadow: var(--shadow-lg);
            animation: fadeIn 0.5s ease-out;
        }

        .tab-content.active {
            display: block;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: var(--text-dark);
        }

        .form-control {
            width: 100%;
            padding: 1rem 1.5rem;
            border: 2px solid #e0e6ed;
            border-radius: 8px;
            font-size: 1rem;
            transition: var(--transition);
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(30, 60, 114, 0.1);
        }

        .form-error {
            color: var(--accent-color);
            font-size: 0.85rem;
            margin-top: 0.25rem;
            display: none;
        }

        .form-footer {
            margin-top: 1.5rem;
            text-align: center;
        }

        .form-link {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 500;
            transition: var(--transition);
        }

        .form-link:hover {
            text-decoration: underline;
        }

        /* Footer */
        .footer {
            background: var(--primary-color);
            color: var(--white);
            padding: 4rem 2rem 2rem;
        }

        .footer-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 3rem;
            margin-bottom: 2rem;
        }

        .footer-section h3 {
            font-size: 1.3rem;
            margin-bottom: 1.5rem;
        }

        .footer-section ul {
            list-style: none;
        }

        .footer-section ul li {
            margin-bottom: 0.75rem;
        }

        .footer-section a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .footer-section a:hover {
            color: var(--white);
            transform: translateX(5px);
        }

        .social-links {
            display: flex;
            gap: 1rem;
            margin-top: 1rem;
        }

        .social-link {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
        }

        .social-link:hover {
            background: var(--white);
            color: var(--primary-color);
            transform: translateY(-3px);
        }

        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 2rem;
            text-align: center;
            opacity: 0.8;
        }

        /* Modal */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 2000;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(5px);
        }

        .modal.active {
            display: flex;
            animation: fadeIn 0.3s ease-out;
        }

        .modal-content {
            background: var(--white);
            border-radius: 15px;
            padding: 2rem;
            max-width: 500px;
            width: 90%;
            position: relative;
            animation: scaleIn 0.3s ease-out;
        }

        .modal-close {
            position: absolute;
            top: 1rem;
            right: 1rem;
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background: var(--bg-light);
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
        }

        .modal-close:hover {
            background: var(--accent-color);
            color: var(--white);
            transform: rotate(90deg);
        }

        .modal-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 1.5rem;
            background: linear-gradient(135deg, #f093fb, #f5576c);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            color: var(--white);
        }

        .modal-body {
            text-align: center;
        }

        .modal-body h3 {
            font-size: 1.8rem;
            color: var(--text-dark);
            margin-bottom: 1rem;
        }

        .modal-body p {
            color: var(--text-light);
            margin-bottom: 2rem;
            line-height: 1.6;
        }

        .modal-actions {
            display: flex;
            gap: 1rem;
        }

        .modal-actions .btn {
            flex: 1;
        }

        /* Animations */
        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes scaleIn {
            from {
                transform: scale(0.9);
                opacity: 0;
            }

            to {
                transform: scale(1);
                opacity: 1;
            }
        }

        @keyframes pulse {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.5;
            }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .navbar-menu {
                position: fixed;
                top: 70px;
                left: 0;
                right: 0;
                background: var(--white);
                flex-direction: column;
                padding: 2rem;
                box-shadow: var(--shadow-lg);
                transform: translateY(-100%);
                opacity: 0;
                pointer-events: none;
                transition: var(--transition);
            }

            .navbar-menu.active {
                transform: translateY(0);
                opacity: 1;
                pointer-events: all;
            }

            .navbar-actions {
                flex-direction: column;
                width: 100%;
            }

            .navbar-actions .btn {
                width: 100%;
                justify-content: center;
            }

            .mobile-toggle {
                display: flex;
            }

            .hero-container {
                grid-template-columns: 1fr;
                gap: 2rem;
            }

            .hero h1 {
                font-size: 2.5rem;
            }

            .hero p {
                font-size: 1.1rem;
            }

            .hero-illustration {
                order: -1;
            }

            .search-box {
                flex-direction: column;
            }

            .book-grid {
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
                gap: 1.5rem;
            }

            .features-grid {
                grid-template-columns: 1fr;
            }

            .login-tabs {
                flex-direction: column;
            }

            .tab-btn {
                border-radius: 10px;
            }

            .tab-content {
                padding: 2rem 1.5rem;
            }

            .footer-container {
                grid-template-columns: 1fr;
                gap: 2rem;
            }
        }

        /* Accessibility */
        .sr-only {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border-width: 0;
        }

        /* Scroll reveal */
        .scroll-reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: var(--transition);
        }

        .scroll-reveal.revealed {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar" id="navbar" role="navigation" aria-label="Main navigation">
        <div class="navbar-container">
            <a href="/" class="navbar-brand" aria-label="Toko Buku Homepage">
                <i class="fas fa-book-open"></i>
                <span>Toko Buku</span>
            </a>

            <ul class="navbar-menu" id="navbarMenu">
                <li><a href="#hero">Beranda</a></li>
                <li><a href="#katalog">Katalog</a></li>
                <li><a href="#tentang">Tentang</a></li>
                <li><a href="#fitur">Fitur</a></li>
                <li><a href="#kontak">Kontak</a></li>
                <div class="navbar-actions">
                    <a href="{{ route('pelanggan.login') }}" class="btn btn-outline">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-primary">
                        <i class="fas fa-user-plus"></i> Daftar
                    </a>
                </div>
            </ul>

            <button class="mobile-toggle" id="mobileToggle" aria-label="Toggle mobile menu" aria-expanded="false">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero" id="hero">
        <div class="hero-container">
            <div class="hero-content">
                <h1>Temukan Buku Favoritmu!</h1>
                <p>Jelajahi koleksi buku terbaik dari berbagai genre. Mulai dari novel, komik, hingga buku pengetahuan dengan harga terjangkau.</p>
                <div class="hero-actions">
                    <button class="btn btn-white btn-hero" onclick="scrollToSection('katalog')">
                        <i class="fas fa-book"></i> Jelajahi Buku
                    </button>
                    <a href="{{ route('register') }}" class="btn btn-outline btn-hero">
                        <i class="fas fa-user-plus"></i> Daftar Sekarang
                    </a>
                </div>
            </div>
            <div class="hero-illustration">
                <svg viewBox="0 0 500 400" xmlns="http://www.w3.org/2000/svg">
                    <!-- Books Stack -->
                    <rect x="150" y="250" width="200" height="30" rx="5" fill="#e74c3c" />
                    <rect x="160" y="220" width="180" height="30" rx="5" fill="#3498db" />
                    <rect x="170" y="190" width="160" height="30" rx="5" fill="#27ae60" />
                    <rect x="180" y="160" width="140" height="30" rx="5" fill="#f39c12" />

                    <!-- Open Book -->
                    <path d="M 250 140 Q 250 120 230 120 L 180 120 L 180 200 L 230 200 Q 250 200 250 180 Z" fill="#fff" stroke="#2c3e50" stroke-width="2" />
                    <path d="M 250 140 Q 250 120 270 120 L 320 120 L 320 200 L 270 200 Q 250 200 250 180 Z" fill="#fff" stroke="#2c3e50" stroke-width="2" />
                    <line x1="250" y1="120" x2="250" y2="200" stroke="#2c3e50" stroke-width="2" />

                    <!-- Reading Person -->
                    <circle cx="250" cy="100" r="20" fill="#2c3e50" />
                    <path d="M 250 120 L 250 160 M 250 140 L 230 150 M 250 140 L 270 150 M 250 160 L 230 190 M 250 160 L 270 190" stroke="#2c3e50" stroke-width="8" stroke-linecap="round" />

                    <!-- Stars -->
                    <circle cx="100" cy="80" r="3" fill="#f1c40f" />
                    <circle cx="400" cy="100" r="3" fill="#f1c40f" />
                    <circle cx="380" cy="50" r="2" fill="#f1c40f" />
                    <circle cx="120" cy="120" r="2" fill="#f1c40f" />
                </svg>
            </div>
        </div>
    </section>

    <!-- Search & Filter Section -->
    <section class="search-section" id="katalog">
        <div class="search-container">
            <div class="search-box">
                <input
                    type="text"
                    class="search-input"
                    id="searchInput"
                    placeholder="Cari judul buku, penulis, atau kategori..."
                    aria-label="Search books">
                <button class="btn btn-primary" onclick="searchBooks()">
                    <i class="fas fa-search"></i> Cari
                </button>
            </div>
            <div class="filter-buttons">
                <button class="filter-btn active" data-category="all">Semua</button>
                <button class="filter-btn" data-category="novel">Novel</button>
                <button class="filter-btn" data-category="komik">Komik</button>
                <button class="filter-btn" data-category="pendidikan">Pendidikan</button>
                <button class="filter-btn" data-category="bisnis">Bisnis</button>
                <button class="filter-btn" data-category="teknologi">Teknologi</button>
            </div>
        </div>
    </section>

    <!-- Catalog Section -->
    <section class="catalog-section">
        <div class="catalog-container">
            <div class="section-header scroll-reveal">
                <h2>Katalog Buku</h2>
                <p>Pilihan buku terbaik untuk Anda</p>
            </div>
            <div class="book-grid" id="bookGrid">
                <!-- Books will be loaded here via JavaScript -->
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features-section" id="fitur">
        <div class="features-container">
            <div class="section-header scroll-reveal">
                <h2>Mengapa Memilih Kami?</h2>
                <p>Keunggulan yang kami tawarkan untuk pengalaman terbaik Anda</p>
            </div>
            <div class="features-grid">
                <div class="feature-card scroll-reveal">
                    <div class="feature-icon">
                        <i class="fas fa-shipping-fast"></i>
                    </div>
                    <h3>Proses Cepat</h3>
                    <p>Pemesanan mudah dan pengiriman cepat ke seluruh Indonesia</p>
                </div>
                <div class="feature-card scroll-reveal">
                    <div class="feature-icon">
                        <i class="fas fa-book-reader"></i>
                    </div>
                    <h3>Banyak Pilihan</h3>
                    <p>Ribuan judul buku dari berbagai genre dan kategori</p>
                </div>
                <div class="feature-card scroll-reveal">
                    <div class="feature-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3>Aman & Terpercaya</h3>
                    <p>Transaksi aman dengan sistem pembayaran yang terpercaya</p>
                </div>
                <div class="feature-card scroll-reveal">
                    <div class="feature-icon">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                    <h3>Responsif</h3>
                    <p>Akses dari perangkat apapun, kapanpun dan dimanapun</p>
                </div>
                <div class="feature-card scroll-reveal">
                    <div class="feature-icon">
                        <i class="fas fa-tags"></i>
                    </div>
                    <h3>Harga Kompetitif</h3>
                    <p>Dapatkan harga terbaik dan promo menarik setiap hari</p>
                </div>
                <div class="feature-card scroll-reveal">
                    <div class="feature-icon">
                        <i class="fas fa-headset"></i>
                    </div>
                    <h3>Customer Support</h3>
                    <p>Tim support siap membantu Anda 24/7</p>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="about-section" id="tentang">
        <div class="about-container scroll-reveal">
            <h2>Tentang Toko Buku Online</h2>
            <p>Kami adalah platform toko buku online terpercaya yang menyediakan berbagai koleksi buku berkualitas. Dengan sistem yang mudah digunakan, pelanggan dapat mencari, memesan, dan membeli buku favorit mereka dengan cepat dan aman. Kami berkomitmen memberikan pengalaman berbelanja terbaik dengan harga yang kompetitif.</p>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer" id="kontak">
        <div class="footer-container">
            <div class="footer-section">
                <h3><i class="fas fa-book-open"></i> Toko Buku</h3>
                <p>Platform toko buku online terpercaya dengan koleksi lengkap dan harga terjangkau.</p>
                <div class="social-links">
                    <a href="#" class="social-link" aria-label="Facebook">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#" class="social-link" aria-label="Instagram">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="#" class="social-link" aria-label="Twitter">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="https://wa.me/6283878678160" class="social-link" aria-label="WhatsApp" target="_blank">
                        <i class="fab fa-whatsapp"></i>
                    </a>
                </div>
            </div>
            <div class="footer-section">
                <h3>Link Cepat</h3>
                <ul>
                    <li><a href="#katalog"><i class="fas fa-angle-right"></i> Katalog Buku</a></li>
                    <li><a href="#tentang"><i class="fas fa-angle-right"></i> Tentang Kami</a></li>
                    <li><a href="#fitur"><i class="fas fa-angle-right"></i> Fitur</a></li>
                    <li><a href="{{ route('pelanggan.login') }}"><i class="fas fa-angle-right"></i> Login</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>Bantuan</h3>
                <ul>
                    <li><a href="#"><i class="fas fa-angle-right"></i> FAQ</a></li>
                    <li><a href="#"><i class="fas fa-angle-right"></i> Cara Pemesanan</a></li>
                    <li><a href="#"><i class="fas fa-angle-right"></i> Kebijakan Privasi</a></li>
                    <li><a href="#"><i class="fas fa-angle-right"></i> Syarat & Ketentuan</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>Hubungi Kami</h3>
                <ul>
                    <li><a href="tel:+6283878678160"><i class="fas fa-phone"></i> +62 838 7867 8160</a></li>
                    <li><a href="mailto:info@tokobuku.com"><i class="fas fa-envelope"></i> info@tokobuku.com</a></li>
                    <li><a href="#"><i class="fas fa-map-marker-alt"></i> Jakarta, Indonesia</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2025 Toko Buku Online. All Rights Reserved.</p>
        </div>
    </footer>

    <!-- Login Modal -->
    <div class="modal" id="loginModal" role="dialog" aria-labelledby="loginModalTitle" aria-modal="true">
        <div class="modal-content">
            <button class="modal-close" onclick="closeModal()" aria-label="Close modal">
                <i class="fas fa-times"></i>
            </button>
            <div class="modal-icon">
                <i class="fas fa-lock"></i>
            </div>
            <div class="modal-body">
                <h3 id="loginModalTitle">Login Diperlukan</h3>
                <p>Silakan login atau daftar terlebih dahulu untuk melakukan pembelian buku.</p>
                <div class="modal-actions">
                    <a href="{{ route('pelanggan.login') }}" class="btn btn-primary">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-outline">
                        <i class="fas fa-user-plus"></i> Daftar
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Sample book data - In production, this would come from your Laravel backend
        const books = [{
                id: 1,
                title: "Harry Potter and the Philosopher's Stone",
                author: "J.K. Rowling",
                price: 125000,
                cover: "https://images.unsplash.com/photo-1621351183012-e2f9972dd9bf?w=400&h=600&fit=crop",
                category: "novel",
                badge: "Bestseller"
            },
            {
                id: 2,
                title: "One Piece Vol. 1",
                author: "Eiichiro Oda",
                price: 45000,
                cover: "https://images.unsplash.com/photo-1612036782180-6f0b6cd846fe?w=400&h=600&fit=crop",
                category: "komik",
                badge: "New"
            },
            {
                id: 3,
                title: "The Psychology of Money",
                author: "Morgan Housel",
                price: 95000,
                cover: "https://images.unsplash.com/photo-1592496431122-2349e0fbc666?w=400&h=600&fit=crop",
                category: "bisnis",
                badge: ""
            },
            {
                id: 4,
                title: "Clean Code",
                author: "Robert C. Martin",
                price: 150000,
                cover: "https://images.unsplash.com/photo-1515879218367-8466d910aaa4?w=400&h=600&fit=crop",
                category: "teknologi",
                badge: "Popular"
            },
            {
                id: 5,
                title: "Atomic Habits",
                author: "James Clear",
                price: 110000,
                cover: "https://images.unsplash.com/photo-1544947950-fa07a98d237f?w=400&h=600&fit=crop",
                category: "pendidikan",
                badge: "Bestseller"
            },
            {
                id: 6,
                title: "The Hobbit",
                author: "J.R.R. Tolkien",
                price: 135000,
                cover: "https://images.unsplash.com/photo-1512820790803-83ca734da794?w=400&h=600&fit=crop",
                category: "novel",
                badge: ""
            }
        ];

        // Initialize page
        document.addEventListener('DOMContentLoaded', function() {
            showSkeletonLoading();

            // Simulate loading
            setTimeout(() => {
                loadBooks(books);
                initScrollReveal();
            }, 1500);
        });

        // Show skeleton loading
        function showSkeletonLoading() {
            const bookGrid = document.getElementById('bookGrid');
            bookGrid.innerHTML = '';

            for (let i = 0; i < 6; i++) {
                const skeleton = document.createElement('div');
                skeleton.className = 'skeleton-card';
                skeleton.innerHTML = `
                    <div class="skeleton-cover"></div>
                    <div class="skeleton-text"></div>
                    <div class="skeleton-text" style="width: 60%"></div>
                    <div class="skeleton-text" style="width: 40%"></div>
                `;
                bookGrid.appendChild(skeleton);
            }
        }

        // Load books
        function loadBooks(booksToShow) {
            const bookGrid = document.getElementById('bookGrid');
            bookGrid.innerHTML = '';

            booksToShow.forEach((book, index) => {
                const bookCard = document.createElement('div');
                bookCard.className = 'book-card';
                bookCard.style.animationDelay = `${index * 0.1}s`;

                bookCard.innerHTML = `
                    <div class="book-cover-wrapper">
                        <img src="${book.cover}" alt="${book.title}" class="book-cover" loading="lazy">
                        ${book.badge ? `<span class="book-badge">${book.badge}</span>` : ''}
                    </div>
                    <div class="book-info">
                        <h3 class="book-title">${book.title}</h3>
                        <p class="book-author">${book.author}</p>
                        <div class="book-price">Rp ${formatPrice(book.price)}</div>
                        <div class="book-actions">
                            <button class="btn btn-secondary btn-icon" onclick="viewDetail(${book.id})" aria-label="View details of ${book.title}">
                                <i class="fas fa-eye"></i> Detail
                            </button>
                            <button class="btn btn-success btn-icon" onclick="buyBook(${book.id})" aria-label="Buy ${book.title}">
                                <i class="fas fa-shopping-cart"></i> Beli
                            </button>
                        </div>
                    </div>
                `;

                bookGrid.appendChild(bookCard);
            });
        }

        // Format price
        function formatPrice(price) {
            return price.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        }

        // View book detail
        function viewDetail(bookId) {
            // In production, redirect to detail page
            window.location.href = `/pelanggan/buku/${bookId}`;
        }

        // Buy book
        function buyBook(bookId) {
            // Check if user is logged in (in production, check Laravel session)
            const isLoggedIn = false; // Change this based on your auth system

            if (!isLoggedIn) {
                showModal();
            } else {
                // Redirect to checkout
                window.location.href = `/pelanggan/keranjang/tambah?id=${bookId}`;
            }
        }

        // Show modal
        function showModal() {
            const modal = document.getElementById('loginModal');
            modal.classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        // Close modal
        function closeModal() {
            const modal = document.getElementById('loginModal');
            modal.classList.remove('active');
            document.body.style.overflow = 'auto';
        }

        // Close modal on outside click
        document.getElementById('loginModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });

        // Filter books
        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                // Remove active class from all buttons
                document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
                // Add active class to clicked button
                this.classList.add('active');

                const category = this.dataset.category;
                showSkeletonLoading();

                setTimeout(() => {
                    if (category === 'all') {
                        loadBooks(books);
                    } else {
                        const filtered = books.filter(book => book.category === category);
                        loadBooks(filtered);
                    }
                }, 500);
            });
        });

        // Search books
        function searchBooks() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            showSkeletonLoading();

            setTimeout(() => {
                if (searchTerm === '') {
                    loadBooks(books);
                } else {
                    const filtered = books.filter(book =>
                        book.title.toLowerCase().includes(searchTerm) ||
                        book.author.toLowerCase().includes(searchTerm) ||
                        book.category.toLowerCase().includes(searchTerm)
                    );
                    loadBooks(filtered);
                }
            }, 500);
        }

        // Search on Enter key
        document.getElementById('searchInput').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                searchBooks();
            }
        });

        // Scroll to section
        function scrollToSection(sectionId) {
            const section = document.getElementById(sectionId);
            section.scrollIntoView({
                behavior: 'smooth'
            });
        }

        // Mobile menu toggle
        const mobileToggle = document.getElementById('mobileToggle');
        const navbarMenu = document.getElementById('navbarMenu');

        mobileToggle.addEventListener('click', function() {
            navbarMenu.classList.toggle('active');
            const isExpanded = navbarMenu.classList.contains('active');
            this.setAttribute('aria-expanded', isExpanded);
        });

        // Close mobile menu when clicking a link
        document.querySelectorAll('.navbar-menu a').forEach(link => {
            link.addEventListener('click', function() {
                navbarMenu.classList.remove('active');
                mobileToggle.setAttribute('aria-expanded', 'false');
            });
        });

        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Scroll reveal animation
        function initScrollReveal() {
            const reveals = document.querySelectorAll('.scroll-reveal');

            const revealObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('revealed');
                    }
                });
            }, {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            });

            reveals.forEach(reveal => {
                revealObserver.observe(reveal);
            });
        }

        // Lazy load images
        if ('IntersectionObserver' in window) {
            const imageObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        img.src = img.dataset.src || img.src;
                        img.classList.add('loaded');
                        imageObserver.unobserve(img);
                    }
                });
            });

            // Observer will be applied to dynamically loaded images
        }
    </script>
</body>

</html>