/* Molar Bear Dental Studio – motion layer (styles in assets/motion.css)
   Scroll progress, hero word reveal, gold sparkles, stat counters,
   parallax, 3D card tilt and magnetic buttons. Does nothing for
   visitors who ask for reduced motion. */
(function () {
  var d = document, root = d.documentElement, w = window;
  var reduce = w.matchMedia && w.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var hero = d.querySelector('main > section:first-child');
  var h1 = hero && hero.querySelector('h1');
  function esc(s) { return s.replace(/&/g, '&amp;').replace(/</g, '&lt;'); }

  /* ---- Gold accent on the closing words of a plain hero headline (styling only, same text) ---- */
  if (h1 && h1.children.length === 0) {
    var hw = h1.textContent.trim().split(/\s+/);
    if (hw.length >= 3) {
      var n = hw.length >= 5 ? 2 : 1;
      h1.innerHTML = esc(hw.slice(0, -n).join(' ')) + ' <em class="lx-accent">' + esc(hw.slice(-n).join(' ')) + '</em>';
    }
  }

  if (reduce) return;
  var fine = w.matchMedia && w.matchMedia('(hover: hover) and (pointer: fine)').matches;
  var introDelay = root.classList.contains('pm-seen') ? 0 : 950;

  /* ---- Scroll progress bar ---- */
  var bar = d.createElement('div');
  bar.className = 'pm-progress';
  bar.setAttribute('aria-hidden', 'true');
  (d.querySelector('body > div') || d.body).appendChild(bar);

  /* ---- Hero headline: words slide up one by one ---- */
  if (h1 && h1.textContent.trim()) {
    /* Words keep the class of the element they came from (gold accent / script) */
    var tokens = [];
    Array.prototype.forEach.call(h1.childNodes, function (node) {
      var cls = node.nodeType === 1 ? node.className : '';
      (node.textContent || '').trim().split(/\s+/).forEach(function (word) {
        if (word) tokens.push({ word: word, cls: cls, br: false });
      });
      if (node.nodeType === 1 && node.tagName === 'BR' && tokens.length) tokens[tokens.length - 1].br = true;
    });
    h1.setAttribute('aria-label', h1.textContent.trim().replace(/\s+/g, ' '));
    h1.innerHTML = tokens.map(function (t, i) {
      return '<span class="pm-w" aria-hidden="true"><span' + (t.cls ? ' class="' + t.cls + '"' : '') +
        ' style="--d:' + (i * 0.075).toFixed(3) + 's">' + esc(t.word) + '</span></span>' + (t.br ? '<br/>' : ' ');
    }).join('');
    h1.classList.add('pm-split');
  }

  /* ---- Gold sparkles rising through the hero ---- */
  if (hero) {
    var sparks = d.createElement('div');
    sparks.className = 'pm-sparks';
    sparks.setAttribute('aria-hidden', 'true');
    var html = '';
    for (var i = 0; i < 18; i++) {
      html += '<i style="left:' + (Math.random() * 100).toFixed(1) + '%;--s:' + (2 + Math.random() * 3).toFixed(1) +
        'px;--t:' + (8 + Math.random() * 8).toFixed(1) + 's;--d:-' + (Math.random() * 14).toFixed(1) + 's"></i>';
    }
    sparks.innerHTML = html;
    hero.appendChild(sparks);
  }

  /* ---- Stat counters (5.0, 9,840+, 10+ …) ---- */
  var stats = [];
  d.querySelectorAll('main dl dd').forEach(function (dd) {
    var m = dd.textContent.trim().match(/^([\d,]+(?:\.(\d+))?)(.*)$/);
    if (!m) return;
    var target = parseFloat(m[1].replace(/,/g, ''));
    if (!isFinite(target) || target === 0) return;
    stats.push({ el: dd, target: target, dec: m[2] ? m[2].length : 0, comma: m[1].indexOf(',') > -1, suffix: m[3], final: dd.textContent });
    dd.style.fontVariantNumeric = 'tabular-nums';
  });
  function fmt(s, v) {
    var n = v.toFixed(s.dec);
    if (s.comma) n = n.replace(/\B(?=(\d{3})+(?!\d))/g, ',');
    return n + s.suffix;
  }
  function count(s) {
    var start = Date.now(), dur = 1800;
    s.el.textContent = fmt(s, 0);
    /* Safety net: if frames are paused (e.g. background tab), the real figure still lands */
    setTimeout(function () { s.el.textContent = s.final; }, dur + 400);
    function step() {
      var p = Math.min(1, (Date.now() - start) / dur);
      var e = 1 - Math.pow(2, -10 * p); // ease-out expo
      s.el.textContent = p < 1 ? fmt(s, s.target * e) : s.final;
      if (p < 1) requestAnimationFrame(step);
    }
    requestAnimationFrame(step);
  }
  if (stats.length && 'IntersectionObserver' in w) {
    var so = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (!en.isIntersecting) return;
        so.unobserve(en.target);
        stats.forEach(function (s) {
          if (s.el !== en.target) return;
          var inHero = hero && hero.contains(s.el);
          setTimeout(function () { count(s); }, inHero ? introDelay + 900 : 150);
        });
      });
    }, { threshold: 0.6 });
    stats.forEach(function (s) { so.observe(s.el); });
  }

  /* ---- Parallax on floating product renders ---- */
  var floats = [];
  d.querySelectorAll('img.mb-float').forEach(function (img) {
    var box = img.parentElement;
    box.classList.add('pm-parallax');
    floats.push({ box: box, mx: 0, my: 0, sy: 0 });
  });
  function paint(f) { f.box.style.translate = (f.mx).toFixed(1) + 'px ' + (f.my + f.sy).toFixed(1) + 'px'; }
  if (fine) {
    floats.forEach(function (f) {
      var section = f.box.closest('section') || f.box;
      section.addEventListener('mousemove', function (e) {
        var r = section.getBoundingClientRect();
        f.mx = ((e.clientX - r.left) / r.width - 0.5) * -28;
        f.my = ((e.clientY - r.top) / r.height - 0.5) * -22;
        paint(f);
      });
      section.addEventListener('mouseleave', function () { f.mx = 0; f.my = 0; paint(f); });
    });
  }

  /* ---- One scroll loop: progress bar + scroll parallax ---- */
  var ticking = false;
  function onScroll() {
    if (ticking) return;
    ticking = true;
    requestAnimationFrame(function () {
      ticking = false;
      var max = root.scrollHeight - w.innerHeight;
      bar.style.transform = 'scaleX(' + (max > 0 ? Math.min(1, w.scrollY / max) : 0) + ')';
      var vh = w.innerHeight;
      floats.forEach(function (f) {
        var r = f.box.getBoundingClientRect();
        if (r.bottom < -100 || r.top > vh + 100) return;
        f.sy = ((r.top + r.height / 2) - vh / 2) * -0.07;
        paint(f);
      });
    });
  }
  w.addEventListener('scroll', onScroll, { passive: true });
  w.addEventListener('resize', onScroll);
  onScroll();

  if (!fine) return; /* tilt and magnetic effects are for mouse users only */

  /* ---- 3D tilt + glare on cards ---- */
  d.querySelectorAll('.mb-tile').forEach(function (tile) {
    tile.addEventListener('mousemove', function (e) {
      if (tile.classList.contains('pm-reveal') && !tile.classList.contains('pm-in')) return;
      var r = tile.getBoundingClientRect();
      var px = (e.clientX - r.left) / r.width, py = (e.clientY - r.top) / r.height;
      var amp = Math.min(1, 420 / r.width);
      tile.classList.add('is-tilting');
      tile.style.setProperty('--mx', (px * 100).toFixed(1) + '%');
      tile.style.setProperty('--my', (py * 100).toFixed(1) + '%');
      tile.style.transform = 'perspective(1100px) rotateX(' + ((0.5 - py) * 8 * amp).toFixed(2) + 'deg) rotateY(' +
        ((px - 0.5) * 10 * amp).toFixed(2) + 'deg) translateY(-6px)';
    });
    tile.addEventListener('mouseleave', function () {
      tile.classList.remove('is-tilting');
      tile.style.transform = '';
    });
  });

  /* ---- Magnetic buttons ---- */
  d.querySelectorAll('.pm-btn, .mb-btn').forEach(function (btn) {
    btn.classList.add('pm-magnet');
    btn.addEventListener('mousemove', function (e) {
      var r = btn.getBoundingClientRect();
      var x = (e.clientX - r.left - r.width / 2) * 0.22, y = (e.clientY - r.top - r.height / 2) * 0.35;
      btn.style.translate = Math.max(-10, Math.min(10, x)).toFixed(1) + 'px ' + Math.max(-8, Math.min(8, y)).toFixed(1) + 'px';
    });
    btn.addEventListener('mouseleave', function () { btn.style.translate = ''; });
  });
})();
