/* Molar Bear Dental Studio – shared behaviour (header menus, scroll effects, form demo) */
(function () {
  var doc = document;
  var header = doc.getElementById('pm-header');
  var mega = doc.getElementById('pm-mega');
  var drawer = doc.getElementById('pm-drawer');
  var megaBtn = doc.querySelector('[data-pm-mega]');
  var drawerBtn = doc.querySelector('[data-pm-drawer]');

  /* ---- Treatments mega menu ---- */
  function setMega(open) {
    if (!mega || !megaBtn) return;
    if (open) { mega.hidden = false; requestAnimationFrame(function () { mega.classList.add('is-open'); }); }
    else { mega.classList.remove('is-open'); setTimeout(function () { if (!mega.classList.contains('is-open')) mega.hidden = true; }, 250); }
    megaBtn.setAttribute('aria-expanded', open);
    header.classList.toggle('is-mega', open);
  }
  /* Opens on hover (and keyboard focus). Clicking "Treatments" goes to treatments.php. */
  if (megaBtn && mega) {
    var closeTimer = null;
    var isOpen = function () { return megaBtn.getAttribute('aria-expanded') === 'true'; };
    var openSoon = function () { clearTimeout(closeTimer); if (!isOpen() && !megaBtn.dataset.pmHold) setMega(true); };
    var closeSoon = function () { clearTimeout(closeTimer); closeTimer = setTimeout(function () { setMega(false); }, 220); };
    [megaBtn, mega].forEach(function (el) {
      el.addEventListener('mouseenter', openSoon);
      el.addEventListener('mouseleave', closeSoon);
    });
    megaBtn.addEventListener('focus', openSoon);
    mega.addEventListener('focusout', function (e) {
      if (!mega.contains(e.relatedTarget) && e.relatedTarget !== megaBtn) closeSoon();
    });
    megaBtn.addEventListener('blur', function (e) {
      if (!mega.contains(e.relatedTarget)) closeSoon();
    });
    doc.addEventListener('click', function (e) {
      if (isOpen() && !mega.contains(e.target) && e.target !== megaBtn) setMega(false);
    });
  }

  /* ---- Mobile drawer ---- */
  function setDrawer(open) {
    if (!drawer) return;
    if (open) { drawer.hidden = false; requestAnimationFrame(function () { drawer.classList.add('is-open'); }); }
    else { drawer.classList.remove('is-open'); setTimeout(function () { if (!drawer.classList.contains('is-open')) drawer.hidden = true; }, 350); }
    drawerBtn && drawerBtn.setAttribute('aria-expanded', open);
    doc.documentElement.classList.toggle('pm-lock', open);
    if (open) { var c = drawer.querySelector('.pm-drawer__close'); c && c.focus(); }
    else if (drawerBtn) drawerBtn.focus();
  }
  drawerBtn && drawerBtn.addEventListener('click', function () { setDrawer(true); });
  doc.querySelectorAll('[data-pm-close]').forEach(function (el) {
    el.addEventListener('click', function () { setDrawer(false); });
  });

  doc.addEventListener('keydown', function (e) {
    if (e.key !== 'Escape') return;
    if (megaBtn && megaBtn.getAttribute('aria-expanded') === 'true') { var back = mega.contains(doc.activeElement); megaBtn.dataset.pmHold = '1'; if (back) megaBtn.focus(); setMega(false); setTimeout(function () { delete megaBtn.dataset.pmHold; }, 50); }
    if (drawer && !drawer.hidden) setDrawer(false);
  });

  /* ---- Header state on scroll ---- */
  function onScroll() {
    var y = window.scrollY || window.pageYOffset;
    header && header.classList.toggle('is-scrolled', y > 24);
    doc.documentElement.classList.toggle('pm-past-hero', y > 600);
  }
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  /* ---- Back to top ---- */
  doc.querySelectorAll('[data-pm-top]').forEach(function (a) {
    a.addEventListener('click', function (e) { e.preventDefault(); window.scrollTo({ top: 0, behavior: 'smooth' }); });
  });

  /* ---- Reveal on scroll ---- */
  var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (!reduce && 'IntersectionObserver' in window) {
    var targets = [];
    doc.querySelectorAll(
      'main > section:not(:first-child) > .container-fluid > *, .lx-cta, .pm-footer__grid > *'
    ).forEach(function (el) {
      /* A grid of cards reveals card by card rather than as one block */
      var cards = Array.prototype.filter.call(el.children, function (c) { return c.classList.contains('mb-tile'); });
      if (cards.length > 1) targets.push.apply(targets, cards);
      else targets.push(el);
    });
    var io = new IntersectionObserver(function (entries) {
      var batch = 0;
      entries.forEach(function (en) {
        if (!en.isIntersecting) return;
        var t = en.target;
        t.style.transitionDelay = Math.min(batch++, 5) * 110 + 'ms';
        t.classList.add('pm-in');
        io.unobserve(t);
        setTimeout(function () { t.style.transitionDelay = ''; }, 1800);
      });
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });
    targets.forEach(function (el) {
      el.classList.add('pm-reveal');
      io.observe(el);
    });
  }

  /* ---- Contact + appointment forms ----
     No server mail handler yet, so a valid form opens WhatsApp with the details
     filled in, addressed to the clinic. Then the thank-you panel is shown. */
  var CLINIC_WA = '919665235716';

  /* Dates: not in the past, and not on Sunday (clinic closed) */
  doc.querySelectorAll('input[type="date"][data-pm-nosunday]').forEach(function (inp) {
    var t = new Date(), pad = function (n) { return (n < 10 ? '0' : '') + n; };
    inp.min = t.getFullYear() + '-' + pad(t.getMonth() + 1) + '-' + pad(t.getDate());
    inp.addEventListener('input', function () {
      var d = inp.value ? new Date(inp.value + 'T12:00:00') : null;
      inp.setCustomValidity(d && d.getDay() === 0 ? 'The clinic is closed on Sundays. Please choose Monday to Saturday.' : '');
    });
  });

  doc.querySelectorAll('form[data-pm-wa]').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      if (!form.checkValidity()) { form.classList.add('was-validated'); form.reportValidity(); return; }
      var lines = ['*' + form.getAttribute('data-pm-wa') + '*'];
      form.querySelectorAll('input, select, textarea').forEach(function (el) {
        var v = (el.value || '').trim();
        if (!v || !el.name) return;
        if (el.type === 'date') {
          var d = new Date(v + 'T12:00:00');
          v = d.toLocaleDateString('en-IN', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
        }
        lines.push(el.name + ': ' + v);
      });
      window.open('https://wa.me/' + CLINIC_WA + '?text=' + encodeURIComponent(lines.join('\n')), '_blank', 'noopener');
      var box = form.closest('.lx-formcard') || doc;
      var w = box.querySelector('.x-writing'), s = box.querySelector('.x-sent');
      if (w && s) { w.hidden = true; s.hidden = false; s.scrollIntoView({ block: 'center', behavior: 'smooth' }); }
      form.reset();
    });
  });
})();
