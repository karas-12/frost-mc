<?php
$GLOBALS['page_title'] = t('editors_title');
$editors = db()->query('SELECT id, name, specialty, avatar, bio FROM editors WHERE is_published = 1 ORDER BY sort_order')->fetchAll();
?>
<section class="page-hero container"><h1><?= e(t('editors_title')) ?></h1></section>
<section class="section container">
  <?php if ($editors): ?>
  <div class="grid-3">
    <?php foreach ($editors as $ed): ?>
      <a class="glass card profile" href="/editor?id=<?= (int) $ed['id'] ?>">
        <?php if ($ed['avatar']): ?><img loading="lazy" src="<?= e($ed['avatar']) ?>" alt="" width="96" height="96"><?php endif; ?>
        <h3><?= e($ed['name']) ?></h3>
        <span class="badge online"><?= e($ed['specialty']) ?></span>
        <p class="muted"><?= e($ed['bio']) ?></p>
      </a>
    <?php endforeach; ?>
  </div>
  <?php else: ?><p class="muted"><?= e(t('no_items')) ?></p><?php endif; ?>
</section>
