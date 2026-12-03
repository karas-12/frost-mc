<?php $GLOBALS['page_title'] = t('apply_title'); ?>
<section class="page-hero container"><h1><?= e(t('apply_title')) ?></h1></section>
<section class="section container">
  <div class="grid-2">
    <article class="glass card">
      <h2><?= e(t('apply_steps')) ?></h2>
      <ol class="steps">
        <li>Join Discord</li>
        <li>Go to the apply channel</li>
        <li>Use the existing ticket bot</li>
      </ol>
      <p class="muted"><?= e(t('apply_note')) ?></p>
    </article>
    <article class="glass card">
      <h2>Discord</h2>
      <a class="btn btn-primary" href="https://discord.gg/fro" target="_blank" rel="noopener"><?= e(t('apply_open')) ?></a>
    </article>
  </div>
</section>
