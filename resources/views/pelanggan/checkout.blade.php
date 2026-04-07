<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout Pesanan | Toko Buku</title>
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

        .nav-link:hover {
            color: #6366F1;
        }

        .input-focus {
            transition: all 0.3s ease;
        }

        .input-focus:focus {
            border-color: #6366F1;
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.15);
            outline: none;
            background-color: white;
        }

        .custom-file-upload {
            position: relative;
            overflow: hidden;
            display: inline-block;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .custom-file-upload input[type="file"] {
            position: absolute;
            font-size: 100px;
            right: 0;
            top: 0;
            opacity: 0;
            cursor: pointer;
            height: 100%;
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
                    $cartCount = array_sum(array_column(session('keranjang', []), 'qty'));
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
    <main class="flex-grow pt-[120px] pb-24 px-4 flex justify-center items-start">
        <div class="w-full max-w-5xl">

            <div class="mb-8 pl-1 flex items-center gap-4">
                <a href="{{ route('pelanggan.keranjang') }}" class="w-10 h-10 rounded-full bg-white border border-gray-200 flex items-center justify-center text-gray-500 hover:text-primary hover:border-primary transition-colors shadow-sm">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <div>
                    <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">
                        Checkout Pesanan
                    </h1>
                    <p class="text-gray-500 font-medium mt-1">Lengkapi data pengiriman dan pembayaran di bawah ini.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('pelanggan.checkout.proses') }}" enctype="multipart/form-data" class="flex flex-col lg:flex-row gap-8 items-start">
                @csrf

                <!-- Left: Form Data -->
                <div class="w-full lg:w-2/3 flex flex-col gap-6">

                    <!-- Card 1: Pengiriman -->
                    <div class="bg-white rounded-[24px] p-6 lg:p-8 shadow-sm border border-gray-100">
                        <h2 class="text-xl font-bold text-gray-900 tracking-tight mb-6 flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-500 flex items-center justify-center">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            Alamat Pengiriman
                        </h2>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-5">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Nama Penerima <span class="text-red-500">*</span></label>
                                <input type="text" name="nama_penerima" required value="{{ Auth::guard('pengguna')->user()->nama }}" placeholder="Nama lengkap penerima"
                                    class="w-full px-4 py-3.5 bg-gray-50 border border-gray-200 rounded-xl text-gray-800 input-focus placeholder-gray-400 font-medium transition-colors">
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">No. Telepon Aktif <span class="text-red-500">*</span></label>
                                <input type="text" name="telepon" required value="{{ Auth::guard('pengguna')->user()->telepon }}" placeholder="08xxxxxxxxxx"
                                    class="w-full px-4 py-3.5 bg-gray-50 border border-gray-200 rounded-xl text-gray-800 input-focus placeholder-gray-400 font-medium transition-colors">
                            </div>
                        </div>

                        <div class="mb-5">
                            <label class="block text-sm font-bold text-gray-700 mb-2">Alamat Lengkap <span class="text-red-500">*</span></label>
                            <textarea name="alamat_lengkap" required rows="3" placeholder="Nama jalan, gedung, nomor rumah, detail RT/RW"
                                class="w-full px-4 py-3.5 bg-gray-50 border border-gray-200 rounded-xl text-gray-800 input-focus placeholder-gray-400 font-medium transition-colors resize-y">{{ Auth::guard('pengguna')->user()->alamat }}</textarea>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-5">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Provinsi <span class="text-red-500">*</span></label>
                                <input type="text" name="provinsi" required placeholder="Contoh: Jawa Barat"
                                    class="w-full px-4 py-3.5 bg-gray-50 border border-gray-200 rounded-xl text-gray-800 input-focus placeholder-gray-400 font-medium transition-colors">
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Kota/Kabupaten <span class="text-red-500">*</span></label>
                                <input type="text" name="kota" required placeholder="Contoh: Kota Bandung"
                                    class="w-full px-4 py-3.5 bg-gray-50 border border-gray-200 rounded-xl text-gray-800 input-focus placeholder-gray-400 font-medium transition-colors">
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Kecamatan <span class="text-red-500">*</span></label>
                                <input type="text" name="kecamatan" required placeholder="Contoh: Sumur Bandung"
                                    class="w-full px-4 py-3.5 bg-gray-50 border border-gray-200 rounded-xl text-gray-800 input-focus placeholder-gray-400 font-medium transition-colors">
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-2">Kelurahan <span class="text-red-500">*</span></label>
                                    <input type="text" name="kelurahan" required placeholder="Babakan"
                                        class="w-full px-4 py-3.5 bg-gray-50 border border-gray-200 rounded-xl text-gray-800 input-focus placeholder-gray-400 font-medium transition-colors">
                                </div>
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-2">Kode Pos <span class="text-red-500">*</span></label>
                                    <input type="text" name="kode_pos" required maxlength="5" pattern="[0-9]{5}" placeholder="40111"
                                        class="w-full px-4 py-3.5 bg-gray-50 border border-gray-200 rounded-xl text-gray-800 input-focus placeholder-gray-400 font-medium transition-colors text-center tracking-wider">
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- Card 2: Pembayaran -->
                    <div class="bg-white rounded-[24px] p-6 lg:p-8 shadow-sm border border-gray-100">
                        <h2 class="text-xl font-bold text-gray-900 tracking-tight mb-6 flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-500 flex items-center justify-center">
                                <i class="fas fa-wallet"></i>
                            </div>
                            Metode Pembayaran
                        </h2>

                        <!-- Info Rekening -->
                        <div class="bg-gradient-to-br from-indigo-50/80 to-blue-50/50 rounded-[18px] p-6 border border-indigo-100 mb-6">
                            <h3 class="text-[13px] font-bold text-indigo-400 uppercase tracking-widest mb-4">Transfer Ke Rekening Berikut:</h3>

                            <div class="flex flex-col gap-3">
                                <div class="flex justify-between items-center bg-white p-4 rounded-xl border border-indigo-50 shadow-sm">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-lg bg-blue-600 text-white flex items-center justify-center font-black text-xs italic tracking-tighter">BCA</div>
                                        <div>
                                            <p class="text-xs text-gray-500 font-semibold mb-0.5">Bank Central Asia</p>
                                            <p class="text-[15px] font-extrabold text-gray-900">a.n. Toko Buku</p>
                                        </div>
                                    </div>
                                    <div class="text-lg font-bold text-primary tracking-wide font-mono">1234567890</div>
                                </div>
                                <div class="flex justify-between items-center bg-white p-4 rounded-xl border border-indigo-50 shadow-sm">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-lg bg-yellow-400 text-blue-900 flex items-center justify-center font-black text-xs italic tracking-tighter">MDR</div>
                                        <div>
                                            <p class="text-xs text-gray-500 font-semibold mb-0.5">Bank Mandiri</p>
                                            <p class="text-[15px] font-extrabold text-gray-900">a.n. Toko Buku</p>
                                        </div>
                                    </div>
                                    <div class="text-lg font-bold text-primary tracking-wide font-mono">0987654321</div>
                                </div>
                            </div>
                        </div>

                        <!-- Upload Proof -->
                        <div class="mb-6">
                            <label class="block text-sm font-bold text-gray-700 mb-2">Upload Bukti Pembayaran <span class="text-red-500">*</span></label>

                            <label class="custom-file-upload w-full group">
                                <input type="file" name="bukti_pembayaran" accept="image/*" required id="file-upload">
                                <div class="flex flex-col items-center justify-center w-full px-4 py-8 bg-gray-50/50 border-2 border-dashed border-gray-200 rounded-2xl group-hover:bg-indigo-50/30 group-hover:border-primary transition-colors text-center">
                                    <div class="w-12 h-12 rounded-full bg-white shadow-sm flex items-center justify-center text-gray-400 mb-3 group-hover:text-primary group-hover:scale-110 transition-all">
                                        <i class="fas fa-cloud-upload-alt text-xl"></i>
                                    </div>
                                    <p class="text-[15px] font-bold text-gray-700 mb-1" id="file-name">Pilih file gambar atau seret ke sini</p>
                                    <p class="text-xs text-gray-400 font-medium">Format: JPG, JPEG, PNG. Maksimal 2MB</p>
                                </div>
                            </label>
                        </div>

                        <!-- Notes -->
                        <div class="mb-2">
                            <label class="block text-sm font-bold text-gray-700 mb-2">Catatan Pesanan <span class="text-gray-400 font-normal">(Opsional)</span></label>
                            <textarea name="catatan" rows="2" placeholder="Contoh: Tolong packing dengan bubble wrap tebal ya."
                                class="w-full px-4 py-3.5 bg-gray-50 border border-gray-200 rounded-xl text-gray-800 input-focus placeholder-gray-400 font-medium transition-colors resize-none"></textarea>
                        </div>

                    </div>
                </div>

                <!-- Right: Summary Sidebar -->
                <div class="w-full lg:w-1/3">
                    <div class="bg-white rounded-[24px] p-6 lg:p-8 shadow-sm border border-gray-100 sticky top-[130px]">
                        <h3 class="text-xl font-bold text-gray-900 tracking-tight mb-6 pb-4 border-b border-gray-100">Ringkasan Pesanan</h3>

                        <!-- List Item Minimalis -->
                        <div class="flex flex-col gap-4 mb-6 pb-6 border-b border-gray-100 max-h-[300px] overflow-y-auto pr-2 custom-scrollbar">
                            @foreach($keranjang as $item)
                            <div class="flex justify-between items-start gap-4">
                                <div class="flex-grow min-w-0">
                                    <h4 class="text-sm font-bold text-gray-800 leading-snug line-clamp-2 mb-1">{{ $item['judul'] }}</h4>
                                    <p class="text-xs font-semibold text-gray-400">{{ $item['qty'] }} × Rp {{ number_format($item['harga'], 0, ',', '.') }}</p>
                                </div>
                                <div class="text-sm font-bold text-gray-900 whitespace-nowrap pt-1">
                                    Rp {{ number_format($item['harga'] * $item['qty'], 0, ',', '.') }}
                                </div>
                            </div>
                            @endforeach
                        </div>

                        <!-- Calculations -->
                        <div class="flex flex-col gap-3 mb-6">
                            <div class="flex justify-between items-center text-[15px]">
                                <span class="text-gray-500 font-medium">Subtotal Produk</span>
                                <span class="font-bold text-gray-800">Rp {{ number_format($total, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between items-center text-[15px]">
                                <span class="text-gray-500 font-medium flex items-center gap-1"><i class="fas fa-shipping-fast text-emerald-500 text-xs"></i> Pengiriman</span>
                                <span class="font-bold text-emerald-500 bg-emerald-50 px-2 py-0.5 rounded text-xs tracking-wide">GRATIS</span>
                            </div>
                        </div>

                        <div class="flex justify-between items-end mb-8 pt-4 border-t border-dashed border-gray-200">
                            <span class="text-sm font-extrabold text-gray-900 uppercase tracking-wider mb-1">Total Tagihan</span>
                            <div class="text-right">
                                <span class="block text-[28px] font-extrabold text-primary leading-none tracking-tight">Rp {{ number_format($total, 0, ',', '.') }}</span>
                            </div>
                        </div>

                        <button type="submit" class="w-full py-4 px-4 bg-primary text-white hover:bg-indigo-600 shadow-[0_4px_14px_rgba(99,102,241,0.3)] hover:shadow-[0_6px_20px_rgba(99,102,241,0.4)] rounded-[16px] font-bold transition-all hover:-translate-y-0.5 flex flex-col items-center justify-center gap-1 group">
                            <div class="flex items-center gap-2 text-[16px]">
                                <i class="fas fa-check-circle group-hover:scale-110 transition-transform"></i> Buat Pesanan
                            </div>
                        </button>
                    </div>
                </div>

            </form>
        </div>
    </main>

    <!-- Footer -->
    <footer class="mt-auto border-t border-gray-100 bg-white/60 backdrop-blur-md py-8">
        <div class="max-w-5xl mx-auto px-4 text-center text-sm font-medium text-gray-400">
            &copy; {{ date('Y') }} Toko Buku. All rights reserved.
        </div>
    </footer>

    <!-- Style & Script -->
    <style>
        .custom-scrollbar::-webkit-scrollbar {
            width: 4px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 4px;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #a1a1aa;
        }
    </style>
    <script>
        document.getElementById('file-upload').addEventListener('change', function(e) {
            var fileName = e.target.files[0] ? e.target.files[0].name : 'Pilih file gambar atau seret ke sini';
            document.getElementById('file-name').textContent = fileName;
        });
    </script>
</body>

</html>