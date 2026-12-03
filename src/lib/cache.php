<?php
// Small file cache so external services are not hit on every page view.
function cache_get(string $key, int $ttl, callable $fetch) {
    $dir = storage_dir() . '/cache';
    if (!is_dir($dir)) @mkdir($dir, 0755, true);
    $file = $dir . '/' . sha1($key) . '.json';
    if (is_file($file) && time() - filemtime($file) < $ttl) {
        $data = json_decode((string) file_get_contents($file), true);
        if (is_array($data)) return $data;
    }
    $fresh = $fetch();
    if ($fresh !== null) {
        @file_put_contents($file, json_encode($fresh, JSON_UNESCAPED_UNICODE));
    } elseif (is_file($file)) {
        // Fetch failed: serve the last good value instead of inventing data.
        $old = json_decode((string) file_get_contents($file), true);
        return is_array($old) ? $old : null;
    }
    return $fresh;
}

function http_get_json(string $url, array $headers = [], int $timeout = 5): ?array {
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => $timeout,
        CURLOPT_CONNECTTIMEOUT => 3,
        CURLOPT_HTTPHEADER     => array_merge(['Accept: application/json'], $headers),
        CURLOPT_USERAGENT      => 'FROST-Website/1.0',
        CURLOPT_FOLLOWLOCATION => false,
    ]);
    $body = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
    curl_close($ch);
    if ($body === false || $code !== 200) return null;
    $json = json_decode((string) $body, true);
    return is_array($json) ? $json : null;
}
