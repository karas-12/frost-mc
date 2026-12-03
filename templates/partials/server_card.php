<?php
// Minecraft server status. Online only after a successful server ping.
$stateKey = $mc['state'] === 'online' ? 'online' : 'unknown';
?>
<article class="glass card server-card">
  <div class="live-row">
    <span class="badge <?= e($mc['state']) ?>"><?= e(t($stateKey)) ?></span>
    <?php if ($mc['state'] === 'online'): ?>
      <strong><?= (int) $mc['players'] ?> / <?= (int) $mc['max'] ?></strong>
      <span class="muted"><?= e(t('players_online')) ?></span>
    <?php else: ?>
      <span class="muted"><?= e(t('unable_fetch')) ?></span>
    <?php endif; ?>
  </div>
  <dl class="kv">
    <dt><?= e(t('address')) ?></dt><dd dir="ltr"><code id="mc-ip"><?= e($mc['host']) ?></code></dd>
    <dt><?= e(t('port')) ?></dt><dd dir="ltr"><?= (int) $mc['port'] ?></dd>
    <?php if (!empty($mc['version'])): ?><dt><?= e(t('version')) ?></dt><dd dir="ltr"><?= e($mc['version']) ?></dd><?php endif; ?>
  </dl>
  <button class="btn btn-primary btn-sm copy-ip" data-copy="<?= e($mc['host']) ?>" type="button"><?= e(t('copy_ip')) ?></button>
</article>
