<?php
$GLOBALS['page_title'] = t('gallery_title');
$imgs = db()->query('SELECT image, caption FROM gallery ORDER BY sort_order')->fetchAll();
?>
<section class="page-hero container"><h1><?= e(t('gallery_title')) ?></h1></section>
<section class="section container">
  <?php if ($imgs): ?>
  <div class="grid-3 gallery">
    <?php foreach ($imgs as $im): ?>
      <button class="thumb-btn" type="button" data-full="<?= e($im['image']) ?>" data-cap="<?= e($im['caption']) ?>">
        <img loading="lazy" src="<?= e($im['image']) ?>" alt="<?= e($im['caption']) ?>" width="480" height="300">
      </button>
    <?php endforeach; ?>
  </div>
  <?php else: ?><p class="muted"><?= e(t('no_items')) ?></p><?php endif; ?>
</section>
<div class="lightbox" id="lightbox" hidden><button type="button" class="lb-close" aria-label="Close">×</button><img alt=""></div>
