<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Toko Buku</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        primary: '#6366F1',
                        accent: '#A78BFA',
                        background: '#F9FAFB',
                    },
                    animation: {
                        'float': 'float 3s ease-in-out infinite',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': {
                                transform: 'translateY(0)'
                            },
                            '50%': {
                                transform: 'translateY(-5px)'
                            },
                        }
                    }
                }
            }
        }
    </script>
    <style>
        .glass-nav {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.4);
        }

        .nav-link {
            position: relative;
            transition: color 0.3s ease;
        }

        .nav-link:hover,
        .nav-link.active {
            color: #6366F1;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 2px;
            background-color: #6366F1;
            transition: width 0.3s ease;
            border-radius: 2px;
        }

        .nav-link:hover::after,
        .nav-link.active::after {
            width: 100%;
        }

        .book-card {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .book-card:hover {
            transform: scale(1.03) translateY(-4px);
            box-shadow: 0 14px 28px rgba(0, 0, 0, 0.12);
        }

        .hide-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .hide-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        /* Smooth scroll behavior */
        html {
            scroll-behavior: smooth;
        }
    </style>
</head>

<body class="bg-background text-gray-800 font-sans antialiased min-h-screen relative selection:bg-primary/20 selection:text-primary">

    <!-- 1 & 2. Floating Navbar (Rounded) + Glassmorphism -->
    <div class="fixed top-5 left-0 right-0 z-50 px-4 flex justify-center w-full">
        <nav class="glass-nav rounded-full px-6 py-3.5 flex items-center justify-between w-full max-w-5xl transition-all duration-300">
            <!-- Logo -->
            <a href="{{ route('pelanggan.dashboard') }}" class="flex items-center gap-2.5 text-[1.15rem] font-bold text-gray-800 hover:opacity-90 transition">
                <div class="w-8 h-8 rounded-full bg-primary/10 flex items-center justify-center text-primary">
                    <i class="fas fa-book-open"></i>
                </div>
                <span class="hidden sm:block tracking-tight">ReadUp</span>
            </a>

            <!-- 3. Isi Navbar: Menu Tengah -->
            <div class="hidden md:flex items-center gap-8 font-medium text-gray-500 text-[15px]">
                <a href="{{ route('pelanggan.dashboard') }}" class="nav-link active relative px-1 py-1">Dashboard</a>
                <a href="{{ route('pelanggan.katalog') }}" class="nav-link relative px-1 py-1">Katalog</a>
                <a href="{{ route('pelanggan.pesanan') }}" class="nav-link relative px-1 py-1">Pesanan Saya</a>
                <a href="{{ route('pelanggan.profil') }}" class="nav-link relative px-1 py-1">Profil Saya</a>
                <a href="{{ route('pelanggan.bantuan') }}" class="nav-link relative px-1 py-1">Bantuan</a>
            </div>

            <!-- Kanan: Keranjang & Profile -->
            <div class="flex items-center gap-5 sm:gap-6">
                <!-- Mobile Menu (Buku Saya) -->
                <a href="{{ route('pelanggan.pesanan') }}" class="md:hidden text-gray-400 hover:text-primary transition" title="Buku Saya">
                    <i class="fas fa-list-ul text-lg"></i>
                </a>

                <!-- Keranjang -->
                <a href="{{ route('pelanggan.keranjang') }}" class="relative text-gray-400 hover:text-primary transition group" title="Keranjang">
                    <i class="fas fa-shopping-cart text-lg group-hover:scale-110 transition"></i>
                    @php
                    // Jika menggunakan session cart
                    $cartCount = count(session('keranjang', []));
                    @endphp
                    @if($cartCount > 0)
                    <span class="absolute -top-1.5 -right-2 bg-red-500 text-white text-[10px] font-bold h-4 w-4 rounded-full flex items-center justify-center shadow-sm border border-white">
                        {{ $cartCount }}
                    </span>
                    @endif
                </a>

                <!-- Profile / Avatar -->
                <div class="flex items-center gap-3 pl-3 sm:pl-4 border-l border-gray-200">
                    <div class="hidden sm:flex flex-col items-end">
                        <span class="text-[13px] font-semibold text-gray-700 leading-none mb-1">{{ Auth::guard('pengguna')->user()->nama ?? 'Pelanggan' }}</span>
                        <span class="text-[10px] text-gray-400 leading-none uppercase tracking-wider font-medium">Member</span>
                    </div>

                    <a href="{{ route('pelanggan.profil') }}" class="w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-indigo-50 flex items-center justify-center text-primary font-bold shadow-sm cursor-pointer border border-indigo-100 hover:bg-indigo-100 transition hover:scale-105" title="Profil Saya">
                        {{ strtoupper(substr(Auth::guard('pengguna')->user()->nama ?? 'P', 0, 1)) }}
                    </a>

                    <!-- Logout -->
                    <form action="{{ route('logout') }}" method="POST" class="ml-1 m-0 flex items-center">
                        @csrf
                        <button type="submit" class="w-8 h-8 rounded-full flex items-center justify-center text-gray-400 hover:text-red-500 hover:bg-red-50 transition cursor-pointer" title="Keluar">
                            <i class="fas fa-sign-out-alt"></i>
                        </button>
                    </form>
                </div>
            </div>
        </nav>
    </div>

    <!-- Main Content -->
    <main class="pt-32 pb-20 px-4 max-w-5xl mx-auto min-h-[85vh] flex flex-col">

        <!-- 3. Header / Welcome Section (Personal & Gen Z friendly) -->
        <div class="mb-10 flex flex-col md:flex-row md:items-end justify-between gap-6 relative">
            <!-- Dekorasi background blur (opsional, halus) -->
            <div class="absolute -top-20 -left-10 w-40 h-40 bg-primary/10 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-10 right-0 w-32 h-32 bg-accent/10 rounded-full blur-3xl pointer-events-none"></div>

            <div class="relative z-10">
                <div class="inline-block px-3 py-1 bg-white border border-gray-100 shadow-sm rounded-full text-xs font-semibold text-primary mb-3">
                    <i class="fas fa-sparkles text-orange-400 mr-1"></i> Dashboard Member
                </div>
                <h1 class="text-3xl md:text-4xl font-extrabold text-gray-800 mb-2 tracking-tight">
                    Halo, {{ explode(' ', Auth::guard('pengguna')->user()->nama ?? 'Sobat')[0] }} <span class="animate-float inline-block origin-bottom-right">👋</span>
                </h1>
                <p class="text-gray-500 text-[1.05rem] font-medium">Lagi pengen baca apa hari ini?</p>
            </div>

            <!-- Upgrade Level: Search di dashboard -->
            <div class="w-full md:w-72 relative z-10">
                <form action="{{ route('pelanggan.katalog') }}" method="GET" class="relative group">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <i class="fas fa-search text-gray-400 group-focus-within:text-primary transition duration-300"></i>
                    </div>
                    <input type="text" name="search" placeholder="Cari judul buku..." class="pl-11 pr-4 py-3 w-full bg-white border border-gray-100 rounded-full shadow-sm focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition text-[14px] text-gray-700 placeholder-gray-400">
                </form>
            </div>
        </div>

        <!-- Alert Messages -->
        @if(session('success'))
        <div class="bg-white border border-green-200 text-green-700 px-5 py-4 rounded-2xl mb-8 flex items-center gap-3 shadow-sm relative z-10 animate-fade-in-down">
            <div class="w-8 h-8 rounded-full bg-green-100 flex items-center justify-center shrink-0">
                <i class="fas fa-check text-green-600"></i>
            </div>
            <span class="text-[14px] font-medium">{{ session('success') }}</span>
        </div>
        @endif

        @if(session('error'))
        <div class="bg-white border border-red-200 text-red-700 px-5 py-4 rounded-2xl mb-8 flex items-center gap-3 shadow-sm relative z-10 animate-fade-in-down">
            <div class="w-8 h-8 rounded-full bg-red-100 flex items-center justify-center shrink-0">
                <i class="fas fa-exclamation text-red-600"></i>
            </div>
            <span class="text-[14px] font-medium">{{ session('error') }}</span>
        </div>
        @endif

        <!-- Buku Saya (Aktivitas Mini) -->
        @if((isset($statistik['total_pesanan']) && $statistik['total_pesanan'] > 0) || (isset($statistik['pesanan_aktif']) && $statistik['pesanan_aktif'] > 0))
        <div class="mb-10 flex flex-wrap gap-4 relative z-10">
            @if(isset($statistik['total_pesanan']) && $statistik['total_pesanan'] > 0)
            <a href="{{ route('pelanggan.pesanan') }}" class="group bg-white pr-6 pl-2 py-2 rounded-full shadow-sm border border-gray-100 hover:border-indigo-200 flex items-center gap-3 transition cursor-pointer hover:shadow-md">
                <div class="w-11 h-11 rounded-full bg-indigo-50 flex items-center justify-center text-primary group-hover:scale-110 group-hover:rotate-3 transition shrink-0">
                    <i class="fas fa-book-reader"></i>
                </div>
                <div>
                    <div class="text-[10px] text-gray-400 font-bold uppercase tracking-wider mb-0.5">Total Pesanan</div>
                    <div class="text-[14px] font-extrabold text-gray-700 leading-none">{{ $statistik['total_pesanan'] }} Buku</div>
                </div>
            </a>
            @endif

            @if(isset($statistik['pesanan_aktif']) && $statistik['pesanan_aktif'] > 0)
            <a href="{{ route('pelanggan.pesanan') }}" class="group bg-white pr-6 pl-2 py-2 rounded-full shadow-sm border border-gray-100 hover:border-orange-200 flex items-center gap-3 transition cursor-pointer hover:shadow-md">
                <div class="w-11 h-11 rounded-full bg-orange-50 flex items-center justify-center text-orange-500 group-hover:scale-110 group-hover:-rotate-3 transition shrink-0">
                    <i class="fas fa-box-open"></i>
                </div>
                <div>
                    <div class="text-[10px] text-gray-400 font-bold uppercase tracking-wider mb-0.5">Sedang Dikirim</div>
                    <div class="text-[14px] font-extrabold text-gray-700 leading-none">{{ $statistik['pesanan_aktif'] }} Pesanan</div>
                </div>
            </a>
            @endif
        </div>
        @endif

        <!-- 4. Section Utama (Katalog) -->
        <section class="flex-grow scroll-mt-24" id="katalog">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
                <div>
                    <h2 class="text-xl sm:text-2xl font-extrabold text-gray-800 flex items-center gap-2 tracking-tight">
                        Rekomendasi Untukmu
                    </h2>
                    <p class="text-sm text-gray-500 mt-1">Buku-buku pilihan yang mungkin kamu suka.</p>
                </div>

                <!-- Upgrade Level: Filter Kategori Horizontal Scroll -->
                <div class="flex gap-2 overflow-x-auto hide-scrollbar pb-1 w-full sm:w-auto -mx-4 px-4 sm:mx-0 sm:px-0">
                    <a href="{{ route('pelanggan.katalog') }}" class="shrink-0 px-4 py-1.5 rounded-full bg-primary text-white text-[13px] font-medium shadow shadow-primary/20 hover:-translate-y-0.5 transition">Semua</a>

                    @if(isset($kategori))
                    @foreach($kategori->take(4) as $kat)
                    <a href="{{ route('pelanggan.katalog', ['kategori' => $kat->id_kategori]) }}" class="shrink-0 px-4 py-1.5 rounded-full bg-white text-gray-500 hover:text-primary hover:bg-indigo-50 border border-gray-200 text-[13px] font-medium transition cursor-pointer">
                        {{ $kat->nama_kategori }}
                    </a>
                    @endforeach
                    @endif
                </div>
            </div>

            <!-- Grid Buku (Card Design 6 & 7) -->
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6">
                @forelse($buku_terbaru ?? [] as $b)
                <?php /** @var \App\Models\Buku $b */ ?>
                @php $bukuId = $b->id_buku ?? $b->id ?? 0; @endphp
                <!-- Card Buku -->
                <div class="book-card bg-white rounded-[16px] shadow-sm border border-gray-100/80 overflow-hidden flex flex-col h-full relative cursor-pointer group" data-url="{{ route('pelanggan.buku.detail', $bukuId) }}" onclick="window.location.href=this.dataset.url">

                    <!-- Cover Image -->
                    <div class="relative pt-[135%] bg-gray-50 overflow-hidden">
                        @if($b->cover ?? false)
                        <img src="{{ asset('uploads/covers/' . $b->cover) }}" alt="{{ $b->judul ?? 'Cover' }}" class="absolute top-0 left-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out">
                        @else
                        <div class="absolute inset-0 flex flex-col items-center justify-center text-gray-300 bg-gray-50 group-hover:scale-105 transition-transform duration-500">
                            <i class="fas fa-image text-3xl mb-2 text-gray-200"></i>
                            <span class="text-[10px] font-bold tracking-wider text-gray-400 uppercase">No Cover</span>
                        </div>
                        @endif

                        <!-- Overlay gradient bottom -->
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>

                        <!-- Badge (Rating dummy estetik) -->
                        <div class="absolute top-3 right-3 bg-white/95 backdrop-blur-sm text-[11px] font-bold px-2 py-1 rounded-lg text-gray-700 flex items-center gap-1 z-10 shadow-sm border border-white/20">
                            <i class="fas fa-star text-orange-400 text-[10px]"></i> 4.9
                        </div>
                    </div>

                    <!-- Info Text -->
                    <div class="p-4 sm:p-5 flex flex-col flex-grow relative z-20 bg-white">
                        <h3 class="font-extrabold text-gray-800 text-sm sm:text-[15px] leading-snug mb-1 line-clamp-2 transition-colors group-hover:text-primary tracking-tight" title="{{ $b->judul }}">
                            {{ $b->judul }}
                        </h3>
                        <p class="text-[12px] sm:text-[13px] text-gray-400 mb-3 sm:mb-4 truncate font-medium">
                            {{ $b->penulis ?? 'Penulis Unknown' }}
                        </p>

                        <div class="mt-auto">
                            <div class="text-primary font-extrabold text-base sm:text-lg mb-4 truncate">
                                Rp {{ number_format($b->harga ?? 0, 0, ',', '.') }}
                            </div>

                            <!-- 7. Button Style -->
                            <div class="flex gap-2 relative z-30">
                                <!-- Secondary: Detail -->
                                <a href="{{ route('pelanggan.buku.detail', $b->id_buku ?? $b->id) }}" class="flex-1 border border-gray-200 text-gray-500 font-semibold text-[13px] py-2 sm:py-2.5 rounded-[12px] text-center hover:bg-gray-50 hover:text-gray-700 hover:border-gray-300 active:bg-gray-100 transition" onclick="event.stopPropagation()">
                                    Detail
                                </a>

                                <!-- Primary: Beli -->
                                <form action="{{ route('pelanggan.keranjang.tambah') }}" method="POST" class="flex-1 m-0" onclick="event.stopPropagation()">
                                    @csrf
                                    <input type="hidden" name="id_buku" value="{{ $b->id_buku ?? $b->id }}">
                                    <!-- Fallback qty default diset ke 1 di Controller atau kita kirim dari sini -->
                                    <input type="hidden" name="qty" value="1">
                                    <button type="submit" class="w-full bg-primary text-white font-semibold text-[13px] py-2 sm:py-2.5 rounded-[12px] hover:bg-indigo-600 active:text-white active:bg-indigo-700 shadow-md shadow-primary/25 hover:shadow-lg hover:shadow-primary/30 transition flex items-center justify-center gap-1.5 transform hover:-translate-y-0.5">
                                        <i class="fas fa-cart-plus text-[12px] sm:hidden lg:inline"></i>
                                        <span>Beli</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-span-full py-16 flex flex-col items-center justify-center bg-white rounded-3xl border border-dashed border-gray-200 shadow-sm text-center">
                    <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mb-4 border border-gray-100">
                        <i class="fas fa-books text-3xl text-gray-300"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-700 mb-1">Masa depan ada di sini...</h3>
                    <p class="text-gray-400 text-[14px]">Sayangnya buku belum ditambahkan. Cek lagi nanti! 🚀</p>
                </div>
                @endforelse

            </div>

            @if(isset($buku_terbaru) && count($buku_terbaru) > 0)
            <div class="mt-10 text-center">
                <a href="{{ route('pelanggan.katalog') }}" class="inline-flex items-center gap-2 px-6 py-2.5 bg-white border border-gray-200 rounded-full text-gray-500 font-semibold hover:text-primary hover:border-primary/40 hover:bg-indigo-50 shadow-sm hover:shadow transition-all group">
                    Jelajahi Semua <i class="fas fa-arrow-right text-[12px] group-hover:translate-x-1 transition-transform"></i>
                </a>
            </div>
            @endif
        </section>

    </main>

    <!-- Footer Super Minimal -->
    <footer class="text-center pb-8 pt-6 text-gray-400 text-[13px] font-medium mt-auto relative z-10 w-full">
        <p>&copy; {{ date('Y') }} TokoBuku. Baca buku cerdas di era digital. ✨</p>
    </footer>

    <style>
        /* Simple animation additions */
        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in-down {
            animation: fadeInDown 0.4s ease-out forwards;
        }
    </style>
</body>

</html>