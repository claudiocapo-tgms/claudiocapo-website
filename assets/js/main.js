// Sticky menu (glass) en "smokey" hero-tekst bij scrollen.
(function () {
  var header = document.querySelector('.site-header');
  var hero = document.querySelector('.hero');
  var items = [].slice.call(document.querySelectorAll('.hero-text > *'));
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var ticking = false;

  function clamp(v) { return Math.min(Math.max(v, 0), 1); }

  function update() {
    ticking = false;
    var y = window.scrollY || 0;
    if (header) header.classList.toggle('is-scrolled', y > 8);
    if (reduce || !hero || !items.length) return;

    var p = clamp(y / (hero.offsetHeight * 0.95));
    items.forEach(function (el, i) {
      var q = clamp(p * 1.35 - i * 0.16); // elk blok lost iets later op, zoals rook
      if (q === 0) {
        el.style.opacity = '';
        el.style.filter = '';
        el.style.transform = '';
        return;
      }
      el.style.opacity = (1 - q).toFixed(3);
      el.style.filter = 'blur(' + (q * 16).toFixed(1) + 'px)';
      el.style.transform = 'translate3d(' + (q * 18).toFixed(1) + 'px,' + (-q * 48).toFixed(1) + 'px,0) scale(' + (1 + q * 0.04).toFixed(3) + ')';
    });
  }

  window.addEventListener('scroll', function () {
    if (!ticking) { ticking = true; requestAnimationFrame(update); }
  }, { passive: true });
  window.addEventListener('resize', update);
  update();
})();
