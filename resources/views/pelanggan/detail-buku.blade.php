<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $buku->judul }} | Detail Buku</title>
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

                </div>
            </div>
        </nav>
    </div>

    <!-- Main Content -->
    <main class="flex-grow pt-[120px] pb-16 px-4">
        <div class="max-w-5xl mx-auto">

            <a href="{{ route('pelanggan.katalog') }}" class="inline-flex items-center text-gray-500 text-sm font-medium hover:text-primary transition-colors mb-6">
                <i class="fas fa-arrow-left mr-2"></i> Kembali ke Katalog
            </a>

            @if(session('success'))
            <div class="mb-6 p-4 rounded-xl bg-green-50 border border-green-100 text-green-700 flex items-start gap-3">
                <i class="fas fa-check-circle mt-0.5"></i>
                <p class="text-sm font-medium">{{ session('success') }}</p>
            </div>
            @endif

            @if(session('error'))
            <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-100 text-red-700 flex items-start gap-3">
                <i class="fas fa-exclamation-circle mt-0.5"></i>
                <p class="text-sm font-medium">{{ session('error') }}</p>
            </div>
            @endif

            <div class="flex flex-col md:flex-row gap-10 lg:gap-14">

                <!-- Kiri: Cover Info -->
                <div class="w-full md:w-5/12 lg:w-4/12 flex-shrink-0">
                    <div class="sticky top-32 rounded-2xl overflow-hidden shadow-[0_10px_40px_-10px_rgba(0,0,0,0.1)] transition-transform duration-300 hover:scale-[1.03] bg-white border border-gray-100/50">
                        @if ($buku->cover && Storage::disk('public')->exists($buku->cover))
                        <img src="{{ Storage::url($buku->cover) }}" alt="{{ $buku->judul }}" class="w-full aspect-[3/4] object-cover">
                        @else
                        <div class="w-full aspect-[3/4] flex flex-col items-center justify-center bg-gradient-to-br from-indigo-50 to-blue-50 text-indigo-300 py-20 px-4 text-center">
                            <i class="fas fa-book-open text-6xl mb-4 opacity-50"></i>
                        </div>
                        @endif

                        <div class="absolute top-4 left-4 bg-primary text-white px-3 py-1 rounded-full text-xs font-bold shadow-md uppercase tracking-wider">
                            {{ $buku->kategori->first()->nama_kategori ?? 'Kategori' }}
                        </div>
                    </div>
                </div>

                <!-- Kanan: Detail Text -->
                <div class="w-full md:w-7/12 lg:w-8/12 flex flex-col pt-2">
                    <!-- Title & Author -->
                    <h1 class="text-3xl md:text-5xl font-extrabold text-gray-900 leading-tight mb-2 tracking-tight">
                        {{ $buku->judul }}
                    </h1>
                    <p class="text-lg text-gray-500 font-medium mb-6">
                        by <span class="text-gray-800">{{ $buku->penulis }}</span>
                    </p>

                    <!-- Meta Details (Penerbit, Tahun, Stok) -->
                    <div class="flex flex-wrap items-center gap-4 text-sm text-gray-500 font-medium mb-8 pb-6 border-b border-gray-100">
                        <div class="flex items-center gap-2 bg-gray-50 px-3 py-1.5 rounded-lg border border-gray-100">
                            <i class="fas fa-building text-gray-400"></i>
                            <span class="text-gray-900">{{ $buku->penerbit }}</span>
                        </div>
                        <div class="flex items-center gap-2 bg-gray-50 px-3 py-1.5 rounded-lg border border-gray-100">
                            <i class="far fa-calendar-alt text-gray-400"></i>
                            <span class="text-gray-900">{{ $buku->tahun_terbit }}</span>
                        </div>
                        <div class="flex items-center gap-2 bg-gray-50 px-3 py-1.5 rounded-lg border border-gray-100">
                            <i class="fas fa-cubes text-gray-400"></i>
                            <span class="text-gray-900">{{ $buku->stok }} Produk Tersedia</span>
                        </div>
                    </div>

                    <!-- Price -->
                    <div class="mb-8">
                        <p class="text-sm text-gray-500 font-semibold mb-1 uppercase tracking-wider">Harga Spesial</p>
                        <div class="flex items-start">
                            <span class="text-xl font-bold text-gray-400 mt-1 mr-1">Rp</span>
                            <span class="text-4xl md:text-5xl font-extrabold text-gray-900 leading-none">{{ number_format($buku->harga, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <!-- Add to Cart Form -->
                    <form action="{{ route('pelanggan.keranjang.tambah') }}" method="POST" class="flex flex-wrap gap-4 mb-10 items-center">
                        @csrf
                        <input type="hidden" name="id_buku" value="{{ $buku->id_buku }}">

                        <div class="relative">
                            <input type="number" name="qty" class="w-[85px] h-[56px] border-2 border-gray-200 rounded-xl text-center text-lg font-bold text-gray-900 focus:border-primary focus:ring-0 transition-colors" value="1" min="1" max="{{ $buku->stok }}">
                        </div>

                        <button type="submit" class="flex-1 h-[56px] bg-primary hover:bg-indigo-600 text-white rounded-xl font-bold text-lg flex items-center justify-center gap-3 transition-all duration-300 hover:-translate-y-0.5 shadow-[0_8px_15px_-3px_rgba(99,102,241,0.3)] hover:shadow-[0_15px_20px_-3px_rgba(99,102,241,0.4)] disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:translate-y-0 disabled:hover:shadow-none" {{ $buku->stok < 1 ? 'disabled' : '' }}>
                            <i class="fas fa-shopping-cart text-lg"></i>
                            @if($buku->stok > 0)
                            Tambah ke Keranjang
                            @else
                            Stok Habis
                            @endif
                        </button>
                    </form>

                    <!-- Description -->
                    <div class="mt-4">
                        <h3 class="text-xl font-bold text-gray-900 mb-3 flex items-center gap-2">
                            <i class="fas fa-align-left text-primary"></i> Sinopsis Buku
                        </h3>
                        <div class="text-gray-600 leading-relaxed text-[15px] bg-white p-5 rounded-xl border border-gray-100 shadow-sm">
                            {!! nl2br(e($buku->deskripsi)) !!}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Buku Terkait -->
            @if(isset($buku_terkait) && $buku_terkait->count() > 0)
            <div class="mt-20 pt-10 border-t border-gray-100">
                <h2 class="text-2xl font-bold text-gray-900 mb-8 tracking-tight">Sering Dibeli Bersamaan</h2>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                    @foreach($buku_terkait as $item)
                    <a href="{{ route('pelanggan.buku.detail', $item->id_buku) }}" class="group bg-white rounded-2xl overflow-hidden border border-gray-100 shadow-[0_5px_15px_-3px_rgba(0,0,0,0.05)] hover:shadow-[0_15px_30px_-5px_rgba(0,0,0,0.1)] transition-all duration-300 hover:-translate-y-1 block">
                        <div class="aspect-[3/4] overflow-hidden bg-gray-50 relative">
                            @if($item->cover && Storage::disk('public')->exists($item->cover))
                            <img src="{{ Storage::url($item->cover) }}" alt="{{ $item->judul }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            @else
                            <div class="w-full h-full flex items-center justify-center text-gray-300">
                                <i class="fas fa-image text-4xl"></i>
                            </div>
                            @endif
                            <div class="absolute inset-0 bg-black/0 group-hover:bg-black/5 transition-colors duration-300"></div>
                        </div>
                        <div class="p-4">
                            <h3 class="font-bold text-gray-900 line-clamp-1 mb-1 group-hover:text-primary transition-colors">{{ $item->judul }}</h3>
                            <p class="text-xs text-gray-500 mb-3 line-clamp-1">{{ $item->penulis }}</p>
                            <div class="font-extrabold text-primary text-lg">Rp {{ number_format($item->harga, 0, ',', '.') }}</div>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>
            @endif

        </div>
    </main>

    <!-- Footer -->
    <footer class="mt-auto border-t border-gray-100 bg-white/60 backdrop-blur-md py-8 mt-10">
        <div class="max-w-5xl mx-auto px-4 text-center text-sm font-medium text-gray-400">
            &copy; {{ date('Y') }} Toko Buku. All rights reserved.
        </div>
    </footer>
</body>

</html>