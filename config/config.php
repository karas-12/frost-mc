<?php
// All secrets come from environment variables. Nothing sensitive lives in code.
function env(string $key, $default = null) {
    $v = getenv($key);
    return ($v === false || $v === '') ? $default : $v;
}

return [
    'site' => [
        'name'        => 'FROST',
        'base_url'    => rtrim(env('APP_URL', 'http://localhost'), '/'),
        'debug'       => env('APP_DEBUG', '0') === '1',
    ],
    'db' => [
        'host' => env('DB_HOST', 'localhost'),
        'name' => env('DB_NAME', ''),
        'user' => env('DB_USER', ''),
        'pass' => env('DB_PASS', ''),
        'charset' => 'utf8mb4',
    ],
    'discord' => [
        'client_id'     => env('DISCORD_CLIENT_ID', ''),
        'client_secret' => env('DISCORD_CLIENT_SECRET', ''),  // never commit
        'redirect_uri'  => env('DISCORD_REDIRECT_URI', ''),
        'guild_id'      => env('DISCORD_GUILD_ID', '1571669267273744437'),
        'owner_id'      => env('DISCORD_OWNER_ID', '1454771328921112618'), // only this ID gets admin
        'invite_url'    => 'https://discord.gg/fro',
        'apply_channel_id' => '1577860006148186242',
    ],
    'minecraft' => [
        'host' => env('MC_HOST', 'FROSTmc-YB83.aternos.me'),
        'port' => (int) env('MC_PORT', 42362),
    ],
    'kick' => [
        'channel' => env('KICK_CHANNEL', 'fse5a-10'),
    ],
    'security' => [
        'session_name'    => 'frost_sess',
        'session_idle'    => 60 * 60 * 2,   // 2 hours idle timeout
        'login_max_tries' => 5,
    ],
];
