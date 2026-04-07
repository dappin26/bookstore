<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | ReadUp</title>

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        primary: '#6366F1', // Indigo
                        graybg: '#F9FAFB',
                    }
                }
            }
        }
    </script>
    <style>
        body {
            background-color: #F9FAFB;
        }

        .sidebar-link {
            transition: all 0.2s ease;
        }

        .sidebar-link:hover {
            background-color: #EEF2FF;
            color: #6366F1;
        }

        .sidebar-link.active {
            background-color: #EEF2FF;
            color: #6366F1;
            font-weight: 600;
        }

        .card-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.01);
            transition: all 0.3s ease;
        }
    </style>
</head>

<body class="font-sans antialiased text-gray-800">

    <div class="flex h-screen overflow-hidden">

        <!-- Sidebar -->
        <aside class="w-64 bg-white border-r border-gray-100 flex-shrink-0 flex flex-col justify-between hidden md:flex">
            <div>
                <!-- Brand -->
                <div class="h-20 flex items-center px-8 border-b border-gray-50">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-primary flex items-center justify-center text-white font-bold text-lg shadow-sm">
                            <i class="fas fa-book-open text-sm"></i>
                        </div>
                        <span class="text-xl font-extrabold text-gray-900 tracking-tight">ReadUp</span>
                    </div>
                </div>

                <!-- Navigation -->
                <nav class="p-4 space-y-1 mt-4">
                    <a href="{{ route('admin.dashboard') }}" class="sidebar-link active flex items-center gap-3 px-4 py-3 rounded-xl text-[15px] font-medium text-gray-600">
                        <i class="fas fa-home w-5 text-center"></i>
                        Dashboard
                    </a>
                    <a href="{{ route('kategori.index') ?? '#' }}" class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl text-[15px] font-medium text-gray-600">
                        <i class="fas fa-tags w-5 text-center"></i>
                        Kategori
                    </a>
                    <a href="{{ route('buku.index') ?? '#' }}" class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl text-[15px] font-medium text-gray-600">
                        <i class="fas fa-book w-5 text-center"></i>
                        Buku
                    </a>
                    <a href="{{ route('pesanan.index') ?? '#' }}" class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl text-[15px] font-medium text-gray-600">
                        <i class="fas fa-shopping-bag w-5 text-center"></i>
                        Pesanan
                    </a>
                    <a href="{{ route('pengguna.index') ?? '#' }}" class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl text-[15px] font-medium text-gray-600">
                        <i class="fas fa-users w-5 text-center"></i>
                        Pengguna
                    </a>
                    <a href="{{ route('admin.chat.index') ?? '#' }}" class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl text-[15px] font-medium text-gray-600">
                        <i class="fas fa-comments w-5 text-center"></i>
                        Live Chat
                    </a>
                </nav>
            </div>

            <!-- Logout -->
            <div class="p-4 border-t border-gray-50">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-[15px] font-medium text-gray-500 hover:bg-red-50 hover:text-red-600 transition-colors">
                        <i class="fas fa-sign-out-alt w-5 text-center"></i>
                        Logout
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 overflow-y-auto bg-graybg">

            <!-- Topbar (Mobile Optional & Profile) -->
            <header class="h-20 bg-white/80 backdrop-blur-md border-b border-gray-100 flex items-center justify-between px-8 sticky top-0 z-10">
                <div class="flex items-center gap-4">
                    <!-- Mobile Menu Button -->
                    <button class="md:hidden text-gray-500 hover:text-primary transition">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                    <h2 class="text-xl font-bold text-gray-800 hidden sm:block">Overview</h2>
                </div>

                <div class="flex items-center gap-4">
                    <div class="flex flex-col items-end">
                        <span class="text-[14px] font-semibold text-gray-800 leading-none mb-1">{{ Auth::guard('pengguna')->user()->nama ?? 'Administrator' }}</span>
                        <span class="text-[11px] text-gray-400 font-medium uppercase tracking-wider">Admin</span>
                    </div>
                    <div class="w-10 h-10 rounded-full bg-indigo-50 border border-indigo-100 flex items-center justify-center text-primary font-bold shadow-sm">
                        {{ strtoupper(substr(Auth::guard('pengguna')->user()->nama ?? 'A', 0, 1)) }}
                    </div>
                </div>
            </header>

            <!-- Dashboard Content -->
            <div class="p-8 max-w-7xl mx-auto">

                <div class="mb-8">
                    <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Dashboard Admin</h1>
                    <p class="text-gray-500 mt-2 text-[15px]">Pantau aktivitas, kelola buku, dan transaksi terbaru dari toko Anda.</p>
                </div>

                <!-- Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">

                    <!-- Card 1: Books -->
                    <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm card-hover flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm font-medium mb-1">Total Judul Buku</p>
                            <h3 class="text-3xl font-extrabold text-gray-900">{{ number_format($statistik['total_buku'] ?? 0) }}</h3>
                            <p class="text-xs text-gray-400 mt-2 font-medium">Dalam katalog</p>
                        </div>
                        <div class="w-12 h-12 rounded-full bg-blue-50 flex flex-col items-center justify-center text-blue-500">
                            <i class="fas fa-book text-xl"></i>
                        </div>
                    </div>

                    <!-- Card 2: Orders -->
                    <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm card-hover flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm font-medium mb-1">Total Pesanan</p>
                            <h3 class="text-3xl font-extrabold text-gray-900">{{ number_format($statistik['total_pesanan'] ?? 0) }}</h3>
                            <p class="text-xs text-gray-400 mt-2 font-medium">Seluruh pesanan masuk</p>
                        </div>
                        <div class="w-12 h-12 rounded-full bg-emerald-50 flex flex-col items-center justify-center text-emerald-500">
                            <i class="fas fa-shopping-bag text-xl"></i>
                        </div>
                    </div>

                    <!-- Card 3: Users -->
                    <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm card-hover flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm font-medium mb-1">Total Pengguna</p>
                            <h3 class="text-3xl font-extrabold text-gray-900">{{ number_format($statistik['total_user'] ?? 0) }}</h3>
                            <p class="text-xs text-gray-400 mt-2 font-medium">Pelanggan & Admin</p>
                        </div>
                        <div class="w-12 h-12 rounded-full bg-purple-50 flex flex-col items-center justify-center text-purple-500">
                            <i class="fas fa-users text-xl"></i>
                        </div>
                    </div>

                </div>

                <!-- Recent Orders Data -->
                <div class="bg-white rounded-[20px] border border-gray-100 shadow-sm overflow-hidden">
                    <div class="p-6 border-b border-gray-50 flex justify-between items-center">
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Pesanan Terbaru</h3>
                            <p class="text-sm text-gray-500 mt-1">Daftar pesanan terakhir yang masuk ke sistem.</p>
                        </div>
                        <a href="{{ route('pesanan.index') ?? '#' }}" class="text-sm font-semibold text-primary hover:text-indigo-700 transition">Lihat Semua</a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-50/50">
                                    <th class="py-4 px-6 text-xs uppercase tracking-wider font-semibold text-gray-500">ID Pesanan</th>
                                    <th class="py-4 px-6 text-xs uppercase tracking-wider font-semibold text-gray-500">Tanggal</th>
                                    <th class="py-4 px-6 text-xs uppercase tracking-wider font-semibold text-gray-500">Pelanggan</th>
                                    <th class="py-4 px-6 text-xs uppercase tracking-wider font-semibold text-gray-500">Total Harga</th>
                                    <th class="py-4 px-6 text-xs uppercase tracking-wider font-semibold text-gray-500">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                @forelse($pesananTerbaru ?? [] as $pesanan)
                                <?php /** @var \App\Models\Pesanan $pesanan */ ?>
                                <tr class="hover:bg-gray-50/50 transition-colors">
                                    <td class="py-4 px-6 text-[14px] font-bold text-gray-900">
                                        #{{ $pesanan->id_pesanan }}
                                    </td>
                                    <td class="py-4 px-6 text-[14px] text-gray-500">
                                        {{ \Carbon\Carbon::parse($pesanan->dibuat_pada)->format('d M Y') }}
                                    </td>
                                    <td class="py-4 px-6 text-[14px] text-gray-700 font-medium">
                                        {{ $pesanan->pengguna->nama ?? $pesanan->nama_penerima ?? 'Pelanggan Tidak Diketahui' }}
                                    </td>
                                    <td class="py-4 px-6 text-[14px] font-bold text-gray-900">
                                        Rp {{ number_format($pesanan->total_harga ?? 0, 0, ',', '.') }}
                                    </td>
                                    <td class="py-4 px-6">
                                        @if(in_array($pesanan->status_pesanan, ['menunggu', 'diterima', 'pending']))
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold bg-yellow-50 text-yellow-600 border border-yellow-200/50">
                                            <i class="fas fa-clock mr-1.5 text-[10px]"></i> Pending
                                        </span>
                                        @elseif(in_array($pesanan->status_pesanan, ['selesai', 'success']))
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold bg-emerald-50 text-emerald-600 border border-emerald-200/50">
                                            <i class="fas fa-check-circle mr-1.5 text-[10px]"></i> Selesai
                                        </span>
                                        @elseif(in_array($pesanan->status_pesanan, ['dibatalkan', 'batal']))
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold bg-red-50 text-red-600 border border-red-200/50">
                                            <i class="fas fa-times-circle mr-1.5 text-[10px]"></i> Batal
                                        </span>
                                        @else
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold bg-gray-100 text-gray-600 border border-gray-200/50">
                                            {{ ucfirst($pesanan->status_pesanan) }}
                                        </span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="py-12 px-6 text-center">
                                        <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-3 text-gray-300">
                                            <i class="fas fa-inbox text-2xl"></i>
                                        </div>
                                        <p class="text-gray-500 font-medium">Belum ada pesanan terbaru.</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </main>

    </div>

</body>

</html>