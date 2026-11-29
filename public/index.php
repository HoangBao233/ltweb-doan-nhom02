<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Chuẩn hóa base path khi chạy qua thư mục con trên Apache XAMPP (VD: http://localhost/ltweb-doan-nhom02/)
if (
    isset($_SERVER['SCRIPT_NAME'], $_SERVER['REQUEST_URI'])
    && preg_match('#^(.+)/public/index\.php$#', $_SERVER['SCRIPT_NAME'], $m)
    && str_starts_with($_SERVER['REQUEST_URI'], $m[1])
    && ! str_starts_with($_SERVER['REQUEST_URI'], $m[1] . '/public')
) {
    $_SERVER['SCRIPT_NAME'] = $m[1] . '/index.php';
    $_SERVER['PHP_SELF'] = $m[1] . '/index.php';
}

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require __DIR__.'/../vendor/autoload.php';

// Bootstrap Laravel and handle the request...
/** @var Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';

$app->handleRequest(Request::capture());
