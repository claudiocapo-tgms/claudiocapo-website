<?php
require __DIR__ . '/../bootstrap.php';
$page = 'home';
$title = tp('home.title');
$description = tp('home.description');
require __DIR__ . '/../header.php';
$clients = ['Daikin', 'Bridgestone', 'Atlas Copco', 'TotalEnergies', 'Etex', 'Telenet', 'Securitas'];
?>
<div class="hero-wrap">
  <div class="hero-bg" aria-hidden="true"><span class="blob blob-sun"></span><span class="blob blob-coral"></span><span class="blob blob-accent"></span></div>
  <section class="container hero" id="top">
    <div class="hero-text">
      <p class="eyebrow reveal" style="--d: .05s"><?= t('home.eyebrow') ?></p>
      <h1 class="hero-title reveal" style="--d: .15s"><?= th('home.h1_html') ?></h1>
      <p class="lead reveal" style="--d: .3s"><?= t('home.lead') ?></p>
      <div class="buttons reveal" style="--d: .45s">
        <a class="btn btn-dark" href="#approach"><?= t('home.btn_approach') ?></a>
        <a class="btn btn-outline" href="<?= e(route('contact', $lang)) ?>"><?= t('home.btn_contact') ?></a>
      </div>
    </div>
    <div class="portrait-wrap reveal" style="--d: .35s">
      <svg class="portrait-ring" viewBox="0 0 100 100" aria-hidden="true">
        <defs><path id="ring-path" d="M 50,50 m -44,0 a 44,44 0 1,1 88,0 a 44,44 0 1,1 -88,0"/></defs>
        <text><textPath href="#ring-path" textLength="270" lengthAdjust="spacing"><?= t('home.ring') ?></textPath></text>
      </svg>
      <img class="portrait-round" src="/assets/img/claudio.jpg" alt="<?= t('home.portrait_alt') ?>" width="240" height="240">
    </div>
  </section>
</div>

<section class="band" id="approach">
  <div class="container section stack-lg">
    <h2 class="section-title"><?= t('home.approach.title') ?></h2>
    <div class="grid grid-2">
      <article class="card card-lg card-on-card">
        <p class="eyebrow"><?= t('home.approach.small.eyebrow') ?></p>
        <h3><?= t('home.approach.small.title') ?></h3>
        <p class="body"><?= t('home.approach.small.body') ?></p>
      </article>
      <article class="card card-lg card-on-card">
        <p class="eyebrow"><?= t('home.approach.large.eyebrow') ?></p>
        <h3><?= t('home.approach.large.title') ?></h3>
        <p class="body"><?= t('home.approach.large.body') ?></p>
      </article>
    </div>
    <div class="clients">
      <p class="label"><?= t('home.approach.clients') ?></p>
      <ul class="client-list">
        <?php foreach ($clients as $client): ?><li><?= e($client) ?></li><?php endforeach; ?>
      </ul>
    </div>
  </div>
</section>

<section class="container section split" id="ai">
  <div class="split-main">
    <p class="eyebrow"><?= t('home.ai.eyebrow') ?></p>
    <h2 class="section-title"><?= t('home.ai.title') ?></h2>
    <p class="body"><?= t('home.ai.body') ?></p>
  </div>
  <div class="split-side course-teaser">
    <p class="eyebrow"><?= t('home.ai.teaser.eyebrow') ?></p>
    <h3><?= t('home.ai.teaser.title') ?></h3>
    <p class="body" style="color: var(--ink)"><?= t('home.ai.teaser.body') ?></p>
    <a class="btn btn-dark" href="<?= e(route('courses', 'nl')) ?>"><?= t('home.ai.teaser.btn') ?></a>
  </div>
</section>

<section class="band-navy" id="expect">
  <div class="container section stack-lg">
    <h2 class="section-title"><?= t('home.expect.title') ?></h2>
    <div class="grid grid-4 card-slider">
      <?php foreach (ta('home.expect.items') as $i => [$kop, $tekst]): ?>
        <div class="card card-navy">
          <p class="num"><?= sprintf('%02d', $i + 1) ?></p>
          <h3><?= e($kop) ?></h3>
          <p><?= e($tekst) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="container section">
  <div class="card card-lg cta-row">
    <div>
      <h2><?= t('home.cta.title') ?></h2>
      <p class="body"><?= t('home.cta.body') ?></p>
    </div>
    <a class="btn btn-outline" href="<?= e(route('about', $lang)) ?>"><?= t('home.cta.btn') ?></a>
  </div>
</section>
<?php require __DIR__ . '/../footer.php'; ?>
