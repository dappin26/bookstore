<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Buku | Toko Buku</title>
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

        /* Card Buku - Hover Effects */
        .book-card {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .book-card:hover {
            transform: scale(1.03) translateY(-4px);
            box-shadow: 0 14px 28px rgba(0, 0, 0, 0.12);
        }

        .cover-image {
            transition: transform 0.5s ease-out;
        }

        .book-card:hover .cover-image {
            transform: scale(1.08);
        }

        /* Custom Pagination Styling */
        .pagination {
            display: flex;
            gap: 0.5rem;
            justify-content: center;
            margin-top: 2rem;
        }

        .pagination li {
            list-style: none;
        }

        .pagination a,
        .pagination span {
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            background: white;
            border: 1px solid #e5e7eb;
            color: #4b5563;
            font-weight: 500;
            transition: all 0.2s;
        }

        .pagination a:hover {
            background: #f3f4f6;
            color: #111827;
        }

        .pagination .active span {
            background: #6366F1;
            color: white;
            border-color: #6366F1;
        }

        html {
            scroll-behavior: smooth;
        }

        /* Hide scrollbar */
        .hide-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .hide-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
</head>

<body class="bg-background text-[#111827] font-sans antialiased min-h-screen flex flex-col">

    <!-- Floating Navbar -->
    <div class="fixed top-5 left-0 right-0 z-50 px-4 flex justify-center w-full">
        <nav class="glass-nav rounded-full px-6 py-3.5 flex items-center justify-between w-full max-w-5xl transition-all duration-300">
            <!-- Logo -->
            <a href="{{ route('pelanggan.dashboard') }}" class="flex items-center gap-2.5 text-[1.15rem] font-bold text-gray-800 hover:opacity-90 transition">
                <div class="w-8 h-8 rounded-full bg-primary/10 flex items-center justify-center text-primary">
                    <i class="fas fa-book-open"></i>
                </div>
                <span class="hidden sm:block tracking-tight">ReadUp</span>
            </a>

            <!-- Menu Tengah -->
            <div class="hidden md:flex items-center gap-8 font-medium text-gray-500 text-[15px]">
                <a href="{{ route('pelanggan.dashboard') }}" class="nav-link relative px-1 py-1">Dashboard</a>
                <a href="{{ route('pelanggan.katalog') }}" class="nav-link active relative px-1 py-1">Katalog</a>
                <a href="{{ route('pelanggan.pesanan') }}" class="nav-link relative px-1 py-1">Pesanan Saya</a>
                <a href="{{ route('pelanggan.profil') }}" class="nav-link relative px-1 py-1">Profil Saya</a>
                <a href="{{ route('pelanggan.bantuan') }}" class="nav-link relative px-1 py-1">Bantuan</a>
            </div>

            <!-- Kanan: Keranjang & Profile -->
            <div class="flex items-center gap-5 sm:gap-6">
                <!-- Mobile Menu -->
                <a href="{{ route('pelanggan.pesanan') }}" class="md:hidden text-gray-400 hover:text-primary transition" title="Buku Saya">
                    <i class="fas fa-list-ul text-lg"></i>
                </a>

                <!-- Keranjang -->
                <a href="{{ route('pelanggan.keranjang') }}" class="relative text-gray-400 hover:text-primary transition group" title="Keranjang">
                    <i class="fas fa-shopping-cart text-lg group-hover:scale-110 transition"></i>
                    @php
                    // Perbaikan count pada session
                    $keranjang = session()->get('keranjang', []);
                    $cartCount = is_array($keranjang) ? count($keranjang) : 0;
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
    <main class="pt-32 pb-20 px-4 max-w-6xl w-full mx-auto flex-grow flex flex-col">

        <!-- Search & Header bar -->
        <div class="mb-10 text-center flex flex-col items-center">
            <h1 class="text-3xl md:text-4xl font-extrabold text-gray-800 mb-3 tracking-tight">Katalog Buku</h1>
            <p class="text-gray-500 text-[1.05rem] font-medium mb-8">Temukan buku favoritmu dari koleksi terbaik kami ✨</p>

            <!-- Search Bar & Kategori -->
            <form method="GET" action="{{ route('pelanggan.katalog') }}" class="w-full max-w-2xl bg-white p-2 rounded-full shadow-sm border border-gray-100 flex flex-col sm:flex-row gap-2 relative z-10 transition-shadow focus-within:ring-2 focus-within:ring-primary/20">
                <div class="relative flex-1">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <i class="fas fa-search text-gray-400"></i>
                    </div>
                    <input type="text" name="search" placeholder="Cari judul, penulis, penerbit..." value="{{ request('search', '') }}"
                        class="w-full pl-11 pr-4 py-3 bg-transparent border-none focus:ring-0 text-[14px] text-gray-700 outline-none rounded-full">
                </div>

                <div class="hidden sm:block w-[1px] bg-gray-200 my-2"></div>

                <!-- Filter Kategori Dropdown -->
                <div class="relative w-full sm:w-48">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-layer-group text-gray-400"></i>
                    </div>
                    <select name="kategori" class="w-full pl-9 pr-8 py-3 bg-transparent border-none focus:ring-0 text-[14px] text-gray-600 outline-none cursor-pointer appearance-none">
                        <option value="">Semua Kategori</option>
                        @isset($kategori)
                        @foreach($kategori as $kat)
                        <option value="{{ $kat->id_kategori }}" {{ request('kategori') == $kat->id_kategori ? 'selected' : '' }}>
                            {{ $kat->nama_kategori }}
                        </option>
                        @endforeach
                        @endisset
                    </select>
                    <!-- Custom Arrow icon for select -->
                    <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                        <i class="fas fa-chevron-down text-gray-400 text-xs"></i>
                    </div>
                </div>

                <button type="submit" class="bg-primary text-white px-6 py-3 rounded-full font-semibold hover:bg-indigo-600 transition shadow-sm whitespace-nowrap hidden sm:block">
                    Cari
                </button>
            </form>
        </div>

        <!-- Feedback Messages -->
        @if(session('success'))
        <div class="bg-white border border-green-200 text-green-700 px-5 py-4 rounded-2xl mb-8 flex items-center gap-3 shadow-sm mx-auto max-w-2xl w-full">
            <i class="fas fa-check-circle text-green-500 text-lg"></i>
            <span class="text-[14px] font-medium">{{ session('success') }}</span>
        </div>
        @endif

        @if(session('error'))
        <div class="bg-white border border-red-200 text-red-700 px-5 py-4 rounded-2xl mb-8 flex items-center gap-3 shadow-sm mx-auto max-w-2xl w-full">
            <i class="fas fa-exclamation-circle text-red-500 text-lg"></i>
            <span class="text-[14px] font-medium">{{ session('error') }}</span>
        </div>
        @endif

        <!-- Grid Katalog -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6 sm:gap-x-6 sm:gap-y-8">
            @forelse($buku as $item)
            @php $itemId = $item->id_buku ?? $item->id ?? 0; @endphp
            <!-- Card Buku -->
            <div class="book-card bg-white rounded-[16px] shadow-sm border border-gray-100 flex flex-col h-full relative cursor-pointer overflow-hidden p-3" data-url="{{ route('pelanggan.buku.detail', $itemId) }}" onclick="window.location.href=this.dataset.url">

                <!-- Area Cover & Badge -->
                <div class="relative pt-[130%] bg-gray-50 rounded-[12px] overflow-hidden mb-4 shadow-inner">
                    @if(isset($item->cover))
                    <img src="{{ asset('uploads/covers/' . $item->cover) }}" alt="{{ $item->judul }}" loading="lazy" class="cover-image absolute top-0 left-0 w-full h-full object-cover">
                    @else
                    <div class="absolute inset-0 flex flex-col items-center justify-center text-gray-300">
                        <i class="fas fa-book-open text-3xl mb-2"></i>
                        <span class="text-[10px] font-bold tracking-wider uppercase">Tanpa Cover</span>
                    </div>
                    @endif

                    <!-- Stock Badge Aesthetic -->
                    <div class="absolute top-2 left-2 bg-white/90 backdrop-blur-sm text-[10px] font-bold px-2 py-1 rounded-md text-gray-700 border border-white/50 shadow-sm flex items-center z-10">
                        <span class="w-1.5 h-1.5 rounded-full bg-green-500 inline-block mr-1"></span>
                        Stok: {{ $item->stok }}
                    </div>
                </div>

                <!-- Info Text -->
                <div class="flex flex-col flex-grow px-1">
                    <!-- Kategori Mini Label -->
                    <div class="mb-1.5 flex gap-1 flex-wrap hide-scrollbar max-h-5 overflow-hidden">
                        @if(isset($item->kategori) && count($item->kategori) > 0)
                        @foreach($item->kategori as $kat)
                        <span class="text-[9px] font-extrabold text-primary uppercase tracking-wide bg-indigo-50 px-2 py-0.5 rounded-[4px] border border-indigo-100/50">
                            {{ $kat->nama_kategori }}
                        </span>
                        @endforeach
                        @else
                        <span class="text-[9px] font-extrabold text-gray-400 uppercase tracking-wide bg-gray-50 px-2 py-0.5 rounded-[4px] border border-gray-100/50">Umum</span>
                        @endif
                    </div>

                    <h3 class="font-extrabold text-[15px] leading-tight text-gray-800 mb-1.5 line-clamp-2 transition-colors hover:text-primary tracking-tight" title="{{ $item->judul }}">
                        {{ $item->judul }}
                    </h3>

                    <p class="text-[12px] text-gray-400 mb-3 truncate font-medium flex items-center gap-1.5">
                        <i class="fas fa-feather-alt text-[10px] opacity-70"></i> {{ $item->penulis ?? 'Penulis Unknown' }}
                    </p>

                    <div class="mt-auto">
                        <!-- Harga -->
                        <div class="text-primary font-extrabold text-lg mb-3">
                            Rp {{ number_format($item->harga ?? 0, 0, ',', '.') }}
                        </div>

                        <!-- Buttons -->
                        <div class="flex gap-2 relative z-20">
                            <!-- Detail Button -->
                            <a href="{{ route('pelanggan.buku.detail', $item->id_buku ?? $item->id) }}" class="flex-1 rounded-[10px] border border-gray-200 text-gray-500 text-[13px] font-semibold flex items-center justify-center py-2 hover:bg-gray-50 hover:text-gray-800 hover:border-gray-300 transition-colors" onclick="event.stopPropagation()">
                                Detail
                            </a>
                            <!-- Beli Button -->
                            <form method="POST" action="{{ route('pelanggan.keranjang.tambah') }}" class="flex-1 m-0" onclick="event.stopPropagation()">
                                @csrf
                                <input type="hidden" name="id_buku" value="{{ $item->id_buku ?? $item->id }}">
                                <input type="hidden" name="qty" value="1">
                                <button type="submit" class="w-full h-full rounded-[10px] bg-primary text-white text-[13px] font-semibold flex items-center justify-center py-2 hover:bg-indigo-600 active:bg-indigo-700 shadow-md shadow-primary/20 hover:shadow-lg hover:-translate-y-0.5 transition-all gap-1.5 group">
                                    <i class="fas fa-cart-plus text-[12px] group-hover:scale-110 transition-transform"></i> Beli
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-full py-16 flex flex-col items-center justify-center bg-white rounded-3xl border border-dashed border-gray-200 shadow-sm text-center mx-auto w-full max-w-lg">
                <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mb-4">
                    <i class="fas fa-search text-2xl text-gray-400"></i>
                </div>
                <h3 class="text-lg font-bold text-gray-800 mb-2">Buku nggak ketemu nih</h3>
                <p class="text-gray-500 text-[14px]">Coba pakai kata kunci lain atau pilih ulang kategorinya ya! 🚀</p>
            </div>
            @endforelse
        </div>

        <!-- Pagination Aesthetic -->
        @if(isset($buku) && method_exists($buku, 'hasPages') && $buku->hasPages())
        <div class="mt-12 flex justify-center">
            <div class="inline-flex rounded-full shadow-sm bg-white p-1.5 border border-gray-100">
                {{ $buku->withQueryString()->links('pagination::bootstrap-4') }}
            </div>
        </div>
        <style>
            /* Override tailwind default pagination inside the container */
            .pagination {
                margin: 0;
                display: inline-flex;
                gap: 4px;
            }

            .pagination li.page-item .page-link {
                border: none;
                position: relative;
                border-radius: 9999px;
                width: 36px;
                height: 36px;
                display: flex;
                align-items: center;
                justify-content: center;
                color: #6b7280;
                font-weight: 600;
                font-size: 14px;
            }

            .pagination li.page-item.active .page-link {
                background-color: #6366F1;
                color: white;
                box-shadow: 0 4px 6px -1px rgba(99, 102, 241, 0.4);
            }

            .pagination li.page-item:not(.active) .page-link:hover {
                background-color: #f3f4f6;
                color: #111827;
            }

            .pagination li.page-item.disabled .page-link {
                opacity: 0.5;
                cursor: not-allowed;
                background-color: transparent;
            }
        </style>
        @endif

    </main>

    <!-- Footer Simple -->
    <footer class="text-center pb-8 pt-6 border-t border-gray-100 text-gray-400 text-sm font-medium mt-auto relative z-10 w-full mt-10">
        <p>&copy; {{ date('Y') }} TokoBuku. All rights reserved.</p>
    </footer>

</body>

</html>