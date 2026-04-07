<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pusat Bantuan | Toko Buku</title>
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
            box-shadow: 0 20px 40px -10px rgba(0, 0, 0, 0.08);
            transform: translateY(-3px);
        }

        /* Accordion transition */
        .faq-answer {
            transition: max-height 0.3s ease, padding 0.3s ease, opacity 0.3s ease;
            max-height: 0;
            opacity: 0;
            overflow: hidden;
            padding-top: 0;
            padding-bottom: 0;
        }

        .faq-item.active .faq-answer {
            max-height: 200px;
            opacity: 1;
            padding-top: 0.75rem;
            padding-bottom: 1.5rem;
        }

        .faq-icon {
            transition: transform 0.3s ease;
        }

        .faq-item.active .faq-icon {
            transform: rotate(180deg);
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
                <a href="{{ route('pelanggan.profil') }}" class="nav-link relative px-1 py-1">Profil Saya</a>
                <a href="{{ route('pelanggan.bantuan') }}" class="nav-link active relative px-1 py-1">Bantuan</a>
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
    <main class="flex-grow pt-[140px] pb-16 px-4 flex justify-center items-start">
        <div class="w-full max-w-4xl flex flex-col gap-12 text-center items-center">

            <!-- Hero Search Section -->
            <div class="w-full max-w-2xl px-4 flex flex-col items-center">
                <div class="inline-flex items-center gap-2 px-3 py-1 bg-indigo-50 text-primary rounded-full text-sm font-bold tracking-wide mb-4 border border-indigo-100">
                    <i class="fas fa-headset"></i> Pusat Bantuan
                </div>
                <h1 class="text-4xl md:text-5xl font-extrabold text-gray-900 tracking-tight mb-4">Halo, ada yang bisa dibantu?</h1>
                
            </div>


            <!-- FAQ Section -->
            <div class="w-full text-left bg-white rounded-[24px] p-6 md:p-10 shadow-sm border border-gray-100 mt-2">
                <h2 class="text-2xl font-bold text-gray-900 tracking-tight mb-6">Pertanyaan Populer (FAQ)</h2>

                <div class="flex flex-col gap-2">
                    <div class="faq-item active bg-gray-50 rounded-[16px] border border-gray-100 px-6 cursor-pointer overflow-hidden transition-colors hover:bg-gray-100/80">
                        <div class="flex justify-between items-center py-4 select-none" onclick="toggleFaq(this)">
                            <h3 class="font-bold text-gray-800 text-[15px]">Bagaimana cara melacak pesanan saya?</h3>
                            <i class="fas fa-chevron-down text-gray-400 faq-icon text-sm"></i>
                        </div>
                        <div class="faq-answer text-gray-500 text-sm font-medium leading-relaxed">
                            Anda dapat melacak pesanan melalui menu <a href="{{ route('pelanggan.pesanan') }}" class="text-primary hover:underline font-bold">Pesanan Saya</a>. Di sana, status pesanan Anda akan diperbarui secara real-time dari diterimanya pesanan hingga proses pengiriman selesai.
                        </div>
                    </div>

                    <div class="faq-item bg-gray-50 rounded-[16px] border border-gray-100 px-6 cursor-pointer overflow-hidden transition-colors hover:bg-gray-100/80">
                        <div class="flex justify-between items-center py-4 select-none" onclick="toggleFaq(this)">
                            <h3 class="font-bold text-gray-800 text-[15px]">Metode pembayaran apa saja yang tersedia?</h3>
                            <i class="fas fa-chevron-down text-gray-400 faq-icon text-sm"></i>
                        </div>
                        <div class="faq-answer text-gray-500 text-sm font-medium leading-relaxed">
                            Saat ini pembayaran dilakukan melalui transfer bank manual. Setelah checkout, Anda akan diminta untuk mengunggah (upload) bukti pembayaran agar admin kami dapat segera memverifikasi pesanan Anda.
                        </div>
                    </div>

                    <div class="faq-item bg-gray-50 rounded-[16px] border border-gray-100 px-6 cursor-pointer overflow-hidden transition-colors hover:bg-gray-100/80">
                        <div class="flex justify-between items-center py-4 select-none" onclick="toggleFaq(this)">
                            <h3 class="font-bold text-gray-800 text-[15px]">Bisakah saya membatalkan pesanan yang sudah dibuat?</h3>
                            <i class="fas fa-chevron-down text-gray-400 faq-icon text-sm"></i>
                        </div>
                        <div class="faq-answer text-gray-500 text-sm font-medium leading-relaxed">
                            Ya, Anda dapat membatalkan pesanan selama status pesanan masih "Menunggu". Apabila status sudah berubah menjadi "Diproses" atau "Dikirim", pesanan tidak dapat dibatalkan lagi secara sistem.
                        </div>
                    </div>

                    <div class="faq-item bg-gray-50 rounded-[16px] border border-gray-100 px-6 cursor-pointer overflow-hidden transition-colors hover:bg-gray-100/80">
                        <div class="flex justify-between items-center py-4 select-none" onclick="toggleFaq(this)">
                            <h3 class="font-bold text-gray-800 text-[15px]">Berapa biaya pengiriman buku?</h3>
                            <i class="fas fa-chevron-down text-gray-400 faq-icon text-sm"></i>
                        </div>
                        <div class="faq-answer text-gray-500 text-sm font-medium leading-relaxed">
                            Saat ini kami sedang dalam masa promosi, sehingga seluruh biaya ongkos kirim ke seluruh wilayah adalah <strong>Gratis (Free Ongkir)</strong>.
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Bottom -->
            <div class="w-full bg-gradient-to-b from-indigo-50 to-white rounded-[24px] p-8 md:p-10 border border-indigo-100 mt-2 text-center flex flex-col items-center">
                <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center text-primary shadow-[0_8px_30px_rgba(99,102,241,0.15)] mb-4">
                    <i class="fas fa-envelope-open-text text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Masih Butuh Bantuan?</h3>
                <p class="text-sm text-gray-500 font-medium mb-6 max-w-md">Tim support kami selalu siap membantu Anda. Jangan ragu untuk menghubungi kami melalui e-mail atau Live Chat.</p>

                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="mailto:support@tokobuku.com" class="py-3 px-6 bg-white border-2 border-gray-200 text-gray-700 hover:text-primary hover:border-primary hover:bg-indigo-50 rounded-xl font-bold transition-all text-sm flex items-center gap-2 group">
                        <i class="fas fa-envelope"></i> Email Kami
                    </a>
                    <button type="button" onclick="document.getElementById('chatOpenBtn').click();" class="py-3 px-6 bg-primary text-white hover:bg-indigo-600 shadow-[0_4px_14px_rgba(99,102,241,0.3)] hover:-translate-y-0.5 rounded-xl font-bold transition-all text-sm flex items-center gap-2">
                        <i class="fas fa-headset text-indigo-200 text-lg"></i> Buka Live Chat
                    </button>
                </div>
            </div>

        </div>
    </main>

    <!-- Footer -->
    <footer class="mt-auto border-t border-gray-100 bg-white/60 backdrop-blur-md py-8 w-full">
        <div class="max-w-5xl mx-auto px-4 text-center text-sm font-medium text-gray-400">
            &copy; {{ date('Y') }} Toko Buku. All rights reserved.
        </div>
    </footer>

    <!-- FAQ Script -->
    <script>
        function toggleFaq(element) {
            // Find the parent .faq-item
            const item = element.closest('.faq-item');

            // If active, just remove active
            if (item.classList.contains('active')) {
                item.classList.remove('active');
            } else {
                // Remove active from all others
                document.querySelectorAll('.faq-item').forEach(faq => {
                    faq.classList.remove('active');
                });
                // Add active to current
                item.classList.add('active');
            }
        }
    </script>

    @include('pelanggan.chat_widget')
</body>

</html>