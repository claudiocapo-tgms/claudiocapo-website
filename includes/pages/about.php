<?php
require __DIR__ . '/../bootstrap.php';
$page = 'about';
$title = tp('about.title');
$description = tp('about.description');
require __DIR__ . '/../header.php';
?>
<section class="container hero">
  <img class="portrait-tall" src="/assets/img/claudio.jpg" alt="<?= t('about.portrait_alt') ?>" width="360" height="450">
  <div class="hero-text">
    <p class="eyebrow"><?= t('about.eyebrow') ?></p>
    <h1 class="page-title"><?= t('about.h1') ?></h1>
    <p class="lead"><?= t('about.lead') ?></p>
  </div>
</section>

<section class="band">
  <div class="container section split">
    <h2 class="section-title split-side" style="flex-basis: 280px"><?= t('about.story.title') ?></h2>
    <div class="split-main body" style="font-size: 18px; line-height: 1.7">
      <p><?= t('about.story.p1') ?></p>
      <p><?= t('about.story.p2') ?></p>
      <p><?= t('about.story.p3') ?></p>
    </div>
  </div>
</section>

<section class="container section stack-lg">
  <h2 class="section-title"><?= t('about.projects.title') ?></h2>
  <p class="body" style="max-width: 720px"><?= t('about.projects.intro') ?></p>
  <div class="grid grid-4 card-slider">
    <?php foreach (ta('about.projects.items') as [$klant, $kop, $tekst]): ?>
      <article class="card">
        <p class="eyebrow"><?= e($klant) ?></p>
        <h3><?= e($kop) ?></h3>
        <p class="body" style="font-size: 16px"><?= e($tekst) ?></p>
      </article>
    <?php endforeach; ?>
  </div>
  <p class="more-link"><a href="<?= e($config['linkedin']) ?>" target="_blank" rel="noopener"><?= t('about.projects.more') ?> <span aria-hidden="true">&rarr;</span></a></p>
</section>

<section class="band-navy">
  <div class="container section stack-lg">
    <div class="stack" style="max-width: 760px">
      <p class="eyebrow"><?= t('about.beyond.eyebrow') ?></p>
      <h2 class="section-title"><?= t('about.beyond.title') ?></h2>
      <p style="font-size: 18px; line-height: 1.7; color: var(--navy-text)"><?= th('about.beyond.p1_html') ?></p>
      <p style="font-size: 18px; line-height: 1.7; color: var(--navy-text)"><?= t('about.beyond.p2') ?>
        <?php $links = []; foreach ($config['playlists'] as $naam => $url) { $links[] = '<a class="text-link" href="' . e($url) . '" target="_blank" rel="noopener">' . e($naam) . '</a>'; } echo implode(' &middot; ', $links); ?>.</p>
    </div>
    <div class="grid grid-3">
      <?php foreach (ta('about.beyond.refs') as [$soort, $naam, $tekst, $urlKey, $actie]): ?>
        <a class="card card-navy card-link" href="<?= e($config[$urlKey]) ?>" target="_blank" rel="noopener">
          <p class="eyebrow"><?= e($soort) ?></p>
          <h3><?= e($naam) ?></h3>
          <p><?= e($tekst) ?></p>
          <span class="more"><?= e($actie) ?></span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php require __DIR__ . '/../footer.php'; ?>
