<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Saya | Toko Buku</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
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

        .card-hover:hover {
            box-shadow: 0 15px 30px -5px rgba(0, 0, 0, 0.05);
            transform: translateY(-2px);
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
                <a href="{{ route('pelanggan.katalog') }}" class="nav-link relative px-1 py-1">Katalog</a>
                <a href="{{ route('pelanggan.pesanan') }}" class="nav-link active relative px-1 py-1">Pesanan Saya</a>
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
    <main class="flex-grow pt-[120px] pb-16 px-4">
        <div class="max-w-4xl mx-auto">

            <div class="mb-10 text-center">
                <div class="w-16 h-16 bg-indigo-50 rounded-full flex items-center justify-center mx-auto mb-4 text-primary">
                    <i class="fas fa-shopping-bag text-2xl"></i>
                </div>
                <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900 tracking-tight">Pesanan Saya</h1>
                <p class="text-gray-500 mt-2 font-medium bg-white px-4 py-2 inline-block rounded-full border border-gray-100 shadow-sm mx-auto">Pantau status transaksi belanja-mu di sini</p>
            </div>

            <!-- Search Form -->
            <form action="{{ route('pelanggan.pesanan') }}" method="GET" class="mb-8">
                <div class="flex items-center gap-3 w-full md:w-2/3 mx-auto bg-white border border-gray-200 rounded-full p-2 shadow-[0_4px_16px_rgba(0,0,0,0.03)] focus-within:ring-4 focus-within:ring-indigo-50 focus-within:border-primary transition-all">
                    <i class="fas fa-search text-gray-400 pl-4"></i>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari ID Pesanan, Buku, atau Status..." class="w-full bg-transparent border-none focus:outline-none text-[15px] font-medium text-gray-800 placeholder-gray-400">
                    <button type="submit" class="bg-primary text-white px-6 py-2.5 rounded-full font-bold text-sm tracking-wide shadow-md shadow-indigo-200 hover:bg-indigo-600 transition-colors">
                        Cari
                    </button>
                </div>
            </form>

            @if(session('success'))
            <div class="mb-6 p-4 rounded-xl bg-green-50 border border-green-100 text-green-700 flex items-start gap-3 shadow-sm">
                <i class="fas fa-check-circle mt-0.5 text-lg"></i>
                <p class="text-sm font-medium">{{ session('success') }}</p>
            </div>
            @endif

            @if($pesanan->isEmpty())
            <div class="bg-white rounded-3xl p-12 text-center border border-gray-100 shadow-[0_4px_20px_-10px_rgba(0,0,0,0.05)]">
                <div class="w-24 h-24 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-6 text-gray-300">
                    <i class="fas fa-box-open text-4xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Belum Ada Pesanan</h3>
                <p class="text-gray-500 mb-8 max-w-sm mx-auto font-medium">Anda belum melakukan pembelian apapun. Yuk jelajahi katalog kami dan temukan buku favoritmu!</p>
                <a href="{{ route('pelanggan.katalog') }}" class="inline-flex items-center justify-center gap-2 px-8 py-3.5 bg-primary text-white font-bold rounded-xl hover:bg-indigo-600 transition-all hover:-translate-y-0.5 shadow-[0_4px_14px_rgba(99,102,241,0.3)] hover:shadow-[0_6px_20px_rgba(99,102,241,0.4)]">
                    <i class="fas fa-search text-sm"></i> Jelajahi Katalog
                </a>
            </div>
            @else
            <div class="flex flex-col gap-6">
                @foreach($pesanan as $p)
                @php
                $statusClass = '';
                $statusLabel = '';

                if($p->status_pesanan == 'menunggu') {
                $statusClass = 'bg-yellow-50 text-yellow-600 border border-yellow-100';
                $statusLabel = 'Menunggu';
                } elseif($p->status_pesanan == 'diproses') {
                $statusClass = 'bg-blue-50 text-blue-600 border border-blue-100';
                $statusLabel = 'Diproses';
                } elseif($p->status_pesanan == 'dikirim') {
                $statusClass = 'bg-indigo-50 text-indigo-600 border border-indigo-100';
                $statusLabel = 'Dikirim';
                } elseif($p->status_pesanan == 'selesai') {
                $statusClass = 'bg-green-50 text-green-600 border border-green-100';
                $statusLabel = 'Selesai';
                } elseif(in_array($p->status_pesanan, ['dibatalkan', 'dibatalkan_pelanggan'])) {
                $statusClass = 'bg-red-50 text-red-600 border border-red-100';
                $statusLabel = 'Dibatalkan';
                } elseif($p->status_pesanan == 'ditolak') {
                $statusClass = 'bg-red-500 text-white border border-red-600 shadow-sm';
                $statusLabel = 'Ditolak';
                } else {
                $statusClass = 'bg-gray-100 text-gray-600 border border-gray-200';
                $statusLabel = ucfirst($p->status_pesanan);
                }
                @endphp

                <div class="bg-white rounded-3xl p-6 md:p-8 shadow-[0_10px_40px_-15px_rgba(0,0,0,0.07)] border border-gray-100 transition-all duration-300 card-hover flex flex-col gap-6">

                    <!-- Header -->
                    <div class="flex flex-col flex-wrap md:flex-row md:items-center justify-between gap-4 pb-6 border-b border-gray-100 relative">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-primary/5 rounded-2xl flex items-center justify-center text-primary font-bold shadow-sm">
                                <i class="fas fa-receipt"></i>
                            </div>
                            <div>
                                <h3 class="font-extrabold text-lg text-gray-900 tracking-tight">Pesanan #{{ $p->id_pesanan }}</h3>
                                <p class="text-sm text-gray-500 font-medium mt-0.5">{{ date('d M Y, H:i', strtotime($p->dibuat_pada)) }} WIB</p>
                            </div>
                        </div>
                        <div class="inline-flex px-4 py-1.5 rounded-full text-xs font-bold tracking-wider absolute right-0 top-0 md:static {{ $statusClass }}">
                            {{ mb_strtoupper($statusLabel) }}
                        </div>
                    </div>

                    <!-- Body -->
                    <div class="flex flex-col md:flex-row justify-between md:items-end gap-6 pt-2">
                        <div class="flex-grow bg-gray-50 border border-gray-100 p-5 rounded-2xl">
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Total Transaksi Belanja</p>
                            <div class="flex items-start">
                                <span class="text-lg font-bold text-gray-400 mt-1.5 mr-1.5">Rp</span>
                                <span class="text-3xl lg:text-4xl font-extrabold text-gray-900 leading-none">{{ number_format($p->total_harga, 0, ',', '.') }}</span>
                            </div>
                        </div>

                        <a href="{{ route('pelanggan.pesanan.detail', $p->id_pesanan) }}" class="inline-flex items-center justify-center gap-3 px-8 py-4 bg-white border-2 border-primary text-primary font-extrabold text-base rounded-[16px] hover:bg-primary hover:text-white transition-all duration-300 w-full md:w-auto shadow-sm hover:shadow-[0_4px_14px_rgba(99,102,241,0.2)] hover:-translate-y-1">
                            <i class="fas fa-eye text-sm"></i> Lihat Detail Pesanan Lengkap
                        </a>
                    </div>

                </div>
                @endforeach
            </div>
            @endif

        </div>
    </main>

    <!-- Footer -->
    <footer class="mt-auto border-t border-gray-100 bg-white/60 backdrop-blur-md py-8">
        <div class="max-w-5xl mx-auto px-4 text-center text-sm font-medium text-gray-400">
            &copy; {{ date('Y') }} Toko Buku. All rights reserved.
        </div>
    </footer>
</body>

</html>