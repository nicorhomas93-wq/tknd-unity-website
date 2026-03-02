/**
 * TKND Website – Navigation (Mobile), sanfte Animationen, optional Akkordeon
 */
(function () {
  'use strict';

  var navToggle = document.querySelector('.nav-toggle');
  var navLinks = document.querySelector('#nav-links');
  if (navToggle && navLinks) {
    navToggle.addEventListener('click', function () {
      var open = navLinks.classList.toggle('is-open');
      navToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
      navToggle.textContent = open ? 'Schließen' : 'Menü';
    });
    document.addEventListener('click', function (e) {
      if (navLinks.classList.contains('is-open') && !navLinks.contains(e.target) && !navToggle.contains(e.target)) {
        navLinks.classList.remove('is-open');
        navToggle.setAttribute('aria-expanded', 'false');
        navToggle.textContent = 'Menü';
      }
    });
  }

  /* Sanftes Scrollen zu Anker (z. B. #main-content) */
  var hash = window.location.hash;
  if (hash) {
    var el = document.querySelector(hash);
    if (el) el.scrollIntoView({ behavior: 'smooth', block: 'start' });
  }

  /* Akkordeon für Elemente mit [data-accordion] */
  document.querySelectorAll('[data-accordion]').forEach(function (wrap) {
    var trigger = wrap.querySelector('[data-accordion-trigger]');
    var panel = wrap.querySelector('[data-accordion-panel]');
    if (!trigger || !panel) return;
    trigger.setAttribute('aria-expanded', 'false');
    trigger.setAttribute('aria-controls', panel.id || (panel.id = 'acc-' + Math.random().toString(36).slice(2)));
    panel.hidden = true;
    trigger.addEventListener('click', function () {
      var open = panel.hidden;
      panel.hidden = !open;
      trigger.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  });
})();
