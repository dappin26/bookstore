<?php
$files = glob(__DIR__ . '/resources/views/pelanggan/*.blade.php');
$files[] = __DIR__ . '/resources/views/dashboard/pelanggan.blade.php';

$idealCSS = <<<CSS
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
CSS;

$idealHTML = <<<HTML
    <!-- Floating Navbar -->
    <div class="fixed top-5 left-0 right-0 z-50 px-4 flex justify-center w-full">
        <nav class="glass-nav rounded-full px-6 py-3.5 flex items-center justify-between w-full max-w-5xl transition-all duration-300">
            <!-- Logo -->
            <a href="{{ route('pelanggan.dashboard') }}" class="flex items-center gap-2.5 text-[1.15rem] font-bold text-gray-800 hover:opacity-90 transition">  
                <div class="w-8 h-8 rounded-full bg-primary/10 flex items-center justify-center text-primary">
                    <i class="fas fa-book-open"></i>
                </div>
                <span class="hidden sm:block tracking-tight">TokoBuku</span>    
            </a>

            <!-- Menu Tengah -->
            <div class="hidden md:flex items-center gap-8 font-medium text-gray-500 text-[15px]">
                <a href="{{ route('pelanggan.dashboard') }}" class="nav-link {{ request()->routeIs('pelanggan.dashboard') ? 'active' : '' }} relative px-1 py-1">Dashboard</a>
                <a href="{{ route('pelanggan.katalog', 'pelanggan.katalog.detail') }}" class="nav-link {{ request()->routeIs('pelanggan.katalog', 'pelanggan.katalog.detail') ? 'active' : '' }} relative px-1 py-1">Katalog</a>
                <a href="{{ route('pelanggan.pesanan') }}" class="nav-link {{ request()->routeIs('pelanggan.pesanan', 'pelanggan.pesanan.detail') ? 'active' : '' }} relative px-1 py-1">Pesanan Saya</a>
                <a href="{{ route('pelanggan.profil') }}" class="nav-link {{ request()->routeIs('pelanggan.profil') ? 'active' : '' }} relative px-1 py-1">Profil Saya</a>
                <a href="{{ route('pelanggan.bantuan') }}" class="nav-link {{ request()->routeIs('pelanggan.bantuan') ? 'active' : '' }} relative px-1 py-1">Bantuan</a>
            </div>

            <!-- Kanan -->
            <div class="flex items-center gap-4">
                <a href="{{ route('pelanggan.keranjang') }}" class="relative p-2 text-gray-400 hover:text-gray-800 transition rounded-full hover:bg-gray-100/50 group">
                    <i class="fas fa-shopping-cart text-lg group-hover:scale-110 transition-transform"></i>
                    @php
                        \$cartCount = is_array(session('keranjang')) ? array_sum(array_column(session('keranjang', []), 'qty')) : 0;
                    @endphp
                    @if(\$cartCount > 0)
                        <span class="absolute -top-1 -right-1 bg-red-500 text-white text-[10px] font-bold px-1.5 py-0.5 rounded-full shadow-sm border border-white">{{ \$cartCount }}</span>
                    @endif
                </a>

                <div class="h-6 w-px bg-gray-200 hidden md:block"></div>

                <div class="relative group cursor-pointer z-50">
                    <div class="flex items-center gap-2.5 px-3 py-1.5 rounded-full hover:bg-gray-100/50 transition">
                        <div class="w-8 h-8 rounded-full bg-gradient-to-tr from-primary to-accent relative flex items-center justify-center text-white shadow-sm ring-2 ring-white">
                            <i class="fas fa-user text-xs"></i>
                            <div class="absolute bottom-0 right-0 w-2.5 h-2.5 bg-green-400 border-2 border-white rounded-full"></div>
                        </div>
                        <div class="hidden md:block text-sm font-semibold tracking-tight text-gray-700">
                            Hi, {{ explode(' ', Auth::guard('pengguna')->user()->nama ?? 'User')[0] }}
                        </div>
                    </div>
                </div>
            </div>
        </nav>
    </div>
HTML;

foreach ($files as $file) {
    if (!file_exists($file)) continue;
    $content = file_get_contents($file);

    // REPLACE CSS
    // Matches .glass-nav ... until closing brace before next big block
    $content = preg_replace(
        '/\.glass-nav[\s\S]*?\.nav-link\s*{[\s\S]*?}[\s\S]*?}/',
        $idealCSS,
        $content,
        1,
        $count1
    );

    // If count1 was 0, it means it's dashboard.blade.php which probably doesn't have glass-nav or has a different format.
    if ($count1 == 0) {
        $content = preg_replace(
            '/\.nav-link\s*{[\s\S]*?(?:.*?\.nav-link\.active::after\s*{[\s\S]*?}|.*?\.nav-link\.active\s*{[\s\S]*?})/',
            $idealCSS,
            $content
        );
    }

    // REPLACE HTML
    $content = preg_replace(
        '/<!-- Floating Navbar -->(.*?)<!-- Main Content -->/s',
        $idealHTML . "\n\n    <!-- Main Content -->",
        $content,
        1,
        $count2
    );

    // If it was dashboard which doesn't have "Floating Navbar":
    if ($count2 == 0) {
        $content = preg_replace(
            '/<div class="space-y-8">.*?<!-- Profil Section Header -->/s',
            "<!-- Profil Section Header -->",
            $content
        );
        // we also need to replace the entire outer nav
        $content = preg_replace(
            '/<div class="sticky top-0 z-50[^>]*>.*?<\/nav>\s*<\/div>/s',
            $idealHTML,
            $content
        );
        // Just in case it was a different syntax in dashboard:
        $content = preg_replace(
            '/<nav class=".*?".*?<!-- Mobile Menu.*?\s*<\/nav>\s*<\/div>/s',
            $idealHTML,
            $content
        );
    }

    // Replace ANY static 'active' classes directly in nav-link inside idealHTML, dynamically per page
    $cleanHTML = $idealHTML;
    $fileBase = basename($file, '.blade.php');

    // Dynamic logic inside blade instead of hardcoding per file, wait, the string we inject uses `request()->routeIs(...)` which dynamic! So we don't need hardcoded classes!

    // Fix possible missing dynamic routes
    $content = str_replace(
        "{{ route('pelanggan.katalog', 'pelanggan.katalog.detail') }}",
        "{{ route('pelanggan.katalog') }}",
        $content
    );

    file_put_contents($file, $content);
    echo "Patched $file\n";
}
echo "Done replacing perfectly.\n";
