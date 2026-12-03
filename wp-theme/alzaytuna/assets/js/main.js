/**
 * AlZaytuna Complex — site behaviour.
 *
 * Plain ES2020, no build step. Enqueued by the theme (inc/assets.php) with
 * `defer` after the Bootstrap bundle and Lenis, so the DOM is parsed by the
 * time this runs. Header and footer markup is rendered server-side.
 *
 * Modules
 *   initSmoothScroll      Lenis smooth scrolling (CDN, skipped for reduced motion)
 *   initHeader            menu toggle, scroll state, hide-on-scroll
 *   initReveal            IntersectionObserver-driven [data-reveal]
 *   initParallax          rAF-throttled [data-parallax]
 *   initCarouselProgress  syncs .az-progress with Bootstrap carousels
 *   initSliders           scroll-snap sliders with arrows, thumb and drag
 *   initFooterAccordion   collapsible footer columns on mobile
 *   initForms             client-side validation for non-CF7 forms ([data-az-form])
 *   initMapFrames         fades embedded maps in once loaded
 *
 * Contact Form 7 forms validate and submit through CF7's own script.
 */
(() => {
  'use strict';

  const root = document.documentElement;
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
  const desktop = window.matchMedia('(min-width: 992px)');

  /* ------------------------------------------------------------------------
     Smooth scrolling (Lenis)
     Skipped for reduced motion and when the CDN did not load. Lenis writes
     window.scrollY every frame, so the scroll listeners below are unchanged.
     ------------------------------------------------------------------------ */
  function initSmoothScroll() {
    if (reducedMotion.matches || !window.Lenis) return;

    window.lenis = new window.Lenis({ autoRaf: true });

    // Sideways swipes scroll the carousel track, vertical ones still scroll the page
    document.querySelectorAll('[data-az-slider-track]').forEach((track) => {
      track.setAttribute('data-lenis-prevent-horizontal', '');
    });

    // Bootstrap's own scroll lock does not stop Lenis behind an overlay
    ['show.bs.modal', 'show.bs.offcanvas'].forEach((event) => {
      document.addEventListener(event, () => window.lenis.stop());
    });
    ['hidden.bs.modal', 'hidden.bs.offcanvas'].forEach((event) => {
      document.addEventListener(event, () => window.lenis.start());
    });
  }

  /* ------------------------------------------------------------------------
     Header
     ------------------------------------------------------------------------ */
  function initHeader() {
    const header = document.querySelector('[data-site-header]');
    if (!header) return;

    const toggle = header.querySelector('[data-nav-toggle]');
    const nav = header.querySelector('[data-site-nav]');
    const label = header.querySelector('[data-nav-label]');
    const labels = {
      open: toggle.dataset.labelOpen || 'Menu',
      close: toggle.dataset.labelClose || 'Close',
    };
    const SCROLL_DELTA = 6;
    const HIDE_AFTER = 400;

    const isOpen = () => header.classList.contains('is-open');

    const setOpen = (open) => {
      header.classList.toggle('is-open', open);
      toggle.setAttribute('aria-expanded', String(open));
      label.textContent = open ? labels.close : labels.open;
      nav.toggleAttribute('inert', !open);

      const lockScroll = open && !desktop.matches;
      root.classList.toggle('az-scroll-locked', lockScroll);
      if (window.lenis) {
        if (lockScroll) window.lenis.stop();
        else window.lenis.start();
      }
      if (open) header.classList.remove('is-hidden');
    };

    toggle.addEventListener('click', () => setOpen(!isOpen()));

    nav.addEventListener('click', (event) => {
      if (event.target.closest('a')) setOpen(false);
    });

    document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape' && isOpen()) {
        setOpen(false);
        toggle.focus();
      }
    });

    desktop.addEventListener('change', () => setOpen(false));

    let lastY = window.scrollY;
    let ticking = false;

    const onScroll = () => {
      const y = window.scrollY;
      header.classList.toggle('is-scrolled', y > 10);

      if (Math.abs(y - lastY) > SCROLL_DELTA) {
        const hide = y > lastY && y > HIDE_AFTER && !isOpen();
        header.classList.toggle('is-hidden', hide);
        lastY = y;
      }
      ticking = false;
    };

    window.addEventListener('scroll', () => {
      if (!ticking) {
        window.requestAnimationFrame(onScroll);
        ticking = true;
      }
    }, { passive: true });

    onScroll();
  }

  /* ------------------------------------------------------------------------
     Scroll reveal
     ------------------------------------------------------------------------ */
  function initReveal() {
    document.querySelectorAll('[data-reveal-stagger]').forEach((group) => {
      const step = Number(group.dataset.revealStagger) || 120;
      group.querySelectorAll(':scope > [data-reveal]').forEach((item, index) => {
        item.style.setProperty('--az-reveal-delay', `${index * step}ms`);
      });
    });

    const items = document.querySelectorAll('[data-reveal]');

    items.forEach((item) => {
      if (item.dataset.revealDelay) {
        item.style.setProperty('--az-reveal-delay', `${Number(item.dataset.revealDelay)}ms`);
      }
    });

    if (reducedMotion.matches || !('IntersectionObserver' in window)) {
      items.forEach((item) => item.classList.add('is-revealed'));
      return;
    }

    const observer = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        entry.target.classList.add('is-revealed');
        observer.unobserve(entry.target);
      });
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0 });

    items.forEach((item) => observer.observe(item));
  }

  /* ------------------------------------------------------------------------
     Parallax
     ------------------------------------------------------------------------ */
  function initParallax() {
    const layers = [...document.querySelectorAll('[data-parallax]')];
    if (!layers.length || reducedMotion.matches) return;

    let ticking = false;

    const update = () => {
      const viewport = window.innerHeight;

      layers.forEach((layer) => {
        const frame = layer.parentElement.getBoundingClientRect();
        if (frame.bottom < 0 || frame.top > viewport) return;

        const speed = parseFloat(layer.dataset.parallax) || 0.1;
        const limit = frame.height * 0.1;
        const raw = (frame.top + frame.height / 2 - viewport / 2) * -speed;
        const offset = Math.max(-limit, Math.min(limit, raw));
        layer.style.transform = `translate3d(0, ${offset.toFixed(1)}px, 0)`;
      });

      ticking = false;
    };

    const request = () => {
      if (!ticking) {
        window.requestAnimationFrame(update);
        ticking = true;
      }
    };

    window.addEventListener('scroll', request, { passive: true });
    window.addEventListener('resize', request);
    update();
  }

  /* ------------------------------------------------------------------------
     Bootstrap carousel ↔ progress bar
     Markup: <div class="carousel" id="x" data-az-carousel> … and
             <div class="az-progress" data-az-progress="x"><span class="az-progress__bar"></span></div>
     ------------------------------------------------------------------------ */
  function initCarouselProgress() {
    document.querySelectorAll('[data-az-carousel]').forEach((carousel) => {
      const progress = document.querySelector(`[data-az-progress="${carousel.id}"]`);
      if (!progress) return;

      const slides = carousel.querySelectorAll('.carousel-item');
      const activeIndex = [...slides].findIndex((slide) => slide.classList.contains('active'));

      progress.style.setProperty('--az-progress-count', slides.length);
      progress.style.setProperty('--az-progress-index', Math.max(activeIndex, 0));

      carousel.addEventListener('slide.bs.carousel', (event) => {
        progress.style.setProperty('--az-progress-index', event.to);
      });
    });
  }

  /* ------------------------------------------------------------------------
     Scroll-snap sliders
     Markup: [data-az-slider]
               [data-az-slider-track] > slides (or [data-az-slide] descendants)
               [data-az-slider-prev] [data-az-slider-next]   (optional)
               [data-az-slider-thumb]                        (optional)
     ------------------------------------------------------------------------ */
  function initSliders() {
    document.querySelectorAll('[data-az-slider]').forEach((slider) => {
      const track = slider.querySelector('[data-az-slider-track]');
      if (!track) return;

      const prev = slider.querySelector('[data-az-slider-prev]');
      const next = slider.querySelector('[data-az-slider-next]');
      const thumb = slider.querySelector('[data-az-slider-thumb]');

      const slides = () => {
        const marked = track.querySelectorAll('[data-az-slide]');
        return marked.length ? [...marked] : [...track.children];
      };

      const step = () => {
        const [first] = slides();
        if (!first) return track.clientWidth;
        const gap = parseFloat(getComputedStyle(track).columnGap) || 0;
        return first.getBoundingClientRect().width + gap;
      };

      const sync = () => {
        const maxScroll = track.scrollWidth - track.clientWidth;
        const atStart = track.scrollLeft <= 2;
        const atEnd = track.scrollLeft >= maxScroll - 2;

        if (prev) prev.disabled = atStart;
        if (next) next.disabled = atEnd || maxScroll <= 0;

        if (thumb && track.scrollWidth > 0) {
          const size = Math.min(100, (track.clientWidth / track.scrollWidth) * 100);
          const offset = maxScroll > 0 ? (track.scrollLeft / maxScroll) * (100 - size) : 0;
          thumb.style.setProperty('--az-thumb-size', `${size}%`);
          thumb.style.setProperty('--az-thumb-offset', `${offset}%`);
        }
      };

      prev?.addEventListener('click', () => track.scrollBy({ left: -step(), behavior: 'smooth' }));
      next?.addEventListener('click', () => track.scrollBy({ left: step(), behavior: 'smooth' }));
      track.addEventListener('scroll', () => window.requestAnimationFrame(sync), { passive: true });
      window.addEventListener('resize', sync);

      // Mouse drag (touch devices already scroll natively)
      let startX = 0;
      let startScroll = 0;
      let moved = false;

      track.addEventListener('pointerdown', (event) => {
        if (event.pointerType !== 'mouse' || event.button !== 0) return;
        if (track.scrollWidth <= track.clientWidth) return;
        startX = event.clientX;
        startScroll = track.scrollLeft;
        moved = false;

        const onMove = (moveEvent) => {
          const distance = moveEvent.clientX - startX;
          if (!moved && Math.abs(distance) > 5) {
            moved = true;
            track.classList.add('is-dragging');
          }
          if (moved) track.scrollLeft = startScroll - distance;
        };

        const onUp = () => {
          track.classList.remove('is-dragging');
          window.removeEventListener('pointermove', onMove);
          window.removeEventListener('pointerup', onUp);
        };

        window.addEventListener('pointermove', onMove);
        window.addEventListener('pointerup', onUp);
      });

      // Swallow the click that ends a drag so links don't fire
      track.addEventListener('click', (event) => {
        if (moved) {
          event.preventDefault();
          event.stopPropagation();
          moved = false;
        }
      }, true);

      sync();
    });
  }

  /* ------------------------------------------------------------------------
     Footer accordion (mobile only; columns are always open on desktop)
     ------------------------------------------------------------------------ */
  function initFooterAccordion() {
    const toggles = document.querySelectorAll('[data-footer-toggle]');
    if (!toggles.length) return;

    toggles.forEach((toggle) => {
      toggle.addEventListener('click', () => {
        if (desktop.matches) return;
        const column = toggle.closest('.site-footer__col');
        const collapsed = column.classList.toggle('is-collapsed');
        toggle.setAttribute('aria-expanded', String(!collapsed));
      });
    });

    const syncMode = () => {
      toggles.forEach((toggle) => {
        const column = toggle.closest('.site-footer__col');
        if (desktop.matches) {
          toggle.setAttribute('tabindex', '-1');
          toggle.setAttribute('aria-expanded', 'true');
        } else {
          toggle.removeAttribute('tabindex');
          toggle.setAttribute('aria-expanded', String(!column.classList.contains('is-collapsed')));
        }
      });
    };

    desktop.addEventListener('change', syncMode);
    syncMode();
  }

  /* ------------------------------------------------------------------------
     Forms
     ------------------------------------------------------------------------ */
  function initForms() {
    document.querySelectorAll('form[data-az-form]').forEach((form) => {
      const status = form.querySelector('[data-form-status]');

      form.addEventListener('submit', (event) => {
        event.preventDefault();

        if (!form.checkValidity()) {
          form.classList.add('was-validated');
          form.querySelector(':invalid')?.focus();
          if (status) status.textContent = form.dataset.errorMessage || 'Please complete the highlighted fields.';
          return;
        }

        // Non-CF7 forms only (CF7 forms are not marked data-az-form).
        form.reset();
        form.classList.remove('was-validated');
        if (status) status.textContent = form.dataset.successMessage || 'Thank you — we will be in touch shortly.';
      });
    });
  }

  /* ------------------------------------------------------------------------
     Embedded maps: fade in once loaded. A cross-origin iframe can finish
     loading before this script runs, so a timeout reveals it regardless.
     ------------------------------------------------------------------------ */
  function initMapFrames() {
    document.querySelectorAll('iframe[data-az-map]').forEach((frame) => {
      const reveal = () => frame.classList.add('is-loaded');
      frame.addEventListener('load', reveal, { once: true });
      window.setTimeout(reveal, 2500);
    });
  }

  initSmoothScroll();
  initHeader();
  initReveal();
  initParallax();
  initCarouselProgress();
  initSliders();
  initFooterAccordion();
  initForms();
  initMapFrames();
})();
