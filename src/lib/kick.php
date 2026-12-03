<?php
// Kick live status. Kick has no official public status API, so this is best-effort.
// If the lookup fails or is blocked, the page shows "unconfirmed" with the channel link.
function kick_status(string $channel): array {
    $link = "https://kick.com/{$channel}";
    $data = cache_get("kick_{$channel}", 90, function () use ($channel) {
        return http_get_json("https://kick.com/api/v2/channels/{$channel}");
    });
    if (!$data || !array_key_exists('livestream', $data)) {
        return ['state' => 'unconfirmed', 'link' => $link];
    }
    $live = !empty($data['livestream']);
    return [
        'state'   => $live ? 'live' : 'offline',
        'link'    => $link,
        'title'   => $live ? ($data['livestream']['session_title'] ?? null) : null,
        'viewers' => $live ? (int) ($data['livestream']['viewer_count'] ?? 0) : 0,
    ];
}
