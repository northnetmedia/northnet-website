/* Northnet — progressive enhancement only. The site works without JavaScript. */
(function () {
  'use strict';

  // Header shadow on scroll
  var header = document.querySelector('[data-header]');
  if (header) {
    var onScroll = function () { header.classList.toggle('is-scrolled', window.scrollY > 8); };
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
  }

  // Mobile navigation
  var toggle = document.querySelector('[data-nav-toggle]');
  var nav = document.querySelector('[data-nav]');
  if (toggle && nav) {
    var setOpen = function (open) {
      toggle.setAttribute('aria-expanded', String(open));
      nav.classList.toggle('is-open', open);
      document.body.classList.toggle('nav-open', open);
    };
    toggle.addEventListener('click', function () { setOpen(toggle.getAttribute('aria-expanded') !== 'true'); });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && nav.classList.contains('is-open')) { setOpen(false); toggle.focus(); }
    });
    window.matchMedia('(min-width: 1025px)').addEventListener('change', function (mq) { if (mq.matches) setOpen(false); });
  }

  // Submenu toggles (keyboard + touch)
  document.querySelectorAll('[data-sub-toggle]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var item = btn.closest('.has-sub');
      var open = !item.classList.contains('is-open');
      item.classList.toggle('is-open', open);
      btn.setAttribute('aria-expanded', String(open));
    });
  });
  document.addEventListener('keydown', function (e) {
    if (e.key !== 'Escape') return;
    document.querySelectorAll('.has-sub.is-open').forEach(function (item) {
      item.classList.remove('is-open');
      var b = item.querySelector('[data-sub-toggle]');
      if (b) b.setAttribute('aria-expanded', 'false');
    });
  });

  // First-touch attribution: remember UTM params + referrer for the session, attach to lead forms
  try {
    var params = new URLSearchParams(location.search);
    var utm = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content', 'gclid']
      .filter(function (k) { return params.get(k); })
      .map(function (k) { return k + '=' + params.get(k); }).join('&');
    if (utm && !sessionStorage.getItem('nn_utm')) sessionStorage.setItem('nn_utm', utm);
    if (!sessionStorage.getItem('nn_ref')) {
      var ref = document.referrer && document.referrer.indexOf(location.host) === -1 ? document.referrer : '';
      sessionStorage.setItem('nn_ref', ref || '(direct)');
      sessionStorage.setItem('nn_landing', location.pathname);
    }
    document.querySelectorAll('[data-utm]').forEach(function (el) { el.value = sessionStorage.getItem('nn_utm') || ''; });
    document.querySelectorAll('[data-referrer]').forEach(function (el) {
      el.value = (sessionStorage.getItem('nn_ref') || '') + ' | landing: ' + (sessionStorage.getItem('nn_landing') || '');
    });
  } catch (e) { /* storage blocked: attribution is optional */ }

  // Move focus to the error summary after a failed submission
  var errorSummary = document.querySelector('[data-focus]');
  if (errorSummary) errorSummary.focus();

  // Prevent double submits
  document.querySelectorAll('form').forEach(function (form) {
    form.addEventListener('submit', function () {
      var btn = form.querySelector('button[type="submit"]');
      if (btn && form.checkValidity()) { setTimeout(function () { btn.disabled = true; }, 0); }
    });
  });

  // Analytics consent (Google Consent Mode v2)
  var banner = document.querySelector('[data-consent]');
  if (banner) {
    var stored = null;
    try { stored = localStorage.getItem('nn_consent'); } catch (e) {}
    if (!stored) banner.hidden = false;
    banner.querySelectorAll('[data-consent-choice]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var choice = btn.getAttribute('data-consent-choice');
        try { localStorage.setItem('nn_consent', choice); } catch (e) {}
        if (typeof gtag === 'function') gtag('consent', 'update', { analytics_storage: choice });
        banner.hidden = true;
      });
    });
  }
})();
