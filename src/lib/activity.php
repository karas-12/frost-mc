<?php
// Audit log: records admin actions. Never stores tokens or secrets.
function log_activity(string $action, string $details = ''): void {
    $stmt = db()->prepare('INSERT INTO activity_logs (action, details, ip) VALUES (?, ?, ?)');
    $stmt->execute([$action, mb_substr($details, 0, 400), $_SERVER['REMOTE_ADDR'] ?? null]);
}
