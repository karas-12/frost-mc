<?php
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$stmt = db()->prepare('SELECT * FROM news WHERE id = ? AND is_published = 1');
$stmt->execute([$id ?: 0]);
$n = $stmt->fetch();
if (!$n) { http_response_code(404); include ROOT . '/templates/pages/404.php'; return; }
$GLOBALS['page_title'] = $n['title'];
?>
<section class="section container article">
  <a class="link-more" href="/news">← <?= e(t('back')) ?></a>
  <h1><?= e($n['title']) ?></h1>
  <p class="muted"><?= e(date('Y-m-d', strtotime($n['published_at']))) ?></p>
  <?php if ($n['image']): ?><img src="<?= e($n['image']) ?>" alt="" width="1200" height="600"><?php endif; ?>
  <div class="prose"><?= nl2br(e($n['body'])) ?></div>
</section>
