<?php
// Discord counts come from the public Server Widget. Hidden values are never invented.
?>
<article class="glass card discord-card">
  <?php if ($dc): ?>
    <div class="stat-row">
      <div><strong><?= (int) $dc['online'] ?></strong><small><?= e(t('online_now')) ?></small></div>
      <div><strong><?= (int) $dc['channels'] ?></strong><small>channels</small></div>
    </div>
    <small class="muted">Discord · <?= e(date('H:i', (int) $dc['fetched_at'])) ?></small>
  <?php else: ?>
    <p class="muted"><?= e(t('discord_unavailable')) ?></p>
  <?php endif; ?>
  <a class="btn btn-primary btn-sm" href="https://discord.gg/fro" target="_blank" rel="noopener"><?= e(t('join_discord')) ?></a>
</article>
