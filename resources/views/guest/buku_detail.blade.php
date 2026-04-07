<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $buku->judul }} - ReadUp</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#6366F1',
                        dark: '#111827',
                        light: '#F9FAFB'
                    },
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #F9FAFB;
            color: #111827;
        }

        .hover-glow:hover {
            box-shadow: 0 0 20px rgba(99, 102, 241, 0.4);
        }

        .cover-hover {
            transition: transform 0.4s ease, box-shadow 0.4s ease;
        }

        .cover-hover:hover {
            transform: scale(1.03);
            box-shadow: 0 20px 40px -10px rgba(0, 0, 0, 0.15);
        }

        .line-clamp-4 {
            display: -webkit-box;
            -webkit-line-clamp: 4;
            line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        /* Modal Animation */
        .modal-overlay {
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            backdrop-filter: blur(4px);
        }

        .modal-overlay.active {
            opacity: 1;
            visibility: visible;
        }

        .modal-box {
            transform: translateY(30px);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .modal-overlay.active .modal-box {
            transform: translateY(0);
        }
    </style>
</head>

<body class="antialiased min-h-screen flex flex-col">

    <!-- Navbar -->
    <nav class="bg-white border-b border-gray-100 sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <a href="/" class="flex items-center gap-2 text-2xl font-bold text-primary">
                    <div class="w-10 h-10 bg-primary/10 rounded-xl flex items-center justify-center text-primary">
                        <i class="fas fa-book-open"></i>
                    </div>
                    ReadUp
                </a>
                <div class="flex items-center gap-3">
                    <a href="{{ route('pelanggan.login') }}" class="px-5 py-2.5 text-sm font-semibold text-primary border-2 border-primary/20 hover:border-primary rounded-full transition-colors hidden sm:block">Log in</a>
                    <a href="{{ route('register') }}" class="px-5 py-2.5 text-sm font-semibold text-white bg-primary hover:bg-indigo-600 rounded-full transition-colors shadow-lg shadow-primary/30">Daftar</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-grow max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-16 w-full">
        <!-- Back Button -->
        <a href="{{ route('home') }}" class="inline-flex items-center text-sm font-medium text-gray-500 hover:text-primary mb-8 transition-colors">
            <i class="fas fa-arrow-left mr-2"></i> Kembali ke Katalog
        </a>

        <!-- Layout 2 Kolom -->
        <div class="flex flex-col lg:flex-row gap-10 xl:gap-16">

            <!-- [KIRI] Cover Buku -->
            <div class="w-full lg:w-1/3 flex-shrink-0">
                <div class="sticky top-28">
                    <div class="relative rounded-[16px] overflow-hidden aspect-[3/4] shadow-[0_8px_30px_rgb(0,0,0,0.08)] cover-hover bg-white border border-gray-100 flex items-center justify-center">
                        @if ($buku->cover)
                        <img src="{{ asset('uploads/covers/' . $buku->cover) }}" alt="{{ $buku->judul }}" class="w-full h-full object-cover">
                        @else
                        <i class="fas fa-book text-6xl text-indigo-200"></i>
                        @endif

                        <!-- Badge -->
                        <div class="absolute top-4 left-4 flex flex-col gap-2">
                            <span class="bg-primary text-white text-xs font-bold px-3 py-1 rounded-full shadow-md">Populer</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- [KANAN] Info Buku -->
            <div class="w-full lg:w-2/3 flex flex-col pt-2 lg:pt-0">

                <!-- Kategori -->
                <div class="mb-4">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-indigo-50 text-primary">
                        {{ $buku->kategori->first()?->nama_kategori ?? 'Umum' }}
                    </span>
                </div>

                <!-- Judul -->
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-dark tracking-tight leading-tight mb-3">
                    {{ $buku->judul }}
                </h1>

                <!-- Penulis -->
                <p class="text-lg text-gray-500 font-medium mb-6">
                    by <span class="text-gray-600">{{ $buku->penulis }}</span>
                </p>

                <!-- Info Ringan -->
                <div class="flex flex-wrap items-center gap-4 sm:gap-6 mb-8 pb-8 border-b border-gray-100">
                    @if($buku->penerbit)
                    <div class="flex items-center gap-2 text-sm font-medium text-gray-500">
                        <i class="fas fa-building text-gray-400"></i>
                        <span class="text-gray-700">Penerbit:</span> {{ $buku->penerbit }}
                    </div>
                    <div class="w-1 h-1 bg-gray-300 rounded-full hidden sm:block"></div>
                    @endif
                    @if($buku->tahun_terbit)
                    <div class="flex items-center gap-2 text-sm font-medium text-gray-500">
                        <i class="far fa-calendar-alt text-gray-400"></i>
                        <span class="text-gray-700">Tahun:</span> {{ $buku->tahun_terbit }}
                    </div>
                    <div class="w-1 h-1 bg-gray-300 rounded-full hidden sm:block"></div>
                    @endif
                    <div class="flex items-center gap-2 text-sm font-medium text-gray-500">
                        <i class="fas fa-box text-gray-400"></i>
                        <span class="text-gray-700">Stok:</span> {{ $buku->stok ?? 0 }} Produk
                    </div>
                </div>

                <!-- Harga -->
                <div class="mb-8">
                    <div class="text-sm text-gray-400 font-medium mb-1">Harga Spesial</div>
                    <div class="text-4xl sm:text-5xl font-extrabold text-dark tracking-tight">
                        <span class="text-2xl font-bold text-gray-400 mr-1">Rp</span>{{ number_format($buku->harga, 0, ',', '.') }}
                    </div>
                </div>

                <!-- Deskripsi -->
                <div class="mb-10">
                    <h3 class="text-lg font-bold text-dark mb-3">Deskripsi</h3>
                    <div class="relative">
                        <p class="text-gray-600 leading-relaxed max-w-3xl line-clamp-4" id="deskripsi-teks">
                            {{ $buku->deskripsi ?? 'Buku ini tidak memiliki deskripsi lengkap saat ini.' }}
                        </p>
                        @if(strlen($buku->deskripsi ?? '') > 150)
                        <button onclick="toggleDeskripsi()" id="btn-readmore" class="text-primary font-semibold text-sm mt-2 hover:underline focus:outline-none flex items-center gap-1">
                            <span>Read more</span> <i class="fas fa-chevron-down text-xs"></i>
                        </button>
                        @endif
                    </div>
                </div>

                <!-- CTA actions -->
                <div class="mt-auto">
                    <button onclick="requireLogin()" class="w-full sm:w-auto min-w-[280px] bg-primary hover:bg-indigo-600 text-white font-bold text-lg py-4 px-8 rounded-[50px] shadow-lg shadow-primary/30 transition-all hover-glow flex justify-center items-center gap-3 group">
                        <i class="fas fa-shopping-cart group-hover:scale-110 transition-transform"></i>
                        Beli Sekarang
                    </button>
                </div>

            </div>
        </div>
    </main>

    <!-- Modal Popup -->
    <div class="modal-overlay fixed inset-0 z-50 flex items-center justify-center p-4 bg-gray-900/60" id="loginModal">
        <div class="modal-box bg-white rounded-3xl p-8 max-w-sm w-full text-center shadow-2xl relative">
            <button onclick="closeModal()" class="absolute top-4 right-4 text-gray-400 hover:text-dark transition-colors w-8 h-8 flex items-center justify-center rounded-full hover:bg-gray-100">
                <i class="fas fa-times"></i>
            </button>
            <div class="w-20 h-20 mx-auto bg-indigo-50 text-primary rounded-full flex items-center justify-center text-3xl mb-6">
                <i class="fas fa-lock"></i>
            </div>
            <h3 class="text-2xl font-bold text-dark mb-2">Akses Terbatas</h3>
            <p class="text-gray-500 mb-8 leading-relaxed">
                Silakan masuk atau daftar akun terlebih dahulu untuk melanjutkan pembelian.
            </p>
            <div class="flex flex-col gap-3">
                <a href="{{ route('pelanggan.login') }}" class="w-full py-3.5 bg-primary text-white font-bold rounded-full hover:bg-indigo-600 transition-colors shadow-lg shadow-primary/25">
                    Log In
                </a>
                <a href="{{ route('register') }}" class="w-full py-3.5 bg-white text-primary font-bold border-2 border-primary/20 hover:border-primary rounded-full transition-colors">
                    Daftar Akun Baru
                </a>
            </div>
        </div>
    </div>

    <!-- Footer Simple -->
    <footer class="bg-white border-t border-gray-100 py-8 text-center text-sm text-gray-400 mt-10">
        <p>&copy; {{ date('Y') }} ReadUp. All rights reserved.</p>
    </footer>

    <script>
        function requireLogin() {
            const modal = document.getElementById('loginModal');
            modal.classList.add('active');
            document.body.style.overflow = 'hidden';
            setTimeout(() => {
                modal.querySelector('.modal-box').style.opacity = '1';
            }, 10);
        }

        function closeModal() {
            document.getElementById('loginModal').classList.remove('active');
            document.body.style.overflow = '';
        }

        document.getElementById('loginModal').addEventListener('click', function(e) {
            if (e.target === this) closeModal();
        });

        function toggleDeskripsi() {
            const text = document.getElementById('deskripsi-teks');
            const btn = document.getElementById('btn-readmore');
            const icon = btn.querySelector('i');
            const span = btn.querySelector('span');

            if (text.classList.contains('line-clamp-4')) {
                text.classList.remove('line-clamp-4');
                span.textContent = 'Show less';
                icon.className = 'fas fa-chevron-up text-xs';
            } else {
                text.classList.add('line-clamp-4');
                span.textContent = 'Read more';
                icon.className = 'fas fa-chevron-down text-xs';
            }
        }
    </script>
</body>

</html>