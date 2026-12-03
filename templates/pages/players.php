<?php
$GLOBALS['page_title'] = t('players_title');
$q = trim((string) ($_GET['q'] ?? ''));
$q = mb_substr($q, 0, 64);
if ($q !== '') {
    $stmt = db()->prepare('SELECT * FROM players WHERE is_published = 1 AND name LIKE ? ORDER BY sort_order');
    $stmt->execute(['%' . addcslashes($q, '%_\\') . '%']);
} else {
    $stmt = db()->query('SELECT * FROM players WHERE is_published = 1 ORDER BY sort_order');
}
$players = $stmt->fetchAll();
?>
<section class="page-hero container"><h1><?= e(t('players_title')) ?></h1></section>
<section class="section container">
  <form class="search" method="get" action="/players">
    <input type="search" name="q" value="<?= e($q) ?>" maxlength="64" placeholder="<?= e(t('players_title')) ?>">
  </form>
  <?php if ($players): ?>
  <div class="grid-3">
    <?php foreach ($players as $p): ?>
      <article class="glass card profile">
        <img loading="lazy" src="https://mc-heads.net/body/<?= rawurlencode($p['skin_name'] ?: $p['name']) ?>/160" alt="" width="80" height="160">
        <h3><?= e($p['name']) ?></h3>
        <span class="badge online"><?= e($p['rank_title']) ?></span>
        <p class="muted"><?= e($p['bio']) ?></p>
      </article>
    <?php endforeach; ?>
  </div>
  <?php else: ?><p class="muted"><?= e(t('no_items')) ?></p><?php endif; ?>
</section>
