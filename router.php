<?php
declare(strict_types=1);

$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

// Serve static assets directly
if (str_starts_with($uri, '/assets/')) {
    $file = __DIR__ . $uri;
    if (is_file($file)) {
        $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        $mime = match ($ext) {
            'css' => 'text/css; charset=UTF-8',
            'js' => 'application/javascript; charset=UTF-8',
            'svg' => 'image/svg+xml',
            'png' => 'image/png',
            'jpg', 'jpeg' => 'image/jpeg',
            'webp' => 'image/webp',
            'avif' => 'image/avif',
            'mp4' => 'video/mp4',
            'webm' => 'video/webm',
            'json' => 'application/json',
            default => 'application/octet-stream',
        };
        header('Content-Type: ' . $mime);
        readfile($file);
        return true;
    }
}

if ($uri === '/favicon.svg') {
    header('Content-Type: image/svg+xml');
    readfile(__DIR__ . '/assets/images/favicon.svg');
    return true;
}

// API routes
if (str_starts_with($uri, '/api/')) {
    require __DIR__ . '/api/index.php';
    return true;
}

// Page routes
match ($uri) {
    '/', '/index.php' => require __DIR__ . '/pages/home.php',
    '/hair-colours' => require __DIR__ . '/pages/colours.php',
    '/contact' => require __DIR__ . '/pages/contact.php',
    '/admin' => require __DIR__ . '/admin/index.php',
    '/privacy-policy' => require __DIR__ . '/pages/legal.php',
    '/terms' => require __DIR__ . '/pages/legal.php',
    default => require __DIR__ . '/pages/home.php',
};
