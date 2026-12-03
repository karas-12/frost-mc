<?php
$GLOBALS['page_title'] = t('streamers_title');
$main = kick_status(cfg('kick.channel'));
$list = db()->query('SELECT * FROM streamers WHERE is_published = 1 ORDER BY sort_order')->fetchAll();
?>
<section class="page-hero container"><h1><?= e(t('streamers_title')) ?></h1></section>
<section class="section container">
  <div class="glass card main-stream">
    <div class="live-row">
      <span class="badge <?= e($main['state']) ?>"><?= $main['state'] === 'live' ? e(t('live')) : ($main['state'] === 'offline' ? e(t('offline')) : e(t('unconfirmed'))) ?></span>
      <strong dir="ltr"><?= e(cfg('kick.channel')) ?></strong>
    </div>
    <?php if ($main['state'] === 'live' && !empty($main['title'])): ?><p><?= e($main['title']) ?></p><?php endif; ?>
    <a class="btn btn-primary" href="<?= e($main['link']) ?>" target="_blank" rel="noopener"><?= e(t('watch_channel')) ?></a>
  </div>
  <div class="grid-3" style="margin-top:1.5rem">
    <?php foreach ($list as $s): ?>
      <article class="glass card">
        <h3><?= e($s['name']) ?></h3>
        <p class="muted"><?= e($s['bio']) ?></p>
        <a class="btn btn-ghost btn-sm" href="https://kick.com/<?= rawurlencode($s['kick_channel']) ?>" target="_blank" rel="noopener">Kick</a>
      </article>
    <?php endforeach; ?>
  </div>
</section>
