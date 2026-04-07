<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan #{{ $pesanan->id_pesanan }} | Toko Buku</title>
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

        .card-hover {
            transition: all 0.3s ease;
        }

        .card-hover:hover {
            box-shadow: 0 20px 40px -10px rgba(0, 0, 0, 0.08);
            transform: translateY(-3px);
        }

        .item-row {
            transition: all 0.2s ease;
        }

        .item-row:hover {
            background-color: #f8fafc;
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
                <a href="{{ route('pelanggan.pesanan') }}" class="nav-link activerelative px-1 py-1">Pesanan Saya</a>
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
        <div class="max-w-3xl mx-auto flex flex-col gap-8">

            <!-- Top Action -->
            <div class="flex items-center justify-between">
                <a href="{{ route('pelanggan.pesanan') }}" class="inline-flex items-center text-gray-500 text-sm font-bold hover:text-primary transition-colors bg-white px-4 py-2 rounded-full border border-gray-200 shadow-sm hover:shadow-md">
                    <i class="fas fa-arrow-left mr-2 text-xs"></i> Kembali ke Daftar Pesanan
                </a>
            </div>

            <!-- Alerts -->
            @if($pesanan->status_pesanan == 'ditolak' && ($pesanan->catatan || $pesanan->alasan_penolakan))
            <div class="bg-red-50 border border-red-100 rounded-2xl p-4 flex items-start gap-4">
                <div class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center text-red-500 flex-shrink-0">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div>
                    <h4 class="font-bold text-red-800">Pesanan Ditolak</h4>
                    <p class="text-sm text-red-600 mt-1">{{ $pesanan->alasan_penolakan ?? $pesanan->catatan }}</p>
                </div>
            </div>
            @endif

            @if($pesanan->status_pesanan == 'diproses')
            <div class="bg-blue-50 border border-blue-100 rounded-2xl p-4 flex items-start gap-4">
                <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-500 flex-shrink-0">
                    <i class="fas fa-info-circle"></i>
                </div>
                <div>
                    <h4 class="font-bold text-blue-800">Pesanan Diproses</h4>
                    <p class="text-sm text-blue-600 mt-1">Pesanan kamu telah diterima dan sedang kami proses / siapkan.</p>
                </div>
            </div>
            @endif

            @if($pesanan->status_pesanan == 'dikirim')
            <div class="bg-indigo-50 border border-indigo-100 rounded-2xl p-4 flex items-start gap-4">
                <div class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-500 flex-shrink-0">
                    <i class="fas fa-truck"></i>
                </div>
                <div>
                    <h4 class="font-bold text-indigo-800">Pesanan Dalam Pengiriman</h4>
                    <p class="text-sm text-indigo-600 mt-1">Pesanan kamu sedang dalam perjalanan. Mohon ditunggu ya! Jangan lupa klik "Pesanan Selesai" jika barang telah sampai!</p>
                </div>
            </div>
            @endif

            <!-- 1. Card: Info Pesanan -->
            <div class="bg-white rounded-[24px] p-6 md:p-8 shadow-sm border border-gray-100 card-hover">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-6 pb-6 border-b border-gray-50">
                    <div>
                        <h2 class="text-xl font-bold text-gray-900 tracking-tight mb-1">Informasi Pesanan</h2>
                        <p class="text-sm text-gray-500 font-medium">ID: <span class="text-gray-800 uppercase font-bold tracking-wider">#{{ $pesanan->id_pesanan }}</span></p>
                    </div>

                    @php
                    $statusClass = '';
                    $statusLabel = '';
                    $statusIcon = '';

                    if($pesanan->status_pesanan == 'menunggu') {
                    $statusClass = 'bg-yellow-50 text-yellow-600 border border-yellow-100';
                    $statusLabel = 'Menunggu';
                    $statusIcon = 'fas fa-clock text-xs';
                    } elseif($pesanan->status_pesanan == 'diproses') {
                    $statusClass = 'bg-blue-50 text-blue-600 border border-blue-100';
                    $statusLabel = 'Diproses';
                    $statusIcon = 'fas fa-cog fa-spin text-xs';
                    } elseif($pesanan->status_pesanan == 'dikirim') {
                    $statusClass = 'bg-indigo-50 text-indigo-600 border border-indigo-100';
                    $statusLabel = 'Dikirim';
                    $statusIcon = 'fas fa-truck text-xs';
                    } elseif($pesanan->status_pesanan == 'selesai') {
                    $statusClass = 'bg-green-50 text-green-600 border border-green-100';
                    $statusLabel = 'Selesai';
                    $statusIcon = 'fas fa-check-circle text-xs';
                    } elseif(in_array($pesanan->status_pesanan, ['dibatalkan', 'dibatalkan_pelanggan'])) {
                    $statusClass = 'bg-red-50 text-red-600 border border-red-100';
                    $statusLabel = 'Dibatalkan';
                    $statusIcon = 'fas fa-ban text-xs';
                    } elseif($pesanan->status_pesanan == 'ditolak') {
                    $statusClass = 'bg-red-500 text-white border border-red-600 shadow-sm';
                    $statusLabel = 'Ditolak';
                    $statusIcon = 'fas fa-times-circle text-xs';
                    } else {
                    $statusClass = 'bg-gray-100 text-gray-600 border border-gray-200';
                    $statusLabel = ucfirst($pesanan->status_pesanan);
                    $statusIcon = 'fas fa-info-circle text-xs';
                    }
                    @endphp

                    <div class="px-5 py-2 rounded-full font-extrabold text-sm tracking-wide flex items-center gap-2 {{ $statusClass }}">
                        <i class="{{ $statusIcon }}"></i>
                        {{ mb_strtoupper($statusLabel) }}
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Tanggal Transaksi</p>
                        <p class="text-sm font-bold text-gray-800">{{ date('d M Y, H:i', strtotime($pesanan->dibuat_pada)) }} WIB</p>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Penerima</p>
                        <p class="text-sm font-bold text-gray-800 mb-0.5">{{ $pesanan->nama_penerima ?? 'Tidak ada data penerima' }}</p>
                        <p class="text-sm text-gray-500 font-medium">{{ $pesanan->telepon_penerima ?? '-' }}</p>
                    </div>
                    <div class="md:col-span-2">
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Alamat Pengiriman</p>
                        <p class="text-sm font-bold text-gray-800 leading-relaxed">{{ $pesanan->alamat_pengiriman ?? 'Tidak ada data pengiriman' }}</p>
                    </div>
                </div>
            </div>

            <!-- 2. Card: Daftar Buku -->
            <div class="bg-white rounded-[24px] p-6 md:p-8 shadow-sm border border-gray-100 card-hover">
                <h2 class="text-xl font-bold text-gray-900 tracking-tight mb-6">Daftar Buku</h2>

                <div class="flex flex-col">
                    @php
                    $detailBuku = json_decode($pesanan->detail_buku, true);
                    @endphp

                    @if($detailBuku && is_array($detailBuku))
                    @foreach($detailBuku as $index => $item)
                    <div class="flex items-center gap-4 py-5 {{ $index > 0 ? 'border-t border-gray-50' : '' }} item-row rounded-xl px-3 -mx-3">

                        <!-- Cover -->
                        <div class="w-14 h-20 md:w-16 md:h-24 flex-shrink-0 rounded-lg overflow-hidden bg-gray-50 border border-gray-100 shadow-[0_2px_10px_rgba(0,0,0,0.03)]">
                            @if(isset($item['cover']) && $item['cover'] && Storage::disk('public')->exists($item['cover']))
                            <img src="{{ Storage::url($item['cover']) }}" alt="Cover" class="w-full h-full object-cover">
                            @else
                            <div class="w-full h-full flex flex-col items-center justify-center text-gray-300">
                                <i class="fas fa-book open text-xl"></i>
                            </div>
                            @endif
                        </div>

                        <!-- Detail -->
                        <div class="flex-grow min-w-0">
                            <h3 class="font-bold text-gray-900 text-sm md:text-base line-clamp-1 border-b-transparent mb-1">{{ $item['judul'] }}</h3>
                            <p class="text-xs text-gray-500 font-medium mb-1 line-clamp-1"><i class="fas fa-user-circle mr-1 text-gray-400"></i>{{ $item['penulis'] ?? 'Unknown' }}</p>
                            <p class="text-sm font-bold text-primary inline-flex items-center">
                                Rp {{ number_format($item['harga'], 0, ',', '.') }}
                                <span class="text-xs font-semibold text-gray-400 bg-gray-100 px-2 py-0.5 rounded-full ml-2">x {{ $item['jumlah'] ?? $item['qty'] ?? 1 }} qty</span>
                            </p>
                        </div>

                        <!-- Subtotal -->
                        <div class="text-right flex-shrink-0 pl-4 border-l border-gray-100 hidden sm:block">
                            <p class="text-xs text-gray-400 font-bold uppercase tracking-wider mb-1">Subtotal</p>
                            <p class="text-base md:text-lg font-extrabold text-gray-900">
                                Rp {{ number_format(($item['harga'] * ($item['jumlah'] ?? $item['qty'] ?? 1)), 0, ',', '.') }}
                            </p>
                        </div>
                    </div>
                    @endforeach
                    @elseif($pesanan->buku)
                    <!-- Fallback untuk pesanan lama format relasi DB bukan JSON -->
                    <div class="flex items-center gap-4 py-5 item-row rounded-xl px-3 -mx-3">
                        <div class="w-14 h-20 md:w-16 md:h-24 flex-shrink-0 rounded-lg overflow-hidden bg-gray-50 border border-gray-100 shadow-[0_2px_10px_rgba(0,0,0,0.03)]">
                            @if($pesanan->buku->cover && Storage::disk('public')->exists($pesanan->buku->cover))
                            <img src="{{ Storage::url($pesanan->buku->cover) }}" alt="Cover" class="w-full h-full object-cover">
                            @else
                            <div class="w-full h-full flex flex-col items-center justify-center text-gray-300">
                                <i class="fas fa-book open text-xl"></i>
                            </div>
                            @endif
                        </div>
                        <div class="flex-grow min-w-0">
                            <h3 class="font-bold text-gray-900 text-sm md:text-base line-clamp-1 mb-1">{{ $pesanan->buku->judul }}</h3>
                            <p class="text-sm font-bold text-primary inline-flex items-center">
                                Rp {{ number_format($pesanan->buku->harga, 0, ',', '.') }}
                                <span class="text-xs font-semibold text-gray-400 bg-gray-100 px-2 py-0.5 rounded-full ml-2">x 1 qty</span>
                            </p>
                        </div>
                        <div class="text-right flex-shrink-0 pl-4 border-l border-gray-100 hidden sm:block">
                            <p class="text-xs text-gray-400 font-bold uppercase tracking-wider mb-1">Subtotal</p>
                            <p class="text-base md:text-lg font-extrabold text-gray-900">
                                Rp {{ number_format($pesanan->buku->harga, 0, ',', '.') }}
                            </p>
                        </div>
                    </div>
                    @endelse
                    <div class="p-6 text-center text-gray-500 font-medium bg-gray-50 rounded-2xl border border-gray-100">
                        Detail buku tidak tersedia untuk pesanan ini.
                    </div>
                    @endif
                </div>
            </div>

            <!-- 3. Card: Ringkasan Pembayaran -->
            <div class="flex flex-col md:flex-row gap-6">
                <!-- TF Proof (Optional Display) -->
                @if($pesanan->bukti_pembayaran && Storage::disk('public')->exists('pembayaran/' . $pesanan->bukti_pembayaran))
                <div class="w-full md:w-5/12 bg-white rounded-[24px] p-6 shadow-sm border border-gray-100 card-hover hidden md:block">
                    <h3 class="text-xs font-bold text-gray-400 tracking-wider mb-4 uppercase">Bukti Pembayaran</h3>
                    <a href="{{ Storage::url('pembayaran/' . $pesanan->bukti_pembayaran) }}" target="_blank" class="block rounded-[16px] overflow-hidden border border-gray-200 shadow-sm group relative bg-gray-50">
                        <img src="{{ Storage::url('pembayaran/' . $pesanan->bukti_pembayaran) }}" alt="Bukti Transfer" class="w-full object-cover transition-transform duration-500 group-hover:scale-105" style="aspect-ratio: 4/3;">
                        <div class="absolute inset-0 bg-black/20 flex flex-col items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                            <div class="w-10 h-10 bg-white/30 backdrop-blur-md rounded-full flex items-center justify-center">
                                <i class="fas fa-search-plus text-white text-lg"></i>
                            </div>
                        </div>
                    </a>
                </div>
                @endif

                <!-- Payment Summary & CTA -->
                <div class="flex-grow bg-white rounded-[24px] p-6 md:p-8 shadow-sm border border-gray-100 card-hover flex flex-col justify-center">
                    <h3 class="text-xl font-bold text-gray-900 tracking-tight mb-6">Ringkasan Pembayaran</h3>

                    <div class="flex justify-between items-center mb-3">
                        <span class="text-sm font-semibold text-gray-500">Subtotal Belanja</span>
                        <span class="text-sm font-bold text-gray-800">Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between items-center mb-6 pb-6 border-b border-gray-100">
                        <span class="text-sm font-semibold text-gray-500">Ongkos Kirim</span>
                        <span class="text-sm font-bold text-emerald-500 bg-emerald-50 px-2 py-0.5 rounded text-xs">Gratis</span>
                    </div>

                    <div class="flex justify-between items-end mb-8 pt-2">
                        <span class="text-sm font-extrabold text-gray-900 uppercase tracking-wider mb-1">Total Harga</span>
                        <div class="inline-flex items-start">
                            <span class="text-lg font-bold text-indigo-400 mt-1 mr-1">Rp</span>
                            <span class="text-4xl md:text-5xl font-extrabold text-primary leading-none tracking-tight">{{ number_format($pesanan->total_harga, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <!-- CTA Buttons -->
                    <div class="flex flex-col sm:flex-row gap-3">

                        @if($pesanan->status_pesanan == 'menunggu')
                        <form method="POST" action="{{ route('pelanggan.pesanan.batal', $pesanan->id_pesanan) }}" class="flex-1" onsubmit="return confirm('Kamu yakin ingin membatalkan pesanan ini?')">
                            @csrf
                            <button type="submit" class="w-full py-3.5 px-4 bg-white border-2 border-red-100 text-red-500 hover:bg-red-50 hover:border-red-300 rounded-[14px] font-bold transition-all text-sm flex items-center justify-center gap-2">
                                <i class="fas fa-times"></i> Batalkan Pesanan
                            </button>
                        </form>
                        @elseif($pesanan->status_pesanan == 'dikirim')
                        <form method="POST" action="{{ route('pelanggan.pesanan.selesai', $pesanan->id_pesanan) }}" class="flex-1" onsubmit="return confirm('Apakah kamu sudah menerima bukunya dengan baik?')">
                            @csrf
                            <button type="submit" class="w-full py-3.5 px-4 bg-primary text-white hover:bg-indigo-600 shadow-[0_4px_14px_rgba(99,102,241,0.3)] hover:shadow-[0_6px_20px_rgba(99,102,241,0.4)] rounded-[14px] font-bold transition-all hover:-translate-y-0.5 text-sm flex items-center justify-center gap-2">
                                <i class="fas fa-check-circle"></i> Pesanan Selesai
                            </button>
                        </form>
                        @endif
                    </div>
                </div>
            </div>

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