<?php
require __DIR__ . '/../../src/bootstrap.php';

$ip = $_SERVER['REMOTE_ADDR'] ?? '';
$state = $_GET['state'] ?? '';
$code  = $_GET['code'] ?? '';

function login_failed(string $ip): void {
    db()->prepare('INSERT INTO login_attempts (ip, success) VALUES (?, 0)')->execute([$ip]);
    redirect('/?login=failed');
}

if (!is_string($code) || $code === '' || !is_string($state) || empty($_SESSION['oauth_state'])
    || !hash_equals($_SESSION['oauth_state'], $state)) {
    login_failed($ip);
}
unset($_SESSION['oauth_state']); // one-time use

$user = discord_fetch_user($code);
if (!$user || empty($user['id'])) {
    login_failed($ip);
}

// Admin decision uses the Discord user ID only. Roles, names and server ranks are ignored.
if (!hash_equals((string) cfg('discord.owner_id'), (string) $user['id'])) {
    db()->prepare('INSERT INTO login_attempts (ip, success) VALUES (?, 0)')->execute([$ip]);
    log_activity('login_denied', 'Non-owner Discord ID attempted login');
    redirect('/?login=denied');
}

session_regenerate_id(true); // prevent session fixation
$_SESSION['discord_id'] = (string) $user['id'];
$_SESSION['discord_name'] = mb_substr((string) ($user['global_name'] ?? $user['username'] ?? ''), 0, 64);
$_SESSION['csrf'] = bin2hex(random_bytes(32));

db()->prepare('INSERT INTO login_attempts (ip, success) VALUES (?, 1)')->execute([$ip]);
log_activity('login_success', 'Owner logged in');
redirect('/admin/');
