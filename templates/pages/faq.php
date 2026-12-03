<?php
$GLOBALS['page_title'] = t('faq_title');
$faqs = db()->query('SELECT question, answer FROM faqs WHERE is_published = 1 ORDER BY sort_order')->fetchAll();
?>
<section class="page-hero container"><h1><?= e(t('faq_title')) ?></h1></section>
<section class="section container">
  <?php foreach ($faqs as $i => $f): ?>
    <details class="glass accordion" <?= $i === 0 ? 'open' : '' ?>>
      <summary><?= e($f['question']) ?></summary>
      <p><?= nl2br(e($f['answer'])) ?></p>
    </details>
  <?php endforeach; ?>
  <?php if (!$faqs): ?><p class="muted"><?= e(t('no_items')) ?></p><?php endif; ?>
</section>
