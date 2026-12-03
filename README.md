# AlZaytuna Complex — WordPress theme

`wp-theme/alzaytuna/` is the AlZaytuna website as a classic WordPress theme. Every word, image, link and form can be edited from the dashboard.

The site was converted from a static HTML build of the approved Figma design. That build is no longer in the working tree; it remains in git history (the `main` branch, up to commit `9306fd7`).

| | |
|---|---|
| WordPress | 6.5+ (tested on 7.1) |
| PHP | **8.3+**. The theme itself runs on 8.1, but Contact Form 7 6.2 requires PHP 8.3. |
| Plugins | [Secure Custom Fields](https://wordpress.org/plugins/secure-custom-fields/) (fields), [Contact Form 7](https://wordpress.org/plugins/contact-form-7/) (forms) |

## Set up in LocalWP

1. **Create the site in Local.** Open *Advanced options* and pick **PHP 8.3 or 8.4**; Local's default 8.2 can't activate Contact Form 7. Name it `alzaytuna`, or use another name and pass it to the sync script.
2. **Copy the theme in:**
   ```sh
   wp-theme/bin/sync-to-local.sh            # → ~/Local Sites/alzaytuna/…/themes/alzaytuna
   wp-theme/bin/sync-to-local.sh my-site    # another Local site folder
   wp-theme/bin/sync-to-local.sh --watch    # keep syncing while you work (brew install fswatch)
   ```
   The theme is copied, not symlinked, because Local's push to WP Engine skips symlinks.
3. **Install the plugins.** In *Plugins → Add New*, install and activate *Secure Custom Fields* and *Contact Form 7*.
4. **Activate the theme** in *Appearance → Themes*.
5. **Load the content.** Go to *Appearance → Starter content → Set up the site*, or run `wp alzaytuna seed` from Local's *Site shell*. This takes about 10 seconds. It:
   - creates the 9 designed pages with their templates and meta descriptions
   - fills every field with the design copy
   - imports the images into the Media Library
   - creates the 4 forms
   - adds 8 sample news articles and 12 sample events
   - builds the header and footer menus
   - sets *Home* as the front page

   You can run it again safely. It only creates what's missing and only fills fields that are still empty, so it never overwrites an edit.

## Push to WP Engine staging

Seed on Local, then use Local's **Push** to send the staging environment both the **files and the database**:

- The images live in the Media Library (uploads) and the content lives in the database, so pushing files alone leaves the staging site empty.
- Internal links are stored as relative paths (`/visitor-gateway/`), so they work on any domain.
- Set the WP Engine environment to **PHP 8.3+**: *User Portal → environment → PHP version*.
- Forms send mail to the site admin email. Configure SMTP on WP Engine (or the client's mail provider) before go-live.

## Editing content (for the client)

| What | Where |
|---|---|
| Header logo, header buttons, footer, contact details, social links, news defaults | **Site Settings** (admin menu) |
| Hero of any page (label, title, image) | Edit the page → **Hero** box |
| Each designed page's sections | Edit the page → **[Page name] page** box, one tab per section. Each section has a **Show this section** switch. |
| Menus | Appearance → Menus (*Primary navigation*, *Footer quick links*) |
| News | **News** (posts). The featured image is the card image; the excerpt is the card text. |
| Events | **Events**. The *Event details → Date* field drives the live calendar and the Mosque *Our Events* slider; assign the **Mosque** venue to show an event there. |
| Forms, recipients, messages | **Contact** (Contact Form 7). Pick which form a section shows in that section's fields. |

Lines in a title field break exactly where you press Enter. A section or item with no content is hidden instead of rendering empty.

### The Arabic button

*Site Settings → Header → Language switch button (Arabic).* The button appears only when **both** the label and the link are filled, and is hidden otherwise. Starter content leaves it empty. When the Arabic site is confirmed, enter e.g. `العربية` and its URL. The button is marked `lang="ar" dir="rtl" hreflang="ar"`.

## Behaviour that differs from the static build

- **Live calendar:** shows the days that have events (from *Events*), with month paging and an empty-month message. The static build filled every day with placeholder text.
- **Mosque › Our Events:** lists upcoming events at the chosen venue and is hidden when there are none.
- **Library:** the PDF *Download* and audio *Listen now* buttons appear once a file (or link) is added to the item. The static build's buttons pointed at `#`.
- **Section buttons:** buttons the static build pointed at `#` (*View complete calendar*, *View all books*) start empty. Add a label and link when there is a real destination.
- **Footer legal link:** set it under *Site Settings → Footer*. If it's left empty, the footer links to the WordPress Privacy Policy page once that page is published (*Settings → Privacy*).
- **Newsletter:** the form emails each subscriber to the admin. Connecting it to a mailing list (Mailchimp, Brevo…) is a later step.

## Architecture

```
wp-theme/alzaytuna/
├── functions.php              loads inc/ modules (no logic)
├── header.php, footer.php     document shell; <body data-page> drives the page CSS
├── page-templates/            one template per designed page (Template Name: …)
├── template-parts/
│   ├── header/, footer/       site header and footer
│   ├── components/            hero, section head, news card
│   └── sections/<page>/       one file per section; returns early when hidden or empty
├── single.php, single-alz_event.php, page.php, index.php, 404.php
├── inc/
│   ├── templates.php          template registry: file ↔ data-page ↔ CSS/JS per page
│   ├── assets.php             enqueue (filemtime versions, SRI on CDN files, defer)
│   ├── template-tags.php      alz_* helpers used by templates (escaping lives here)
│   ├── scf/                   field groups in code (bootstrap.php = builders)
│   ├── integrations/contact-form-7.php   [alz_submit] tag, form rendering
│   ├── post-types.php, events.php        Events CPT, Venue taxonomy, queries
│   ├── navigation.php         menu walkers that output the design's markup
│   ├── seo.php                description + Open Graph (off when an SEO plugin is active)
│   └── setup/                 starter content (seeder, admin screen, WP-CLI)
└── assets/                    CSS/JS/images from the static build + wordpress.css
```

`wp-theme/bin/sync-to-local.sh` copies the theme into a LocalWP site (see *Set up in LocalWP*).


- **Fields are registered in PHP**, not stored in the database. Every field key is stable (`field_alz_<group>_<name>`) and the groups are version-controlled. Don't edit or sync these groups from *SCF → Field Groups*; change `inc/scf/fields-*.php` instead.
- **Adding a section:** add the fields to the page's `fields-*.php` with `section()`, add a template part under `template-parts/sections/<page>/`, and call it from the page template.
- **Adding a page type:** register it in `inc/templates.php` (file, `data-page`, styles, scripts), then add the template and its field group.
- **CSS/JS:** `assets/css/core|components|animations.css` load everywhere, page styles load only on their template, and `wordpress.css` holds the WordPress-only rules (admin bar, CF7 states, editor content). The scripts are the static build's, with no build step.
- **Forms:** CF7 templates reuse the design's field classes. `[alz_submit class:… "Label"]` outputs the design's `<button>` with its arrow, which CF7's `<input type="submit">` can't hold.
