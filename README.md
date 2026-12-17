# Star Group of Companies – Website Redesign

Code, designs and notes for the redesign of **https://stargroupofcompanies.com/** (WordPress + Hello Elementor +
Elementor Pro + ACF + CPT UI + Code Snippets + WooCommerce).

Each redesigned page is a self-contained **Code Snippets PHP snippet that registers a shortcode**. The shortcode is
placed in Elementor (page or Theme Builder template) with a Shortcode widget. Snippets render the page body only; the
theme header and footer are untouched.

## Repository structure

```
README.md                     this file
CLAUDE.md                     rules for AI assistants working in this repo
docs/
  project-brief.md            master brief: business, design system, WordPress architecture
  project-notes.md            decisions, site facts, image URLs, page-by-page notes, status
pages/
  about/                      About Us page
  banking/                    Banking Details page
  blog/                       Single blog post + blog archive
  contact-us/                 Contact Us page
    *-snippet.php             source of truth (starts with <?php)
    paste-into-code-snippets/ same code without the <?php line, ready to paste into Code Snippets
    *-preview-*.png           rendered previews of the design
design/
  mockups/                    target designs for pages (some not built yet: homepage, inventory, vehicle detail, product)
  brand/                      logos
  photos/                     stock photography used in designs
  uploads/                    reference screenshots the client sent (old pages, blog brief refs, logo refs)
```

## Pages

| Page | Shortcode | Snippet file | CSS prefix | Where it goes |
|---|---|---|---|---|
| Single blog post | `[sg_single_post]` | `pages/blog/single-blog-post-snippet.php` | `sg-sp-` | Theme Builder **Single Post** template |
| Blog archive | `[sg_blog_archive]` | `pages/blog/blog-archive-snippet.php` | `sg-ba-` (+ shared `sg-sp-`) | Theme Builder **Archive** template |
| About Us | `[sg_about_page]` | `pages/about/about-us-snippet.php` | `sg-ab-` | About page |
| Banking Details | `[sg_banking_page]` | `pages/banking/banking-details-snippet.php` | `sg-bk-` | Banking Details page |
| Contact Us | `[sg_contact_page]` | `pages/contact-us/contact-us-snippet.php` | `sg-ct-` | Contact Us page |

Every snippet's header comment lists its optional shortcode attributes and defaults.

Notes:
- The blog archive and single post share guarded `sg_sp_*` helper functions (`function_exists` checks). Keep them identical in both files.
- Contact Us has a built-in form (`wp_mail` to info@stargroupofcompanies.com, nonce, honeypot, rate limit, hCaptcha). Settings in `sg_ct_settings()`.
- Banking data lives in `sg_bk_accounts()`. Never change bank details unless the client supplies new ones.

## Installing or updating a page

1. WordPress admin → **Snippets → Add New**, type **PHP**, name it e.g. "Contact Us Page - Shortcode".
2. Paste the content of `pages/<page>/paste-into-code-snippets/<name>.txt`.
3. Run setting: **Run Everywhere** (or "Only run on site front-end"). Save and activate.
4. In Elementor, add a full-width section with no padding, drop a **Shortcode** widget, enter the shortcode.
5. To update later, paste the new code over the old snippet. The shortcode stays the same.

## Design system (mandatory)

| Element | Hex |
|---|---|
| Primary Navy / Heading text | `#071B35` |
| Primary Blue (links, buttons, icons) | `#1761DF` |
| Accent Yellow (highlights) | `#FFC629` |
| White | `#FFFFFF` |
| Light Background | `#F3F6FA` |
| Body Text | `#52627A` |
| WhatsApp Green | `#08A832` |

- Font: `Arial, Helvetica, sans-serif`. No other fonts or palettes.
- **Every heading and title-like element must include `letter-spacing: 0px !important;`**
- Max content width 1200px; white cards with subtle borders and shadows; consistent button heights and radii.
- Responsive; no heavy gradients, glows or needless animation.

## Rules for dynamic data

- Cars come from the existing CPT `cars` and ACF group "Car Details" (`fob_price`, `chassis_no`, `model_code`,
  `transmission`, `registration_year__month`, `manufacture_year__month`, `mileage`, `engine_size`, `engine_code`,
  `doors`, `fuel`, `drive`, `ext_color`, `steering`, `seats`, `car_gallery`, `second-image`).
- Never create another Cars CPT or duplicate ACF fields. Always fetch vehicle data dynamically.
- Yoast SEO is installed: don't output duplicate schema or meta tags.

See [docs/project-brief.md](docs/project-brief.md) and [docs/project-notes.md](docs/project-notes.md) for full detail.
