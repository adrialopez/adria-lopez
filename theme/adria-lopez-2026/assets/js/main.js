/* ============================================
   Adrià López — main.js
   ============================================ */
(function () {
  'use strict';

  var es = document.documentElement.lang.indexOf('es') === 0;
  var openLabel = es ? 'Abrir menú' : 'Open menu';
  var closeLabel = es ? 'Cerrar menú' : 'Close menu';
  var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  // Header: solid background once the page scrolls.
  var header = document.getElementById('ck-top');
  if (header) {
    var onScroll = function () { header.classList.toggle('scrolled', window.scrollY > 40); };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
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
      burger.setAttribute('aria-label', openLabel);
      document.body.classList.remove('menu-open');
      if (wasOpen && returnFocus === true) { burger.focus(); }
    };
    burger.addEventListener('click', function () {
      var open = nav.classList.toggle('mobile-open');
      burger.classList.toggle('is-open', open);
      burger.setAttribute('aria-expanded', String(open));
      burger.setAttribute('aria-label', open ? closeLabel : openLabel);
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

  // Menú: marca la sección que se está viendo.
  var navLinks = document.querySelectorAll('#ck-nav a[href^="#"]');
  if (navLinks.length && 'IntersectionObserver' in window) {
    var spy = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) { return; }
        navLinks.forEach(function (a) {
          if (a.getAttribute('href') === '#' + entry.target.id) { a.setAttribute('aria-current', 'true'); } else { a.removeAttribute('aria-current'); }
        });
      });
    }, { rootMargin: '-45% 0px -50% 0px' });
    document.querySelectorAll('section[id]').forEach(function (s) { spy.observe(s); });
  }

  // El cambio de idioma conserva la sección.
  var langLink = document.querySelector('.al-lang');
  if (langLink) { langLink.addEventListener('click', function () { if (location.hash) { langLink.href = langLink.href.split('#')[0] + location.hash; } }); }

  // Smooth scroll for in-page anchors (keeps clear of the fixed header).
  document.querySelectorAll('a[href^="#"]').forEach(function (link) {
    link.addEventListener('click', function (e) {
      var hash = link.getAttribute('href');
      if (!hash || hash === '#') { return; }
      if (hash === '#top') { e.preventDefault(); window.scrollTo({ top: 0, behavior: reduceMotion ? 'auto' : 'smooth' }); return; }
      var target = document.querySelector(hash);
      if (target) {
        e.preventDefault();
        var top = target.getBoundingClientRect().top + window.scrollY - 70;
        window.scrollTo({ top: top, behavior: reduceMotion ? 'auto' : 'smooth' });
      }
    });
  });
})();
