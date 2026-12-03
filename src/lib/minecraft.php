<?php
// Real Minecraft Java server-list ping over TCP (no third-party API).
// Returns status, or null when the server cannot be reached / verified.

function mc_varint(int $v): string {
    $out = '';
    do {
        $b = $v & 0x7F;
        $v >>= 7;
        if ($v) $b |= 0x80;
        $out .= chr($b);
    } while ($v);
    return $out;
}

function mc_read_varint($sock): ?int {
    $num = 0; $shift = 0;
    do {
        $byte = fread($sock, 1);
        if ($byte === false || $byte === '') return null;
        $b = ord($byte);
        $num |= ($b & 0x7F) << $shift;
        $shift += 7;
        if ($shift > 35) return null;
    } while ($b & 0x80);
    return $num;
}

function minecraft_ping(string $host, int $port): ?array {
    $sock = @fsockopen($host, $port, $errno, $errstr, 3);
    if (!$sock) return null;
    stream_set_timeout($sock, 3);

    $hostBytes = $host;
    $handshake = "\x00" . mc_varint(767) . mc_varint(strlen($hostBytes)) . $hostBytes
               . pack('n', $port) . "\x01";
    fwrite($sock, mc_varint(strlen($handshake)) . $handshake);
    fwrite($sock, "\x01\x00"); // status request

    $len = mc_read_varint($sock);
    if ($len === null || $len <= 0 || $len > 1048576) { fclose($sock); return null; }
    $packetId = mc_read_varint($sock);
    $strLen = mc_read_varint($sock);
    if ($packetId !== 0 || $strLen === null) { fclose($sock); return null; }

    $json = '';
    while (strlen($json) < $strLen) {
        $chunk = fread($sock, $strLen - strlen($json));
        if ($chunk === false || $chunk === '') break;
        $json .= $chunk;
    }
    fclose($sock);

    $data = json_decode($json, true);
    if (!is_array($data) || !isset($data['players'])) return null;

    $desc = $data['description'] ?? '';
    if (is_array($desc)) $desc = $desc['text'] ?? '';

    return [
        'online'      => true,
        'players'     => (int) ($data['players']['online'] ?? 0),
        'max'         => (int) ($data['players']['max'] ?? 0),
        'version'     => $data['version']['name'] ?? null,
        'motd'        => is_string($desc) ? $desc : '',
        'fetched_at'  => time(),
    ];
}

function minecraft_status(): array {
    $host = (string) cfg('minecraft.host');
    $port = (int) cfg('minecraft.port');
    $result = cache_get("mc_{$host}_{$port}", 60, fn () => minecraft_ping($host, $port));
    if (!$result) {
        // Unknown is shown when verification fails. Never claim Online without a successful ping.
        return ['state' => 'unknown', 'host' => $host, 'port' => $port];
    }
    return $result + ['state' => 'online', 'host' => $host, 'port' => $port];
}
