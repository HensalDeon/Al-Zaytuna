/**
 * Mosque page — focus state for the story and gallery sliders.
 *
 * Builds on the shared scroll-snap slider in main.js (loaded before this file).
 * Markup: [data-az-slider][data-mosque-focus="start|center"][data-mosque-start="1"]
 *   start  → the slide aligned with the track's leading edge is active
 *   center → the slide nearest the track's centre is active
 * Inactive slides are dimmed in mosque.css via `.is-active`.
 */
(() => {
  'use strict';

  document.querySelectorAll('[data-mosque-focus]').forEach((slider) => {
    const track = slider.querySelector('[data-az-slider-track]');
    if (!track) return;

    const slides = [...track.children];
    const centred = slider.dataset.mosqueFocus === 'center';

    const update = () => {
      const box = track.getBoundingClientRect();
      const anchor = centred
        ? box.left + box.width / 2
        : box.left + (parseFloat(getComputedStyle(track).paddingLeft) || 0);

      let active = 0;
      let nearest = Infinity;

      slides.forEach((slide, index) => {
        const rect = slide.getBoundingClientRect();
        const point = centred ? rect.left + rect.width / 2 : rect.left;
        const distance = Math.abs(point - anchor);
        if (distance < nearest) {
          nearest = distance;
          active = index;
        }
      });

      slides.forEach((slide, index) => slide.classList.toggle('is-active', index === active));
    };

    const start = slides[Number(slider.dataset.mosqueStart) || 0];
    if (start && start !== slides[0]) {
      const offset = centred
        ? start.offsetLeft + start.offsetWidth / 2 - track.clientWidth / 2
        : start.offsetLeft;
      track.style.scrollBehavior = 'auto';
      track.scrollLeft = offset;
      track.style.scrollBehavior = '';
    }

    let ticking = false;
    track.addEventListener('scroll', () => {
      if (ticking) return;
      ticking = true;
      window.requestAnimationFrame(() => {
        update();
        ticking = false;
      });
    }, { passive: true });

    window.addEventListener('resize', update);
    update();
  });
})();
