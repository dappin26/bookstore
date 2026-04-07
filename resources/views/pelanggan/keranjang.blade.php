<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja | Toko Buku</title>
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

        .card-hover {
            transition: all 0.3s ease;
        }

        .card-hover:hover {
            box-shadow: 0 20px 40px -10px rgba(0, 0, 0, 0.06);
            transform: translateY(-2px);
        }

        .custom-checkbox {
            appearance: none;
            width: 22px;
            height: 22px;
            border: 2px solid #D1D5DB;
            border-radius: 6px;
            outline: none;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: white;
        }

        .custom-checkbox:checked {
            background-color: #6366F1;
            border-color: #6366F1;
            animation: pulse 0.3s ease-out;
        }

        .custom-checkbox:checked::after {
            content: '\f00c';
            font-family: 'Font Awesome 5 Free';
            font-weight: 900;
            color: white;
            font-size: 12px;
        }

        .custom-checkbox:hover {
            border-color: #6366F1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
        }

        @keyframes pulse {
            0% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.1);
            }

            100% {
                transform: scale(1);
            }
        }

        .qty-btn {
            transition: all 0.2s ease;
        }

        .qty-btn:hover {
            background-color: #EEF2FF;
            /* indigo-50 */
            color: #6366F1;
        }

        .qty-btn:active {
            transform: scale(0.9);
        }

        /* Hidden input number arrows */
        input[type="number"]::-webkit-outer-spin-button,
        input[type="number"]::-webkit-inner-spin-button {
            -webkit-appearance: none;
            appearance: none;
            margin: 0;
        }

        input[type="number"] {
            -moz-appearance: textfield;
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

            <!-- Kanan -->
            <div class="flex items-center gap-5 sm:gap-6">
                <a href="{{ route('pelanggan.keranjang') }}" class="relative p-2 text-primary transition rounded-full bg-indigo-50 group">
                    <i class="fas fa-shopping-cart text-lg"></i>
                    @php
                    $cartCount = array_sum(array_column(session('keranjang', []), 'qty'));
                    @endphp
                    @if($cartCount > 0)
                    <span class="absolute -top-1 -right-1 bg-red-500 text-white text-[10px] font-bold px-1.5 py-0.5 rounded-full shadow-sm border border-white">{{ $cartCount }}</span>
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
    <main class="flex-grow pt-[120px] pb-24 px-4 flex justify-center items-start">
        <div class="w-full max-w-5xl">

            <div class="mb-8 pl-1">
                <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight flex items-center gap-3">
                    Keranjang Belanja
                </h1>
                <p class="text-gray-500 font-medium mt-1">Pilih barang, pastikan jumlahnya, dan lanjutkan ke checkout.</p>
            </div>

            @if(empty($keranjang))
            <!-- Empty State -->
            <div class="bg-white rounded-[32px] p-12 md:p-20 text-center shadow-sm border border-gray-100 flex flex-col items-center justify-center min-h-[400px] mt-6 relative overflow-hidden">
                <!-- Background Decoration -->
                <div class="absolute top-0 inset-x-0 h-40 bg-gradient-to-b from-gray-50 to-transparent"></div>

                <div class="w-24 h-24 bg-gray-50 rounded-full flex items-center justify-center text-gray-300 text-4xl mb-6 shadow-inner relative z-10">
                    <i class="fas fa-shopping-basket"></i>
                </div>
                <h3 class="text-2xl font-extrabold text-gray-900 mb-2 relative z-10">Keranjang Masih Kosong</h3>
                <p class="text-gray-500 font-medium mb-8 max-w-md relative z-10">Belum ada buku yang ditambahkan. Yuk, cari dan temukan buku favoritmu di katalog sekarang juga!</p>
                <a href="{{ route('pelanggan.katalog') }}" class="py-3.5 px-8 bg-primary text-white hover:bg-indigo-600 shadow-[0_4px_14px_rgba(99,102,241,0.3)] hover:shadow-[0_6px_20px_rgba(99,102,241,0.4)] rounded-[14px] font-bold transition-all hover:-translate-y-0.5 flex items-center gap-2 relative z-10">
                    <i class="fas fa-book-open"></i> Mulai Eksplorasi Buku
                </a>
            </div>
            @else

            <!-- Form Utama Checkout -->
            <form id="checkout-form" action="{{ route('pelanggan.checkout.prepare') }}" method="POST" class="hidden">
                @csrf
            </form>

            <div class="flex flex-col lg:flex-row gap-8 items-start">

                <!-- Left: List Items -->
                <div class="w-full lg:w-2/3 flex flex-col gap-4">

                    <!-- Select All Bar -->
                    <div class="bg-white rounded-[20px] p-5 shadow-sm border border-gray-100 flex items-center gap-4 select-none">
                        <input type="checkbox" id="check-all" class="custom-checkbox cursor-pointer" checked>
                        <label for="check-all" class="font-bold text-gray-800 cursor-pointer w-full tracking-wide">Pilih Semua Buku</label>
                    </div>

                    <!-- Items Container -->
                    <div class="flex flex-col gap-4">
                        @foreach($keranjang as $item)
                        <div class="bg-white rounded-[24px] p-5.5 md:p-6 shadow-sm border border-gray-100 card-hover flex flex-col sm:flex-row gap-5 items-start sm:items-center relative">

                            <!-- Checkbox Item -->
                            <div class="absolute sm:static top-6 right-5">
                                <input type="checkbox" name="selected_items[]" value="{{ $item['id_buku'] }}"
                                    form="checkout-form" class="custom-checkbox check-item cursor-pointer"
                                    data-harga="{{ $item['harga'] }}" data-qty="{{ $item['qty'] }}" checked>
                            </div>

                            <!-- Cover -->
                            <div class="w-20 h-28 flex-shrink-0 bg-gray-50 rounded-xl border border-gray-200 overflow-hidden shadow-[0_4px_12px_rgba(0,0,0,0.04)] flex items-center justify-center">
                                @if(isset($item['cover']) && $item['cover'] && file_exists(public_path('uploads/covers/' . $item['cover'])))
                                <img src="{{ asset('uploads/covers/' . $item['cover']) }}" alt="{{ $item['judul'] }}" class="w-full h-full object-cover">
                                @else
                                <i class="fas fa-book text-gray-300 text-3xl font-light"></i>
                                @endif
                            </div>

                            <!-- Info -->
                            <div class="flex-grow flex flex-col justify-center min-w-0 pr-6 sm:pr-0">
                                <h3 class="font-bold text-gray-900 text-[17px] leading-snug mb-1 line-clamp-2 pr-6">{{ $item['judul'] }}</h3>
                                <p class="text-sm text-gray-500 font-medium mb-3"><i class="fas fa-user-edit mr-1 text-gray-400"></i> {{ $item['penulis'] }}</p>
                                <p class="text-lg font-extrabold text-primary">Rp {{ number_format($item['harga'], 0, ',', '.') }}</p>
                            </div>

                            <!-- Actions (Qty & Delete) -->
                            <div class="flex flex-row sm:flex-col items-center sm:items-end justify-between w-full sm:w-auto mt-2 sm:mt-0 gap-4 sm:gap-6 pt-4 sm:pt-0 border-t border-gray-100 sm:border-t-0">

                                <!-- Delete Button -->
                                <form method="POST" action="{{ route('pelanggan.keranjang.hapus', $item['id_buku']) }}" class="order-2 sm:order-1" onsubmit="return confirm('Hapus buku ini dari keranjang?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-gray-400 hover:text-red-500 hover:bg-red-50 p-2 rounded-lg transition-colors" title="Hapus Barang">
                                        <i class="fas fa-trash-alt text-lg"></i>
                                    </button>
                                </form>

                                <!-- Qty Selector -->
                                <div class="order-1 sm:order-2 bg-gray-50/80 border border-gray-200 rounded-[14px] p-1 flex items-center shadow-inner">
                                    <form method="POST" action="{{ route('pelanggan.keranjang.update') }}" class="flex items-center">
                                        @csrf
                                        <input type="hidden" name="id_buku" value="{{ $item['id_buku'] }}">

                                        <!-- Minus -->
                                        <button type="submit" name="qty" value="{{ $item['qty'] - 1 }}"
                                            class="w-8 h-8 rounded-lg flex items-center justify-center text-gray-600 font-bold bg-white shadow-sm border border-gray-100 qty-btn">
                                            <i class="fas fa-minus text-xs"></i>
                                        </button>

                                        <!-- Input Number -->
                                        <input type="number" value="{{ $item['qty'] }}" class="w-10 text-center font-bold text-gray-800 bg-transparent border-none outline-none text-[15px]" readonly>

                                        <!-- Plus -->
                                        <button type="submit" name="qty" value="{{ $item['qty'] + 1 }}"
                                            class="w-8 h-8 rounded-lg flex items-center justify-center text-gray-600 font-bold bg-white shadow-sm border border-gray-100 qty-btn">
                                            <i class="fas fa-plus text-xs"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Right: Summary Sidebar -->
                <div class="w-full lg:w-1/3">
                    <div class="bg-white rounded-[24px] p-6 lg:p-8 shadow-sm border border-gray-100 sticky top-[130px] card-hover">
                        <h3 class="text-xl font-bold text-gray-900 tracking-tight mb-6 pb-4 border-b border-gray-100">Ringkasan Belanja</h3>

                        <div class="flex flex-col gap-4 mb-6">
                            <div class="flex justify-between items-center text-[15px]">
                                <span class="text-gray-500 font-medium">Buku Terpilih</span>
                                <span class="font-bold text-gray-800" id="label-total-item">0 Item</span>
                            </div>
                            <div class="flex justify-between items-center text-[15px]">
                                <span class="text-gray-500 font-medium">Subtotal Harga</span>
                                <span class="font-bold text-gray-800" id="label-subtotal-harga">Rp 0</span>
                            </div>
                            <div class="flex justify-between items-center text-[15px]">
                                <span class="text-gray-500 font-medium flex items-center gap-1"><i class="fas fa-truck text-emerald-500 text-xs"></i> Ongkos Kirim</span>
                                <span class="font-bold text-emerald-500 bg-emerald-50 px-2 py-0.5 rounded text-xs">Gratis</span>
                            </div>
                        </div>

                        <div class="flex justify-between items-end mb-8 pt-6 border-t border-dashed border-gray-200">
                            <span class="text-sm font-extrabold text-gray-900 uppercase tracking-wider mb-1">Total Tagihan</span>
                            <div class="text-right">
                                <span class="block text-[28px] font-extrabold text-primary leading-none tracking-tight" id="label-total-harga">Rp 0</span>
                            </div>
                        </div>

                        <button type="submit" form="checkout-form" id="btn-checkout"
                            class="w-full py-4 px-4 bg-primary text-white hover:bg-indigo-600 shadow-[0_4px_14px_rgba(99,102,241,0.3)] hover:shadow-[0_6px_20px_rgba(99,102,241,0.4)] rounded-[16px] font-bold transition-all hover:-translate-y-0.5 flex flex-col items-center justify-center gap-1 group disabled:bg-gray-300 disabled:shadow-none disabled:transform-none">
                            <div class="flex items-center gap-2 text-[15px]">
                                <i class="fas fa-lock group-hover:scale-110 transition-transform"></i> Checkout Aman
                            </div>
                            <span class="text-[11px] font-normal opacity-80">Lanjut Bayar Pesanan</span>
                        </button>
                    </div>
                </div>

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

    <!-- Scripts -->
    @if(!empty($keranjang))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const checkAll = document.getElementById('check-all');
            const itemCheckboxes = document.querySelectorAll('.check-item');
            const labelTotalItem = document.getElementById('label-total-item');
            const labelSubtotalHarga = document.getElementById('label-subtotal-harga');
            const labelTotalHarga = document.getElementById('label-total-harga');
            const btnCheckout = document.getElementById('btn-checkout');

            function formatRupiah(number) {
                return 'Rp ' + number.toLocaleString('id-ID');
            }

            function updateTotal() {
                let total = 0;
                let checkedItemsCount = 0;
                let allChecked = true;
                let someChecked = false;

                itemCheckboxes.forEach(function(checkbox) {
                    if (checkbox.checked) {
                        const harga = parseInt(checkbox.dataset.harga);
                        const qty = parseInt(checkbox.dataset.qty);
                        total += harga * qty;
                        checkedItemsCount += qty;
                        someChecked = true;
                    } else {
                        allChecked = false;
                    }
                });

                // Update Check All Toggle state
                if (itemCheckboxes.length > 0 && checkAll) {
                    checkAll.checked = allChecked;
                }

                // Update text elements
                labelTotalItem.textContent = checkedItemsCount + ' Item';
                labelSubtotalHarga.textContent = formatRupiah(total);
                labelTotalHarga.textContent = formatRupiah(total);

                // Button state
                if (!someChecked) {
                    btnCheckout.disabled = true;
                    btnCheckout.classList.add('cursor-not-allowed');
                } else {
                    btnCheckout.disabled = false;
                    btnCheckout.classList.remove('cursor-not-allowed');
                }
            }

            // Handle "Check All" interaction
            if (checkAll) {
                checkAll.addEventListener('change', function() {
                    itemCheckboxes.forEach(function(checkbox) {
                        checkbox.checked = checkAll.checked;
                    });
                    updateTotal();
                });
            }

            // Handle individual item check
            itemCheckboxes.forEach(function(checkbox) {
                checkbox.addEventListener('change', updateTotal);
            });

            // Initial calculation on page load
            updateTotal();
        });
    </script>
    @endif
</body>

</html>