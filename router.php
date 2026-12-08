<?php
// Router for PHP built-in server
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Serve static files directly
if (file_exists(__DIR__ . '/public' . $uri)) {
    return false;
}

// Handle API routes
if (str_starts_with($uri, '/api/')) {
    require __DIR__ . '/public' . $uri;
    return true;
}

// Handle admin routes
if (str_starts_with($uri, '/admin/')) {
    require __DIR__ . '/public' . $uri;
    return true;
}

// Handle property detail
if ($uri === '/property.php' || str_starts_with($uri, '/property.php')) {
    require __DIR__ . '/public/property.php';
    return true;
}

// Handle other public routes
$publicFiles = [
    '/properties.php' => '/public/properties.php',
    '/contact.php' => '/public/contact.php',
];

if (isset($publicFiles[$uri])) {
    require __DIR__ . $publicFiles[$uri];
    return true;
}

// Default to index.php
require __DIR__ . '/public/index.php';