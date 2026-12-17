# Project notes and decisions

Working notes collected while building the redesign (Oct–Dec 2026). Verify anything that might have changed on
the live site before relying on it.

## How code is delivered

- Every page design is a **PHP snippet for the Code Snippets plugin** that registers a **shortcode**.
- The shortcode is dropped into an **Elementor** page or **Theme Builder template** using the Shortcode widget
  (full-width section, no padding). The site header and footer stay as they are; snippets render the page body only.
- Code Snippets settings: type PHP, **Run Everywhere** (or "Only run on site front-end").
- Each page is its own snippet. Each snippet uses its own CSS class prefix so styles never collide.
- The `paste-into-code-snippets/*.txt` copies are identical to the `.php` files minus the opening `<?php` line,
  because Code Snippets adds that itself. Paste the `.txt` content.
- When updating a page, paste the new code over the old snippet; the shortcode stays the same.

## Snippets that already existed on the live site (not in this repo)

Built before this project, in Oct 2026: "Latest Blog Section - Homepage", "Featured Vehicles Section - Homepage",
"Transformer Spare Parts Homepage". Their code lives only in the site's Code Snippets admin.

## Site facts

- Cars CPT slug `cars` (CPT UI; supports title, featured image, excerpt; no editor). ACF group "Car Details"
  has 17 fields, including `fob_price` (text), `car_gallery` (gallery) and `second-image` (image). About 437 cars as of Nov 2026.
- Yoast SEO is installed, so snippets must not add duplicate schema/meta.
- MetForm is installed (forms and newsletter). hCaptcha plugin is installed.
- Transformer spare parts shop (WooCommerce): https://stargroupofcompanies.com/shop/
- Correct business email: info@stargroupofcompanies.com (the old contact page showed service@cardealerz.com, which is wrong).

## Images supplied for page heroes and cards

- General hero (default on all pages): https://stargroupofcompanies.com/wp-content/uploads/2026/10/bg-hero.png
- Global trade & logistics: https://stargroupofcompanies.com/wp-content/uploads/2026/10/Main-image-maritime-ports.png
- Transformer spare parts: https://stargroupofcompanies.com/wp-content/uploads/2026/07/Qualitrol-Blog-Transformer-Bushing-Monitoring-and-Bushing-Testing-1.jpg
- Automotive cards use the newest car's featured image, pulled live from the `cars` CPT.

## Group company logos and links (About Us page)

- Inter Dunia: https://stargroupofcompanies.com/wp-content/uploads/2025/11/Ai-file-02.png
- Aqua Logi: https://stargroupofcompanies.com/wp-content/uploads/2025/11/pngs-02.png
- Star Freight Trading: https://stargroupofcompanies.com/wp-content/uploads/2026/11/Star-Freight-Trading-Logo.png
  — links to https://starfreighttrading.com/ (logo and "Visit Website" open in a new tab).
- Websites for Inter Dunia and Aqua Logi were never supplied; add them the same way if they exist.

## Page-by-page decisions

- **Single blog post** `[sg_single_post]`: built from the "Caribbean Used Car Import Guide" design. Includes in-content
  car CTA, live vehicles sidebar, related posts, WhatsApp CTA, and an optional "Looking to buy a car for the Caribbean?"
  popup that opens **on page load** (the user asked for that, not after a delay).
- **Blog archive** `[sg_blog_archive]`: built from the "Star Group Insights & Updates" design. One Theme Builder Archive
  template covers the blog page, categories, tags, authors, dates and search. Posts per page comes from Settings > Reading;
  an odd number (5, 7, 9) fills the grid evenly because the first post is a large featured card.
  It shares guarded `sg_sp_*` helper functions with the single-post snippet; **keep those helpers identical in both files**.
- **About Us** `[sg_about_page]`: keeps the original text, adds cards for the three business areas, group company logos.
  "Trusted… Across the United States" was changed to "Around the World". Transformer card links to /shop/.
- **Banking Details** `[sg_banking_page]`: keeps every bank detail exactly (Star Freight & Trading FZC LLC and
  Inter Dunia Co. Ltd), adds copy buttons, a payment safety note and "How to pay" steps. Bank data lives in `sg_bk_accounts()`.
- **Contact Us** `[sg_contact_page]`: the user chose a **built-in PHP form** over MetForm. It sends with `wp_mail` to
  info@stargroupofcompanies.com (set in `sg_ct_settings()`), with nonce, honeypot, rate limit and hCaptcha via the
  installed hCaptcha plugin. A `form='[metform …]'` attribute still overrides it. Many hosts need an SMTP plugin
  (e.g. WP Mail SMTP) for delivery, and the hCaptcha keys must be set or visitors see an error.

## Status (Dec 17 2026)

All five snippets above are written. None were tested by Claude on the live site; the user installs and checks them.
Not yet redesigned (mockups exist in `design/mockups/`): homepage, vehicle inventory, vehicle detail page,
transformer product detail page, product page, car export promotion popup.
