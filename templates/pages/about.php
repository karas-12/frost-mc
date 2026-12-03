<?php $GLOBALS['page_title'] = t('about_title'); ?>
<section class="page-hero container"><h1><?= e(t('about_title')) ?></h1></section>
<section class="section container">
  <div class="grid-2">
    <article class="glass card"><h2>FROST</h2><p><?= e(t('hero_desc')) ?></p></article>
    <article class="glass card"><h2>Gameplay</h2><p><?= e(t('hero_sub')) ?></p></article>
  </div>
</section>
<section class="section container">
  <h2 class="section-title"><?= e(t('gallery_title')) ?></h2>
  <?php
  $imgs = db()->query('SELECT image, caption FROM gallery ORDER BY sort_order LIMIT 6')->fetchAll();
  ?>
  <?php if ($imgs): ?>
  <div class="grid-3">
    <?php foreach ($imgs as $im): ?>
      <img class="thumb" loading="lazy" src="<?= e($im['image']) ?>" alt="<?= e($im['caption']) ?>" width="480" height="300">
    <?php endforeach; ?>
  </div>
  <?php else: ?><p class="muted"><?= e(t('no_items')) ?></p><?php endif; ?>
</section>
