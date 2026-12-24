/**
 * MedChem Laboratory — Editorial UI, Theme Engine & Molecular Canvas
 */
(function () {
  'use strict';

  // Theme Toggle
  var themeToggle = document.getElementById('themeToggle');
  if (themeToggle) {
    themeToggle.addEventListener('click', function () {
      var current = document.documentElement.getAttribute('data-theme') || 'light';
      var next = current === 'dark' ? 'light' : 'dark';
      document.documentElement.setAttribute('data-theme', next);
      try { localStorage.setItem('medchem-theme', next); } catch (e) {}
    });
  }

  // Mobile Drawer
  var mobileBtn = document.getElementById('mobileMenuBtn');
  var mobileDrawer = document.getElementById('mobileDrawer');
  var mobileClose = document.getElementById('mobileDrawerClose');
  var mobileBackdrop = document.getElementById('mobileDrawerBackdrop');

  function setDrawer(open) {
    if (!mobileDrawer) return;
    mobileDrawer.classList.toggle('is-open', open);
    mobileDrawer.setAttribute('aria-hidden', open ? 'false' : 'true');
    if (mobileBtn) mobileBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
    document.body.style.overflow = open ? 'hidden' : '';
  }

  if (mobileBtn) mobileBtn.addEventListener('click', function () { setDrawer(true); });
  if (mobileClose) mobileClose.addEventListener('click', function () { setDrawer(false); });
  if (mobileBackdrop) mobileBackdrop.addEventListener('click', function () { setDrawer(false); });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape') setDrawer(false); });

  // Scroll Progress & Back-to-top
  var scrollProgress = document.getElementById('scrollProgress');
  var backToTop = document.getElementById('backToTop');
  window.addEventListener('scroll', function () {
    var top = window.scrollY || document.documentElement.scrollTop;
    var docH = document.documentElement.scrollHeight - window.innerHeight;
    if (scrollProgress && docH > 0) scrollProgress.style.width = Math.min(100, (top / docH) * 100) + '%';
    if (backToTop) backToTop.classList.toggle('is-visible', top > 400);
  }, { passive: true });

  if (backToTop) {
    backToTop.addEventListener('click', function () {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }

  // Scroll Reveal
  var reveals = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window && reveals.length) {
    var obs = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-revealed');
          obs.unobserve(entry.target);
        }
      });
    }, { threshold: 0.1 });
    reveals.forEach(function (el) { obs.observe(el); });
  } else {
    reveals.forEach(function (el) { el.classList.add('is-revealed'); });
  }

  // Subtle Champagne & Sage Molecular Canvas (Hero ambient backdrop)
  var canvas = document.getElementById('heroMolecularCanvas');
  if (canvas) {
    var ctx = canvas.getContext('2d');
    var nodes = [];
    var palette = ['#1CA8F6', '#2AB800', '#E84E0F'];
    var w = 0, h = 0;

    function size() {
      w = canvas.width = canvas.offsetWidth;
      h = canvas.height = canvas.offsetHeight;
    }

    function seed() {
      nodes = [];
      var count = Math.min(40, Math.max(16, Math.floor((w * h) / 30000)));
      for (var i = 0; i < count; i++) {
        nodes.push({
          x: Math.random() * w,
          y: Math.random() * h,
          vx: (Math.random() - 0.5) * 0.35,
          vy: (Math.random() - 0.5) * 0.35,
          r: Math.random() * 2 + 1,
          c: palette[i % palette.length]
        });
      }
    }

    function loop() {
      ctx.clearRect(0, 0, w, h);
      for (var i = 0; i < nodes.length; i++) {
        var n = nodes[i];
        n.x += n.vx; n.y += n.vy;
        if (n.x < 0 || n.x > w) n.vx *= -1;
        if (n.y < 0 || n.y > h) n.vy *= -1;
        ctx.beginPath();
        ctx.arc(n.x, n.y, n.r, 0, Math.PI * 2);
        ctx.fillStyle = n.c;
        ctx.globalAlpha = 0.55;
        ctx.fill();
        for (var j = i + 1; j < nodes.length; j++) {
          var m = nodes[j];
          var d = Math.hypot(n.x - m.x, n.y - m.y);
          if (d < 135) {
            ctx.beginPath();
            ctx.moveTo(n.x, n.y);
            ctx.lineTo(m.x, m.y);
            ctx.strokeStyle = '#38BDF8';
            ctx.globalAlpha = (1 - d / 135) * 0.16;
            ctx.lineWidth = 0.8;
            ctx.stroke();
          }
        }
      }
      ctx.globalAlpha = 1;
      requestAnimationFrame(loop);
    }

    size(); seed(); loop();
    window.addEventListener('resize', function () { size(); seed(); });
  }

  // Division Filter & Search (Services Page + Home Quick Switcher)
  var filterBtns = document.querySelectorAll('[data-filter-division]');
  var searchInput = document.getElementById('serviceSearch');
  var specItems = document.querySelectorAll('[data-service-card]');

  function filterSpecs() {
    if (!specItems.length) return;
    var active = document.querySelector('[data-filter-division].is-active');
    var div = active ? active.getAttribute('data-filter-division') : 'all';
    var q = searchInput ? searchInput.value.trim().toLowerCase() : '';
    specItems.forEach(function (item) {
      var matchDiv = div === 'all' || item.getAttribute('data-division') === div;
      var matchQ = !q || item.textContent.toLowerCase().indexOf(q) !== -1;
      item.style.display = (matchDiv && matchQ) ? '' : 'none';
    });
  }

  filterBtns.forEach(function (btn) {
    btn.addEventListener('click', function () {
      filterBtns.forEach(function (b) { b.classList.remove('is-active'); });
      btn.classList.add('is-active');
      filterSpecs();
    });
  });

  if (searchInput) searchInput.addEventListener('input', filterSpecs);
})();
