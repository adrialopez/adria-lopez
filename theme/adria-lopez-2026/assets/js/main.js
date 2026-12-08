/* ============================================
   CkBoo DJ — main.js
   ============================================ */
(function () {
  'use strict';

  var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  // Header: solid background once the page scrolls.
  var header = document.getElementById('ck-top');
  if (header) {
    var onScroll = function () { header.classList.toggle('scrolled', window.scrollY > 40); };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }

  // Fade-up reveal (the CSS only hides these when JS is present).
  var fadeEls = document.querySelectorAll('.fade-up');
  if (fadeEls.length) {
    if ('IntersectionObserver' in window) {
      var fadeObserver = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add('visible');
            fadeObserver.unobserve(entry.target);
          }
        });
      }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
      fadeEls.forEach(function (el) { fadeObserver.observe(el); });
    } else {
      fadeEls.forEach(function (el) { el.classList.add('visible'); });
    }
  }

  // Hero video: no audio, loops. Paused for reduced motion and while off-screen.
  var heroVideo = document.getElementById('ck-hero-video');
  if (heroVideo) {
    heroVideo.muted = true;
    if (reduceMotion) {
      heroVideo.pause();
      heroVideo.removeAttribute('autoplay');
    } else {
      var playHero = function () {
        var p = heroVideo.play();
        if (p && p.catch) { p.catch(function () {}); }
      };
      if ('IntersectionObserver' in window) {
        new IntersectionObserver(function (entries) {
          entries.forEach(function (entry) {
            if (entry.isIntersecting) { playHero(); } else { heroVideo.pause(); }
          });
        }, { threshold: 0.05 }).observe(heroVideo);
      }
      // Low-power mode on some phones blocks autoplay until the first touch.
      ['touchstart', 'click'].forEach(function (evt) {
        document.addEventListener(evt, function () { if (heroVideo.paused) { playHero(); } }, { once: true, passive: true });
      });
    }
  }

  // Inner-page hero video (the template picks the clip at random before first paint).
  var pageVideo = document.getElementById('ck-page-video');
  if (pageVideo) {
    pageVideo.muted = true;
    if (reduceMotion) {
      pageVideo.pause();
      pageVideo.removeAttribute('autoplay');
    } else {
      var playPage = function () {
        var p = pageVideo.play();
        if (p && p.catch) { p.catch(function () {}); }
      };
      if ('IntersectionObserver' in window) {
        new IntersectionObserver(function (entries) {
          entries.forEach(function (entry) {
            if (entry.isIntersecting) { playPage(); } else { pageVideo.pause(); }
          });
        }, { threshold: 0.05 }).observe(pageVideo);
      }
      ['touchstart', 'click'].forEach(function (evt) {
        document.addEventListener(evt, function () { if (pageVideo.paused) { playPage(); } }, { once: true, passive: true });
      });
    }
  }

  // Mobile menu.
  var burger = document.getElementById('ck-burger');
  var nav = document.getElementById('ck-nav');
  if (burger && nav) {
    var closeMenu = function (returnFocus) {
      var wasOpen = nav.classList.contains('mobile-open');
      nav.classList.remove('mobile-open');
      burger.classList.remove('is-open');
      burger.setAttribute('aria-expanded', 'false');
      burger.setAttribute('aria-label', 'Open menu');
      document.body.classList.remove('menu-open');
      if (wasOpen && returnFocus === true) { burger.focus(); }
    };
    burger.addEventListener('click', function () {
      var open = nav.classList.toggle('mobile-open');
      burger.classList.toggle('is-open', open);
      burger.setAttribute('aria-expanded', String(open));
      burger.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
      document.body.classList.toggle('menu-open', open);
      if (open) {
        nav.querySelectorAll(':scope > a:not(.ck-pill)').forEach(function (link, i) {
          link.style.animationDelay = (0.05 + i * 0.07) + 's';
        });
        var first = nav.querySelector('a');
        if (first) { first.focus({ preventScroll: true }); }
      }
    });
    nav.querySelectorAll('a').forEach(function (link) { link.addEventListener('click', function () { closeMenu(false); }); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') { closeMenu(true); } });
    // Rotating the phone or resizing past the breakpoint must not leave the page locked.
    window.addEventListener('resize', function () { if (window.innerWidth >= 1280) { closeMenu(false); } });
  }

  // Bio photo slider.
  var bioSlides = document.getElementById('djBioSlides');
  var bioDots = document.getElementById('djBioDots');
  if (bioSlides && bioDots) {
    var slides = bioSlides.querySelectorAll('.ck-slide');
    var total = slides.length;
    var goTo = function (i) { bioSlides.scrollTo({ left: bioSlides.clientWidth * i, behavior: reduceMotion ? 'auto' : 'smooth' }); };
    var currentIndex = function () { return Math.round(bioSlides.scrollLeft / bioSlides.clientWidth); };

    slides.forEach(function (_, i) {
      var dot = document.createElement('button');
      dot.type = 'button';
      dot.setAttribute('aria-label', 'Foto ' + (i + 1));
      if (i === 0) { dot.classList.add('active'); }
      dot.addEventListener('click', function () { goTo(i); });
      bioDots.appendChild(dot);
    });
    var dots = bioDots.querySelectorAll('button');
    bioSlides.addEventListener('scroll', function () {
      var idx = currentIndex();
      dots.forEach(function (d, i) { d.classList.toggle('active', i === idx); });
    }, { passive: true });

    var prevBtn = document.getElementById('djBioPrev');
    var nextBtn = document.getElementById('djBioNext');
    if (prevBtn) { prevBtn.addEventListener('click', function () { goTo((currentIndex() - 1 + total) % total); }); }
    if (nextBtn) { nextBtn.addEventListener('click', function () { goTo((currentIndex() + 1) % total); }); }

    if (!reduceMotion && total > 1) {
      var autoplay = setInterval(function () { goTo((currentIndex() + 1) % total); }, 5000);
      var stop = function () { clearInterval(autoplay); };
      ['pointerdown', 'touchstart'].forEach(function (evt) { bioSlides.addEventListener(evt, stop, { once: true, passive: true }); });
      if (prevBtn) { prevBtn.addEventListener('click', stop); }
      if (nextBtn) { nextBtn.addEventListener('click', stop); }
    }
  }

  // Reviews: one quote at a time (all of them stay in the HTML without JS).
  var quotesWrap = document.getElementById('ck-quotes');
  var revDots = document.getElementById('ck-rev-dots');
  if (quotesWrap && revDots) {
    var quotes = quotesWrap.querySelectorAll('.ck-quote');
    if (quotes.length > 1) {
      var section = quotesWrap.closest('.ck-reviews');
      if (section) { section.classList.add('is-js'); }
      var current = 0;
      var timer;
      var show = function (i) {
        current = i;
        quotes.forEach(function (q, k) { q.classList.toggle('is-active', k === i); });
        revDots.querySelectorAll('button').forEach(function (d, k) { d.classList.toggle('active', k === i); });
      };
      quotes.forEach(function (_, i) {
        var d = document.createElement('button');
        d.type = 'button';
        d.setAttribute('aria-label', 'Reseña ' + (i + 1));
        d.addEventListener('click', function () { show(i); clearInterval(timer); });
        revDots.appendChild(d);
      });
      show(0);
      var start = function () { if (!reduceMotion) { clearInterval(timer); timer = setInterval(function () { show((current + 1) % quotes.length); }, 7000); } };
      start();
      // Don't change the quote while someone is reading it.
      quotesWrap.addEventListener('mouseenter', function () { clearInterval(timer); });
      quotesWrap.addEventListener('mouseleave', start);
    }
  }

  // Smooth scroll for in-page anchors (keeps clear of the fixed header).
  document.querySelectorAll('a[href^="#"]').forEach(function (link) {
    link.addEventListener('click', function (e) {
      var hash = link.getAttribute('href');
      if (!hash || hash === '#') { return; }
      var target = document.querySelector(hash);
      if (target) {
        e.preventDefault();
        var top = target.getBoundingClientRect().top + window.scrollY - 70;
        window.scrollTo({ top: top, behavior: reduceMotion ? 'auto' : 'smooth' });
      }
    });
  });
})();
