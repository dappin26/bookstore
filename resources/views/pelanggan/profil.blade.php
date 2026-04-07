<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya | Toko Buku</title>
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

        .input-focus {
            transition: all 0.3s ease;
        }

        .input-focus:focus {
            border-color: #6366F1;
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.2);
            outline: none;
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
                <a href="{{ route('pelanggan.pesanan') }}" class="nav-link relative px-1 py-1">Pesanan Saya</a>
                <a href="{{ route('pelanggan.profil') }}" class="nav-link active relative px-1 py-1">Profil Saya</a>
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
    <main class="flex-grow pt-[120px] pb-16 px-4 flex justify-center items-start">
        <div class="w-full max-w-3xl flex flex-col gap-8">

            <!-- Page Header -->
            <div class="text-center md:text-left mb-2">
                <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight mb-2">Profil & Keamanan</h1>
                <p class="text-gray-500 font-medium">Kelola informasi data diri dan pengaturan akses akun Anda.</p>
            </div>

            <!-- Alerts (Success/Error) -->
            @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-100 rounded-2xl p-4 flex items-start gap-4 shadow-sm animate-fade-in-down">
                <div class="w-10 h-10 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-500 flex-shrink-0">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="pt-0.5">
                    <h4 class="font-bold text-emerald-800">Berhasil!</h4>
                    <p class="text-sm text-emerald-600 mt-0.5">{{ session('success') }}</p>
                </div>
            </div>
            @endif

            @if($errors->any())
            <div class="bg-red-50 border border-red-100 rounded-2xl p-4 flex items-start gap-4 shadow-sm animate-fade-in-down">
                <div class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center text-red-500 flex-shrink-0">
                    <i class="fas fa-exclamation-circle"></i>
                </div>
                <div class="pt-0.5">
                    <h4 class="font-bold text-red-800">Terdapat Kesalahan</h4>
                    <ul class="text-sm text-red-600 mt-1 list-disc list-inside">
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-12 gap-8">

                <!-- Left: Profile Info Card -->
                <div class="md:col-span-5 flex flex-col gap-6">
                    <div class="bg-white rounded-[24px] p-8 shadow-sm border border-gray-100 card-hover text-center relative overflow-hidden group">
                        <!-- Decorative bg -->
                        <div class="absolute inset-x-0 top-0 h-24 bg-gradient-to-br from-indigo-50 to-indigo-100"></div>

                        <div class="relative z-10 flex flex-col items-center pt-8">
                            <div class="w-24 h-24 rounded-full bg-gradient-to-tr from-primary to-accent p-1 shadow-lg group-hover:scale-105 transition-transform duration-300 mb-4">
                                <div class="w-full h-full rounded-full bg-white flex items-center justify-center border-4 border-white overflow-hidden text-gray-300">
                                    <i class="fas fa-user text-4xl"></i>
                                </div>
                            </div>

                            <h2 class="text-xl font-bold text-gray-900 tracking-tight">{{ $user->nama }}</h2>
                            <p class="text-sm text-gray-500 font-medium mb-4">{{ $user->email }}</p>

                            <div class="px-3 py-1 bg-green-50 text-green-600 rounded-full text-xs font-bold uppercase tracking-wider border border-green-100">
                                Pelanggan Aktif
                            </div>
                        </div>

                        <hr class="my-6 border-gray-100 relative z-10">

                        <div class="relative z-10 flex flex-col gap-3 text-left">
                            <div class="flex items-start gap-3">
                                <div class="w-8 h-8 rounded-full bg-gray-50 flex items-center justify-center text-gray-400 flex-shrink-0">
                                    <i class="fas fa-phone-alt text-xs"></i>
                                </div>
                                <div class="pt-1">
                                    <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-0.5">Telepon</p>
                                    <p class="text-sm font-semibold text-gray-800">{{ $user->telepon ?? 'Belum diatur' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right: Forms -->
                <div class="md:col-span-7 flex flex-col gap-8">

                    <!-- Form Utama -->
                    <div class="bg-white rounded-[24px] p-8 shadow-sm border border-gray-100 card-hover">
                        <h3 class="text-lg font-bold text-gray-900 mb-6 flex items-center gap-2">
                            <i class="fas fa-pen-alt text-primary/70"></i> Edit Informasi Profil
                        </h3>

                        <form method="POST" action="{{ route('pelanggan.profil.update') }}" class="flex flex-col gap-5">
                            @csrf

                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Nama Lengkap</label>
                                <input type="text" name="nama" value="{{ $user->nama }}" required
                                    class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-gray-800 input-focus placeholder-gray-400 font-medium transition-colors">
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Alamat Email</label>
                                <input type="email" name="email" value="{{ $user->email }}" required
                                    class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-gray-800 input-focus placeholder-gray-400 font-medium transition-colors">
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">No. Telepon <span class="text-gray-400 font-normal">(Opsional)</span></label>
                                <input type="text" name="telepon" value="{{ $user->telepon ?? '' }}"
                                    class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-gray-800 input-focus placeholder-gray-400 font-medium transition-colors">
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Alamat Lengkap <span class="text-gray-400 font-normal">(Opsional)</span></label>
                                <textarea name="alamat" rows="3"
                                    class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-gray-800 input-focus placeholder-gray-400 font-medium transition-colors resize-none">{{ $user->alamat ?? '' }}</textarea>
                            </div>

                            <button type="submit" class="mt-2 w-full py-3.5 px-4 bg-primary text-white hover:bg-indigo-600 shadow-[0_4px_14px_rgba(99,102,241,0.3)] hover:shadow-[0_6px_20px_rgba(99,102,241,0.4)] rounded-xl font-bold transition-all hover:-translate-y-0.5 text-sm flex items-center justify-center gap-2">
                                <i class="fas fa-save"></i> Simpan Perubahan Profil
                            </button>
                        </form>
                    </div>

                    <!-- Form Password -->
                    <div class="bg-white rounded-[24px] p-8 shadow-sm border border-gray-100 card-hover">
                        <h3 class="text-lg font-bold text-gray-900 mb-6 flex items-center gap-2">
                            <i class="fas fa-lock text-primary/70"></i> Ubah Password Keamanan
                        </h3>

                        <form method="POST" action="{{ route('pelanggan.profil.password') }}" class="flex flex-col gap-5">
                            @csrf

                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Password Saat Ini</label>
                                <input type="password" name="password_lama" required placeholder="Masukkan password lama"
                                    class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-gray-800 input-focus placeholder-gray-400 font-medium transition-colors">
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Password Baru</label>
                                <input type="password" name="password_baru" required placeholder="Minimal 8 karakter"
                                    class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-gray-800 input-focus placeholder-gray-400 font-medium transition-colors">
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Ulangi Password Baru</label>
                                <input type="password" name="password_baru_confirmation" required placeholder="Konfirmasi password baru"
                                    class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-gray-800 input-focus placeholder-gray-400 font-medium transition-colors">
                            </div>

                            <button type="submit" class="mt-2 w-full py-3.5 px-4 bg-white border-2 border-gray-200 text-gray-700 hover:text-primary hover:border-primary hover:bg-indigo-50/50 rounded-xl font-bold transition-all text-sm flex items-center justify-center gap-2">
                                <i class="fas fa-key"></i> Perbarui Password
                            </button>
                        </form>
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