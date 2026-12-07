<?php
/** @var array $config  @var string $lang  @var string $page  @var string $title  @var string $description */
$other   = $lang === 'en' ? 'nl' : 'en';
$home    = route('home', $lang);
$nav = [
    'home'    => [t('nav.home'),    $home . '#approach'],
    'about'   => [t('nav.about'),   route('about', $lang)],
    'ai'      => [t('nav.ai'),      $home . '#ai'],
    'courses' => [t('nav.courses'), route('courses', 'nl')],
    'contact' => [t('nav.contact'), route('contact', $lang)],
];
$switchTo = route($page, $other) ?? route('home', $other);
$canonical = $config['site_url'] . route($page, $lang);
?><!doctype html>
<html lang="<?= e(tp('html_lang')) ?>">
<head>
<meta charset="utf-8">
<!-- Cookiebot: moet als eerste script in de head staan -->
<script id="Cookiebot" src="https://consent.cookiebot.com/uc.js" data-cbid="ba3ce9ea-0010-42fd-9f67-e8ef1a45d4a2" data-culture="<?= e(tp('cookiebot_culture')) ?>" data-blockingmode="auto" type="text/javascript"></script>
<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-MJKTJFK3');</script>
<!-- End Google Tag Manager -->
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?></title>
<meta name="description" content="<?= e($description) ?>">
<link rel="icon" href="/favicon.svg" type="image/svg+xml">
<link rel="icon" href="/favicon.ico" sizes="32x32">
<link rel="apple-touch-icon" href="/apple-touch-icon.png">
<link rel="canonical" href="<?= e($canonical) ?>">
<?php if (route($page, 'en') && route($page, 'nl')): ?>
<link rel="alternate" hreflang="en" href="<?= e($config['site_url'] . route($page, 'en')) ?>">
<link rel="alternate" hreflang="nl" href="<?= e($config['site_url'] . route($page, 'nl')) ?>">
<link rel="alternate" hreflang="x-default" href="<?= e($config['site_url'] . route($page, 'en')) ?>">
<?php endif; ?>
<meta property="og:type" content="website">
<meta property="og:locale" content="<?= e(tp('og_locale')) ?>">
<meta property="og:site_name" content="<?= e($config['site_name']) ?>">
<meta property="og:title" content="<?= e($title) ?>">
<meta property="og:description" content="<?= e($description) ?>">
<meta property="og:image" content="<?= e($config['site_url']) ?>/assets/img/claudio.jpg">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;700&family=Inter:wght@400;600&display=swap">
<script>document.documentElement.classList.add('js')</script>
<link rel="stylesheet" href="/assets/css/style.css?v=<?= filemtime(__DIR__ . '/../assets/css/style.css') ?>">
</head>
<body>
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-MJKTJFK3"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
<header class="site-header">
  <div class="container">
    <a class="brand" href="<?= e($home) ?>"><img class="brand-mark" src="/favicon.svg" alt="" width="32" height="32"><span><?= e($config['site_name']) ?></span></a>
    <button class="nav-toggle" type="button" aria-label="Menu" aria-expanded="false" aria-controls="site-menu"><span class="nav-toggle-bar" aria-hidden="true"></span></button>
    <div class="site-menu" id="site-menu">
    <nav class="nav" aria-label="<?= t('menu_label') ?>">
      <?php foreach ($nav as $key => [$label, $href]): ?>
        <a href="<?= e($href) ?>"<?= $key === $page ? ' aria-current="page"' : '' ?>><?= e($label) ?></a>
      <?php endforeach; ?>
    </nav>
    <span class="lang-switch" role="group" aria-label="<?= t('switch.label') ?>">
      <?php foreach (['en', 'nl'] as $code): ?>
        <?php if ($code === $lang): ?>
          <span aria-current="true"><?= t('switch.' . $code) ?></span>
        <?php else: ?>
          <a href="<?= e($switchTo) ?>" hreflang="<?= $code ?>" lang="<?= $code ?>"><?= t('switch.' . $code) ?></a>
        <?php endif; ?>
      <?php endforeach; ?>
    </span>
    </div>
  </div>
</header>
<main>
