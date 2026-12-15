<?php
declare(strict_types=1);

$path = rawurldecode(explode('?', $_SERVER['REQUEST_URI'], 2)[0]);
$pages = ['/', '/index.html', '/ShopPage.html', '/GalleryPage.html', '/LoginPage.html', '/AboutPage.html',
    '/source/php/api.php'];

if ($path === '/CalculatorPage.php') {
    require __DIR__ . '/CalculatorPage.php';
    return true;
}

if (in_array($path, $pages, true) || preg_match('~^/(?:S[A-Za-z]+\.css|source/[a-z]+\.js|assets/(?:(?:about|gallery)/)?[A-Za-z0-9_. ,()-]+\.(?:png|jpe?g|svg))$~iD', $path)) {
    return false;
}

http_response_code(404);
