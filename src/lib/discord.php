<?php
// Discord integration: public Server Widget (no bot needed) and OAuth2 login.

/** Member/online counts from the public widget. Returns null if unavailable. */
function discord_widget(): ?array {
    $guild = cfg('discord.guild_id');
    return cache_get("discord_widget_{$guild}", 120, function () use ($guild) {
        $data = http_get_json("https://discord.com/api/guilds/{$guild}/widget.json");
        if (!$data) return null;
        return [
            'name'         => $data['name'] ?? 'FROST',
            'online'       => (int) ($data['presence_count'] ?? 0),
            'channels'     => count($data['channels'] ?? []),
            'invite'       => $data['instant_invite'] ?? cfg('discord.invite_url'),
            'fetched_at'   => time(),
        ];
    });
}

function discord_oauth_url(string $state): string {
    $q = http_build_query([
        'client_id'     => cfg('discord.client_id'),
        'redirect_uri'  => cfg('discord.redirect_uri'),
        'response_type' => 'code',
        'scope'         => 'identify',
        'state'         => $state,
    ]);
    return "https://discord.com/oauth2/authorize?{$q}";
}

/** Exchanges the code for a token, then fetches the user's ID from Discord. */
function discord_fetch_user(string $code): ?array {
    $ch = curl_init('https://discord.com/api/oauth2/token');
    curl_setopt_array($ch, [
        CURLOPT_POST           => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 8,
        CURLOPT_POSTFIELDS     => http_build_query([
            'client_id'     => cfg('discord.client_id'),
            'client_secret' => cfg('discord.client_secret'),
            'grant_type'    => 'authorization_code',
            'code'          => $code,
            'redirect_uri'  => cfg('discord.redirect_uri'),
        ]),
        CURLOPT_HTTPHEADER => ['Content-Type: application/x-www-form-urlencoded'],
    ]);
    $body = curl_exec($ch);
    $code2 = curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
    curl_close($ch);
    $token = $body ? json_decode((string) $body, true) : null;
    if ($code2 !== 200 || empty($token['access_token'])) return null;

    return http_get_json('https://discord.com/api/users/@me', [
        'Authorization: Bearer ' . $token['access_token'],
    ]);
}
