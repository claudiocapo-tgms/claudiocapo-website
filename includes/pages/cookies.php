<?php
require __DIR__ . '/../bootstrap.php';
$page = 'cookies';
$title = tp('cookies.title');
$description = tp('cookies.description');
require __DIR__ . '/../header.php';
?>
<section class="container section stack" style="padding-top: 72px; padding-bottom: 80px; gap: 24px">
  <p class="eyebrow"><?= t('cookies.eyebrow') ?></p>
  <h1 class="page-title"><?= t('cookies.h1') ?></h1>
  <p class="lead" style="max-width: 720px"><?= t('cookies.lead') ?></p>
  <div class="body" style="max-width: 880px">
    <script id="CookieDeclaration" src="https://consent.cookiebot.com/ba3ce9ea-0010-42fd-9f67-e8ef1a45d4a2/cd.js" type="text/javascript" async></script>
  </div>
</section>
<?php $showCta = false; require __DIR__ . '/../footer.php'; ?>
