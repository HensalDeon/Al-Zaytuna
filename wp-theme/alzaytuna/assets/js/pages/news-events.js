/**
 * AlZaytuna Complex — News & Events page behaviour.
 *
 * Enqueued (deferred) after main.js, which already drives the scroll sliders.
 * Visible strings arrive from PHP via data attributes, so they are translatable.
 *
 * Modules
 *   initCalendar  month switcher for the live calendar (re-renders the day grid)
 *   initPager     paged volunteer programme grid with prev/next + progress thumb
 *   initToggles   "View all" buttons that expand a slider or paged grid
 */
(() => {
  'use strict';

  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
  const LEAVE_MS = 240;
  const STAGGER_MS = 35;
  const STAGGER_MAX_MS = 600;

  /**
   * Fade the visible children of `list` out, run `update`, then stagger the
   * visible children back in. Ignores calls while a swap is in progress.
   */
  function swapItems(list, update) {
    if (list.dataset.swapping) return;

    if (reducedMotion.matches) {
      update();
      return;
    }

    list.dataset.swapping = 'true';
    list.classList.add('is-leaving');

    window.setTimeout(() => {
      update();
      list.classList.remove('is-leaving');

      const visible = [...list.children].filter((item) => !item.hidden);
      visible.forEach((item, index) => {
        item.style.setProperty('--news-events-delay', `${Math.min(index * STAGGER_MS, STAGGER_MAX_MS)}ms`);
        item.classList.add('is-entering');
      });

      // Commit the hidden state so removing the class transitions from it.
      void list.offsetWidth;

      window.requestAnimationFrame(() => {
        visible.forEach((item) => item.classList.remove('is-entering'));
        delete list.dataset.swapping;
      });
    }, LEAVE_MS);
  }

  /* ------------------------------------------------------------------------
     Live calendar
     Markup: [data-calendar data-calendar-year data-calendar-month
              data-calendar-empty data-calendar-grid-label]
               [data-calendar-grid]            events of the month (server-rendered first)
               [data-calendar-prev] [data-calendar-label] [data-calendar-next]
               script[data-calendar-events]    JSON: [{ date: 'Y-m-d', title, url }]
     Events come from the Events post type (inc/events.php).
     ------------------------------------------------------------------------ */
  function initCalendar() {
    const calendar = document.querySelector('[data-calendar]');
    if (!calendar) return;

    const grid = calendar.querySelector('[data-calendar-grid]');
    const label = calendar.querySelector('[data-calendar-label]');
    const prev = calendar.querySelector('[data-calendar-prev]');
    const next = calendar.querySelector('[data-calendar-next]');
    const source = calendar.querySelector('[data-calendar-events]');
    if (!grid || !label || !prev || !next) return;

    let events = [];
    try {
      events = JSON.parse(source?.textContent || '[]');
    } catch (error) {
      events = [];
    }

    const locale = document.documentElement.lang || undefined;
    const monthYear = new Intl.DateTimeFormat(locale, { month: 'long', year: 'numeric' });
    const monthShort = new Intl.DateTimeFormat(locale, { month: 'short' });
    const emptyText = calendar.dataset.calendarEmpty || '';
    const gridLabel = calendar.dataset.calendarGridLabel || '%s';

    let year = Number(calendar.dataset.calendarYear) || new Date().getFullYear();
    let month = (Number(calendar.dataset.calendarMonth) || new Date().getMonth() + 1) - 1;

    const pad = (value) => String(value).padStart(2, '0');

    const element = (tag, className, text) => {
      const node = document.createElement(tag);
      if (className) node.className = className;
      if (text !== undefined) node.textContent = text;
      return node;
    };

    const buildDay = (event) => {
      const [y, m, d] = event.date.split('-').map(Number);

      const day = element('span', '', pad(d));
      day.setAttribute('data-calendar-day', '');
      const name = element('span', '', monthShort.format(new Date(y, m - 1, d)));
      name.setAttribute('data-calendar-month-name', '');

      const time = element('time', 'news-events-day__date');
      time.dateTime = event.date;
      time.append(day, ' ', name);

      const text = element('span', 'news-events-day__text', event.title);
      text.setAttribute('data-calendar-text', '');

      const link = element('a', 'news-events-day__link');
      link.href = event.url;
      link.append(time, text);

      const item = element('li', 'news-events-day');
      item.append(link);
      return item;
    };

    const buildEmpty = () => {
      const box = element('p', 'news-events-day__link');
      box.append(element('span', 'news-events-day__text', emptyText));
      const item = element('li', 'news-events-day news-events-day--empty');
      item.append(box);
      return item;
    };

    const render = () => {
      const prefix = `${year}-${pad(month + 1)}-`;
      const items = events.filter((event) => typeof event.date === 'string' && event.date.startsWith(prefix));
      const name = monthYear.format(new Date(year, month, 1));

      grid.replaceChildren(...(items.length ? items.map(buildDay) : [buildEmpty()]));
      grid.setAttribute('aria-label', gridLabel.replace('%s', name));
      label.textContent = name;

      grid.scrollTo({ left: 0, behavior: 'instant' });
      window.dispatchEvent(new Event('resize')); // re-sync the slider thumb (main.js)
    };

    const shift = (delta) => {
      if (grid.dataset.swapping) return;
      month += delta;
      if (month < 0) {
        month = 11;
        year -= 1;
      } else if (month > 11) {
        month = 0;
        year += 1;
      }
      swapItems(grid, render);
    };

    prev.addEventListener('click', () => shift(-1));
    next.addEventListener('click', () => shift(1));
  }

  /* ------------------------------------------------------------------------
     Paged grid
     Markup: [data-pager] > [data-pager-list] > items
             [data-pager-prev] [data-pager-next] [data-pager-thumb] [data-pager-status]
     Page size comes from the list's --news-events-page-size (set per breakpoint).
     ------------------------------------------------------------------------ */
  function initPager() {
    document.querySelectorAll('[data-pager]').forEach((pager) => {
      const list = pager.querySelector('[data-pager-list]');
      if (!list) return;

      const items = [...list.children];
      const prev = pager.querySelector('[data-pager-prev]');
      const next = pager.querySelector('[data-pager-next]');
      const thumb = pager.querySelector('[data-pager-thumb]');
      const status = pager.querySelector('[data-pager-status]');
      const allLabel = pager.dataset.pagerAllLabel || 'Showing all %d programs';
      const pageLabel = pager.dataset.pagerPageLabel || 'Page %1$d of %2$d';
      let page = 0;

      const pageSize = () => parseInt(getComputedStyle(list).getPropertyValue('--news-events-page-size'), 10) || items.length;
      const isExpanded = () => pager.classList.contains('is-expanded');

      const apply = (announce = false) => {
        const size = pageSize();
        const count = Math.max(1, Math.ceil(items.length / size));
        const expanded = isExpanded();
        page = Math.min(page, count - 1);

        items.forEach((item, index) => {
          item.hidden = !expanded && Math.floor(index / size) !== page;
        });

        if (prev) prev.disabled = page === 0;
        if (next) next.disabled = page >= count - 1;

        if (thumb) {
          const share = 100 / count;
          thumb.style.setProperty('--az-thumb-size', `${share}%`);
          thumb.style.setProperty('--az-thumb-offset', `${page * share}%`);
        }

        if (status && announce) {
          status.textContent = expanded
            ? allLabel.replace('%d', items.length)
            : pageLabel.replace('%1$d', page + 1).replace('%2$d', count);
        }
      };

      const go = (delta) => {
        if (list.dataset.swapping) return;
        page += delta;
        swapItems(list, () => apply(true));

        if (list.getBoundingClientRect().top < 0) {
          if (window.lenis) window.lenis.scrollTo(list);
          else list.scrollIntoView({ behavior: reducedMotion.matches ? 'auto' : 'smooth', block: 'start' });
        }
      };

      prev?.addEventListener('click', () => go(-1));
      next?.addEventListener('click', () => go(1));
      pager.addEventListener('news-events:expand', () => apply(true));

      let lastSize = pageSize();
      window.addEventListener('resize', () => {
        const size = pageSize();
        if (size === lastSize) return;
        lastSize = size;
        page = 0;
        apply();
      });

      apply();
    });
  }

  /* ------------------------------------------------------------------------
     "View all" toggles
     Markup: button[data-expand-toggle][aria-controls="<id>"][aria-expanded]
             #<id> contains [data-az-slider-track] or [data-pager-list]
     ------------------------------------------------------------------------ */
  function initToggles() {
    document.querySelectorAll('[data-expand-toggle]').forEach((button) => {
      const target = document.getElementById(button.getAttribute('aria-controls'));
      const list = target?.querySelector('[data-pager-list], [data-az-slider-track]');
      if (!list) return;

      button.addEventListener('click', () => {
        if (list.dataset.swapping) return;
        const expanded = button.getAttribute('aria-expanded') !== 'true';
        button.setAttribute('aria-expanded', String(expanded));

        swapItems(list, () => {
          target.classList.toggle('is-expanded', expanded);
          list.scrollTo({ left: 0, behavior: 'instant' });
          target.dispatchEvent(new CustomEvent('news-events:expand', { detail: { expanded } }));
          window.dispatchEvent(new Event('resize'));
        });
      });
    });
  }

  initCalendar();
  initPager();
  initToggles();
})();
