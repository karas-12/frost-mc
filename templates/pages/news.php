<?php
$GLOBALS['page_title'] = t('news_title');
$items = db()->query('SELECT id, title, summary, image, published_at FROM news WHERE is_published = 1 ORDER BY published_at DESC')->fetchAll();
$featured = $items[0] ?? null;
$rest = array_slice($items, 1);
?>
<section class="page-hero container"><h1><?= e(t('news_title')) ?></h1></section>
<section class="section container">
  <?php if ($featured): ?>
  <a class="glass card news-featured" href="/news-item?id=<?= (int) $featured['id'] ?>">
    <?php if ($featured['image']): ?><img src="<?= e($featured['image']) ?>" alt="" width="1200" height="600"><?php endif; ?>
    <h2><?= e($featured['title']) ?></h2>
    <p class="muted"><?= e(date('Y-m-d', strtotime($featured['published_at']))) ?> · <?= e($featured['summary']) ?></p>
  </a>
  <div class="grid-3" style="margin-top:1.5rem">
    <?php foreach ($rest as $n): ?>
      <a class="glass card news-card" href="/news-item?id=<?= (int) $n['id'] ?>">
        <?php if ($n['image']): ?><img loading="lazy" src="<?= e($n['image']) ?>" alt="" width="640" height="360"><?php endif; ?>
        <h3><?= e($n['title']) ?></h3>
        <small class="muted"><?= e(date('Y-m-d', strtotime($n['published_at']))) ?></small>
        <p class="muted"><?= e($n['summary']) ?></p>
      </a>
    <?php endforeach; ?>
  </div>
  <?php else: ?><p class="muted"><?= e(t('no_items')) ?></p><?php endif; ?>
</section>
