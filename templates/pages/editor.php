<?php
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$stmt = db()->prepare('SELECT * FROM editors WHERE id = ? AND is_published = 1');
$stmt->execute([$id ?: 0]);
$ed = $stmt->fetch();
if (!$ed) { http_response_code(404); include ROOT . '/templates/pages/404.php'; return; }
$GLOBALS['page_title'] = $ed['name'];
$works = db()->prepare('SELECT title, url, image FROM editor_works WHERE editor_id = ?');
$works->execute([$ed['id']]);
$works = $works->fetchAll();
$links = json_decode((string) $ed['links'], true) ?: [];
?>
<section class="page-hero container"><h1><?= e($ed['name']) ?></h1><p class="muted"><?= e($ed['specialty']) ?></p></section>
<section class="section container">
  <article class="glass card"><p><?= e($ed['bio']) ?></p>
    <?php foreach ($links as $label => $url): if (!preg_match('~^https://~', (string) $url)) continue; ?>
      <a class="btn btn-ghost btn-sm" href="<?= e($url) ?>" target="_blank" rel="noopener"><?= e($label) ?></a>
    <?php endforeach; ?>
  </article>
  <h2 class="section-title"><?= e(t('gallery_title')) ?></h2>
  <div class="grid-3">
    <?php foreach ($works as $w): ?>
      <article class="glass card">
        <?php if ($w['image']): ?><img loading="lazy" src="<?= e($w['image']) ?>" alt="<?= e($w['title']) ?>" width="480" height="300"><?php endif; ?>
        <h3><?= e($w['title']) ?></h3>
        <?php if ($w['url'] && preg_match('~^https://~', $w['url'])): ?><a href="<?= e($w['url']) ?>" target="_blank" rel="noopener">↗</a><?php endif; ?>
      </article>
    <?php endforeach; ?>
  </div>
</section>
