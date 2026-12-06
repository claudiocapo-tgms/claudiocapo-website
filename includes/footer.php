<?php /** @var array $config  @var string $lang  @var bool $showCta */ ?>
</main>
<footer class="site-footer">
  <div class="container">
    <?php if ($showCta ?? true): ?>
    <div class="cta-row">
      <div>
        <h2><?= t('footer.cta_title') ?></h2>
        <p class="lead"><?= t('footer.cta_body') ?></p>
      </div>
      <div class="buttons">
        <a class="btn btn-primary" href="<?= e(route('contact', $lang)) ?>"><?= t('footer.cta_btn') ?></a>
        <a class="btn btn-outline" href="<?= e($config['linkedin']) ?>"><?= t('footer.linkedin') ?></a>
      </div>
    </div>
    <?php endif; ?>
    <p class="legal">&copy; <?= date('Y') ?> <?= e($config['site_name']) ?> &middot; <a href="<?= e(route('cookies', $lang)) ?>"><?= t('footer.cookies') ?></a></p>
  </div>
</footer>
<script src="/assets/js/main.js?v=<?= filemtime(__DIR__ . '/../assets/js/main.js') ?>" defer></script>
</body>
</html>
