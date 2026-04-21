<?php
$dir = __DIR__ . '/application/views/admin/';
$files = scandir($dir);

$search = '<a href="<?= site_url(\'admin/log_scan\'); ?>"><i class="fas fa-qrcode"></i> Log Scan</a>';
$replace = '<a href="<?= site_url(\'admin/log_scan\'); ?>"><i class="fas fa-qrcode"></i> Log Scan</a>
    <a href="<?= site_url(\'admin/jadwal\'); ?>"><i class="fas fa-calendar-alt"></i> Data Jadwal</a>';

foreach ($files as $file) {
    if (pathinfo($file, PATHINFO_EXTENSION) === 'php') {
        // Skip those already having 'Data Jadwal'
        $content = file_get_contents($dir . $file);
        if (strpos($content, 'Data Jadwal') === false && strpos($content, $search) !== false) {
            $new_content = str_replace($search, $replace, $content);
            file_put_contents($dir . $file, $new_content);
            echo "Updated: $file\n";
        }
    }
}
echo "Done.\n";
