/**
 * Bloom Flower Decorations — core UI interactions
 */
(function () {
  'use strict';

  document.documentElement.classList.remove('no-js');

  /* Hero video: lighter on mobile; pause when off-screen */
  (function initHeroVideo() {
    const video = document.getElementById('hero-video');
    if (!video) return;

    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const isMobile = window.matchMedia('(max-width: 900px)').matches;

    if (reduce) {
      video.pause();
      video.removeAttribute('autoplay');
      video.style.display = 'none';
      return;
    }

    /* Mobile: keep poster-first, play only when visible, lower work */
    if (isMobile) {
      video.setAttribute('preload', 'metadata');
      video.muted = true;
      video.playsInline = true;
    }

    const tryPlay = function () {
      const p = video.play();
      if (p && typeof p.catch === 'function') p.catch(function () {});
    };

    if ('IntersectionObserver' in window) {
      const io = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) tryPlay();
          else video.pause();
        });
      }, { threshold: isMobile ? 0.35 : 0.15, rootMargin: isMobile ? '0px' : '80px' });
      io.observe(video);
    } else {
      tryPlay();
    }
  })();

  const header = document.getElementById('site-header');
  const nav = document.getElementById('primary-nav');
  const toggle = document.querySelector('.nav-toggle');
  const overlay = document.getElementById('nav-overlay');
  const backTop = document.getElementById('back-to-top');
  function setHeaderState() {
    if (!header) return;
    header.classList.toggle('is-scrolled', window.scrollY > 24);
    if (backTop) {
      const show = window.scrollY > 500;
      backTop.hidden = !show;
    }
  }

  function closeNav() {
    if (!nav || !toggle) return;
    nav.classList.remove('is-open');
    toggle.setAttribute('aria-expanded', 'false');
    toggle.setAttribute('aria-label', 'Open menu');
    document.body.classList.remove('nav-open');
    if (overlay) overlay.hidden = true;
    document.body.style.overflow = '';
  }

  function openNav() {
    if (!nav || !toggle) return;
    nav.classList.add('is-open');
    toggle.setAttribute('aria-expanded', 'true');
    toggle.setAttribute('aria-label', 'Close menu');
    document.body.classList.add('nav-open');
    if (overlay) overlay.hidden = false;
    document.body.style.overflow = 'hidden';
  }

  if (toggle && nav) {
    toggle.addEventListener('click', function () {
      const open = toggle.getAttribute('aria-expanded') === 'true';
      open ? closeNav() : openNav();
    });
  }
  if (overlay) overlay.addEventListener('click', closeNav);
  nav?.querySelectorAll('a').forEach(function (link) {
    link.addEventListener('click', closeNav);
  });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') closeNav();
  });
  window.matchMedia('(max-width: 900px)').addEventListener('change', function (e) {
    if (!e.matches) closeNav();
  });

  var scrollTicking = false;
  window.addEventListener('scroll', function () {
    if (scrollTicking) return;
    scrollTicking = true;
    window.requestAnimationFrame(function () {
      setHeaderState();
      scrollTicking = false;
    });
  }, { passive: true });
  setHeaderState();

  backTop?.addEventListener('click', function () {
    window.scrollTo({ top: 0, behavior: 'smooth' });
  });

  /* Enquiry forms → WhatsApp with prefilled details */
  function bindEnquiryForm(form, onSuccess) {
    if (!form) return;
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      const data = new FormData(form);
      const name = String(data.get('name') || '').trim();
      const phone = String(data.get('phone') || '').trim();
      const eventType = String(data.get('event_type') || '').trim();
      const eventDate = String(data.get('event_date') || '').trim();
      const venue = String(data.get('venue') || '').trim();
      const requirements = String(data.get('requirements') || '').trim();

      let valid = true;
      function setError(field, msg) {
        const el = form.querySelector('[data-error-for="' + field + '"]');
        if (el) el.textContent = msg || '';
        if (msg) valid = false;
      }

      setError('name', name.length < 2 ? 'Please enter your name.' : '');
      setError('phone', phone.replace(/\D/g, '').length < 10 ? 'Enter a valid phone number.' : '');
      setError('event_type', !eventType ? 'Select an event type.' : '');
      setError('requirements', requirements.length < 8 ? 'Please share a few decoration details.' : '');

      if (!valid) return;

      const lines = [
        'Hello Bloom Flower Decorations,',
        'I would like to enquire about flower decoration for my event.',
        '',
        'Name: ' + name,
        'Phone: ' + phone,
        'Event Type: ' + eventType,
        eventDate ? 'Event Date: ' + eventDate : '',
        venue ? 'Venue / Location: ' + venue : '',
        'Requirements: ' + requirements,
        '',
        'Please share the available options.'
      ].filter(Boolean);

      const url = 'https://wa.me/919351279859?text=' + encodeURIComponent(lines.join('\n'));
      window.open(url, '_blank', 'noopener');
      if (typeof onSuccess === 'function') onSuccess();
    });
  }

  bindEnquiryForm(document.getElementById('enquiry-form'));
})();
