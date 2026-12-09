/**
 * GSAP + ScrollTrigger — light on mobile, fuller on desktop
 */
(function () {
  'use strict';

  const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const isMobile = window.matchMedia('(max-width: 900px)').matches;

  function showAll() {
    document.querySelectorAll('.reveal-up, .reveal-clip, .reveal-section').forEach(function (el) {
      el.style.opacity = '1';
      el.style.transform = 'none';
      el.style.clipPath = 'none';
    });
  }

  if (reduce || typeof gsap === 'undefined') {
    showAll();
    return;
  }

  gsap.registerPlugin(ScrollTrigger);

  /* Mobile: skip heavy scroll animations for smooth scrolling */
  if (isMobile) {
    showAll();

    const hero = document.querySelector('.hero-luxury, .hero');
    if (hero) {
      gsap.from(hero.querySelectorAll('.hero-kicker, h1, .lead, .hero-actions, .hero-tags'), {
        y: 16,
        opacity: 0,
        duration: 0.35,
        stagger: 0.05,
        ease: 'power2.out',
        delay: 0.05
      });
    }

    const pageHero = document.querySelector('.page-hero-content');
    if (pageHero) {
      gsap.from(pageHero.children, {
        y: 12,
        opacity: 0,
        duration: 0.3,
        stagger: 0.04,
        ease: 'power2.out'
      });
    }

    return;
  }

  /* Desktop hero entrance */
  const hero = document.querySelector('.hero-luxury, .hero');
  if (hero) {
    const tl = gsap.timeline({ defaults: { ease: 'power2.out' } });
    tl.from(hero.querySelectorAll('.hero-kicker, .hero .eyebrow'), { y: 18, opacity: 0, duration: 0.45 }, 0.1)
      .from(hero.querySelector('h1'), { y: 28, opacity: 0, duration: 0.55 }, 0.15)
      .from(hero.querySelector('.lead'), { y: 18, opacity: 0, duration: 0.45 }, 0.25)
      .from(hero.querySelectorAll('.hero-actions .btn'), { y: 14, opacity: 0, duration: 0.4, stagger: 0.06 }, 0.35)
      .from(hero.querySelector('.hero-tags'), { opacity: 0, duration: 0.35 }, 0.45);
  }

  gsap.utils.toArray('.page-hero-content > *').forEach(function (el, i) {
    gsap.from(el, {
      y: 18,
      opacity: 0,
      duration: 0.45,
      delay: 0.08 + i * 0.05,
      ease: 'power2.out'
    });
  });

  /* Batch reveals — fewer ScrollTriggers, faster motion */
  ScrollTrigger.batch('.reveal-up', {
    start: 'top 92%',
    once: true,
    onEnter: function (batch) {
      gsap.from(batch, {
        y: 22,
        opacity: 0,
        duration: 0.4,
        stagger: 0.04,
        ease: 'power2.out',
        overwrite: true
      });
    }
  });

  ScrollTrigger.batch('.reveal-clip', {
    start: 'top 94%',
    once: true,
    onEnter: function (batch) {
      gsap.from(batch, {
        y: 16,
        opacity: 0,
        duration: 0.45,
        stagger: 0.04,
        ease: 'power2.out',
        overwrite: true
      });
    }
  });

  const serviceGrid = document.querySelector('.services-grid, .signature-services-grid');
  if (serviceGrid) {
    const cards = serviceGrid.querySelectorAll('.service-card, .signature-card');
    if (cards.length) {
      gsap.from(cards, {
        scrollTrigger: {
          trigger: serviceGrid,
          start: 'top 88%',
          once: true
        },
        y: 20,
        opacity: 0,
        duration: 0.4,
        stagger: 0.05,
        ease: 'power2.out'
      });
    }
  }

  /* Light parallax desktop only */
  gsap.utils.toArray('.parallax-img').forEach(function (img) {
    gsap.to(img, {
      yPercent: 8,
      ease: 'none',
      scrollTrigger: {
        trigger: img.parentElement,
        start: 'top bottom',
        end: 'bottom top',
        scrub: 0.6
      }
    });
  });
})();
