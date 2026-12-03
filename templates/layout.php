<?php
$L = t('dir') === 'rtl' ? 'ar' : 'en';
$dir = t('dir');
$ann = null;
try {
    $ann = db()->query('SELECT message FROM announcements WHERE is_active = 1
        AND (starts_at IS NULL OR starts_at <= NOW()) AND (ends_at IS NULL OR ends_at >= NOW())
        ORDER BY id DESC LIMIT 1')->fetch();
} catch (Throwable $ex) { error_log('announcement: ' . $ex->getMessage()); }
$pageTitle = $GLOBALS['page_title'] ? $GLOBALS['page_title'] . ' | FROST' : 'FROST';
$isHome = ($GLOBALS['current_page'] ?? '') === '';
$navItems = [
    ''          => 'nav_home', 'about' => 'nav_about', 'players' => 'nav_players',
    'streamers' => 'nav_streamers', 'editors' => 'nav_editors', 'discord' => 'nav_discord',
    'gallery'   => 'nav_gallery', 'news' => 'nav_news', 'events' => 'nav_events',
    'rules'     => 'nav_rules', 'faq' => 'nav_faq',
];
?>
<!doctype html>
<html lang="<?= e(t('lang_code')) ?>" dir="<?= e($dir) ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?></title>
<meta name="description" content="<?= e(t('hero_desc')) ?>">
<link rel="icon" href="/favicon.png" type="image/png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;800&family=Orbitron:wght@600;800&display=swap">
<link rel="stylesheet" href="/assets/css/style.css?v=1">
</head>
<body class="<?= $isHome ? 'is-home' : '' ?>">

<div id="loader" aria-hidden="true">
  <div class="loader-inner">
    <div class="loader-brand">FROST</div>
    <div class="loader-bar"><span id="loader-fill"></span></div>
    <div class="loader-pct"><span id="loader-num">0</span>%</div>
  </div>
</div>
<canvas id="snow" aria-hidden="true"></canvas>

<?php if ($ann): ?>
<div class="announce" role="status"><?= e($ann['message']) ?></div>
<?php endif; ?>

<header class="nav" id="nav">
  <div class="nav-inner container">
    <a class="brand" href="/" aria-label="FROST">
      <img src="/assets/img/logo.jpg" alt="FROST" width="40" height="40">
    </a>
    <nav class="nav-links" id="nav-links">
      <?php foreach ($navItems as $slug => $key): ?>
        <a href="/<?= e($slug) ?>" class="<?= ($GLOBALS['current_page'] ?? '') === $slug ? 'active' : '' ?>"><?= e(t($key)) ?></a>
      <?php endforeach; ?>
    </nav>
    <div class="nav-actions">
      <a class="btn btn-ghost btn-sm" href="/discord">Discord</a>
      <a class="btn btn-primary btn-sm" href="/apply"><?= e(t('apply_now')) ?></a>
      <div class="lang-switch">
        <a href="?lang=<?= e(t('switch_code')) ?>"><?= e(t('switch_to')) ?></a>
      </div>
      <button class="menu-btn" id="menu-btn" aria-label="Menu" aria-expanded="false" aria-controls="nav-links">
        <span></span><span></span><span></span>
      </button>
    </div>
  </div>
</header>

<main id="main">
<?php include ROOT . '/templates/pages/' . $page . '.php'; ?>
</main>

<footer class="footer">
  <div class="container footer-inner">
    <div class="brand-text">FROST</div>
    <div class="footer-links">
      <a href="/rules"><?= e(t('nav_rules')) ?></a>
      <a href="/faq"><?= e(t('nav_faq')) ?></a>
      <a href="https://discord.gg/fro" target="_blank" rel="noopener">Discord</a>
    </div>
    <div class="footer-copy">© <?= date('Y') ?> FROST · <?= e(t('footer_rights')) ?></div>
  </div>
</footer>

<script src="/assets/js/app.js?v=1" defer></script>
</body>
</html>
