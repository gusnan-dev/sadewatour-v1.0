<?php
/**
 * SADEWA TOUR - Main Router
 */
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/helpers.php';

$page = $_GET['page'] ?? 'home';

$allowed_pages = ['home', 'packages', 'package_detail', 'promo', 'about', 'contact'];

if (!in_array($page, $allowed_pages)) {
    $page = 'home';
}

$file = __DIR__ . '/public/' . $page . '.php';

if (file_exists($file)) {
    require $file;
} else {
    require __DIR__ . '/public/home.php';
}
