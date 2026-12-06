<?php
require __DIR__ . '/includes/bootstrap.php';
$page = 'cookies';
$title = 'Cookiebeleid | Claudio Capodifoglia';
$description = 'Welke cookies deze website gebruikt, waarvoor en hoe je je toestemming aanpast.';
require __DIR__ . '/includes/header.php';
?>
<section class="container section stack" style="padding-top: 72px; padding-bottom: 80px; gap: 24px">
  <p class="eyebrow">Cookiebeleid</p>
  <h1 class="page-title">Cookies op deze website.</h1>
  <p class="lead" style="max-width: 720px">Hieronder zie je welke cookies deze website gebruikt en waarvoor. Je kunt je keuze op elk moment aanpassen of intrekken.</p>
  <div class="body" style="max-width: 880px">
    <script id="CookieDeclaration" src="https://consent.cookiebot.com/ba3ce9ea-0010-42fd-9f67-e8ef1a45d4a2/cd.js" type="text/javascript" async></script>
  </div>
</section>
<?php $showCta = false; require __DIR__ . '/includes/footer.php'; ?>
