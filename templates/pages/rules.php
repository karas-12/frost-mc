<?php
$GLOBALS['page_title'] = t('rules_title');
$sections = db()->query('SELECT id, title FROM rule_sections WHERE is_published = 1 ORDER BY sort_order')->fetchAll();
$rules = db()->query('SELECT section_id, body FROM rules ORDER BY sort_order')->fetchAll();
$bySec = [];
foreach ($rules as $r) $bySec[$r['section_id']][] = $r['body'];
?>
<section class="page-hero container"><h1><?= e(t('rules_title')) ?></h1></section>
<section class="section container">
  <?php foreach ($sections as $i => $s): ?>
    <details class="glass accordion" <?= $i === 0 ? 'open' : '' ?>>
      <summary><?= e($s['title']) ?></summary>
      <ul>
        <?php foreach ($bySec[$s['id']] ?? [] as $body): ?><li><?= e($body) ?></li><?php endforeach; ?>
      </ul>
    </details>
  <?php endforeach; ?>
  <?php if (!$sections): ?><p class="muted"><?= e(t('no_items')) ?></p><?php endif; ?>
</section>
