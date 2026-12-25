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

  // Scroll Progress (GPU-composited) & Back-to-top — rAF throttled
  var scrollProgress = document.getElementById('scrollProgress');
  var backToTop = document.getElementById('backToTop');
  var scrollTicking = false;

  function updateScrollUI() {
    scrollTicking = false;
    var top = window.scrollY || document.documentElement.scrollTop;
    var docH = document.documentElement.scrollHeight - window.innerHeight;
    if (scrollProgress && docH > 0) {
      var ratio = Math.min(1, Math.max(0, top / docH));
      scrollProgress.style.transform = 'scaleX(' + ratio.toFixed(4) + ')';
    }
    if (backToTop) backToTop.classList.toggle('is-visible', top > 400);
  }

  window.addEventListener('scroll', function () {
    if (!scrollTicking) {
      scrollTicking = true;
      requestAnimationFrame(updateScrollUI);
    }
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

  var prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var saveData = navigator.connection && navigator.connection.saveData;

  // Deferred Hero Video Loader (faster initial load + pauses off-screen)
  var heroVideo = document.querySelector('.hero-video[data-src]');
  var heroSection = document.querySelector('.hero-editorial');
  var heroVisible = true;

  if (heroVideo && !prefersReducedMotion && !saveData) {
    function loadHeroVideo() {
      var src = heroVideo.getAttribute('data-src');
      if (!src || heroVideo.getAttribute('src')) return;
      heroVideo.setAttribute('src', src);
      heroVideo.preload = 'auto';
      heroVideo.addEventListener('canplay', function () {
        heroVideo.classList.add('is-ready');
      }, { once: true });
      heroVideo.load();
      var playPromise = heroVideo.play();
      if (playPromise && typeof playPromise.catch === 'function') {
        playPromise.catch(function () {});
      }
    }

    if (document.readyState === 'complete') {
      loadHeroVideo();
    } else {
      window.addEventListener('load', function () {
        if ('requestIdleCallback' in window) {
          requestIdleCallback(loadHeroVideo, { timeout: 1000 });
        } else {
          setTimeout(loadHeroVideo, 150);
        }
      }, { once: true });
    }
  }

  // Optimized Molecular Canvas (pauses when off-screen or tab hidden)
  var canvas = document.getElementById('heroMolecularCanvas');
  if (canvas && !prefersReducedMotion) {
    var ctx = canvas.getContext('2d');
    var nodes = [];
    var palette = ['#1CA8F6', '#2AB800', '#E84E0F'];
    var w = 0, h = 0, rafId = 0, running = false, resizeTimer = 0;
    var maxDistSq = 135 * 135;

    function size() {
      w = canvas.width = canvas.offsetWidth;
      h = canvas.height = canvas.offsetHeight;
    }

    function seed() {
      nodes = [];
      var count = Math.min(34, Math.max(12, Math.floor((w * h) / 36000)));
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
      if (!running) return;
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
          var dx = n.x - m.x;
          var dy = n.y - m.y;
          var dSq = dx * dx + dy * dy;
          if (dSq < maxDistSq) {
            ctx.beginPath();
            ctx.moveTo(n.x, n.y);
            ctx.lineTo(m.x, m.y);
            ctx.strokeStyle = '#38BDF8';
            ctx.globalAlpha = (1 - Math.sqrt(dSq) / 135) * 0.16;
            ctx.lineWidth = 0.8;
            ctx.stroke();
          }
        }
      }
      ctx.globalAlpha = 1;
      rafId = requestAnimationFrame(loop);
    }

    function syncPlayback() {
      var shouldRun = heroVisible && !document.hidden;
      if (shouldRun && !running) {
        running = true;
        rafId = requestAnimationFrame(loop);
      } else if (!shouldRun && running) {
        running = false;
        if (rafId) cancelAnimationFrame(rafId);
      }
      if (heroVideo && heroVideo.getAttribute('src')) {
        if (shouldRun) {
          var p = heroVideo.play();
          if (p && typeof p.catch === 'function') p.catch(function () {});
        } else {
          heroVideo.pause();
        }
      }
    }

    size();
    seed();
    syncPlayback();

    window.addEventListener('resize', function () {
      clearTimeout(resizeTimer);
      resizeTimer = setTimeout(function () { size(); seed(); }, 150);
    }, { passive: true });

    document.addEventListener('visibilitychange', syncPlayback);

    if ('IntersectionObserver' in window && heroSection) {
      var heroObs = new IntersectionObserver(function (entries) {
        heroVisible = entries[0].isIntersecting;
        syncPlayback();
      }, { threshold: 0.05 });
      heroObs.observe(heroSection);
    }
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
