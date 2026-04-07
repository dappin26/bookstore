<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | ReadUp</title>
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
                        adminPrimary: '#4F46E5', // Lebih bold
                        adminDark: '#3730A3',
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
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #F9FAFB; color: #111827; }
        .gradient-admin { background: linear-gradient(135deg, #4F46E5 0%, #3730A3 100%); }
        input:focus, input[type="checkbox"]:focus { border-color: #4F46E5 !important; box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1) !important; }
        .btn-admin { transition: all 0.2s ease; }
        .btn-admin:hover { background-color: #4338CA; transform: translateY(-1px); box-shadow: 0 4px 12px rgba(55, 48, 163, 0.3); }
        .pattern-bg {
            background-image: radial-gradient(rgba(255, 255, 255, 0.1) 1px, transparent 1px);
            background-size: 20px 20px;
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4 sm:p-8">

    <!-- Container Utama: Split 2 Kolom -->
    <div class="w-full max-w-5xl bg-white rounded-[24px] shadow-2xl overflow-hidden flex flex-col md:flex-row relative border border-gray-100">
        
        <!-- [KIRI] Branding / Visual Area Admin -->
        <div class="hidden md:flex md:w-5/12 gradient-admin text-white p-12 flex-col justify-between relative overflow-hidden">
            <!-- Dekorasi Subtle Pattern -->
            <div class="absolute inset-0 pattern-bg opacity-30"></div>
            
            <!-- Aksen Garis Minimalis -->
            <div class="absolute top-0 right-0 w-32 h-full bg-gradient-to-l from-white/5 to-transparent"></div>
            
            <div class="relative z-10">
                <a href="{{ route('home') }}" class="flex items-center gap-3 text-2xl font-bold text-white mb-12 opacity-90 hover:opacity-100 transition-opacity">
                    <div class="w-10 h-10 bg-white/10 rounded-lg flex items-center justify-center border border-white/20">
                        <i class="fas fa-shield-alt text-lg"></i>
                    </div>
                    ReadUp
                </a>
            </div>
            
            <div class="relative z-10 mb-10">
                <div class="inline-flex items-center gap-2 px-3 py-1.5 bg-white/10 rounded-full text-xs font-semibold tracking-wider uppercase text-indigo-100 border border-white/10 mb-6">
                    <div class="w-2 h-2 rounded-full bg-green-400"></div>
                    System Secure
                </div>
                <h1 class="text-3xl lg:text-4xl font-bold leading-tight mb-4">
                    Admin Panel
                </h1>
                <p class="text-indigo-200 text-base leading-relaxed max-w-sm">
                    Kelola buku, pantau pesanan, dan konfigurasikan sistem ReadUp dengan mudah dan aman.
                </p>
            </div>
            
            <!-- Security Badge Footer -->
            <div class="relative z-10 pt-8 border-t border-white/10">
                <div class="flex items-center gap-3 text-sm text-indigo-200">
                    <i class="fas fa-lock opacity-70"></i>
                    <span>Akses berbatas dan terenkripsi.</span>
                </div>
            </div>
        </div>

        <!-- [KANAN] Form Login Admin -->
        <div class="w-full md:w-7/12 p-8 sm:p-12 lg:p-16 flex flex-col justify-center bg-white relative">
            
            <!-- Tombol Kembali Desktop -->
            <a href="{{ route('home') }}" class="hidden md:inline-flex items-center text-sm font-medium text-gray-400 hover:text-adminPrimary transition-colors absolute top-8 right-8">
                <i class="fas fa-arrow-left mr-2"></i> Kembali ke web
            </a>

            <div class="max-w-[400px] w-full mx-auto">
                <!-- Copywriting Berwibawa -->
                <div class="mb-10 text-center md:text-left">
                    <div class="w-12 h-12 bg-indigo-50 text-adminPrimary rounded-xl flex items-center justify-center text-xl mb-6 mx-auto md:mx-0">
                        <i class="fas fa-user-shield"></i>
                    </div>
                    <h2 class="text-3xl font-bold text-dark tracking-tight mb-2">Admin Login</h2>
                    <p class="text-gray-500 font-medium">Silakan masuk untuk mengakses dashboard.</p>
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

                <form method="POST" action="{{ route('admin.login.post') }}" class="space-y-5">
                    @csrf
                    
                    <!-- Input Email -->
                    <div>
                        <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Alamat Email</label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="fas fa-envelope text-gray-400 group-focus-within:text-adminPrimary transition-colors"></i>
                            </div>
                            <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                                class="block w-full pl-11 pr-4 py-3.5 border border-gray-200 rounded-xl text-dark bg-white outline-none transition-all text-sm focus:bg-white" 
                                placeholder="admin@tokobuku.com">
                        </div>
                    </div>

                    <!-- Input Password -->
                    <div>
                        <div class="flex justify-between items-center mb-2">
                            <label for="password" class="block text-sm font-semibold text-gray-700">Kata Sandi</label>
                           </div>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="fas fa-lock text-gray-400 group-focus-within:text-adminPrimary transition-colors"></i>
                            </div>
                            <input type="password" name="password" id="password" required
                                class="block w-full pl-11 pr-11 py-3.5 border border-gray-200 rounded-xl text-dark bg-white outline-none transition-all text-sm focus:bg-white" 
                                placeholder="Masukkan perlindungan akses">
                            
                            <!-- Toggle Button Show Password -->
                            <button type="button" id="togglePassword" class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400 hover:text-adminPrimary transition-colors focus:outline-none">
                                <i class="fas fa-eye" id="eyeIcon"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center mt-2">
                        <input id="remember" name="remember" type="checkbox" class="h-4 w-4 text-adminPrimary border-gray-300 rounded focus:ring-adminPrimary accent-adminPrimary cursor-pointer">
                        <label for="remember" class="ml-2 block text-sm text-gray-600 cursor-pointer select-none">
                            Ingat sesi saya
                        </label>
                    </div>

                    <!-- Submit ActionCTA -->
                    <button type="submit" class="w-full bg-adminPrimary text-white font-bold text-[15px] py-4 rounded-xl btn-admin flex justify-center items-center gap-2 mt-6">
                        Masuk ke Dashboard
                    </button>
                    
                    <div class="text-center mt-6">
                        <p class="text-xs text-gray-400 font-medium tracking-wide pb-2">
                            <i class="fas fa-shield-alt mr-1"></i> Akses terbatas hanya untuk staf admin.
                        </p>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <!-- Script Trivial Interaction -->
    <script>
        const togglePassword = document.getElementById('togglePassword');
        const password = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');

        togglePassword.addEventListener('click', function () {
            // Togle Input Tipe text/password
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            
            // Swap icons eye
            if(type === 'text') {
                eyeIcon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                eyeIcon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        });
    </script>
</body>
</html>
