/**
 * <site-header> — global header and primary navigation.
 *
 * Rendered into light DOM so the global stylesheets apply. The active page is
 * read from <body data-page="…"> and marked with aria-current="page".
 * Behaviour (toggle, scroll state) lives in main.js.
 */
(() => {
  'use strict';

  const NAV_ITEMS = [
    { id: 'about', label: 'About', href: 'about.html' },
    { id: 'mosque', label: 'Mosque', href: 'mosque.html' },
    { id: 'souq', label: 'Souq', href: 'souq.html' },
    { id: 'madrassah', label: 'Madrassah', href: 'madrassah.html' },
    { id: 'library', label: 'Library', href: 'library.html' },
    { id: 'news', label: 'News & Events', href: 'news-events.html' },
    { id: 'visitor-gateway', label: 'Visitor Gateway', href: 'visitor-gateway.html' },
    { id: 'contact', label: 'Contact', href: 'contact.html' },
  ];

  const ICON_MENU = `
    <svg class="icon-menu" width="18" height="7" viewBox="0 0 18 7" aria-hidden="true" focusable="false">
      <path d="M0 7V5L13.9711 4.94087V6.94087L0 7ZM0 2V0H18V2H0Z" fill="currentColor"/>
    </svg>`;

  const ICON_CLOSE = `
    <svg class="icon-close" width="11" height="11" viewBox="0 0 10.5 10.5" aria-hidden="true" focusable="false">
      <path d="M1.05 10.5L0 9.45L4.2 5.25L0 1.05L1.05 0L5.25 4.2L9.45 0L10.5 1.05L6.3 5.25L10.5 9.45L9.45 10.5L5.25 6.3L1.05 10.5Z" fill="currentColor"/>
    </svg>`;

  const actions = () => `
    <a class="btn-az btn-az--outline" href="#" lang="ar" dir="rtl" hreflang="ar">العربية</a>
    <a class="btn-az btn-az--lg" href="visitor-gateway.html">Plan your visit <span class="btn-az__arrow" aria-hidden="true">→</span></a>`;

  const navLinks = (currentPage) => NAV_ITEMS.map((item, index) => {
    const current = item.id === currentPage ? ' aria-current="page"' : '';
    return `<li class="site-nav__item" style="--i:${index}"><a class="site-nav__link" href="${item.href}"${current}>${item.label}</a></li>`;
  }).join('');

  const template = (currentPage) => `
    <header class="site-header" data-site-header>
      <div class="site-header__bar">
        <div class="az-container site-header__inner">
          <button class="site-header__toggle" type="button" data-nav-toggle aria-expanded="false" aria-controls="site-nav">
            <span class="site-header__icon" aria-hidden="true">${ICON_MENU}${ICON_CLOSE}</span>
            <span class="site-header__label" data-nav-label>Menu</span>
          </button>

          <a class="site-header__brand" href="index.html">
            <picture>
              <source media="(max-width: 991.98px)" srcset="assets/images/common/logo-light.svg">
              <img src="assets/images/common/logo.svg" width="181" height="40" alt="AlZaytuna Complex — Home">
            </picture>
          </a>

          <div class="site-header__actions">${actions()}</div>
        </div>
      </div>

      <nav class="site-nav" id="site-nav" data-site-nav aria-label="Primary" inert>
        <div class="site-nav__inner" data-lenis-prevent>
          <ul class="site-nav__list">${navLinks(currentPage)}</ul>
          <div class="site-nav__actions">${actions()}</div>
        </div>
      </nav>
    </header>`;

  class SiteHeader extends HTMLElement {
    connectedCallback() {
      if (this.hasAttribute('data-rendered')) return;
      this.innerHTML = template(document.body.dataset.page || '');
      this.setAttribute('data-rendered', '');
    }
  }

  if (!customElements.get('site-header')) {
    customElements.define('site-header', SiteHeader);
  }
})();
