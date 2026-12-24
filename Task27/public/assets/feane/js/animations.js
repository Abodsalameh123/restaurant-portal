/* Feane – scroll reveal, progress bar and the 3D hero scroll motion.
   Plain JS, no dependencies. Safe to include on every page. */
(function () {
  var doc = document.documentElement;
  var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var $ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };

  /* ---------- 1. scroll progress bar ---------- */
  var bar = document.createElement('div');
  bar.className = 'fe-progress';
  document.body.appendChild(bar);

  /* ---------- 2. scroll reveal ---------- */
  function mark(sel, cls, stagger, perRow) {
    $(sel).forEach(function (el, i) {
      var n = perRow ? i % perRow : i;
      String(cls || 'rv').split(' ').forEach(function (c) { el.classList.add(c); });
      el.style.setProperty('--d', (stagger ? n * stagger : 0) + 'ms');
    });
  }

  var isMainSite = !!document.querySelector('.hero_area');

  if (isMainSite) {
    mark('.heading_container', 'rv');
    mark('.offer_section .box', 'rv', 0);
    $('.offer_section .box').forEach(function (el, i) { el.classList.add(i % 2 ? 'rv-right' : 'rv-left'); });
    mark('.food_section .filters_menu', 'rv');
    // animate the inner .box (the column itself is positioned by isotope)
    mark('.food_section .grid .box, .food_section .row:not(.grid) .box', 'rv', 110, 3);
    $('.food_section .grid .box, .food_section .row:not(.grid) .box').forEach(function (el) { el.classList.add('rv-zoom'); });
    mark('.food_section .btn-box', 'rv');
    mark('.about_section .img-box', 'rv rv-left');
    mark('.about_section .detail-box', 'rv rv-right');
    mark('.book_section .form_container', 'rv rv-left');
    mark('.book_section .map_container', 'rv rv-right');

    mark('.footer_section .footer-col', 'rv', 120);
    mark('.footer_section .footer-info', 'rv');
  } else {
    // login / menu-search / cart / profile pages – gentle entrance only
    mark('main > .container > *, main > .container-fluid > *, .search-hero .container > *', 'rv-page', 90);
  }

  doc.classList.add('js-anim');

  var targets = $('.rv, .rv-page');
  function settle(el) {
    // after the animation, drop delay so hover transitions are instant
    setTimeout(function () {
      el.classList.add('rv-done');
    }, 1100 + (parseInt(el.style.getPropertyValue('--d'), 10) || 0));
  }
  function show(el) {
    el.classList.add('rv-in');
    settle(el);
  }

  if (reduce || !('IntersectionObserver' in window)) {
    targets.forEach(show);
  } else {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) {
        if (e.isIntersecting) { show(e.target); io.unobserve(e.target); }
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -6% 0px' });
    targets.forEach(function (el) { io.observe(el); });
    // safety net – never leave content hidden
    setTimeout(function () { targets.forEach(function (el) { if (!el.classList.contains('rv-in')) show(el); }); }, 6000);
  }

  /* ---------- 3. hero slider: 3D scroll motion (home page only) ---------- */
  var hero = document.querySelector('.hero_area');
  var slider = document.querySelector('.slider_section');
  var bg = document.querySelector('.hero_area .bg-box');
  var text = slider && slider.querySelector('.carousel-inner');
  var dots = slider && slider.querySelector('.carousel-indicators');
  var is3d = hero && slider && bg && !document.body.classList.contains('sub_page');

  var current = 0, target = 0, ticking = false;

  function readScroll() {
    var h = hero.offsetHeight || window.innerHeight;
    var y = window.pageYOffset || doc.scrollTop || 0;
    target = Math.max(0, Math.min(1, y / (h * 0.95)));
    doc.style.setProperty('--fe-scroll', ((y / Math.max(1, doc.scrollHeight - window.innerHeight)) || 0).toFixed(4));
    bar.style.transform = 'scaleX(' + ((y / Math.max(1, doc.scrollHeight - window.innerHeight)) || 0).toFixed(4) + ')';
    if (is3d && !reduce && !ticking) { ticking = true; requestAnimationFrame(frame); }
  }

  function frame() {
    // ease toward the target so the motion feels weighty, not jittery
    current += (target - current) * 0.12;
    if (Math.abs(target - current) < 0.0008) current = target;
    var p = current;
    var small = window.innerWidth < 768;
    var k = small ? 0.6 : 1;

    // background plane: tilts back and recedes into depth
    bg.style.transform =
      'translate3d(0,' + (p * 40) + 'px,' + (-p * 380 * k) + 'px) rotateX(' + (p * 24 * k) + 'deg) scale(' + (1 + p * 0.06) + ')';
    bg.style.opacity = String(1 - p * 0.75);

    // text layer: travels the opposite way – toward the viewer – and tilts away
    if (text) {
      text.style.transform =
        'translate3d(0,' + (-p * 90) + 'px,' + (p * 160 * k) + 'px) rotateX(' + (-p * 16 * k) + 'deg) rotateY(' + (p * 6 * k) + 'deg)';
      text.style.opacity = String(Math.max(0, 1 - p * 1.35));
    }
    if (dots) {
      dots.style.transform = 'translate3d(0,' + (-p * 60) + 'px,' + (p * 100 * k) + 'px)';
      dots.style.opacity = String(Math.max(0, 1 - p * 1.6));
    }

    ticking = false;
    if (current !== target) { ticking = true; requestAnimationFrame(frame); }
  }

  if (is3d) doc.classList.add('home-3d');
  window.addEventListener('scroll', readScroll, { passive: true });
  window.addEventListener('resize', readScroll);
  readScroll();
  if (is3d && !reduce) { current = target; frame(); }
})();
