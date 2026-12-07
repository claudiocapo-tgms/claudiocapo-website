// Sticky menu (glass), hamburgermenu op mobiel en "smokey" hero-tekst bij scrollen (alleen vanaf 768px).
(function () {
  var header = document.querySelector('.site-header');
  var hero = document.querySelector('.hero');
  var items = [].slice.call(document.querySelectorAll('.hero-text > *'));
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var mobile = window.matchMedia('(max-width: 767.98px)');
  var toggle = document.querySelector('.nav-toggle');
  var menu = document.getElementById('site-menu');
  var ticking = false;

  // Hamburgermenu: sluit bij klik op een link, buiten de header of op Escape.
  function setMenu(open, returnFocus) {
    if (!toggle || !menu) return;
    toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    menu.classList.toggle('is-open', open);
    if (!open && returnFocus) toggle.focus();
  }
  if (toggle && menu) {
    toggle.addEventListener('click', function () {
      setMenu(toggle.getAttribute('aria-expanded') !== 'true');
    });
    menu.addEventListener('click', function (e) {
      if (e.target.closest('a')) setMenu(false);
    });
    document.addEventListener('click', function (e) {
      if (!e.target.closest('.site-header')) setMenu(false);
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') setMenu(false, true);
    });
    var onChange = function () { if (!mobile.matches) setMenu(false); };
    if (mobile.addEventListener) mobile.addEventListener('change', onChange); else mobile.addListener(onChange);
  }

  function clamp(v) { return Math.min(Math.max(v, 0), 1); }

  function update() {
    ticking = false;
    var y = window.scrollY || 0;
    if (header) header.classList.toggle('is-scrolled', y > 8);
    if (!hero || !items.length) return;
    if (reduce || mobile.matches) { // geen smokey effect op mobiel of bij 'minder beweging'
      items.forEach(function (el) { el.style.opacity = ''; el.style.filter = ''; el.style.transform = ''; });
      return;
    }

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
