<?php
// Database-backed PHP sessions. Used on Vercel only.
// Vercel runs each request on any of many server instances, so files in /tmp
// are not shared: without this, the admin login and the Discord OAuth state
// would randomly disappear between requests.
class DbSessionHandler implements SessionHandlerInterface {
    public function __construct(private int $idleSeconds) {}

    public function open(string $path, string $name): bool { return true; }
    public function close(): bool { return true; }

    public function read(string $id): string {
        $stmt = db()->prepare('SELECT data FROM sessions WHERE id = ? AND expires_at > ?');
        $stmt->execute([$id, time()]);
        $data = $stmt->fetchColumn();
        return $data === false ? '' : (string) $data;
    }

    public function write(string $id, string $data): bool {
        db()->prepare(
            'INSERT INTO sessions (id, data, expires_at) VALUES (?, ?, ?)
             ON DUPLICATE KEY UPDATE data = VALUES(data), expires_at = VALUES(expires_at)'
        )->execute([$id, $data, time() + $this->idleSeconds]);
        return true;
    }

    public function destroy(string $id): bool {
        db()->prepare('DELETE FROM sessions WHERE id = ?')->execute([$id]);
        return true;
    }

    public function gc(int $maxLifetime): int|false {
        $stmt = db()->prepare('DELETE FROM sessions WHERE expires_at < ?');
        $stmt->execute([time()]);
        return $stmt->rowCount();
    }
}
