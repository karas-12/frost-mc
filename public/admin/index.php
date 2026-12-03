<?php
require __DIR__ . '/../../src/bootstrap.php';
$tables = require __DIR__ . '/tables.php';

// Gate: only the owner's Discord ID, checked on the server.
if (!is_owner()) {
    $login = '/auth/login.php';
    ?><!doctype html><html lang="en" dir="ltr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>FROST ADMIN</title><link rel="stylesheet" href="/assets/css/style.css"></head>
    <body><section class="section container center" style="padding-top:20vh"><h1>FROST ADMIN</h1>
    <p class="muted">Owner access only.</p><a class="btn btn-primary" href="<?= e($login) ?>">Login with Discord</a></section></body></html><?php
    exit;
}

$msg = null; $err = null;

// ---------- POST actions (all protected) ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    require_owner();
    $action = $_POST['action'] ?? '';
    $table  = $_POST['table'] ?? '';

    if ($action === 'settings') {
        $allowed = ['mc_host' => 'text', 'mc_port' => 'int', 'kick_channel' => 'slug'];
        $ok = true;
        foreach ($allowed as $key => $type) {
            $val = trim((string) ($_POST[$key] ?? ''));
            if ($type === 'int') { if (!ctype_digit($val) || (int) $val < 1 || (int) $val > 65535) { $ok = false; break; } }
            elseif ($type === 'slug') { if (!preg_match('/^[A-Za-z0-9_]{2,40}$/', $val)) { $ok = false; break; } }
            else { if ($val === '' || mb_strlen($val) > 120 || !preg_match('/^[A-Za-z0-9.\-]+$/', $val)) { $ok = false; break; } }
            db()->prepare('REPLACE INTO settings (`key`, `value`) VALUES (?, ?)')->execute([$key, $val]);
        }
        if ($ok) { log_activity('settings_saved', 'Minecraft / Kick settings updated'); $msg = 'Settings saved.'; }
        else $err = 'Invalid settings value.';
    } elseif ($action === 'announce') {
        $message = trim((string) ($_POST['message'] ?? ''));
        if ($message === '' || mb_strlen($message) > 400) { $err = 'Announcement text is required (max 400).'; }
        else {
            db()->prepare("INSERT INTO announcements (message, starts_at, ends_at, is_active) VALUES (?, NULLIF(?, ''), NULLIF(?, ''), 1)")
                ->execute([$message, $_POST['starts_at'] ?? '', $_POST['ends_at'] ?? '']);
            log_activity('announcement_created', mb_substr($message, 0, 120));
            $msg = 'Announcement published.';
        }
    } elseif (isset($tables[$table])) {
        $def = $tables[$table]['fields'];
        if ($action === 'delete') {
            $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
            if ($id) {
                db()->prepare("DELETE FROM `{$table}` WHERE id = ?")->execute([$id]);
                log_activity('delete', "{$table}#{$id}");
                $msg = 'Deleted.';
            }
        } elseif ($action === 'save') {
            $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT) ?: 0;
            $cols = []; $vals = []; $errors = [];
            foreach ($def as $col => $spec) {
                [$type, $label, $required] = [$spec[0], $spec[1], $spec[2] ?? false];
                $raw = $_POST[$col] ?? null;
                if ($type === 'bool') { $vals[] = isset($_POST[$col]) ? 1 : 0; $cols[] = $col; continue; }
                if ($type === 'image') {
                    $new = isset($_FILES[$col]) ? save_uploaded_image($_FILES[$col], $table) : null;
                    if ($new) { $cols[] = $col; $vals[] = $new; }
                    elseif (isset($_FILES[$col]) && $_FILES[$col]['error'] === UPLOAD_ERR_OK) { $errors[] = "{$label}: invalid image (JPG/PNG/WEBP, max 3MB)."; }
                    elseif ($required && $id === 0 && empty($new)) { $errors[] = "{$label} is required."; }
                    continue;
                }
                $val = is_string($raw) ? trim($raw) : '';
                if ($required && $val === '') { $errors[] = "{$label} is required."; continue; }
                if ($type === 'number') { $val = $val === '' ? 0 : (int) $val; }
                elseif ($type === 'datetime') { $val = $val === '' ? null : date('Y-m-d H:i:s', strtotime($val) ?: time()); }
                elseif ($type === 'select') { if (!in_array($val, $spec[3], true)) { $errors[] = "{$label}: invalid value."; continue; } }
                elseif ($type === 'fk') { if (!ctype_digit($val)) { $errors[] = "{$label} is required."; continue; } $val = (int) $val; }
                elseif (in_array($type, ['text', 'textarea'], true) && isset($spec[3]) && mb_strlen($val) > $spec[3]) {
                    $errors[] = "{$label}: too long."; continue;
                }
                $cols[] = $col; $vals[] = $val;
            }
            if ($errors) { $err = implode(' ', $errors); }
            elseif ($id > 0) {
                $set = implode(', ', array_map(fn ($c) => "`{$c}` = ?", $cols));
                db()->prepare("UPDATE `{$table}` SET {$set} WHERE id = ?")->execute([...$vals, $id]);
                log_activity('update', "{$table}#{$id}");
                $msg = 'Saved.';
            } else {
                $ph = implode(', ', array_fill(0, count($cols), '?'));
                $list = implode(', ', array_map(fn ($c) => "`{$c}`", $cols));
                db()->prepare("INSERT INTO `{$table}` ({$list}) VALUES ({$ph})")->execute($vals);
                log_activity('create', $table);
                $msg = 'Created.';
            }
        }
    } else {
        $err = 'Unknown action.';
    }
    $_SESSION['flash'] = ['msg' => $msg, 'err' => $err];
    redirect('/admin/?s=' . rawurlencode($_POST['return'] ?? 'overview'));
}

$flash = $_SESSION['flash'] ?? ['msg' => null, 'err' => null];
unset($_SESSION['flash']);

$section = $_GET['s'] ?? 'overview';
$editId  = filter_input(INPUT_GET, 'edit', FILTER_VALIDATE_INT);
$csrf = csrf_token();

// Overview numbers from the real database
function count_rows(string $table): int {
    return (int) db()->query("SELECT COUNT(*) FROM `{$table}`")->fetchColumn();
}
?><!doctype html>
<html lang="en" dir="ltr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<title>FROST ADMIN</title>
<link rel="icon" href="/favicon.png">
<link rel="stylesheet" href="/assets/css/style.css?v=1">
<link rel="stylesheet" href="/assets/css/admin.css?v=1">
</head>
<body class="admin">
<div class="admin-wrap">
<aside class="admin-side glass">
  <div class="admin-brand">FROST ADMIN</div>
  <nav>
    <a href="/admin/?s=overview" class="<?= $section === 'overview' ? 'active' : '' ?>">Dashboard</a>
    <?php foreach ($tables as $key => $def): ?>
      <a href="/admin/?s=<?= e($key) ?>" class="<?= $section === $key ? 'active' : '' ?>"><?= e($def['label']) ?></a>
    <?php endforeach; ?>
    <a href="/admin/?s=settings" class="<?= $section === 'settings' ? 'active' : '' ?>">Server & Kick settings</a>
    <a href="/admin/?s=announce" class="<?= $section === 'announce' ? 'active' : '' ?>">Announcements</a>
    <a href="/admin/?s=logs" class="<?= $section === 'logs' ? 'active' : '' ?>">Activity logs</a>
  </nav>
  <form method="post" action="/auth/logout.php"><input type="hidden" name="_csrf" value="<?= e($csrf) ?>"><button class="btn btn-ghost btn-sm" type="submit">Logout</button></form>
  <a class="link-more" href="/">← Site</a>
</aside>

<main class="admin-main">
<?php if ($flash['msg']): ?><div class="flash ok"><?= e($flash['msg']) ?></div><?php endif; ?>
<?php if ($flash['err']): ?><div class="flash bad"><?= e($flash['err']) ?></div><?php endif; ?>

<?php if ($section === 'overview'): ?>
  <h1>Dashboard</h1>
  <div class="stats">
    <?php foreach (['players' => 'Players', 'streamers' => 'Streamers', 'editors' => 'Editors', 'news' => 'News', 'events' => 'Events', 'gallery' => 'Gallery'] as $t => $label): ?>
      <div class="glass stat"><strong><?= count_rows($t) ?></strong><span><?= e($label) ?></span></div>
    <?php endforeach; ?>
  </div>
  <p class="muted">Counts come from the database.</p>

<?php elseif ($section === 'settings'):
  $cur = db()->query("SELECT `key`, `value` FROM settings")->fetchAll(PDO::FETCH_KEY_PAIR);
  $mc_host = $cur['mc_host'] ?? cfg('minecraft.host');
  $mc_port = $cur['mc_port'] ?? cfg('minecraft.port');
  $kick_ch = $cur['kick_channel'] ?? cfg('kick.channel');
?>
  <h1>Server & Kick settings</h1>
  <form method="post" class="glass form">
    <input type="hidden" name="_csrf" value="<?= e($csrf) ?>">
    <input type="hidden" name="action" value="settings"><input type="hidden" name="return" value="settings">
    <label>Minecraft host <input name="mc_host" value="<?= e((string) $mc_host) ?>" maxlength="120" dir="ltr"></label>
    <label>Minecraft port <input name="mc_port" value="<?= e((string) $mc_port) ?>" maxlength="5" dir="ltr"></label>
    <label>Kick channel <input name="kick_channel" value="<?= e((string) $kick_ch) ?>" maxlength="40" dir="ltr"></label>
    <button class="btn btn-primary" type="submit">Save</button>
  </form>

<?php elseif ($section === 'announce'): ?>
  <h1>Announcements</h1>
  <form method="post" class="glass form">
    <input type="hidden" name="_csrf" value="<?= e($csrf) ?>">
    <input type="hidden" name="action" value="announce"><input type="hidden" name="return" value="announce">
    <label>Message <input name="message" maxlength="400" required></label>
    <label>Show from <input type="datetime-local" name="starts_at"></label>
    <label>Show until <input type="datetime-local" name="ends_at"></label>
    <button class="btn btn-primary" type="submit">Publish</button>
  </form>

<?php elseif ($section === 'logs'):
  $logs = db()->query('SELECT created_at, action, details, ip FROM activity_logs ORDER BY id DESC LIMIT 200')->fetchAll();
?>
  <h1>Activity logs</h1>
  <div class="glass table-wrap"><table><tr><th>Time</th><th>Action</th><th>Details</th><th>IP</th></tr>
  <?php foreach ($logs as $l): ?><tr><td><?= e($l['created_at']) ?></td><td><?= e($l['action']) ?></td><td><?= e($l['details']) ?></td><td><?= e($l['ip']) ?></td></tr><?php endforeach; ?>
  </table></div>

<?php elseif (isset($tables[$section])):
  $def = $tables[$section];
  $rows = db()->query("SELECT * FROM `{$section}` ORDER BY id DESC LIMIT 200")->fetchAll();
  $editRow = null;
  if ($editId) { $st = db()->prepare("SELECT * FROM `{$section}` WHERE id = ?"); $st->execute([$editId]); $editRow = $st->fetch() ?: null; }
?>
  <h1><?= e($def['label']) ?></h1>
  <div class="grid-2">
    <form method="post" enctype="multipart/form-data" class="glass form">
      <input type="hidden" name="_csrf" value="<?= e($csrf) ?>">
      <input type="hidden" name="action" value="save"><input type="hidden" name="table" value="<?= e($section) ?>">
      <input type="hidden" name="return" value="<?= e($section) ?>"><input type="hidden" name="id" value="<?= (int) ($editRow['id'] ?? 0) ?>">
      <h2><?= $editRow ? 'Edit' : 'Add new' ?></h2>
      <?php foreach ($def['fields'] as $col => $spec):
        [$type, $label] = [$spec[0], $spec[1]]; $req = !empty($spec[2]) && $type !== 'bool';
        $v = $editRow[$col] ?? '';
      ?>
        <label><?= e($label) ?>
          <?php if ($type === 'textarea'): ?>
            <textarea name="<?= e($col) ?>" rows="4" <?= $req ? 'required' : '' ?>><?= e((string) $v) ?></textarea>
          <?php elseif ($type === 'bool'): ?>
            <input type="checkbox" name="<?= e($col) ?>" value="1" <?= ($editRow[$col] ?? 1) ? 'checked' : '' ?>>
          <?php elseif ($type === 'image'): ?>
            <?php if (!empty($v)): ?><img class="admin-thumb" src="<?= e((string) $v) ?>" alt=""><?php endif; ?>
            <input type="file" name="<?= e($col) ?>" accept="image/jpeg,image/png,image/webp">
          <?php elseif ($type === 'select'): ?>
            <select name="<?= e($col) ?>"><?php foreach ($spec[3] as $opt): ?><option <?= $v === $opt ? 'selected' : '' ?>><?= e($opt) ?></option><?php endforeach; ?></select>
          <?php elseif ($type === 'fk'): ?>
            <select name="<?= e($col) ?>" required><?php foreach (db()->query("SELECT id, title FROM `{$spec[3]}` ORDER BY id")->fetchAll() as $o): ?><option value="<?= (int) $o['id'] ?>" <?= (int) $v === (int) $o['id'] ? 'selected' : '' ?>><?= e($o['title']) ?></option><?php endforeach; ?></select>
          <?php elseif ($type === 'datetime'): ?>
            <input type="datetime-local" name="<?= e($col) ?>" value="<?= e($v ? date('Y-m-d\TH:i', strtotime((string) $v)) : '') ?>" <?= $req ? 'required' : '' ?>>
          <?php elseif ($type === 'number'): ?>
            <input type="number" name="<?= e($col) ?>" value="<?= e((string) ($v === '' ? 0 : $v)) ?>">
          <?php else: ?>
            <input type="text" name="<?= e($col) ?>" value="<?= e((string) $v) ?>" maxlength="<?= (int) ($spec[3] ?? 190) ?>" <?= $req ? 'required' : '' ?>>
          <?php endif; ?>
        </label>
      <?php endforeach; ?>
      <button class="btn btn-primary" type="submit">Save</button>
      <?php if ($editRow): ?><a href="/admin/?s=<?= e($section) ?>">Cancel</a><?php endif; ?>
    </form>

    <div class="glass table-wrap">
      <table>
        <tr><th>#</th><th><?= e($def['title']) ?></th><th></th></tr>
        <?php foreach ($rows as $r): ?>
          <tr>
            <td><?= (int) $r['id'] ?></td>
            <td><?= e(mb_substr((string) ($r[$def['title']] ?? ''), 0, 60)) ?></td>
            <td class="actions">
              <a href="/admin/?s=<?= e($section) ?>&edit=<?= (int) $r['id'] ?>">Edit</a>
              <form method="post" onsubmit="return confirm('Delete this item?')">
                <input type="hidden" name="_csrf" value="<?= e($csrf) ?>">
                <input type="hidden" name="action" value="delete"><input type="hidden" name="table" value="<?= e($section) ?>">
                <input type="hidden" name="return" value="<?= e($section) ?>"><input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
                <button class="linkish" type="submit">Delete</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </table>
    </div>
  </div>
<?php else: ?>
  <p>Not found.</p>
<?php endif; ?>
</main>
</div>
</body>
</html>
