# Star Group of Companies – Master Website Redesign Project Brief

> **Note:** This is the brief as it was stored with the original Claude project. Only the part below survived
> the export; the original text continued after "Verify exact field…" in section 3A (it went on to cover more
> content structures, SEO and other pages). If you still have the full brief, paste the rest at the end of this file.

**Website:** https://stargroupofcompanies.com/
**Platform:** WordPress, Elementor Pro, ACF, WooCommerce
**Project:** Complete Website Redesign
**Purpose:** Master reference for all design, development, SEO and future website improvements.

---

## 1. Project overview

Star Group of Companies is an international business network involved in:

1. **Automotive Trading:** Sourcing and exporting quality used vehicles from Japan and other international markets.
2. **Transformer Spare Parts:** Supplying transformer spare parts and electrical components for power, industrial, utility and commercial applications.
3. **Global Trade & Logistics:** International sourcing, shipping, logistics coordination and delivery.

The website must communicate these three business areas clearly while presenting Star Group as one connected international business network.

**Core positioning:** Star Group of Companies connects global markets through automotive trading, transformer spare parts, logistics and international sourcing.

### Primary business objective

The website should generate enquiries and business opportunities across its different business areas.

An additional marketing priority is converting existing organic blog traffic into visitors to the Automotive section, particularly potential used-car buyers in Caribbean markets.

---

## 2. Design system – mandatory

All redesigned pages must follow one consistent visual identity.

### Brand colours

| Element | Hex |
|---|---|
| Primary Navy | `#071B35` |
| Primary Blue | `#1761DF` |
| Accent Yellow | `#FFC629` |
| White | `#FFFFFF` |
| Light Background | `#F3F6FA` |
| Body Text | `#52627A` |
| Heading Text | `#071B35` |
| WhatsApp Green | `#08A832` |

### Typography

Use `Arial, Helvetica, sans-serif`.

**Mandatory CSS rule:** all headings and title-like elements must explicitly include
`letter-spacing: 0px !important;`

### General design rules

- Maximum content width: 1200px.
- Bold navy headings and readable body text.
- White cards with subtle borders and shadows.
- Yellow accents for important highlights.
- Blue for primary links, buttons and icons.
- Consistent button heights, spacing and border radii.
- Professional vehicle, industrial and logistics photography.
- Responsive layouts.
- Avoid excessive gradients, glow effects and unnecessary animation.

Do not introduce unrelated fonts or colour palettes.

---

## 3. WordPress architecture

The website already uses WordPress with Elementor and existing dynamic content structures.

**Installed technologies:** WordPress, Hello Elementor theme, Elementor Pro, Advanced Custom Fields (ACF / ACF Pro),
Custom Post Type UI, Code Snippets, WooCommerce. (Also found later: Yoast SEO, MetForm, hCaptcha.)

### Existing content structures

**A. Cars**

Existing Custom Post Type: `cars`. Existing ACF Field Group: Car Details.

Existing fields include: `fob_price`, `chassis_no`, `model_code`, `transmission`, `registration_year__month`,
`manufacture_year__month`, `mileage`, `engine_size`, `engine_code`, `doors`, `fuel`, `drive`, `ext_color`,
`steering`, `seats`, `car_gallery`, `second-image`.

Approximately 386 vehicle records were present when the redesign project was reviewed (about 437 by Nov 2026).

Rules:

- Never create another Cars CPT.
- Never duplicate existing ACF fields.
- Fetch all vehicle information dynamically.
- Verify exact field … *(brief text cut off here in the export)*
