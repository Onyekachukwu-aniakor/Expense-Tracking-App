<?php

/**
 * Vercel serverless entry point: forwards every request to Laravel's front controller.
 *
 * Vercel's filesystem is read-only except for /tmp, so Laravel's storage
 * directory (compiled views, Livewire components, logs) is moved there.
 */
$storagePath = '/tmp/storage';

foreach (['app/public', 'framework/cache/data', 'framework/sessions', 'framework/views', 'logs'] as $directory) {
    if (! is_dir("{$storagePath}/{$directory}")) {
        mkdir("{$storagePath}/{$directory}", 0755, true);
    }
}

$_ENV['LARAVEL_STORAGE_PATH'] = $storagePath;
$_SERVER['LARAVEL_STORAGE_PATH'] = $storagePath;

require __DIR__.'/../public/index.php';
