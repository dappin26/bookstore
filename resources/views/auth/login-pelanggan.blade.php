<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Pelanggan | ReadUp</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#6366F1',
                        primaryDark: '#4F46E5',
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
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #F9FAFB;
            color: #111827;
        }

        .gradient-bg {
            background: linear-gradient(135deg, #6366F1 0%, #8B5CF6 100%);
        }

        .hover-scale {
            transition: all 0.3s ease;
        }

        .hover-scale:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -5px rgba(99, 102, 241, 0.4);
        }

        .glass-panel {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        input:focus {
            border-color: #6366F1 !important;
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1) !important;
        }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center p-4 sm:p-8">

    <!-- Container Utama: Split 2 Kolom -->
    <div class="w-full max-w-5xl bg-white rounded-[24px] shadow-2xl overflow-hidden flex flex-col md:flex-row relative">

        <!-- [KIRI] Branding / Visual Area -->
        <div class="hidden md:flex md:w-1/2 gradient-bg text-white p-12 flex-col justify-center relative overflow-hidden">
            <!-- Dekorasi Gradient Lingkaran -->
            <div class="absolute top-0 left-0 w-64 h-64 bg-white/10 rounded-full blur-3xl -translate-x-1/2 -translate-y-1/2"></div>
            <div class="absolute bottom-0 right-0 w-80 h-80 bg-white/20 rounded-full blur-3xl translate-x-1/4 translate-y-1/4"></div>

            <div class="absolute top-12 left-12 z-20">
                <a href="{{ route('home') }}" class="flex items-center gap-3 text-2xl font-bold text-white hover:opacity-90 transition-opacity">
                    <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center backdrop-blur-sm">
                        <i class="fas fa-book-open"></i>
                    </div>
                    ReadUp
                </a>
            </div>

            <div class="relative z-10">
                <h1 class="text-4xl lg:text-5xl font-extrabold leading-tight mb-6">
                    Masuk & lanjutkan<br>petualangan bacamu 📚
                </h1>
                <p class="text-indigo-100 text-lg leading-relaxed max-w-md">
                    Ribuan ragam buku menantimu. Temukan dunia baru dan inspirasi tak terbatas bersama komunitas ReadUp.
                </p>
            </div>
        </div>

        <!-- [KANAN] Form Login -->
        <div class="w-full md:w-1/2 p-8 sm:p-12 lg:p-14 flex flex-col justify-center bg-white relative">

            <!-- Mobile Header / Back to Home -->
            <div class="md:hidden flex justify-between items-center mb-8">
                <a href="{{ route('home') }}" class="flex items-center gap-2 text-2xl font-bold text-primary">
                    <i class="fas fa-book-open"></i> ReadUp
                </a>
            </div>

            <!-- Tombol Kembali Desktop -->
            <a href="{{ route('home') }}" class="hidden md:inline-flex items-center text-sm font-medium text-gray-400 hover:text-primary transition-colors absolute top-8 right-8">
                <i class="fas fa-arrow-left mr-2"></i> Beranda
            </a>

            <div class="max-w-md w-full mx-auto">
                <!-- Copywriting -->
                <div class="mb-10">
                    <h2 class="text-3xl font-extrabold text-dark tracking-tight mb-2">Welcome Back 👋</h2>
                    <p class="text-gray-500 font-medium">Login buat lanjut baca buku favoritmu</p>
                </div>

                <!-- Alert Validasi -->
                @if ($errors->any())
                <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-xl mb-6 shadow-sm flex items-start gap-3">
                    <i class="fas fa-exclamation-circle mt-1"></i>
                    <div>
                        @foreach ($errors->all() as $error)
                        <p class="text-sm font-bold">{{ $error }}</p>
                        @endforeach
                    </div>
                </div>
                @endif

                <form method="POST" action="{{ route('pelanggan.login.post') }}" class="space-y-6">
                    @csrf

                    <!-- Input Email -->
                    <div>
                        <label for="email" class="block text-sm font-bold text-gray-700 mb-2">Email Address</label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="fas fa-envelope text-gray-400 group-focus-within:text-primary transition-colors"></i>
                            </div>
                            <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                                class="block w-full pl-11 pr-4 py-3.5 border-2 border-gray-100 rounded-xl text-dark bg-gray-50/50 outline-none transition-all text-sm font-medium placeholder-gray-400"
                                placeholder="nama@email.com">
                        </div>
                    </div>

                    <!-- Input Password -->
                    <div>
                        <div class="flex justify-between items-center mb-2">
                            <label for="password" class="block text-sm font-bold text-gray-700">Password</label>
                        </div>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="fas fa-lock text-gray-400 group-focus-within:text-primary transition-colors"></i>
                            </div>
                            <input type="password" name="password" id="password" required
                                class="block w-full pl-11 pr-11 py-3.5 border-2 border-gray-100 rounded-xl text-dark bg-gray-50/50 outline-none transition-all text-sm font-medium placeholder-gray-400"
                                placeholder="Masukkan password">

                            <!-- Toggle Button Show Password -->
                            <button type="button" id="togglePassword" class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400 hover:text-primary transition-colors focus:outline-none">
                                <i class="fas fa-eye" id="eyeIcon"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Submit ActionCTA -->
                    <button type="submit" class="w-full bg-primary text-white font-bold text-lg py-4 rounded-[14px] hover-scale flex justify-center items-center gap-2 group mt-2">
                        Masuk <i class="fas fa-arrow-right text-sm group-hover:translate-x-1 transition-transform"></i>
                    </button>
                </form>

                <!-- Divider Lines -->
                <div class="my-8 flex items-center before:mt-0.5 before:flex-1 before:border-t before:border-gray-100 after:mt-0.5 after:flex-1 after:border-t after:border-gray-100">
                    <p class="mx-4 mb-0 text-center text-sm font-bold text-gray-400">Atau</p>
                </div>

                <!-- CTA Register Text -->
                <p class="text-center text-sm text-gray-500 font-medium mb-4">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="text-primary font-bold hover:text-primaryDark hover:underline ml-1">Daftar Sekarang</a>
                </p>

                <!-- Admin Login Link -->
                <div class="text-center mt-6 pt-6 border-t border-gray-100">
                    <a href="{{ route('admin.login') }}" class="text-xs font-semibold text-gray-400 hover:text-gray-600 transition-colors inline-flex items-center gap-2">
                        <i class="fas fa-shield-alt"></i> Login sebagai Admin
                    </a>
                </div>

            </div>
        </div>
    </div>

    <!-- Script Trivial Interaction -->
    <script>
        const togglePassword = document.getElementById('togglePassword');
        const password = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');

        togglePassword.addEventListener('click', function() {
            // Togle Input Tipe text/password
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);

            // Swap icons eye
            if (type === 'text') {
                eyeIcon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                eyeIcon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        });
    </script>
</body>

</html>