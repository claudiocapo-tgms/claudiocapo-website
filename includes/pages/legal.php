<?php
require __DIR__ . '/../bootstrap.php';
$page = 'legal';
$title = tp('legal.title');
$description = tp('legal.description');
$co = $config['company'];
require __DIR__ . '/../header.php';
?>
<section class="container section stack" style="padding-top: 72px; padding-bottom: 80px; gap: 32px; max-width: 880px; margin-left: auto; margin-right: auto">
  <div class="stack" style="gap: 24px">
    <p class="eyebrow"><?= t('legal.eyebrow') ?></p>
    <h1 class="page-title"><?= t('legal.h1') ?></h1>
  </div>
  <div class="card card-lg">
    <h2 style="font-size: 24px"><?= t('legal.company') ?></h2>
    <dl class="legal-list">
      <dt><?= t('legal.labels.name') ?></dt><dd><?= e($co['name']) ?></dd>
      <dt><?= t('legal.labels.address') ?></dt><dd><?= e($co['street']) ?>, <?= e($co['city']) ?>, <?= e($co['country_' . $lang]) ?></dd>
      <dt><?= t('legal.labels.vat') ?></dt><dd><?= e($co['vat']) ?></dd>
      <dt><?= t('legal.labels.rpr') ?></dt><dd><?= e($co['rpr_' . $lang]) ?></dd>
      <dt><?= t('legal.labels.email') ?></dt><dd><a href="mailto:<?= e($config['email_to']) ?>"><?= e($config['email_to']) ?></a></dd>
      <dt><?= t('legal.labels.phone') ?></dt><dd><a href="tel:<?= e($co['phone']) ?>"><?= e($co['phone_display']) ?></a></dd>
    </dl>
  </div>
  <?php foreach (ta('legal.sections') as [$heading, $html]): ?>
    <div class="stack prose">
      <h2 style="font-size: 24px"><?= e($heading) ?></h2>
      <?= $html ?>
    </div>
  <?php endforeach; ?>
</section>
<?php $showCta = false; require __DIR__ . '/../footer.php'; ?>
