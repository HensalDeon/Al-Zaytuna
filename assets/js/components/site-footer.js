/**
 * <site-footer> — global footer, newsletter form and floating chat button.
 *
 * Rendered into light DOM so the global stylesheets apply. Behaviour
 * (accordion on mobile, form handling, parallax) lives in main.js.
 */
(() => {
  'use strict';

  const QUICK_LINKS = [
    { label: 'Mosque', href: 'mosque.html' },
    { label: 'Souq', href: 'souq.html' },
    { label: 'Madrassah', href: 'madrassah.html' },
    { label: 'Plan your visit', href: 'visitor-gateway.html' },
    { label: 'About us', href: 'about.html' },
    { label: 'Library', href: 'library.html' },
    { label: 'News & Events', href: 'news-events.html' },
    { label: 'Contact us', href: 'contact.html' },
  ];

  const SOCIAL_LINKS = [
    { label: 'LinkedIn', href: '#', icon: 'icon-linkedin.svg', width: 16, height: 15 },
    { label: 'Instagram', href: '#', icon: 'icon-instagram.svg', width: 15, height: 15 },
    { label: 'X (Twitter)', href: '#', icon: 'icon-twitter.svg', width: 20, height: 15 },
  ];

  const ICON_CHAT = `
    <svg width="25" height="25" viewBox="0 0 25 25" aria-hidden="true" focusable="false">
      <path d="M22.9167 22.9167L18.75 18.75H8.33333C7.76042 18.75 7.26997 18.546 6.86198 18.138C6.45399 17.73 6.25 17.2396 6.25 16.6667V15.625H17.7083C18.2813 15.625 18.7717 15.421 19.1797 15.013C19.5877 14.605 19.7917 14.1146 19.7917 13.5417V6.25H20.8333C21.4063 6.25 21.8967 6.45399 22.3047 6.86198C22.7127 7.26997 22.9167 7.76042 22.9167 8.33333V22.9167ZM4.16667 12.6823L5.39063 11.4583H15.625V4.16667H4.16667V12.6823ZM2.08333 17.7083V4.16667C2.08333 3.59375 2.28733 3.1033 2.69531 2.69531C3.1033 2.28733 3.59375 2.08333 4.16667 2.08333H15.625C16.1979 2.08333 16.6884 2.28733 17.0964 2.69531C17.5043 3.1033 17.7083 3.59375 17.7083 4.16667V11.4583C17.7083 12.0313 17.5043 12.5217 17.0964 12.9297C16.6884 13.3377 16.1979 13.5417 15.625 13.5417H6.25L2.08333 17.7083Z" fill="currentColor"/>
    </svg>`;

  const chevron = '<img class="site-footer__chevron" src="assets/images/icons/icon-chevron.svg" width="6" height="9" alt="">';

  const template = () => `
    <footer class="site-footer">
      <div class="az-container site-footer__intro">
        <img class="site-footer__emblem" src="assets/images/common/emblem.svg" width="50" height="49" alt="" loading="lazy" data-reveal="zoom">
        <h2 class="site-footer__title" data-reveal="up">A Legacy Reimagined for Abu Dhabi</h2>
        <p class="site-footer__lead" data-reveal="up" data-reveal-delay="100">
          Inspired by the timeless spirit of AlZaytuna, the complex brings together worship, learning, culture,
          and community within a contemporary destination designed to serve generations to come.
        </p>
      </div>

      <div class="site-footer__grid">
        <section class="site-footer__col site-footer__col--visit" aria-labelledby="footer-visit-title">
          <h3 class="site-footer__heading" id="footer-visit-title">
            <button class="site-footer__toggle" type="button" data-footer-toggle aria-expanded="true" aria-controls="footer-visit">
              Visit ${chevron}
            </button>
          </h3>
          <div class="site-footer__panel" id="footer-visit">
            <div class="site-footer__panel-inner">
              <div class="site-footer__panel-body">
                <address class="site-footer__address">AlZaytuna Complex<br>Abu Dhabi, United Arab Emirates</address>
                <p class="site-footer__desc">A destination for worship, education, culture, and community.</p>
                <a class="site-footer__email" href="mailto:info@alzaytunacomplex.ae">info@alzaytunacomplex.ae <span aria-hidden="true">→</span></a>
              </div>
            </div>
          </div>
        </section>

        <section class="site-footer__col is-collapsed" aria-labelledby="footer-links-title">
          <h3 class="site-footer__heading" id="footer-links-title">
            <button class="site-footer__toggle" type="button" data-footer-toggle aria-expanded="false" aria-controls="footer-links">
              Quick links ${chevron}
            </button>
          </h3>
          <div class="site-footer__panel" id="footer-links">
            <div class="site-footer__panel-inner">
              <nav class="site-footer__panel-body" aria-label="Footer">
                <ul class="site-footer__links">
                  ${QUICK_LINKS.map((link) => `<li><a href="${link.href}">${link.label}</a></li>`).join('')}
                </ul>
              </nav>
            </div>
          </div>
        </section>

        <section class="site-footer__col" aria-labelledby="footer-newsletter-title">
          <h3 class="site-footer__heading">
            <span class="site-footer__heading--static" id="footer-newsletter-title">Stay connected</span>
          </h3>
          <form class="site-footer__form" data-az-form data-success-message="Thank you for subscribing." novalidate>
            <div class="az-field">
              <label class="visually-hidden" for="newsletter-name">Name</label>
              <input class="az-field__input" id="newsletter-name" name="name" type="text" autocomplete="name" placeholder="Enter your Name" required>
            </div>
            <div class="az-field">
              <label class="visually-hidden" for="newsletter-email">Email address</label>
              <input class="az-field__input" id="newsletter-email" name="email" type="email" autocomplete="email" placeholder="Enter your Email Address" required>
            </div>
            <div>
              <button class="btn-az btn-az--light" type="submit">Subscribe Now <span class="btn-az__arrow" aria-hidden="true">→</span></button>
              <p class="az-form-status" data-form-status role="status" aria-live="polite"></p>
            </div>
          </form>
        </section>
      </div>

      <div class="site-footer__bottom">
        <div class="site-footer__cell site-footer__cell--social">
          <ul class="site-footer__social">
            ${SOCIAL_LINKS.map((item) => `
              <li>
                <a href="${item.href}" aria-label="${item.label}" target="_blank" rel="noopener noreferrer">
                  <img src="assets/images/icons/${item.icon}" width="${item.width}" height="${item.height}" alt="" loading="lazy">
                </a>
              </li>`).join('')}
          </ul>
        </div>
        <div class="site-footer__cell site-footer__cell--legal">
          <a class="site-footer__legal" href="#">Privacy policy</a>
        </div>
        <div class="site-footer__cell site-footer__cell--copy">
          <p>© <span data-current-year>2026</span> AlZaytuna Complex. All Rights Reserved.</p>
        </div>
      </div>

      <div class="site-footer__aerial">
        <img class="site-footer__aerial-img" src="assets/images/common/footer-aerial.jpg" width="2400" height="1350"
             alt="Aerial rendering of the AlZaytuna Complex in Abu Dhabi" loading="lazy" decoding="async" data-parallax="0.08">
        <a class="btn-az btn-az--light" href="visitor-gateway.html" data-reveal="up">Plan your visit <span class="btn-az__arrow" aria-hidden="true">→</span></a>
      </div>
    </footer>

    <a class="az-chat" href="contact.html" aria-label="Chat with us">${ICON_CHAT}</a>`;

  class SiteFooter extends HTMLElement {
    connectedCallback() {
      if (this.hasAttribute('data-rendered')) return;
      this.innerHTML = template();
      this.setAttribute('data-rendered', '');
    }
  }

  if (!customElements.get('site-footer')) {
    customElements.define('site-footer', SiteFooter);
  }
})();
