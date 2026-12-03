<?php
$GLOBALS['page_title'] = '';
$mc = minecraft_status();
$dc = discord_widget();
$kick = kick_status(cfg('kick.channel'));
$news = db()->query('SELECT id, title, summary, image, published_at FROM news WHERE is_published = 1 ORDER BY published_at DESC LIMIT 3')->fetchAll();
$events = db()->query("SELECT id, title, starts_at FROM events WHERE is_published = 1 AND starts_at >= NOW() ORDER BY starts_at ASC LIMIT 3")->fetchAll();
$players = db()->query('SELECT name, rank_title, skin_name FROM players WHERE is_published = 1 ORDER BY sort_order LIMIT 6')->fetchAll();
?>
<section class="hero">
  <img class="hero-bg" src="/assets/img/hero.jpg" alt="" width="1920" height="1080" fetchpriority="high">
  <div class="hero-overlay"></div>
  <div class="hero-content container">
    <p class="eyebrow"><?= e(t('hero_sub')) ?></p>
    <h1 class="hero-title"><?= e(t('hero_title')) ?></h1>
    <p class="hero-desc"><?= e(t('hero_desc')) ?></p>
    <div class="hero-cta">
      <a class="btn btn-primary" href="https://discord.gg/fro" target="_blank" rel="noopener"><?= e(t('join_discord')) ?></a>
      <a class="btn btn-ghost" href="/apply"><?= e(t('apply_now')) ?></a>
    </div>
  </div>
</section>

<section class="section container">
  <div class="glass about-teaser">
    <h2><?= e(t('about_title')) ?></h2>
    <p><?= e(t('hero_desc')) ?></p>
    <a class="link-more" href="/about"><?= e(t('read_more')) ?> →</a>
  </div>
</section>

<section class="section container" id="server">
  <h2 class="section-title"><?= e(t('server_status')) ?></h2>
  <div class="grid-2">
    <?php include ROOT . '/templates/partials/server_card.php'; ?>
    <?php include ROOT . '/templates/partials/discord_card.php'; ?>
  </div>
</section>

<section class="section container">
  <h2 class="section-title"><?= e(t('players_title')) ?></h2>
  <?php if ($players): ?>
  <div class="grid-3">
    <?php foreach ($players as $p): ?>
      <article class="glass card player-mini">
        <img loading="lazy" src="https://mc-heads.net/avatar/<?= rawurlencode($p['skin_name'] ?: $p['name']) ?>/64" alt="" width="64" height="64">
        <div><strong><?= e($p['name']) ?></strong><small><?= e($p['rank_title']) ?></small></div>
      </article>
    <?php endforeach; ?>
  </div>
  <a class="link-more" href="/players"><?= e(t('read_more')) ?> →</a>
  <?php else: ?><p class="muted"><?= e(t('no_items')) ?></p><?php endif; ?>
</section>

<section class="section container">
  <h2 class="section-title"><?= e(t('streamers_title')) ?></h2>
  <div class="glass card">
    <div class="live-row">
      <span class="badge <?= e($kick['state']) ?>">
        <?= $kick['state'] === 'live' ? e(t('live')) : ($kick['state'] === 'offline' ? e(t('offline')) : e(t('unconfirmed'))) ?>
      </span>
      <span><?= e(cfg('kick.channel')) ?></span>
      <a class="btn btn-sm btn-ghost" href="<?= e($kick['link']) ?>" target="_blank" rel="noopener"><?= e(t('watch_channel')) ?></a>
    </div>
    <a class="link-more" href="/streamers"><?= e(t('read_more')) ?> →</a>
  </div>
</section>

<section class="section container">
  <h2 class="section-title"><?= e(t('news_title')) ?></h2>
  <?php if ($news): ?>
  <div class="grid-3">
    <?php foreach ($news as $n): ?>
      <a class="glass card news-card" href="/news-item?id=<?= (int) $n['id'] ?>">
        <?php if ($n['image']): ?><img loading="lazy" src="<?= e($n['image']) ?>" alt="" width="640" height="360"><?php endif; ?>
        <h3><?= e($n['title']) ?></h3>
        <p class="muted"><?= e($n['summary']) ?></p>
      </a>
    <?php endforeach; ?>
  </div>
  <?php else: ?><p class="muted"><?= e(t('no_items')) ?></p><?php endif; ?>
</section>

<section class="section container">
  <h2 class="section-title"><?= e(t('events_title')) ?></h2>
  <?php if ($events): ?>
  <ul class="event-list">
    <?php foreach ($events as $ev): ?>
      <li class="glass card"><strong><?= e($ev['title']) ?></strong> <span class="muted"><?= e(date('Y-m-d H:i', strtotime($ev['starts_at']))) ?></span></li>
    <?php endforeach; ?>
  </ul>
  <?php else: ?><p class="muted"><?= e(t('no_items')) ?></p><?php endif; ?>
</section>

<section class="section container cta-band glass">
  <h2><?= e(t('apply_title')) ?></h2>
  <div class="hero-cta">
    <a class="btn btn-primary" href="https://discord.gg/fro" target="_blank" rel="noopener"><?= e(t('join_discord')) ?></a>
    <a class="btn btn-ghost" href="/apply"><?= e(t('apply_now')) ?></a>
  </div>
</section>
