// FROST front-end behaviour: loader (real progress), nav, mobile menu, snow, copy IP, lightbox.
(function () {
  'use strict';

  // --- Loader: progress follows real resource loading, not a fake timer ---
  var loader = document.getElementById('loader');
  var fill = document.getElementById('loader-fill');
  var num = document.getElementById('loader-num');
  var imgs = Array.prototype.slice.call(document.images);
  var total = imgs.length + 1; // +1 for the window load event
  var done = 0;
  function setProgress(n) {
    var pct = Math.min(100, Math.round(n));
    if (fill) fill.style.width = pct + '%';
    if (num) num.textContent = pct;
  }
  function tick() { done++; setProgress((done / total) * 100); if (done >= total) hideLoader(); }
  function hideLoader() {
    if (!loader || loader.classList.contains('done')) return;
    setProgress(100);
    setTimeout(function () { loader.classList.add('done'); }, 150);
  }
  imgs.forEach(function (img) {
    if (img.complete) tick();
    else { img.addEventListener('load', tick); img.addEventListener('error', tick); }
  });
  if (document.readyState === 'complete') tick();
  else window.addEventListener('load', tick);
  // Safety: never leave the loader stuck if an image request hangs
  setTimeout(hideLoader, 6000);

  // --- Navbar background on scroll ---
  var nav = document.getElementById('nav');
  function onScroll() { if (nav) nav.classList.toggle('scrolled', window.scrollY > 40); }
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  // --- Mobile menu ---
  var btn = document.getElementById('menu-btn');
  var links = document.getElementById('nav-links');
  if (btn && links) {
    btn.addEventListener('click', function () {
      var open = links.classList.toggle('open');
      btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  }

  // --- Copy server IP ---
  document.querySelectorAll('.copy-ip').forEach(function (b) {
    b.addEventListener('click', function () {
      var v = b.getAttribute('data-copy') || '';
      var done = function () { var old = b.textContent; b.textContent = 'OK'; setTimeout(function () { b.textContent = old; }, 1400); };
      if (navigator.clipboard) navigator.clipboard.writeText(v).then(done).catch(function () {});
    });
  });

  // --- Lightbox for gallery ---
  var lb = document.getElementById('lightbox');
  if (lb) {
    var lbImg = lb.querySelector('img');
    document.querySelectorAll('.thumb-btn').forEach(function (t) {
      t.addEventListener('click', function () { lbImg.src = t.getAttribute('data-full'); lbImg.alt = t.getAttribute('data-cap') || ''; lb.hidden = false; });
    });
    lb.addEventListener('click', function (ev) { if (ev.target !== lbImg) { lb.hidden = true; lbImg.src = ''; } });
    document.addEventListener('keydown', function (ev) { if (ev.key === 'Escape') { lb.hidden = true; lbImg.src = ''; } });
  }

  // --- Snow: light, paused when hidden, off for reduced motion ---
  var canvas = document.getElementById('snow');
  var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (canvas && !reduce && canvas.getContext) {
    var ctx = canvas.getContext('2d');
    var flakes = [];
    var count = window.innerWidth < 720 ? 25 : 45;
    var raf = null;
    function resize() { canvas.width = window.innerWidth; canvas.height = window.innerHeight; }
    resize();
    window.addEventListener('resize', resize);
    for (var i = 0; i < count; i++) flakes.push(spawn(true));
    function spawn(initial) {
      return { x: Math.random() * canvas.width, y: initial ? Math.random() * canvas.height : -10,
               r: Math.random() * 1.6 + 0.5, v: Math.random() * 0.4 + 0.2, d: Math.random() * Math.PI * 2 };
    }
    function frame() {
      ctx.clearRect(0, 0, canvas.width, canvas.height);
      ctx.fillStyle = 'rgba(230,220,255,0.7)';
      for (var i = 0; i < flakes.length; i++) {
        var f = flakes[i];
        f.y += f.v; f.d += 0.01; f.x += Math.sin(f.d) * 0.3;
        if (f.y > canvas.height + 5) flakes[i] = spawn(false);
        ctx.beginPath(); ctx.arc(f.x, f.y, f.r, 0, Math.PI * 2); ctx.fill();
      }
      raf = requestAnimationFrame(frame);
    }
    document.addEventListener('visibilitychange', function () {
      if (document.hidden) { cancelAnimationFrame(raf); raf = null; }
      else if (!raf) raf = requestAnimationFrame(frame);
    });
    raf = requestAnimationFrame(frame);
  }
})();
