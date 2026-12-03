<?php
function e(?string $v): string {
    return htmlspecialchars((string) $v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function cfg(string $path, $default = null) {
    $node = $GLOBALS['config'];
    foreach (explode('.', $path) as $k) {
        if (!is_array($node) || !array_key_exists($k, $node)) return $default;
        $node = $node[$k];
    }
    return $node;
}

function csrf_token(): string {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_check(): void {
    $sent = $_POST['_csrf'] ?? '';
    if (!is_string($sent) || empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $sent)) {
        http_response_code(403);
        exit('Invalid request token.');
    }
}

function redirect(string $path): void {
    header('Location: ' . $path);
    exit;
}

// Language: Arabic default, English switch, saved per visitor in a cookie.
function current_lang(): string {
    $l = $_GET['lang'] ?? ($_COOKIE['frost_lang'] ?? 'ar');
    return in_array($l, ['ar', 'en'], true) ? $l : 'ar';
}

function t(string $key): string {
    static $strings = [];
    $lang = current_lang();
    if (!isset($strings[$lang])) {
        $strings[$lang] = require ROOT . "/lang/{$lang}.php";
    }
    return $strings[$lang][$key] ?? $key;
}

function is_owner(): bool {
    // Admin check is ALWAYS done here on the server, against the Discord user ID.
    return !empty($_SESSION['discord_id'])
        && hash_equals((string) cfg('discord.owner_id'), (string) $_SESSION['discord_id']);
}

function require_owner(): void {
    if (!is_owner()) {
        http_response_code(403);
        exit('Forbidden');
    }
}

// Writable scratch folder. On Vercel only /tmp is writable (and it is not shared between instances).
function storage_dir(): string {
    return getenv('VERCEL') === '1' ? sys_get_temp_dir() . '/frost-storage' : ROOT . '/storage';
}

// Upload validation: real image type check, size limit, random file name.
function save_uploaded_image(array $file, string $subdir): ?string {
    // Vercel's code folder is read-only and /tmp is not served publicly, so uploads cannot be kept there.
    if (getenv('VERCEL') === '1') {
        error_log('Image upload skipped: uploads are not supported on Vercel (use a separate file host).');
        return null;
    }
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) return null;
    if ($file['size'] > 3 * 1024 * 1024) return null;
    $info = @getimagesize($file['tmp_name']);
    $map = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'];
    if (!$info || !isset($map[$info[2]])) return null;
    $name = bin2hex(random_bytes(12)) . '.' . $map[$info[2]];
    $dir = ROOT . "/public/uploads/{$subdir}";
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    if (!move_uploaded_file($file['tmp_name'], "{$dir}/{$name}")) return null;
    return "/uploads/{$subdir}/{$name}";
}
