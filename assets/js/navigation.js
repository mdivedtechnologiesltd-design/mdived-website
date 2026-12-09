/* MDIVED — navigation: mobile drawer + desktop dropdown
   Accessible: aria-expanded, focus management, Escape and backdrop close. */
(function () {
  'use strict';

  var menuToggle = document.querySelector('.menu-toggle');
  var drawer = document.getElementById('mobile-drawer');
  var backdrop = document.querySelector('.drawer-backdrop');
  var drawerClose = document.querySelector('.drawer-close');

  function openDrawer() {
    if (!drawer || !menuToggle) { return; }
    drawer.hidden = false;
    if (backdrop) { backdrop.hidden = false; }
    document.body.classList.add('no-scroll');
    menuToggle.setAttribute('aria-expanded', 'true');
    menuToggle.setAttribute('aria-label', 'Close navigation menu');
    window.setTimeout(function () {
      drawer.classList.add('is-open');
      if (drawerClose) { drawerClose.focus(); }
    }, 10);
  }

  function closeDrawer() {
    if (!drawer || !menuToggle || drawer.hidden) { return; }
    drawer.classList.remove('is-open');
    if (backdrop) { backdrop.hidden = true; }
    document.body.classList.remove('no-scroll');
    menuToggle.setAttribute('aria-expanded', 'false');
    menuToggle.setAttribute('aria-label', 'Open navigation menu');
    window.setTimeout(function () {
      drawer.hidden = true;
      menuToggle.focus();
    }, 280);
  }

  if (menuToggle) {
    menuToggle.addEventListener('click', function () {
      if (drawer && drawer.hidden) { openDrawer(); } else { closeDrawer(); }
    });
  }
  if (drawerClose) { drawerClose.addEventListener('click', closeDrawer); }
  if (backdrop) { backdrop.addEventListener('click', closeDrawer); }

  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') {
      if (drawer && !drawer.hidden) { closeDrawer(); }
      closeAllDropdowns();
    }
  });

  if (drawer) {
    drawer.addEventListener('click', function (event) {
      if (event.target.closest('a')) { closeDrawer(); }
    });
  }

  /* ---------- Desktop dropdowns ---------- */

  var dropdownItems = Array.prototype.slice.call(document.querySelectorAll('.has-dropdown'));

  function closeAllDropdowns(except) {
    dropdownItems.forEach(function (item) {
      if (item === except) { return; }
      item.classList.remove('is-open');
      var toggle = item.querySelector('.dropdown-toggle');
      if (toggle) { toggle.setAttribute('aria-expanded', 'false'); }
    });
  }

  dropdownItems.forEach(function (item) {
    var toggle = item.querySelector('.dropdown-toggle');
    if (!toggle) { return; }
    toggle.addEventListener('click', function () {
      var isOpen = item.classList.contains('is-open');
      closeAllDropdowns(item);
      item.classList.toggle('is-open', !isOpen);
      toggle.setAttribute('aria-expanded', String(!isOpen));
    });
  });

  document.addEventListener('click', function (event) {
    if (!event.target.closest('.has-dropdown')) { closeAllDropdowns(); }
  });

  document.addEventListener('focusin', function (event) {
    if (!event.target.closest('.has-dropdown')) { closeAllDropdowns(); }
  });
})();
