<?php
// Vercel entry point. vercel.json sends every request here.
// The pages themselves live in public/ (same files used on shared hosting);
// this file only restores the original URL and picks which page to run.

// vercel.json rewrites the path into ?__route=... — put the real path back.
if (isset($_GET['__route'])) {
    $route = (string) $_GET['__route'];
    unset($_GET['__route']);
    $qs = http_build_query($_GET);
    $_SERVER['REQUEST_URI'] = '/' . ltrim($route, '/') . ($qs !== '' ? '?' . $qs : '');
}

$path  = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$parts = explode('/', trim($path, '/'));
$base  = dirname(__DIR__) . '/public';

if ($parts[0] === 'admin') {
    require $base . '/admin/index.php';
} elseif ($parts[0] === 'auth') {
    $file = $parts[1] ?? '';
    if (!str_ends_with($file, '.php')) $file .= '.php';
    if (in_array($file, ['login.php', 'callback.php', 'logout.php'], true)) {
        require $base . '/auth/' . $file;
    } else {
        http_response_code(404);
        echo 'Not found';
    }
} else {
    require $base . '/index.php';
}
