<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Temukan Buku Favoritmu | ReadUp</title>
    <!-- Tailwind CSS (CDN for simple plug & play) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #F9FAFB;
            color: #111827;
        }

        /* Smooth scroll */
        html {
            scroll-behavior: smooth;
        }

        /* Glassmorphism Navbar */
        .glass-nav {
            background: rgba(249, 250, 251, 0.7);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(229, 231, 235, 0.5);
        }

        /* Nav link hover thin underline */
        .nav-link {
            position: relative;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 0;
            height: 1px;
            background-color: #6366F1;
            transition: width 0.3s ease;
        }

        .nav-link:hover::after {
            width: 100%;
        }

        /* Button micro-interaction */
        .btn-modern {
            transition: all 0.3s ease;
        }

        .btn-modern:hover {
            transform: scale(1.05);
            box-shadow: 0 10px 25px -5px rgba(99, 102, 241, 0.4);
        }

        /* Card micro-interaction */
        .book-card {
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }

        .book-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        /* Hero Text Gradient */
        .hero-text-gradient {
            background: linear-gradient(135deg, #6366F1, #8B5CF6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Blurred background circle for hero image */
        .blob-bg {
            position: absolute;
            width: 400px;
            height: 400px;
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.2), rgba(167, 139, 250, 0.2));
            filter: blur(60px);
            border-radius: 50%;
            z-index: -1;
        }
    </style>
</head>

<body class="antialiased">

    <!-- NAVBAR -->
    <div class="fixed top-6 left-1/2 transform -translate-x-1/2 w-[90%] max-w-4xl z-50 transition-all duration-300">
        <nav class="bg-white shadow-[0_15px_40px_-5px_rgba(0,0,0,0.2)] rounded-full px-3 py-3 flex items-center justify-between border border-gray-300">
            <!-- Logo (Circle shape) -->
            <div class="flex-shrink-0 flex items-center gap-3">
                <a href="{{ route('home') }}" class="w-10 h-10 bg-[#6366F1] rounded-full flex items-center justify-center hover:scale-105 transition-transform shadow-md">
                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5" />
                    </svg>
                </a>
                <span class="font-bold text-[#111827] hidden sm:block">ReadUp.</span>
            </div>

            <!-- Center Menu -->
            <div class="hidden md:flex space-x-8 items-center bg-gray-50/50 px-6 py-2 rounded-full">
                <a href="{{ route('home') }}" class="text-gray-600 hover:text-[#6366F1] font-medium text-sm transition-colors">Beranda</a>
                <a href="{{ route('home') }}#keunggulan" class="text-gray-600 hover:text-[#6366F1] font-medium text-sm transition-colors">Keunggulan</a>
                <a href="{{ route('home') }}#katalog" class="text-gray-600 hover:text-[#6366F1] font-medium text-sm transition-colors">Katalog</a>
                </div>

            <!-- Right Actions -->
            <div class="flex items-center gap-2">
                @auth('pengguna')
                @if(auth('pengguna')->user()->role == 'admin')
                <a href="{{ route('admin.dashboard') }}" class="bg-[#6366F1] text-white hover:bg-[#4f46e5] transition px-6 py-2.5 rounded-full text-sm font-bold shadow-md">Dashboard Admin</a>
                @else
                <a href="{{ route('pelanggan.dashboard') }}" class="bg-[#6366F1] text-white hover:bg-[#4f46e5] transition px-6 py-2.5 rounded-full text-sm font-bold shadow-md">Dashboard</a>
                @endif
                @else
                <a href="{{ route('pelanggan.login') }}" class="text-sm font-semibold text-gray-700 hover:text-[#6366F1] transition px-4 py-2 hidden sm:block">Log in</a>
                <a href="{{ route('register') }}" class="bg-[#6366F1] text-white hover:bg-[#4f46e5] transition px-6 py-2.5 rounded-full text-sm font-bold shadow-md shadow-indigo-500/30">
                    Daftar
                </a>
                @endauth
            </div>
        </nav>
    </div>

    <!-- HERO SECTION -->
    <section class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 overflow-hidden">
        <div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-12 flex flex-col lg:flex-row items-center gap-16 lg:gap-8">

            <!-- Hero Text -->
            <div class="flex-1 text-center lg:text-left z-10">
                <h1 class="text-5xl lg:text-7xl font-extrabold tracking-tight mb-6 text-[#111827] leading-[1.1]">
                    Temukan Buku <br class="hidden lg:block"> <span class="hero-text-gradient">Favoritmu</span> ??
                </h1>
                <p class="text-lg lg:text-xl text-gray-500 mb-10 max-w-2xl mx-auto lg:mx-0 font-medium">
                    Dari novel sampai self-improvement, semua ada di sini.
                </p>
                <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4">
                    <a href="{{ route('home') }}#katalog" class="btn-modern bg-[#6366F1] hover:bg-[#4F46E5] text-white px-8 py-4 rounded-full text-base font-bold w-full sm:w-auto text-center">
                        Lihat Katalog
                    </a>
                </div>
            </div>

            <!-- Hero Image -->
            <div class="flex-1 relative z-10 w-full max-w-lg lg:max-w-none mx-auto">
                <div class="blob-bg top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2"></div>
                <!-- Gambar orang lagi baca / estetik desk -->
                <div class="relative rounded-[2.5rem] overflow-hidden shadow-2xl shadow-indigo-500/10 border-4 border-white">
                    <img src="https://images.unsplash.com/photo-1544947950-fa07a98d237f?q=80&w=800&auto=format&fit=crop"
                        alt="Seseorang sedang membaca buku di meja estetik"
                        class="w-full h-auto object-cover aspect-[4/3] transform hover:scale-105 transition duration-700">
                </div>
            </div>

        </div>
    </section>

    <!-- FITUR / KEUNGGULAN SECTION -->
    <section id="keunggulan" class="py-20 bg-[#F9FAFB]">
        <div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-12">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold text-[#111827] mb-4">Kenapa Memilih ReadUp?</h2>
                <p class="text-gray-500 max-w-2xl mx-auto">Kami menghadirkan pengalaman membaca digital terbaik dengan berbagai keunggulan yang didesain khusus untuk para pecinta buku.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Fitur 1 -->
                <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100 hover:-translate-y-2 transition duration-300">
                    <div class="w-14 h-14 bg-indigo-50 text-[#6366F1] rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-[#111827] mb-3">Koleksi Terlengkap</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Dari fiksi, non-fiksi, hingga referensi akademik. Semua tersedia dalam satu platform pintar.</p>
                </div>

                <!-- Fitur 2 -->
                <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100 hover:-translate-y-2 transition duration-300">
                    <div class="w-14 h-14 bg-purple-50 text-[#A78BFA] rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-[#111827] mb-3">Akses 24/7</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Beli dan baca buku favoritmu kapan saja di mana saja tanpa batasan waktu dan tempat.</p>
                </div>

                <!-- Fitur 3 -->
                <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100 hover:-translate-y-2 transition duration-300">
                    <div class="w-14 h-14 bg-indigo-50 text-[#6366F1] rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-[#111827] mb-3">Harga Terjangkau</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Nikmati buku original favoritmu dengan harga yang jauh lebih kompetitif di saku.</p>
                </div>

                <!-- Fitur 4 -->
                <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100 hover:-translate-y-2 transition duration-300">
                    <div class="w-14 h-14 bg-purple-50 text-[#A78BFA] rounded-2xl flex items-center justify-center mb-6">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-[#111827] mb-3">Kualitas Original</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Bekerja sama langsung dengan penerbit, sehingga semua buku 100% dijamin original.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- KATALOG SECTION -->
    <section id="katalog" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-12">

            <div class="mb-12 flex flex-col md:flex-row md:justify-between md:items-end gap-6">
                <div>
                    <h2 class="text-3xl font-bold text-[#111827] mb-3">Katalog Buku</h2>
                    <p class="text-gray-500">Pilih buku bacaanmu selanjutnya.</p>
                </div>

                <!-- Search Form -->
                <div class="w-full md:w-auto relative">
                    <form action="{{ route('home') }}#katalog" method="GET" class="flex w-full md:w-[350px]">
                        <div class="relative w-full">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul, penulis, kategori..." class="block w-full pl-10 pr-4 py-3 border border-gray-200 rounded-full leading-5 bg-gray-50 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#6366F1] focus:border-[#6366F1] sm:text-sm transition-shadow">
                        </div>
                        <button type="submit" class="ml-3 inline-flex items-center px-5 py-3 border border-transparent text-sm font-medium rounded-full shadow-sm text-white bg-[#6366F1] hover:bg-[#4F46E5] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#6366F1] transition-colors">
                            Cari
                        </button>
                    </form>
                </div>
            </div>

            <!-- Grid 4 Kolom -->
            <div id="katalog-grid" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-x-8 gap-y-12">
                @forelse($books ?? [] as $index => $book)
                <!-- Card -->
                <div class="book-card bg-white rounded-2xl p-4 border border-gray-100 flex flex-col h-full group">
                    <div class="relative aspect-[3/4] mb-5 overflow-hidden rounded-xl bg-gray-50">
                        <img src="{{ $book['cover'] }}" alt="{{ $book['title'] }}" class="object-cover w-full h-full group-hover:scale-105 transition duration-500">

                        @if(isset($book['badge']) && $book['badge'] === 'Habis')
                        <div class="absolute top-3 right-3 bg-red-500/90 backdrop-blur-sm px-3 py-1 rounded-full text-white text-xs font-bold shadow-sm">
                            Habis
                        </div>
                        @endif
                    </div>
                    <div class="flex-grow flex flex-col justify-between">
                        <div>
                            <h3 class="font-bold text-lg text-[#111827] mb-1 line-clamp-1" title="{{ $book['title'] }}">{{ $book['title'] }}</h3>
                            <p class="text-sm text-gray-500 mb-4 line-clamp-1" title="{{ $book['category'] }} � {{ $book['author'] }}">
                                {{ $book['category'] }} &bull; {{ $book['author'] }}
                            </p>
                        </div>
                        <div class="flex items-center justify-between mt-auto">
                            <span class="font-bold text-[#6366F1] text-lg">Rp {{ number_format($book['price'], 0, ',', '.') }}</span>
                            <a href="{{ route('guest.buku.detail', $book['id']) }}" class="btn-modern bg-gray-100 hover:bg-[#6366F1] hover:text-white text-[#111827] px-4 py-2 rounded-full text-xs font-bold transition-colors">
                                Detail
                            </a>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-span-full py-16 text-center">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gray-100 mb-4">
                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-1">Belum ada buku</h3>
                    <p class="text-gray-500">Katalog buku saat ini sedang kosong atau tidak ditemukan.</p>
                </div>
                @endforelse
            </div>

            <!-- Pagination -->
            <div class="mt-12 flex justify-center">
                {{ $books->links() }}
            </div>
        </div>
    </section>


    <!-- FOOTER -->
    <footer class="bg-white border-t border-gray-200 py-12">
        <div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-12 flex flex-col md:flex-row justify-between items-center gap-6">
            <div class="text-2xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-[#6366F1] to-[#A78BFA]">
                ReadUp.
            </div>
            <p class="text-sm text-gray-500 font-medium">
                � {{ date('Y') }} ReadUp. All rights reserved.
            </p>
            <div class="flex space-x-6">
                <a href="#" class="text-gray-400 hover:text-[#6366F1] transition"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z" />
                    </svg></a>
                <a href="#" class="text-gray-400 hover:text-[#6366F1] transition"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.7-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
                    </svg></a>
            </div>
        </div>
    </footer>

</body>

</html>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const attachPaginationAjax = () => {
            const catalogContainer = document.getElementById('katalog');
            if(!catalogContainer) return;
            
            const links = catalogContainer.querySelectorAll('nav[role=\"navigation\"] a');
            links.forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    const url = new URL(this.href);
                    url.hash = 'katalog';
                    
                    // Show a quick loading state
                    const booksGrid = catalogContainer.querySelector('.grid');
                    if(booksGrid) {
                        booksGrid.style.opacity = '0.5';
                        booksGrid.style.pointerEvents = 'none';
                    }
                    
                    fetch(url)
                        .then(res => res.text())
                        .then(html => {
                            const parser = new DOMParser();
                            const doc = parser.parseFromString(html, 'text/html');
                            const newCatalog = doc.getElementById('katalog');
                            if(newCatalog) {
                                catalogContainer.innerHTML = newCatalog.innerHTML;
                                attachPaginationAjax(); // Re-attach listeners to new links
                                
                                // Smooth scroll slightly above the catalog to see items
                                catalogContainer.scrollIntoView({ behavior: 'smooth', block: 'start' });
                            }
                        })
                        .catch(err => {
                            console.error(err);
                            window.location.href = url; // Fallback
                        });
                });
            });
        };
        
        attachPaginationAjax();
    });
</script>
