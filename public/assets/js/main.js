/**
 * MzSite v5.0 Core Navigation, WCAG 2.2 AA Drawer Inert Sync, Lightbox & AOS Controller
 */
(function () {
  "use strict";

  const select = (el, all = false) => {
    el = el.trim();
    return all ? [...document.querySelectorAll(el)] : document.querySelector(el);
  };

  const on = (type, el, listener, all = false) => {
    const selectEl = select(el, all);
    if (!selectEl) return;
    if (all) {
      selectEl.forEach((e) => e.addEventListener(type, listener));
    } else {
      selectEl.addEventListener(type, listener);
    }
  };

  const prefersReducedMotion = () =>
    Boolean(window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches);

  const getDocTop = (el) => el.getBoundingClientRect().top + window.scrollY;

  /**
   * Sync mobile off-canvas #header inert + aria-expanded (WCAG 2.2 AA)
   */
  const headerEl = select('#header');
  const toggleBtn = select('.mobile-nav-toggle');

  const syncHeaderA11y = () => {
    if (!headerEl) return;
    const isDesktop = window.innerWidth >= 1200;
    const isOpen = document.body.classList.contains('mobile-nav-active');
    const hiddenOffscreen = !isDesktop && !isOpen;
    headerEl.inert = hiddenOffscreen;
    headerEl.setAttribute('aria-hidden', hiddenOffscreen ? 'true' : 'false');
    if (toggleBtn) {
      toggleBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    }
  };

  const closeMobileNav = (restoreFocus = false) => {
    if (!document.body.classList.contains('mobile-nav-active')) return;
    document.body.classList.remove('mobile-nav-active');
    if (toggleBtn) {
      toggleBtn.classList.add('bi-list');
      toggleBtn.classList.remove('bi-x');
      if (restoreFocus) toggleBtn.focus();
    }
    syncHeaderA11y();
  };

  syncHeaderA11y();
  window.addEventListener('resize', syncHeaderA11y, { passive: true });

  /**
   * Navbar links active state on scroll
   */
  const navbarlinks = select('#navbar .scrollto', true);
  const navbarlinksActive = () => {
    const position = window.scrollY + 200;
    navbarlinks.forEach((navbarlink) => {
      if (!navbarlink.hash) return;
      const section = select(navbarlink.hash);
      if (!section) return;
      const top = getDocTop(section);
      if (position >= top && position < top + section.offsetHeight) {
        navbarlink.classList.add('active');
      } else {
        navbarlink.classList.remove('active');
      }
    });
  };
  window.addEventListener('load', navbarlinksActive);
  window.addEventListener('scroll', navbarlinksActive, { passive: true });

  /**
   * Smooth scroll respecting prefers-reduced-motion
   */
  const scrollto = (selector) => {
    const target = select(selector);
    if (!target) return;
    window.scrollTo({
      top: getDocTop(target),
      behavior: prefersReducedMotion() ? 'auto' : 'smooth'
    });
  };

  /**
   * Back to top button
   */
  const backtotop = select('.back-to-top');
  if (backtotop) {
    const toggleBacktotop = () => {
      backtotop.classList.toggle('active', window.scrollY > 360);
    };
    window.addEventListener('load', toggleBacktotop);
    window.addEventListener('scroll', toggleBacktotop, { passive: true });
  }

  /**
   * Mobile nav toggle + Escape handler
   */
  on('click', '.mobile-nav-toggle', function () {
    const opening = !document.body.classList.contains('mobile-nav-active');
    document.body.classList.toggle('mobile-nav-active', opening);
    this.classList.toggle('bi-list', !opening);
    this.classList.toggle('bi-x', opening);
    syncHeaderA11y();
    if (opening && headerEl) {
      const firstLink = headerEl.querySelector('a, button');
      if (firstLink) firstLink.focus();
    }
  });

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && document.body.classList.contains('mobile-nav-active')) {
      closeMobileNav(true);
    }
  });

  /**
   * Scroll with offset on .scrollto links
   */
  on('click', '.scrollto', function (e) {
    if (this.hash && select(this.hash)) {
      e.preventDefault();
      closeMobileNav(false);
      scrollto(this.hash);
    }
  }, true);

  window.addEventListener('load', () => {
    if (window.location.hash && select(window.location.hash)) {
      scrollto(window.location.hash);
    }
  });

  /**
   * Portfolio & Media GLightbox
   */
  if (typeof GLightbox !== 'undefined') {
    GLightbox({ selector: '.portfolio-lightbox' });
  }

  /**
   * Animation on scroll (progressive enhancement, respects reduced motion)
   */
  window.addEventListener('load', () => {
    if (typeof AOS !== 'undefined') {
      if (prefersReducedMotion()) {
        document.querySelectorAll('[data-aos]').forEach((el) => el.removeAttribute('data-aos'));
        return;
      }
      AOS.init({
        duration: 650,
        easing: 'ease-in-out',
        once: true,
        mirror: false
      });
    }
  });
})();
