<?php
$files = glob(__DIR__ . '/resources/views/pelanggan/*.blade.php');
$files[] = __DIR__ . '/resources/views/dashboard/pelanggan.blade.php';

foreach ($files as $file) {
    if (strpos($file, 'chat_widget.blade.php') !== false || strpos($file, 'layout.blade.php') !== false) {
        continue;
    }

    if (file_exists($file)) {
        $content = file_get_contents($file);

        // Skip if already included
        if (strpos($content, "@include('pelanggan.chat_widget')") !== false) {
            echo "Already included in " . basename($file) . "\n";
            continue;
        }

        // Inject before </body>
        if (strpos($content, '</body>') !== false) {
            $content = str_replace('</body>', "    @include('pelanggan.chat_widget')\n</body>", $content);
            file_put_contents($file, $content);
            echo "Injected into " . basename($file) . "\n";
        } else {
            // Append at the end if </body> doesn't exist
            $content .= "\n@include('pelanggan.chat_widget')\n";
            file_put_contents($file, $content);
            echo "Appended to " . basename($file) . "\n";
        }
    }
}
echo "Done injecting chat widget.\n";
