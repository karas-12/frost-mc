<?php
$GLOBALS['page_title'] = t('events_title');
$upcoming = db()->query("SELECT * FROM events WHERE is_published = 1 AND starts_at >= NOW() ORDER BY starts_at")->fetchAll();
$past = db()->query("SELECT * FROM events WHERE is_published = 1 AND starts_at < NOW() ORDER BY starts_at DESC LIMIT 20")->fetchAll();
function event_card(array $ev): string {
    ob_start(); ?>
    <article class="glass card">
      <?php if ($ev['image']): ?><img loading="lazy" src="<?= e($ev['image']) ?>" alt="" width="640" height="360"><?php endif; ?>
      <h3><?= e($ev['title']) ?></h3>
      <small class="muted"><?= e(date('Y-m-d H:i', strtotime($ev['starts_at']))) ?></small>
      <span class="badge"><?= e(t($ev['status'] === 'live' ? 'live_now' : $ev['status'])) ?></span>
      <p class="muted"><?= e($ev['description']) ?></p>
    </article>
    <?php return ob_get_clean();
}
?>
<section class="page-hero container"><h1><?= e(t('events_title')) ?></h1></section>
<section class="section container">
  <h2 class="section-title"><?= e(t('upcoming')) ?></h2>
  <div class="grid-3"><?php foreach ($upcoming as $ev) echo event_card($ev); ?></div>
  <?php if (!$upcoming): ?><p class="muted"><?= e(t('no_items')) ?></p><?php endif; ?>
  <h2 class="section-title"><?= e(t('finished')) ?></h2>
  <div class="grid-3"><?php foreach ($past as $ev) echo event_card($ev); ?></div>
</section>
