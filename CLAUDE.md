# Working in this repo

Star Group of Companies website redesign. Read README.md, docs/project-brief.md and docs/project-notes.md first.

## How to deliver work

- Every new page/section = one Code Snippets PHP snippet that registers a shortcode (`sg_<name>`), rendering the
  body only (no header/footer). Put it in `pages/<page>/<name>-snippet.php`, plus a paste copy without the `<?php`
  line in `pages/<page>/paste-into-code-snippets/<name>-snippet.txt`. Keep both in sync.
- Pick a new unique CSS prefix `sg-xx-` and PHP function prefix `sg_xx_` per snippet; scope all CSS under it.
- Document the shortcode, placement and attributes in the snippet's header comment, and add a row to the README table.
- Render a desktop (and ideally mobile) preview PNG next to the snippet when possible.
- Give the user install steps: Snippets → Add New (PHP, Run Everywhere) → Elementor Shortcode widget.

## Hard rules

- Follow the design system in the README exactly (colours, Arial, `letter-spacing: 0px !important` on all headings, 1200px max width).
- Never create another Cars CPT or duplicate ACF fields; read cars from CPT `cars` + ACF "Car Details" dynamically.
- Don't output schema/meta that Yoast SEO already handles.
- Escape all output (`esc_html`, `esc_url`, `esc_attr`), sanitize input, use nonces on forms.
- Blog archive and single post share `sg_sp_*` helpers wrapped in `function_exists`; change them in both files identically.
- Never alter bank details in the banking snippet unless the client gives new ones.
- Business email is info@stargroupofcompanies.com. Shop is /shop/.
