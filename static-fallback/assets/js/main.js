/* MDIVED — page interactions: scroll reveals, accordions, back to top.
   Content stays visible if JavaScript fails; reduced motion is respected. */
(function () {
  'use strict';

  document.documentElement.classList.add('js-enabled');

  var reduceMotion = typeof window.matchMedia === 'function'
    && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* ---------- Scroll reveals ---------- */

  var revealElements = Array.prototype.slice.call(document.querySelectorAll('.reveal'));

  if (revealElements.length && 'IntersectionObserver' in window && !reduceMotion) {
    var observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          observer.unobserve(entry.target);
        }
      });
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });

    revealElements.forEach(function (element) { observer.observe(element); });
  } else {
    revealElements.forEach(function (element) { element.classList.add('is-visible'); });
  }

  /* ---------- Accessible accordions ---------- */

  Array.prototype.slice.call(document.querySelectorAll('.accordion-trigger')).forEach(function (trigger) {
    var panel = document.getElementById(trigger.getAttribute('aria-controls'));
    if (!panel) { return; }

    trigger.addEventListener('click', function () {
      var expanded = trigger.getAttribute('aria-expanded') === 'true';
      trigger.setAttribute('aria-expanded', String(!expanded));
      panel.style.maxHeight = expanded ? '0px' : panel.scrollHeight + 'px';
    });
  });

  /* ---------- Back to top ---------- */

  var backToTop = document.querySelector('.back-to-top');

  if (backToTop) {
    var onScroll = function () {
      backToTop.hidden = window.scrollY < 600;
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    backToTop.addEventListener('click', function () {
      window.scrollTo({ top: 0, behavior: reduceMotion ? 'auto' : 'smooth' });
    });
  }
})();
