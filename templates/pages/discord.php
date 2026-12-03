<?php $GLOBALS['page_title'] = t('discord_title'); $dc = discord_widget(); ?>
<section class="page-hero container"><h1><?= e(t('discord_title')) ?></h1></section>
<section class="section container">
  <div class="grid-2">
    <?php include ROOT . '/templates/partials/discord_card.php'; ?>
    <article class="glass card">
      <h2><?= e(t('apply_steps')) ?></h2>
      <p class="muted"><?= e(t('apply_note')) ?></p>
      <a class="btn btn-primary" href="https://discord.gg/fro" target="_blank" rel="noopener"><?= e(t('join_discord')) ?></a>
    </article>
  </div>
</section>
