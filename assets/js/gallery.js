/**
 * Gallery filters + accessible lightbox
 */
(function () {
  'use strict';

  const items = Array.from(document.querySelectorAll('[data-lightbox]'));
  if (!items.length) return;

  const filters = document.querySelectorAll('.filter-btn');
  filters.forEach(function (btn) {
    btn.addEventListener('click', function () {
      filters.forEach(function (b) { b.classList.remove('is-active'); });
      btn.classList.add('is-active');
      const cat = btn.getAttribute('data-filter') || 'all';
      document.querySelectorAll('.gallery-item[data-category], .gallery-item').forEach(function (item) {
        if (!item.hasAttribute('data-lightbox')) return;
        const itemCat = item.getAttribute('data-category') || '';
        const show = cat === 'all' || itemCat === cat;
        item.style.display = show ? '' : 'none';
      });
    });
  });

  const lightbox = document.createElement('div');
  lightbox.className = 'lightbox';
  lightbox.setAttribute('role', 'dialog');
  lightbox.setAttribute('aria-modal', 'true');
  lightbox.setAttribute('aria-label', 'Image preview');
  lightbox.innerHTML =
    '<button type="button" class="lightbox-close" aria-label="Close"><i class="fa-solid fa-xmark"></i></button>' +
    '<button type="button" class="lightbox-prev" aria-label="Previous"><i class="fa-solid fa-chevron-left"></i></button>' +
    '<img src="" alt="">' +
    '<button type="button" class="lightbox-next" aria-label="Next"><i class="fa-solid fa-chevron-right"></i></button>' +
    '<div class="lightbox-caption"></div>';
  document.body.appendChild(lightbox);

  const img = lightbox.querySelector('img');
  const caption = lightbox.querySelector('.lightbox-caption');
  let index = 0;
  let visibleItems = function () {
    return items.filter(function (el) {
      return el.offsetParent !== null;
    });
  };

  function openAt(i) {
    const list = visibleItems();
    if (!list.length) return;
    index = (i + list.length) % list.length;
    const el = list[index];
    const href = el.getAttribute('href') || el.querySelector('img')?.src;
    const alt = el.querySelector('img')?.alt || '';
    img.src = href;
    img.alt = alt;
    caption.textContent = alt;
    lightbox.classList.add('is-open');
    document.body.style.overflow = 'hidden';
    lightbox.querySelector('.lightbox-close').focus();
  }

  function close() {
    lightbox.classList.remove('is-open');
    document.body.style.overflow = '';
    img.src = '';
  }

  items.forEach(function (el, i) {
    el.addEventListener('click', function (e) {
      e.preventDefault();
      const list = visibleItems();
      const idx = list.indexOf(el);
      openAt(idx >= 0 ? idx : i);
    });
  });

  lightbox.querySelector('.lightbox-close').addEventListener('click', close);
  lightbox.querySelector('.lightbox-prev').addEventListener('click', function () { openAt(index - 1); });
  lightbox.querySelector('.lightbox-next').addEventListener('click', function () { openAt(index + 1); });
  lightbox.addEventListener('click', function (e) {
    if (e.target === lightbox) close();
  });

  document.addEventListener('keydown', function (e) {
    if (!lightbox.classList.contains('is-open')) return;
    if (e.key === 'Escape') close();
    if (e.key === 'ArrowLeft') openAt(index - 1);
    if (e.key === 'ArrowRight') openAt(index + 1);
  });

  /* Touch swipe */
  let touchX = null;
  lightbox.addEventListener('touchstart', function (e) {
    touchX = e.changedTouches[0].screenX;
  }, { passive: true });
  lightbox.addEventListener('touchend', function (e) {
    if (touchX === null) return;
    const dx = e.changedTouches[0].screenX - touchX;
    if (Math.abs(dx) > 50) openAt(dx > 0 ? index - 1 : index + 1);
    touchX = null;
  }, { passive: true });
})();
