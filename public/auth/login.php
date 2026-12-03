<?php
require __DIR__ . '/../../src/bootstrap.php';

// Rate limit: too many failed attempts from one IP are blocked for 15 minutes.
$ip = $_SERVER['REMOTE_ADDR'] ?? '';
$stmt = db()->prepare('SELECT COUNT(*) FROM login_attempts WHERE ip = ? AND success = 0 AND created_at > (NOW() - INTERVAL 15 MINUTE)');
$stmt->execute([$ip]);
if ((int) $stmt->fetchColumn() >= cfg('security.login_max_tries')) {
    http_response_code(429);
    exit('Too many attempts. Try again later.');
}

$state = bin2hex(random_bytes(24));
$_SESSION['oauth_state'] = $state;
redirect(discord_oauth_url($state));
