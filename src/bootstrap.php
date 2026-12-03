<?php
declare(strict_types=1);

define('ROOT', dirname(__DIR__));

$config = require ROOT . '/config/config.php';
$GLOBALS['config'] = $config; // db() and the session handler read the config from here

// Errors are logged, never shown to visitors (unless APP_DEBUG=1 locally).
ini_set('display_errors', $config['site']['debug'] ? '1' : '0');
ini_set('log_errors', '1');
error_reporting(E_ALL);

require_once ROOT . '/src/db.php';
require_once ROOT . '/src/helpers.php';

// Vercel sets VERCEL=1. Its code folder is read-only and it has no shared disk,
// so sessions are kept in the database there.
define('IS_VERCEL', getenv('VERCEL') === '1');
if (IS_VERCEL) {
    require_once ROOT . '/src/session_db.php';
    session_set_save_handler(new DbSessionHandler((int) $config['security']['session_idle']), true);
}

// Secure session cookies (HTTPS is detected behind Vercel's proxy too)
session_name($config['security']['session_name']);
session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'secure'   => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
                  || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https'),
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

// Session idle expiry
if (isset($_SESSION['last_seen']) && time() - $_SESSION['last_seen'] > $config['security']['session_idle']) {
    session_unset();
    session_destroy();
    session_start();
}
$_SESSION['last_seen'] = time();

require_once ROOT . '/src/lib/discord.php';
require_once ROOT . '/src/lib/minecraft.php';
require_once ROOT . '/src/lib/kick.php';
require_once ROOT . '/src/lib/cache.php';
require_once ROOT . '/src/lib/activity.php';

// Apply values saved from the dashboard (Minecraft host/port, Kick channel).
// Falls back silently to env defaults if the table is not created yet.
try {
    $rows = db()->query("SELECT `key`, `value` FROM settings WHERE `key` IN ('mc_host','mc_port','kick_channel')")->fetchAll(PDO::FETCH_KEY_PAIR);
    if (isset($rows['mc_host'])) $config['minecraft']['host'] = $rows['mc_host'];
    if (isset($rows['mc_port'])) $config['minecraft']['port'] = (int) $rows['mc_port'];
    if (isset($rows['kick_channel'])) $config['kick']['channel'] = $rows['kick_channel'];
    $GLOBALS['config'] = $config;
} catch (Throwable $ex) {
    error_log('settings: ' . $ex->getMessage());
}
