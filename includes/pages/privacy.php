<?php
require __DIR__ . '/../bootstrap.php';
$page = 'privacy';
$title = tp('privacy.title');
$description = tp('privacy.description');
require __DIR__ . '/../header.php';
?>
<section class="container section stack" style="padding-top: 72px; padding-bottom: 80px; gap: 32px; max-width: 880px; margin-left: auto; margin-right: auto">
  <div class="stack" style="gap: 24px">
    <p class="eyebrow"><?= t('privacy.eyebrow') ?></p>
    <h1 class="page-title"><?= t('privacy.h1') ?></h1>
    <p class="small"><?= t('privacy.lead') ?></p>
  </div>
  <?php foreach (ta('privacy.sections') as [$heading, $html]): ?>
    <div class="stack prose">
      <h2 style="font-size: 24px"><?= e($heading) ?></h2>
      <?= $html ?>
    </div>
  <?php endforeach; ?>
</section>
<?php $showCta = false; require __DIR__ . '/../footer.php'; ?>
