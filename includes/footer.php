<?php /** @var array $config  @var bool $showCta */ ?>
</main>
<footer class="site-footer">
  <div class="container">
    <?php if ($showCta ?? true): ?>
    <div class="cta-row">
      <div>
        <h2>Zin om eens van gedachten te wisselen?</h2>
        <p class="lead">Over digitale projecten, de cursus of hoe je AI zinvol inzet in je team. Stuur me gerust een bericht.</p>
      </div>
      <div class="buttons">
        <a class="btn btn-primary" href="contact.php">Stuur een bericht</a>
        <a class="btn btn-outline" href="<?= e($config['linkedin']) ?>">LinkedIn</a>
      </div>
    </div>
    <?php endif; ?>
    <p class="legal">&copy; <?= date('Y') ?> <?= e($config['site_name']) ?> &middot; <a href="cookies.php">Cookiebeleid</a></p>
  </div>
</footer>
<script src="assets/js/main.js?v=<?= filemtime(__DIR__ . '/../assets/js/main.js') ?>" defer></script>
</body>
</html>
