<?php
require __DIR__ . '/../src/bootstrap.php';

// Language switch: saved for the visitor in a cookie
if (isset($_GET['lang']) && in_array($_GET['lang'], ['ar', 'en'], true)) {
    setcookie('frost_lang', $_GET['lang'], ['expires' => time() + 31536000, 'path' => '/', 'samesite' => 'Lax']);
}

$routes = [
    ''          => 'home',
    'about'     => 'about',
    'players'   => 'players',
    'streamers' => 'streamers',
    'editors'   => 'editors',
    'editor'    => 'editor',
    'discord'   => 'discord',
    'gallery'   => 'gallery',
    'news'      => 'news',
    'news-item' => 'news_item',
    'rules'     => 'rules',
    'apply'     => 'apply',
    'faq'       => 'faq',
    'events'    => 'events',
];

$path = trim(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '', '/');
$slug = explode('/', $path)[0];
$page = $routes[$slug] ?? null;

$lang = current_lang();
$GLOBALS['page_title'] = '';

if ($page === null) {
    http_response_code(404);
    $page = '404';
}

$GLOBALS['current_page'] = $slug;
require ROOT . '/templates/layout.php';
