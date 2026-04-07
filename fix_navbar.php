<?php
$files = glob(__DIR__ . '/resources/views/pelanggan/*.blade.php');
$files[] = __DIR__ . '/resources/views/dashboard/pelanggan.blade.php';

foreach ($files as $file) {
    if (!file_exists($file)) continue;
    $content = file_get_contents($file);

    // If "Bantuan" link is missing, let's append it right after "Profil Saya"
    if (strpos($content, 'Bantuan</a>') === false && strpos($content, 'Dashboard</a>') !== false) {
        $content = preg_replace(
            '/(<a href="\{\{ route\(\'pelanggan\.profil\'\) \}\}"[^>]*>Profil Saya<\/a>\s*)/s',
            "$1<a href=\"{{ route('pelanggan.bantuan') }}\" class=\"nav-link relative px-1 py-1\">Bantuan</a>\n                ",
            $content
        );
        file_put_contents($file, $content);
        echo "Fixed Bantuan link in $file\n";
    }
}
echo "Done.\n";
