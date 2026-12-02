<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

require __DIR__.'/../vendor/autoload.php';

$app = require __DIR__.'/../bootstrap/app.php';

// Folder proyek di Vercel read-only, jadi storage dialihkan ke /tmp
$storage = sys_get_temp_dir().'/dailynote-laravel';
foreach (['framework/cache/data', 'framework/sessions', 'framework/views'] as $dir) {
    $path = $storage.'/'.$dir;
    if (! is_dir($path)) {
        mkdir($path, 0775, true);
    }
}

// Supaya Laravel membaca URL utuh (/api/catatan), tidak memotong "/api"
$_SERVER['SCRIPT_NAME'] = '/index.php';
$_SERVER['PHP_SELF'] = '/index.php';

$app->useStoragePath($storage);
$app->handleRequest(Request::capture());