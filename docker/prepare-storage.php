<?php

// Hosting seperti Vercel tidak mengizinkan menulis ke folder aplikasi. Bila
// LARAVEL_STORAGE_PATH diisi, siapkan folder storage di sana (sekali per instance)
// dan tautkan berkas bawaan image (foto galeri, varian, bukti demo).
(static function (): void {
    $target = getenv('LARAVEL_STORAGE_PATH');
    if (! $target || is_file($target.'/.siap')) {
        return;
    }

    $make = static function (string $dir): void {
        if (! is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }
    };

    foreach (['app/public/galeri', 'app/private/bukti', 'framework/cache/data', 'framework/sessions', 'framework/views', 'logs', 'bootstrap'] as $dir) {
        $make("$target/$dir");
    }

    $source = dirname(__DIR__).'/storage/app';
    if (is_dir($source)) {
        $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($source, FilesystemIterator::SKIP_DOTS));
        foreach ($files as $file) {
            $link = $target.'/app/'.substr($file->getPathname(), strlen($source) + 1);
            $make(dirname($link));
            if (! file_exists($link)) {
                @symlink($file->getPathname(), $link);
            }
        }
    }

    @touch($target.'/.siap');
})();
