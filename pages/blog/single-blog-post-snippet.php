<?php
/**
 * Snippet name: Single Blog Post Page - Shortcode
 * Shortcode:    [sg_single_post]
 *
 * Renders the full single blog post layout (hero, breadcrumb, article, in-content
 * car CTA, share bar, prev/next, related articles, sidebar with live vehicles from
 * the existing `cars` CPT, categories, optional newsletter, bottom CTA and an
 * optional "Looking to buy a car for the Caribbean?" popup).
 *
 * Place it inside an Elementor Theme Builder "Single Post" template (Shortcode widget).
 * Code Snippets: Run Everywhere (or "Only run on site front-end").
 *
 * Optional attributes (all have sensible defaults):
 *   cars_url="https://stargroupofcompanies.com/cars/"   Vehicle inventory page
 *   contact_url="https://stargroupofcompanies.com/contact-us/"
 *   blog_url="https://stargroupofcompanies.com/blogs/"
 *   whatsapp="971528106256"            Number used for "WhatsApp Us" buttons
 *   hero_image="https://.../container-port.jpg"   Hero background (default: post featured image)
 *   promo_image="https://.../caribbean-car.jpg"   Car image for the Caribbean promo boxes (default: latest car photo)
 *   newsletter=""                       e.g. newsletter='[metform form_id="123"]' (card is hidden when empty)
 *   vehicles="3"                        Number of cars in the sidebar
 *   related="3"                         Number of related articles
 *   hero="yes" | "no"
 *   inline_cta="yes" | "no"             Car CTA box injected before the 2nd H2 of the article
 *   popup="yes" | "no"                  Caribbean car popup (shown once per browser session)
 *   popup_delay="6"                     Seconds after page load before the popup appears (0 = right away)
 *
 * Uses only existing structures: post type `cars`, ACF fields `fob_price`, `car_gallery`,
 * `second-image`. No CPTs or fields are registered here.
 */

if ( ! defined( 'ABSPATH' ) ) {
	return;
}

if ( ! function_exists( 'sg_sp_icon' ) ) {
	/** Small inline SVG icon set (stroke icons, inherit currentColor). */
	function sg_sp_icon( $name, $size = 16 ) {
		$paths = array(
			'home'     => '<path d="M3 10.5 12 3l9 7.5"/><path d="M5 9.5V21h5v-6h4v6h5V9.5"/>',
			'chev'     => '<path d="m9 6 6 6-6 6"/>',
			'arrow'    => '<path d="M5 12h14"/><path d="m13 6 6 6-6 6"/>',
			'arrow-l'  => '<path d="M19 12H5"/><path d="m11 6-6 6 6 6"/>',
			'calendar' => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/>',
			'clock'    => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
			'user'     => '<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/>',
			'mail'     => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
			'send'     => '<path d="M22 2 11 13"/><path d="M22 2 15 22l-4-9-9-4 20-7z"/>',
			'link'     => '<path d="M10 13a5 5 0 0 0 7 0l3-3a5 5 0 0 0-7-7l-1 1"/><path d="M14 11a5 5 0 0 0-7 0l-3 3a5 5 0 0 0 7 7l1-1"/>',
			'close'    => '<path d="M6 6l12 12M18 6 6 18"/>',
			'car'      => '<path d="M5 16V11l2-5h10l2 5v5"/><path d="M3 16h18v3H3z"/><circle cx="7.5" cy="13" r="1"/><circle cx="16.5" cy="13" r="1"/>',
			'ship'     => '<path d="M3 17c2 2 4 2 6 0s4-2 6 0 4 2 6 0"/><path d="M5 14 4 10h16l-1 4"/><path d="M8 10V6h8v4M12 3v3"/>',
			'shield'   => '<path d="M12 3 4 6v6c0 5 3.5 8 8 9 4.5-1 8-4 8-9V6z"/><path d="m9 12 2 2 4-4"/>',
		);
		$brand = array(
			'facebook' => '<path fill="currentColor" stroke="none" d="M14 8.5V6.8c0-.8.2-1.3 1.4-1.3H17V2.6c-.3 0-1.3-.1-2.4-.1-2.4 0-4 1.4-4 4.1v1.9H8V11.7h2.6V21.5H14v-9.8h2.6l.4-3.2z"/>',
			'linkedin' => '<path fill="currentColor" stroke="none" d="M4.98 3.5a2.5 2.5 0 1 1 0 5 2.5 2.5 0 0 1 0-5zM3 9.5h4V21H3zM9.5 9.5h3.8v1.6h.1c.5-1 1.8-2 3.8-2 4 0 4.8 2.6 4.8 6V21h-4v-5.2c0-1.2 0-2.8-1.7-2.8s-2 1.3-2 2.7V21h-4z"/>',
			'x'        => '<path fill="currentColor" stroke="none" d="M17.8 3h3.1l-6.8 7.7L22 21h-6.2l-4.9-6.4L5.3 21H2.2l7.2-8.3L1.8 3h6.4l4.4 5.8zm-1.1 16.2h1.7L7.4 4.7H5.6z"/>',
			'whatsapp' => '<path fill="currentColor" stroke="none" d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm0 18.2a8.2 8.2 0 0 1-4.2-1.1l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2zm4.5-6.1c-.2-.1-1.5-.7-1.7-.8-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.3-.4.2-.4.7-1.4.1-.2 0-.3 0-.4l-.8-1.8c-.2-.5-.4-.4-.6-.4h-.5a1 1 0 0 0-.7.3 3 3 0 0 0-.9 2.2c0 1.3 1 2.6 1.1 2.8.1.2 1.9 2.9 4.6 4 1.7.7 2.4.8 3.2.7.5-.1 1.5-.6 1.8-1.2.2-.6.2-1.1.1-1.2l-.5-.3z"/>',
		);
		if ( isset( $brand[ $name ] ) ) {
			return '<svg class="sg-sp-ico" width="' . (int) $size . '" height="' . (int) $size . '" viewBox="0 0 24 24" aria-hidden="true" focusable="false">' . $brand[ $name ] . '</svg>';
		}
		if ( ! isset( $paths[ $name ] ) ) {
			return '';
		}
		return '<svg class="sg-sp-ico" width="' . (int) $size . '" height="' . (int) $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $paths[ $name ] . '</svg>';
	}
}

if ( ! function_exists( 'sg_sp_image_url' ) ) {
	/** Normalises an ACF image value (ID, array or URL) into a URL. */
	function sg_sp_image_url( $value, $size = 'medium_large' ) {
		if ( empty( $value ) ) {
			return '';
		}
		if ( is_numeric( $value ) ) {
			$src = wp_get_attachment_image_url( (int) $value, $size );
			return $src ? $src : '';
		}
		if ( is_array( $value ) ) {
			if ( ! empty( $value['ID'] ) ) {
				$src = wp_get_attachment_image_url( (int) $value['ID'], $size );
				if ( $src ) {
					return $src;
				}
			}
			if ( ! empty( $value['sizes'][ $size ] ) ) {
				return $value['sizes'][ $size ];
			}
			return ! empty( $value['url'] ) ? $value['url'] : '';
		}
		return is_string( $value ) ? $value : '';
	}
}

if ( ! function_exists( 'sg_sp_car_field' ) ) {
	function sg_sp_car_field( $name, $post_id ) {
		if ( function_exists( 'get_field' ) ) {
			return get_field( $name, $post_id );
		}
		return get_post_meta( $post_id, $name, true );
	}
}

if ( ! function_exists( 'sg_sp_car_image' ) ) {
	/** Car photo: featured image, then first car_gallery image, then second-image. */
	function sg_sp_car_image( $car_id, $size = 'medium_large' ) {
		$src = get_the_post_thumbnail_url( $car_id, $size );
		if ( $src ) {
			return $src;
		}
		$gallery = sg_sp_car_field( 'car_gallery', $car_id );
		if ( is_array( $gallery ) && ! empty( $gallery ) ) {
			$src = sg_sp_image_url( reset( $gallery ), $size );
			if ( $src ) {
				return $src;
			}
		}
		return sg_sp_image_url( sg_sp_car_field( 'second-image', $car_id ), $size );
	}
}

if ( ! function_exists( 'sg_sp_price' ) ) {
	/** Formats fob_price ("7950" -> "$ 7,950"). Text values are shown as entered. */
	function sg_sp_price( $raw ) {
		$raw = is_string( $raw ) || is_numeric( $raw ) ? trim( (string) $raw ) : '';
		$num = preg_replace( '/[^0-9.]/', '', $raw );
		if ( '' === $raw || '' === $num || 0.0 === (float) $num ) {
			return __( 'Price on request', 'sg' );
		}
		if ( preg_match( '/^\$?\s*[0-9.,]+$/', $raw ) ) {
			return '$ ' . number_format_i18n( (float) $num, ( floor( (float) $num ) == (float) $num ) ? 0 : 2 );
		}
		return $raw;
	}
}

if ( ! function_exists( 'sg_sp_primary_category' ) ) {
	/** Yoast primary category when set, else the first category. */
	function sg_sp_primary_category( $post_id ) {
		$primary_id = (int) get_post_meta( $post_id, '_yoast_wpseo_primary_category', true );
		if ( $primary_id ) {
			$term = get_term( $primary_id, 'category' );
			if ( $term && ! is_wp_error( $term ) ) {
				return $term;
			}
		}
		$cats = get_the_category( $post_id );
		return ! empty( $cats ) ? $cats[0] : null;
	}
}

if ( ! function_exists( 'sg_sp_post_content' ) ) {
	/** Post content with the_content filters, Elementor-aware and recursion-safe. */
	function sg_sp_post_content( $post_id ) {
		static $running = false;
		if ( $running ) {
			return '';
		}
		$running = true;
		$html    = '';
		if ( class_exists( '\Elementor\Plugin' ) && 'builder' === get_post_meta( $post_id, '_elementor_edit_mode', true ) ) {
			$html = \Elementor\Plugin::$instance->frontend->get_builder_content_for_display( $post_id );
		}
		if ( '' === trim( (string) $html ) ) {
			$raw  = get_post_field( 'post_content', $post_id );
			$raw  = str_replace( array( '[sg_single_post]', '[sg_single_post ]' ), '', $raw );
			$html = apply_filters( 'the_content', $raw );
			$html = str_replace( ']]>', ']]&gt;', $html );
		}
		$running = false;
		return $html;
	}
}

if ( ! function_exists( 'sg_sp_inject_cta' ) ) {
	/** Inserts the CTA before the 2nd <h2>; falls back to after the 3rd paragraph. */
	function sg_sp_inject_cta( $html, $cta ) {
		if ( preg_match_all( '/<h2[\s>]/i', $html, $m, PREG_OFFSET_CAPTURE ) && count( $m[0] ) >= 2 ) {
			$pos = $m[0][1][1];
			return substr( $html, 0, $pos ) . $cta . substr( $html, $pos );
		}
		if ( preg_match_all( '/<\/p>/i', $html, $m, PREG_OFFSET_CAPTURE ) && count( $m[0] ) >= 4 ) {
			$pos = $m[0][2][1] + 4;
			return substr( $html, 0, $pos ) . $cta . substr( $html, $pos );
		}
		return $html;
	}
}

if ( ! function_exists( 'sg_sp_styles' ) ) {
	function sg_sp_styles() {
		return <<<'CSS'
<style id="sg-single-post-css">
.sg-sp{--sg-navy:#071B35;--sg-blue:#1761DF;--sg-yellow:#FFC629;--sg-white:#FFFFFF;--sg-light:#F3F6FA;--sg-text:#52627A;--sg-head:#071B35;--sg-wa:#08A832;--sg-border:#E1E7EF;--sg-chip:#E8F0FD;--sg-shadow:0 4px 16px rgba(7,27,53,.06);--sg-radius:8px;
font-family:Arial,Helvetica,sans-serif;color:var(--sg-text);font-size:16px;line-height:1.65;background:var(--sg-white);width:100%;overflow-x:clip}
.sg-sp *,.sg-sp *::before,.sg-sp *::after{box-sizing:border-box}
.sg-sp h1,.sg-sp h2,.sg-sp h3,.sg-sp h4,.sg-sp h5,.sg-sp h6,.sg-sp .sg-sp-title,.sg-sp .sg-sp-hero-title,.sg-sp .sg-sp-eyebrow,.sg-sp .sg-sp-card-title,.sg-sp .sg-sp-cta-title,.sg-sp .sg-sp-popup-title{font-family:Arial,Helvetica,sans-serif;color:var(--sg-head);font-weight:700;letter-spacing:0px !important;text-transform:none}
.sg-sp a{color:var(--sg-blue);text-decoration:none}
.sg-sp a:hover{text-decoration:underline}
.sg-sp img{max-width:100%;height:auto;display:block}
.sg-sp .sg-sp-ico{flex-shrink:0;vertical-align:middle}
.sg-sp-wrap{max-width:1200px;margin:0 auto;padding:0 16px}
@media(min-width:768px){.sg-sp-wrap{padding:0 20px}}

/* Buttons */
.sg-sp .sg-sp-btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;min-height:46px;padding:0 22px;border-radius:6px;font-weight:700;font-size:15px;line-height:1.2;border:2px solid transparent;text-decoration:none !important;transition:background-color .2s,border-color .2s,color .2s;cursor:pointer;font-family:inherit}
.sg-sp .sg-sp-btn--blue{background:var(--sg-blue);color:#fff}
.sg-sp .sg-sp-btn--blue:hover{background:#0F4FBF;color:#fff}
.sg-sp .sg-sp-btn--yellow{background:var(--sg-yellow);color:var(--sg-navy)}
.sg-sp .sg-sp-btn--yellow:hover{background:#F2B700;color:var(--sg-navy)}
.sg-sp .sg-sp-btn--outline{background:transparent;color:#fff;border-color:#fff}
.sg-sp .sg-sp-btn--outline:hover{background:#fff;color:var(--sg-navy)}
.sg-sp .sg-sp-btn--outline-navy{background:#fff;color:var(--sg-navy);border-color:var(--sg-navy)}
.sg-sp .sg-sp-btn--outline-navy:hover{background:var(--sg-navy);color:#fff}
.sg-sp .sg-sp-btn--wa{background:var(--sg-wa);color:#fff}
.sg-sp .sg-sp-btn--wa:hover{background:#06902a;color:#fff}
.sg-sp .sg-sp-btn--block{width:100%}
.sg-sp .sg-sp-more{display:inline-flex;align-items:center;gap:6px;font-weight:700;font-size:14px;color:var(--sg-blue)}

/* Hero */
.sg-sp-hero{position:relative;background-color:var(--sg-navy);background-size:cover;background-position:center right;color:#fff}
.sg-sp-hero::before{content:"";position:absolute;inset:0;background:linear-gradient(90deg,rgba(7,27,53,.96) 0%,rgba(7,27,53,.85) 45%,rgba(7,27,53,.35) 100%)}
.sg-sp-hero::after{content:"";position:absolute;right:0;bottom:0;width:90px;height:100%;background:var(--sg-yellow);clip-path:polygon(100% 0,100% 100%,0 100%);opacity:.95}
.sg-sp-hero .sg-sp-wrap{position:relative;z-index:1;padding-top:44px;padding-bottom:44px}
.sg-sp .sg-sp-eyebrow{display:inline-flex;align-items:center;gap:10px;margin:0 0 8px;font-size:14px;font-weight:700;color:#fff;text-transform:uppercase}
.sg-sp .sg-sp-eyebrow::before{content:"";width:5px;height:18px;background:var(--sg-yellow);border-radius:1px}
.sg-sp .sg-sp-hero-title{margin:0 0 10px;font-size:44px;line-height:1.1;color:#fff}
.sg-sp-hero-sub{margin:0;max-width:540px;color:#DCE4F0;font-size:16px;line-height:1.55}

/* Breadcrumb */
.sg-sp-crumbs{background:var(--sg-light);border-bottom:1px solid var(--sg-border);font-size:14px}
.sg-sp-crumbs ol{list-style:none;margin:0;padding:12px 0;display:flex;flex-wrap:wrap;align-items:center;gap:6px}
.sg-sp-crumbs li{display:inline-flex;align-items:center;gap:6px;color:var(--sg-head)}
.sg-sp-crumbs a{color:var(--sg-head)}
.sg-sp-crumbs .sg-sp-ico{color:var(--sg-head)}
.sg-sp-crumbs li[aria-current]{color:var(--sg-text);min-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;max-width:100%}

/* Layout */
.sg-sp-body{padding:36px 0 56px}
.sg-sp-grid{display:grid;grid-template-columns:minmax(0,1fr) 330px;gap:40px;align-items:start}
.sg-sp-side{display:flex;flex-direction:column;gap:24px}
@media(max-width:1024px){.sg-sp-grid{grid-template-columns:minmax(0,1fr) 300px;gap:28px}}
@media(max-width:900px){.sg-sp-grid{grid-template-columns:1fr}}

/* Article header */
.sg-sp-meta{display:flex;flex-wrap:wrap;align-items:center;gap:10px 18px;font-size:14px;margin-bottom:14px}
.sg-sp .sg-sp-chip{display:inline-block;background:var(--sg-chip);color:var(--sg-blue);font-size:12px;font-weight:700;padding:4px 10px;border-radius:4px;line-height:1.4}
.sg-sp .sg-sp-chip:hover{text-decoration:none;background:#D7E5FC}
.sg-sp-meta-item{display:inline-flex;align-items:center;gap:6px;color:var(--sg-text)}
.sg-sp .sg-sp-title{font-size:36px;line-height:1.18;margin:0 0 12px}
.sg-sp-excerpt{font-size:18px;line-height:1.55;margin:0 0 22px;color:var(--sg-text)}
.sg-sp-featured{margin:0 0 28px;border-radius:var(--sg-radius);overflow:hidden;background:var(--sg-light)}
.sg-sp-featured img{width:100%;aspect-ratio:16/9;object-fit:cover}

/* Article content */
.sg-sp-content{font-size:16px;line-height:1.75;color:var(--sg-text);overflow-wrap:break-word}
.sg-sp-content>*:first-child{margin-top:0}
.sg-sp-content p{margin:0 0 18px}
.sg-sp-content h2{position:relative;font-size:26px;line-height:1.25;margin:34px 0 14px;padding-left:16px}
.sg-sp-content h2::before{content:"";position:absolute;left:0;top:.18em;bottom:.18em;width:5px;background:var(--sg-yellow);border-radius:1px}
.sg-sp-content h3{font-size:21px;line-height:1.3;margin:28px 0 10px}
.sg-sp-content h4{font-size:18px;margin:24px 0 8px}
.sg-sp-content a{text-decoration:underline;text-underline-offset:2px}
.sg-sp-content strong{color:var(--sg-head)}
.sg-sp-content ul{list-style:none;margin:0 0 20px;padding:0}
.sg-sp-content ul li{position:relative;padding-left:30px;margin:0 0 8px}
.sg-sp-content ul li::before{content:"";position:absolute;left:0;top:.28em;width:19px;height:19px;border-radius:50%;background:var(--sg-yellow) url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23071B35' stroke-width='3.2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 12.5 4 4 8-9'/%3E%3C/svg%3E") center/12px no-repeat}
.sg-sp-content ol{margin:0 0 20px;padding-left:22px}
.sg-sp-content ol li{margin:0 0 8px;padding-left:4px}
.sg-sp-content ol li::marker{color:var(--sg-blue);font-weight:700}
.sg-sp-content blockquote{margin:24px 0;padding:18px 22px;background:var(--sg-light);border-left:5px solid var(--sg-yellow);border-radius:0 var(--sg-radius) var(--sg-radius) 0;color:var(--sg-head);font-size:17px}
.sg-sp-content blockquote p:last-child{margin:0}
.sg-sp-content img{border-radius:var(--sg-radius)}
.sg-sp-content figure{margin:24px 0}
.sg-sp-content figcaption{font-size:13px;color:var(--sg-text);margin-top:6px;text-align:center}
.sg-sp-content table{width:100%;border-collapse:collapse;margin:0 0 22px;font-size:15px;display:block;overflow-x:auto}
.sg-sp-content th,.sg-sp-content td{border:1px solid var(--sg-border);padding:10px 12px;text-align:left}
.sg-sp-content th{background:var(--sg-light);color:var(--sg-head)}
.sg-sp-content iframe,.sg-sp-content video{max-width:100%}

/* Inline CTA */
.sg-sp-inline-cta{position:relative;display:grid;grid-template-columns:minmax(0,1.15fr) minmax(0,1fr);align-items:center;gap:12px;margin:30px 0;padding:26px 28px;background:var(--sg-navy);border-radius:var(--sg-radius);overflow:hidden;box-shadow:var(--sg-shadow)}
.sg-sp-inline-cta::after{content:"";position:absolute;right:0;top:0;width:48px;height:100%;background:var(--sg-yellow);clip-path:polygon(100% 0,100% 100%,0 100%);opacity:.95}
.sg-sp .sg-sp-inline-cta .sg-sp-cta-title{position:relative;margin:0 0 8px;padding-left:16px;font-size:26px;line-height:1.2;color:#fff}
.sg-sp-inline-cta .sg-sp-cta-title::before{content:"";position:absolute;left:0;top:.15em;bottom:.15em;width:5px;background:var(--sg-yellow)}
.sg-sp-inline-cta .sg-sp-cta-title span{color:var(--sg-yellow)}
.sg-sp-inline-cta p{margin:0 0 16px;color:#DCE4F0;font-size:15px;line-height:1.5}
.sg-sp-inline-cta .sg-sp-btn{min-height:42px;font-size:14px}
.sg-sp-inline-cta-img{position:relative;z-index:1;align-self:stretch;display:flex;align-items:center}
.sg-sp-inline-cta-img img{width:100%;height:100%;max-height:190px;object-fit:cover;border-radius:6px}
@media(max-width:600px){.sg-sp-inline-cta{grid-template-columns:1fr;padding:22px 20px}.sg-sp-inline-cta-img{order:-1}.sg-sp-inline-cta-img img{max-height:170px}.sg-sp-inline-cta-text{padding-right:30px}}

/* Tags */
.sg-sp-tags{display:flex;flex-wrap:wrap;gap:8px;margin:26px 0 0}
.sg-sp-tags a{font-size:13px;padding:5px 12px;border:1px solid var(--sg-border);border-radius:20px;color:var(--sg-head)}
.sg-sp-tags a:hover{border-color:var(--sg-blue);color:var(--sg-blue);text-decoration:none}

/* Share */
.sg-sp-share{display:flex;flex-wrap:wrap;align-items:center;gap:12px 18px;margin:30px 0 0;padding:14px 18px;background:var(--sg-light);border-radius:var(--sg-radius)}
.sg-sp-share-label{font-weight:700;color:var(--sg-head);font-size:15px;margin-right:auto}
.sg-sp-share-list{display:flex;flex-wrap:wrap;gap:10px}
.sg-sp .sg-sp-share-btn{display:inline-flex;align-items:center;justify-content:center;width:38px;height:38px;border-radius:6px;color:#fff;background:var(--sg-blue);border:0;cursor:pointer;padding:0;text-decoration:none !important;transition:opacity .2s}
.sg-sp .sg-sp-share-btn:hover{opacity:.88;color:#fff}
.sg-sp .sg-sp-share-btn--x{background:#000}
.sg-sp .sg-sp-share-btn--wa{background:var(--sg-wa)}
.sg-sp .sg-sp-share-btn--copy{background:#fff;color:var(--sg-navy);border:1px solid var(--sg-border)}
.sg-sp .sg-sp-share-btn--copy:hover{color:var(--sg-navy)}
.sg-sp .sg-sp-share-btn--copy.is-copied{background:var(--sg-wa);color:#fff;border-color:var(--sg-wa)}
@media(min-width:601px){.sg-sp-share-label{margin-right:0;min-width:140px}}

/* Prev / next */
.sg-sp-pn{display:grid;grid-template-columns:1fr 1fr;margin:26px 0 0;border-top:1px solid var(--sg-border);border-bottom:1px solid var(--sg-border)}
.sg-sp .sg-sp-pn a{display:flex;align-items:center;gap:14px;padding:18px 12px;color:var(--sg-head);text-decoration:none}
.sg-sp .sg-sp-pn a:hover .sg-sp-pn-title{color:var(--sg-blue)}
.sg-sp-pn-next{border-left:1px solid var(--sg-border);text-align:right}
.sg-sp .sg-sp-pn-next a{justify-content:flex-end}
.sg-sp-pn small{display:block;font-size:12px;color:var(--sg-text);margin-bottom:3px}
.sg-sp-pn-title{display:block;font-weight:700;font-size:15px;line-height:1.35;color:var(--sg-head);letter-spacing:0px !important}
.sg-sp-pn .sg-sp-ico{color:var(--sg-head)}
@media(max-width:600px){.sg-sp-pn{grid-template-columns:1fr}.sg-sp-pn-next{border-left:0;border-top:1px solid var(--sg-border)}}

/* Section heading */
.sg-sp .sg-sp-sec-title{position:relative;font-size:24px;line-height:1.25;margin:0 0 18px;padding-left:16px}
.sg-sp .sg-sp-sec-title::before{content:"";position:absolute;left:0;top:.15em;bottom:.15em;width:5px;background:var(--sg-yellow);border-radius:1px}

/* Cards */
.sg-sp-card{background:#fff;border:1px solid var(--sg-border);border-radius:var(--sg-radius);box-shadow:var(--sg-shadow)}
.sg-sp-related{margin-top:44px}
.sg-sp-related-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:20px}
@media(max-width:1024px) and (min-width:901px){.sg-sp-related-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:700px){.sg-sp-related-grid{grid-template-columns:1fr}}
.sg-sp-post-card{display:flex;flex-direction:column;overflow:hidden;transition:box-shadow .2s,transform .2s}
.sg-sp-post-card:hover{box-shadow:0 8px 24px rgba(7,27,53,.10);transform:translateY(-2px)}
.sg-sp-post-card-img{display:block;aspect-ratio:16/10;background:var(--sg-light);overflow:hidden}
.sg-sp-post-card-img img{width:100%;height:100%;object-fit:cover}
.sg-sp-post-card-body{display:flex;flex-direction:column;gap:8px;padding:14px 16px 16px;flex:1}
.sg-sp-post-card .sg-sp-meta{margin:0;gap:8px 12px;font-size:12px}
.sg-sp .sg-sp-card-title{margin:0;font-size:16px;line-height:1.35}
.sg-sp .sg-sp-card-title a{color:var(--sg-head)}
.sg-sp .sg-sp-card-title a:hover{color:var(--sg-blue);text-decoration:none}
.sg-sp-post-card .sg-sp-more{margin-top:auto}

/* Sidebar */
.sg-sp-box{padding:22px 20px}
.sg-sp-box .sg-sp-sec-title{font-size:21px;margin-bottom:16px}
.sg-sp-cars{display:flex;flex-direction:column;gap:12px;margin-bottom:16px}
.sg-sp-car{display:grid;grid-template-columns:104px minmax(0,1fr);gap:12px;align-items:center;padding:10px;border:1px solid var(--sg-border);border-radius:6px;background:#fff}
.sg-sp-car-img{display:block;aspect-ratio:4/3;border-radius:4px;overflow:hidden;background:var(--sg-light)}
.sg-sp-car-img img{width:100%;height:100%;object-fit:cover}
.sg-sp .sg-sp-car-title{display:block;margin:0 0 6px;font-size:15px;line-height:1.3;font-weight:700;color:var(--sg-head);letter-spacing:0px !important}
.sg-sp .sg-sp-car-title:hover{color:var(--sg-blue);text-decoration:none}
.sg-sp-price{display:inline-block;background:#FFF3CF;border-radius:4px;padding:3px 8px;margin-bottom:6px;font-size:12px;line-height:1.5;color:var(--sg-head)}
.sg-sp-price strong{font-size:15px;color:var(--sg-head);white-space:nowrap}
.sg-sp-car .sg-sp-more{font-size:13px}

.sg-sp-promo{position:relative;overflow:hidden;background:var(--sg-navy);border-radius:var(--sg-radius);padding:26px 22px 24px;color:#fff;box-shadow:var(--sg-shadow)}
.sg-sp-promo::after{content:"";position:absolute;right:0;top:0;width:44px;height:70px;background:var(--sg-yellow);clip-path:polygon(0 0,100% 0,100% 100%)}
.sg-sp .sg-sp-promo .sg-sp-cta-title{margin:0 0 8px;font-size:24px;line-height:1.2;color:#fff;position:relative;z-index:1;padding-right:30px}
.sg-sp-promo p{margin:0 0 14px;color:#DCE4F0;font-size:14px;line-height:1.5;position:relative;z-index:1}
.sg-sp-promo-img{margin:0 0 16px;border-radius:6px;overflow:hidden;position:relative;z-index:1}
.sg-sp-promo-img img{width:100%;aspect-ratio:16/9;object-fit:cover}
.sg-sp-promo .sg-sp-btn{position:relative;z-index:1}

.sg-sp-cats{list-style:none;margin:0;padding:0}
.sg-sp-cats li{border-bottom:1px solid var(--sg-border)}
.sg-sp-cats li:last-child{border-bottom:0}
.sg-sp .sg-sp-cats a{display:flex;align-items:center;gap:8px;padding:10px 0;color:var(--sg-head);font-size:15px}
.sg-sp .sg-sp-cats a:hover{color:var(--sg-blue);text-decoration:none}
.sg-sp-cats a.is-current{color:var(--sg-blue);font-weight:700}
.sg-sp-cats .sg-sp-ico{color:var(--sg-blue)}
.sg-sp-cats .sg-sp-count{margin-left:auto;font-size:13px;color:var(--sg-text)}
.sg-sp-news p{margin:0 0 14px;font-size:14px}

/* Bottom CTA */
.sg-sp-band{position:relative;background:var(--sg-navy);color:#fff;overflow:hidden}
.sg-sp-band::after{content:"";position:absolute;right:0;top:0;width:120px;height:100%;background:var(--sg-yellow);clip-path:polygon(70% 0,100% 0,100% 100%,20% 100%)}
.sg-sp-band .sg-sp-wrap{position:relative;z-index:1;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:20px;padding-top:34px;padding-bottom:34px}
.sg-sp-band-text{flex:1 1 440px;min-width:0}
.sg-sp .sg-sp-band .sg-sp-cta-title{position:relative;margin:0 0 6px;padding-left:16px;font-size:28px;line-height:1.2;color:#fff}
.sg-sp-band .sg-sp-cta-title::before{content:"";position:absolute;left:0;top:.15em;bottom:.15em;width:5px;background:var(--sg-yellow)}
.sg-sp-band p{margin:0;color:#DCE4F0;font-size:15px;max-width:560px}
.sg-sp-band-actions{display:flex;flex-wrap:wrap;gap:12px;padding-right:90px}
@media(max-width:700px){.sg-sp-band::after{width:60px}.sg-sp-band-actions{padding-right:0;width:100%}.sg-sp-band-actions .sg-sp-btn{flex:1 1 100%}}

/* Popup */
.sg-sp-popup{position:fixed;right:24px;bottom:24px;z-index:99990;width:340px;max-width:calc(100vw - 32px);background:#fff;border-radius:12px;box-shadow:0 18px 48px rgba(7,27,53,.28);padding:22px 22px 20px;text-align:center;opacity:0;visibility:hidden;transform:translateY(16px);transition:opacity .25s,transform .25s,visibility .25s}
.sg-sp-popup.is-open{opacity:1;visibility:visible;transform:none}
.sg-sp .sg-sp-popup-close{position:absolute;top:8px;right:8px;width:34px;height:34px;display:inline-flex;align-items:center;justify-content:center;border:0;background:transparent;color:var(--sg-head);cursor:pointer;border-radius:50%;padding:0}
.sg-sp .sg-sp-popup-close:hover{background:var(--sg-light)}
.sg-sp-popup-img{margin:6px auto 12px;max-width:200px}
.sg-sp-popup-img img{width:100%;aspect-ratio:16/10;object-fit:cover;border-radius:6px}
.sg-sp .sg-sp-popup-eyebrow{display:inline-block;font-size:12px;font-weight:700;color:var(--sg-blue);text-transform:uppercase;margin-bottom:4px;letter-spacing:0px !important}
.sg-sp .sg-sp-popup-title{margin:0 0 8px;font-size:23px;line-height:1.2}
.sg-sp-popup p{margin:0 0 14px;font-size:14px;line-height:1.5}
.sg-sp-popup-feats{display:flex;justify-content:center;gap:14px;margin:0 0 16px;padding:0;list-style:none}
.sg-sp-popup-feats li{display:flex;flex-direction:column;align-items:center;gap:4px;font-size:11px;font-weight:700;color:var(--sg-head);line-height:1.25;max-width:84px}
.sg-sp-popup-feats .sg-sp-ico{color:var(--sg-blue)}
.sg-sp-popup .sg-sp-btn+.sg-sp-btn{margin-top:10px}
@media(max-width:600px){.sg-sp-popup{right:16px;left:16px;bottom:16px;width:auto;max-width:none;padding:18px 18px 16px}.sg-sp-popup-img,.sg-sp-popup-feats{display:none}}

.sg-sp .screen-reader-text{position:absolute !important;width:1px;height:1px;overflow:hidden;clip:rect(1px,1px,1px,1px);white-space:nowrap}
.sg-sp a:focus-visible,.sg-sp button:focus-visible{outline:3px solid var(--sg-yellow);outline-offset:2px}

@media(max-width:767px){
.sg-sp .sg-sp-hero-title{font-size:32px}
.sg-sp-hero .sg-sp-wrap{padding-top:32px;padding-bottom:32px}
.sg-sp-hero::after{width:44px}
.sg-sp .sg-sp-title{font-size:27px}
.sg-sp-excerpt{font-size:16px}
.sg-sp-content h2{font-size:22px}
.sg-sp-content h3{font-size:19px}
.sg-sp .sg-sp-band .sg-sp-cta-title{font-size:23px}
.sg-sp .sg-sp-inline-cta .sg-sp-cta-title{font-size:22px}
.sg-sp-body{padding:26px 0 44px}
}
@media(prefers-reduced-motion:reduce){.sg-sp *{transition:none !important}}
</style>
CSS;
	}
}

if ( ! function_exists( 'sg_sp_script' ) ) {
	function sg_sp_script() {
		return <<<'JS'
<script id="sg-single-post-js">
(function(){
  var root=document.querySelector('.sg-sp');
  if(!root){return;}
  /* Copy link */
  root.querySelectorAll('[data-sg-copy]').forEach(function(btn){
    btn.addEventListener('click',function(){
      var url=btn.getAttribute('data-sg-copy');
      var done=function(){btn.classList.add('is-copied');btn.setAttribute('aria-label','Link copied');setTimeout(function(){btn.classList.remove('is-copied');btn.setAttribute('aria-label','Copy link');},2000);};
      if(navigator.clipboard&&navigator.clipboard.writeText){navigator.clipboard.writeText(url).then(done,function(){});}
      else{var t=document.createElement('textarea');t.value=url;document.body.appendChild(t);t.select();try{document.execCommand('copy');done();}catch(e){}document.body.removeChild(t);}
    });
  });
  /* Popup: once per browser session */
  var pop=root.querySelector('.sg-sp-popup');
  if(!pop){return;}
  var KEY='sgCarPopupSeen',seen=false;
  try{seen=sessionStorage.getItem(KEY)==='1';}catch(e){}
  if(seen||document.body.classList.contains('elementor-editor-active')){return;}
  var close=function(){pop.classList.remove('is-open');pop.setAttribute('aria-hidden','true');try{sessionStorage.setItem(KEY,'1');}catch(e){}};
  pop.querySelectorAll('[data-sg-close]').forEach(function(b){b.addEventListener('click',close);});
  pop.querySelectorAll('a').forEach(function(a){a.addEventListener('click',function(){try{sessionStorage.setItem(KEY,'1');}catch(e){}});});
  document.addEventListener('keydown',function(e){if(e.key==='Escape'&&pop.classList.contains('is-open')){close();}});
  var delay=parseInt(pop.getAttribute('data-delay'),10);if(isNaN(delay)||delay<0){delay=0;}
  var open=function(){setTimeout(function(){pop.classList.add('is-open');pop.setAttribute('aria-hidden','false');},Math.max(50,delay*1000));};
  if(document.readyState==='complete'){open();}else{window.addEventListener('load',open);}
})();
</script>
JS;
	}
}

if ( ! function_exists( 'sg_single_post_shortcode' ) ) {
	function sg_single_post_shortcode( $atts ) {
		$cars_archive = function_exists( 'get_post_type_archive_link' ) ? get_post_type_archive_link( 'cars' ) : '';
		$blog_page_id = (int) get_option( 'page_for_posts' );

		$a = shortcode_atts(
			array(
				'cars_url'    => $cars_archive ? $cars_archive : home_url( '/cars/' ),
				'contact_url' => home_url( '/contact-us/' ),
				'blog_url'    => $blog_page_id ? get_permalink( $blog_page_id ) : home_url( '/blogs/' ),
				'whatsapp'    => '971528106256',
				'hero_image'  => '',
				'promo_image' => '',
				'newsletter'  => '',
				'vehicles'    => 3,
				'related'     => 3,
				'hero'        => 'yes',
				'inline_cta'  => 'yes',
				'popup'       => 'yes',
				'popup_delay' => 6,
			),
			$atts,
			'sg_single_post'
		);

		$post_id = (int) get_queried_object_id();
		if ( ! $post_id || 'post' !== get_post_type( $post_id ) ) {
			$post_id = (int) get_the_ID();
		}
		$post = $post_id ? get_post( $post_id ) : null;
		if ( ! $post ) {
			return '';
		}

		$wa_number   = preg_replace( '/\D/', '', $a['whatsapp'] );
		$title       = get_the_title( $post_id );
		$permalink   = get_permalink( $post_id );
		$primary_cat = sg_sp_primary_category( $post_id );
		$featured    = get_the_post_thumbnail_url( $post_id, 'large' );
		$hero_bg     = $a['hero_image'] ? $a['hero_image'] : get_the_post_thumbnail_url( $post_id, 'full' );
		$date_iso    = get_the_date( 'c', $post_id );
		$date_human  = get_the_date( 'M j, Y', $post_id );
		$author_id   = (int) $post->post_author;
		$author_name = get_the_author_meta( 'display_name', $author_id );
		$excerpt     = has_excerpt( $post_id ) ? get_the_excerpt( $post_id ) : '';
		$word_count  = str_word_count( wp_strip_all_tags( $post->post_content ) );
		$read_mins   = max( 1, (int) ceil( $word_count / 200 ) );

		/* ---------- Vehicles (existing `cars` CPT) ---------- */
		$cars = new WP_Query(
			array(
				'post_type'           => 'cars',
				'post_status'         => 'publish',
				'posts_per_page'      => max( 1, (int) $a['vehicles'] ),
				'no_found_rows'       => true,
				'ignore_sticky_posts' => true,
			)
		);
		$car_items = array();
		foreach ( $cars->posts as $car ) {
			$car_items[] = array(
				'title' => get_the_title( $car ),
				'url'   => get_permalink( $car ),
				'img'   => sg_sp_car_image( $car->ID, 'medium' ),
				'price' => sg_sp_price( sg_sp_car_field( 'fob_price', $car->ID ) ),
			);
		}
		$promo_img = $a['promo_image'];
		if ( ! $promo_img ) {
			foreach ( $car_items as $ci ) {
				if ( $ci['img'] ) {
					$promo_img = $ci['img'];
					break;
				}
			}
		}

		/* ---------- Related posts: same categories, then latest ---------- */
		$related_n   = max( 0, (int) $a['related'] );
		$related     = array();
		$cat_ids     = wp_get_post_categories( $post_id );
		if ( $related_n ) {
			if ( $cat_ids ) {
				$related = get_posts(
					array(
						'post_type'           => 'post',
						'posts_per_page'      => $related_n,
						'category__in'        => $cat_ids,
						'post__not_in'        => array( $post_id ),
						'ignore_sticky_posts' => true,
						'no_found_rows'       => true,
					)
				);
			}
			if ( count( $related ) < $related_n ) {
				$exclude = array_merge( array( $post_id ), wp_list_pluck( $related, 'ID' ) );
				$related = array_merge(
					$related,
					get_posts(
						array(
							'post_type'           => 'post',
							'posts_per_page'      => $related_n - count( $related ),
							'post__not_in'        => $exclude,
							'ignore_sticky_posts' => true,
							'no_found_rows'       => true,
						)
					)
				);
			}
		}

		/* ---------- Content (+ inline car CTA) ---------- */
		$content = sg_sp_post_content( $post_id );
		if ( 'yes' === $a['inline_cta'] && ! empty( $car_items ) ) {
			ob_start();
			?>
			<aside class="sg-sp-inline-cta" aria-label="<?php esc_attr_e( 'Used cars for the Caribbean', 'sg' ); ?>">
				<div class="sg-sp-inline-cta-text" style="position:relative;z-index:1">
					<p class="sg-sp-cta-title"><?php esc_html_e( 'Purchase Quality Used Cars', 'sg' ); ?> <span><?php esc_html_e( 'for the Caribbean', 'sg' ); ?></span></p>
					<p><?php esc_html_e( 'Wide selection, competitive FOB prices and reliable shipping support.', 'sg' ); ?></p>
					<a class="sg-sp-btn sg-sp-btn--yellow" href="<?php echo esc_url( $a['cars_url'] ); ?>"><?php esc_html_e( 'Explore Available Cars', 'sg' ); ?> <?php echo sg_sp_icon( 'arrow' ); // phpcs:ignore ?></a>
				</div>
				<?php if ( $promo_img ) : ?>
					<div class="sg-sp-inline-cta-img"><img src="<?php echo esc_url( $promo_img ); ?>" alt="" loading="lazy" decoding="async"></div>
				<?php endif; ?>
			</aside>
			<?php
			$content = sg_sp_inject_cta( $content, ob_get_clean() );
		}

		$prev_post = get_previous_post();
		$next_post = get_next_post();
		$tags      = get_the_tags( $post_id );
		$cats      = get_categories( array( 'hide_empty' => true, 'orderby' => 'count', 'order' => 'DESC', 'number' => 8 ) );

		$share_title = rawurlencode( html_entity_decode( $title, ENT_QUOTES, 'UTF-8' ) );
		$share_url   = rawurlencode( $permalink );
		$shares      = array(
			'facebook' => array( 'Facebook', 'https://www.facebook.com/sharer/sharer.php?u=' . $share_url, '' ),
			'linkedin' => array( 'LinkedIn', 'https://www.linkedin.com/sharing/share-offsite/?url=' . $share_url, '' ),
			'x'        => array( 'X', 'https://twitter.com/intent/tweet?url=' . $share_url . '&text=' . $share_title, 'sg-sp-share-btn--x' ),
			'whatsapp' => array( 'WhatsApp', 'https://wa.me/?text=' . $share_title . '%20' . $share_url, 'sg-sp-share-btn--wa' ),
		);
		$wa_cars_url = $wa_number ? 'https://wa.me/' . $wa_number . '?text=' . rawurlencode( __( 'Hello Star Group, I would like to know about used cars available for the Caribbean.', 'sg' ) ) : '';

		ob_start();
		static $printed_assets = false;
		if ( ! $printed_assets ) {
			echo sg_sp_styles(); // phpcs:ignore
		}
		?>
<div class="sg-sp">

	<?php if ( 'yes' === $a['hero'] ) : ?>
	<section class="sg-sp-hero"<?php echo $hero_bg ? ' style="background-image:url(\'' . esc_url( $hero_bg ) . '\')"' : ''; ?>>
		<div class="sg-sp-wrap">
			<p class="sg-sp-eyebrow"><?php esc_html_e( 'Insights & Updates', 'sg' ); ?></p>
			<p class="sg-sp-hero-title"><?php esc_html_e( 'Blog Insights', 'sg' ); ?></p>
			<p class="sg-sp-hero-sub"><?php esc_html_e( 'Industry insights, market updates and practical information on automotive trading, transformer spare parts and global logistics.', 'sg' ); ?></p>
		</div>
	</section>
	<?php endif; ?>

	<nav class="sg-sp-crumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'sg' ); ?>">
		<div class="sg-sp-wrap">
			<ol>
				<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo sg_sp_icon( 'home', 17 ); // phpcs:ignore ?> <?php esc_html_e( 'Home', 'sg' ); ?></a></li>
				<li><?php echo sg_sp_icon( 'chev', 14 ); // phpcs:ignore ?><a href="<?php echo esc_url( $a['blog_url'] ); ?>"><?php esc_html_e( 'Blogs', 'sg' ); ?></a></li>
				<li aria-current="page"><?php echo sg_sp_icon( 'chev', 14 ); // phpcs:ignore ?><span><?php echo esc_html( $title ); ?></span></li>
			</ol>
		</div>
	</nav>

	<div class="sg-sp-body">
		<div class="sg-sp-wrap sg-sp-grid">

			<main class="sg-sp-main">
				<article <?php post_class( 'sg-sp-article', $post_id ); ?>>
					<header>
						<div class="sg-sp-meta">
							<?php if ( $primary_cat ) : ?>
								<a class="sg-sp-chip" href="<?php echo esc_url( get_category_link( $primary_cat ) ); ?>"><?php echo esc_html( $primary_cat->name ); ?></a>
							<?php endif; ?>
							<span class="sg-sp-meta-item"><?php echo sg_sp_icon( 'calendar' ); // phpcs:ignore ?><time datetime="<?php echo esc_attr( $date_iso ); ?>"><?php echo esc_html( $date_human ); ?></time></span>
							<?php if ( $author_name ) : ?>
								<span class="sg-sp-meta-item"><?php echo sg_sp_icon( 'user' ); // phpcs:ignore ?><?php echo esc_html( $author_name ); ?></span>
							<?php endif; ?>
							<span class="sg-sp-meta-item"><?php echo sg_sp_icon( 'clock' ); // phpcs:ignore ?><?php echo esc_html( sprintf( _n( '%d min read', '%d min read', $read_mins, 'sg' ), $read_mins ) ); ?></span>
						</div>
						<h1 class="sg-sp-title"><?php echo esc_html( $title ); ?></h1>
						<?php if ( $excerpt ) : ?>
							<p class="sg-sp-excerpt"><?php echo esc_html( $excerpt ); ?></p>
						<?php endif; ?>
					</header>

					<?php if ( $featured ) : ?>
						<figure class="sg-sp-featured">
							<?php echo get_the_post_thumbnail( $post_id, 'large', array( 'loading' => 'eager', 'fetchpriority' => 'high', 'alt' => esc_attr( $title ) ) ); ?>
						</figure>
					<?php endif; ?>

					<div class="sg-sp-content">
						<?php echo $content; // phpcs:ignore -- filtered post content ?>
					</div>

					<?php if ( $tags ) : ?>
						<div class="sg-sp-tags">
							<?php foreach ( $tags as $tag ) : ?>
								<a href="<?php echo esc_url( get_tag_link( $tag ) ); ?>">#<?php echo esc_html( $tag->name ); ?></a>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>

					<div class="sg-sp-share">
						<span class="sg-sp-share-label"><?php esc_html_e( 'Share This Article:', 'sg' ); ?></span>
						<div class="sg-sp-share-list">
							<?php foreach ( $shares as $key => $s ) : ?>
								<a class="sg-sp-share-btn <?php echo esc_attr( $s[2] ); ?>" href="<?php echo esc_url( $s[1] ); ?>" target="_blank" rel="noopener noreferrer nofollow" aria-label="<?php echo esc_attr( sprintf( __( 'Share on %s', 'sg' ), $s[0] ) ); ?>"><?php echo sg_sp_icon( $key, 17 ); // phpcs:ignore ?></a>
							<?php endforeach; ?>
							<button type="button" class="sg-sp-share-btn sg-sp-share-btn--copy" data-sg-copy="<?php echo esc_url( $permalink ); ?>" aria-label="<?php esc_attr_e( 'Copy link', 'sg' ); ?>"><?php echo sg_sp_icon( 'link', 17 ); // phpcs:ignore ?></button>
						</div>
					</div>

					<?php if ( $prev_post || $next_post ) : ?>
						<nav class="sg-sp-pn" aria-label="<?php esc_attr_e( 'More articles', 'sg' ); ?>">
							<div class="sg-sp-pn-prev">
								<?php if ( $prev_post ) : ?>
									<a href="<?php echo esc_url( get_permalink( $prev_post ) ); ?>" rel="prev">
										<?php echo sg_sp_icon( 'arrow-l', 20 ); // phpcs:ignore ?>
										<span><small><?php esc_html_e( 'Previous Article', 'sg' ); ?></small><span class="sg-sp-pn-title"><?php echo esc_html( get_the_title( $prev_post ) ); ?></span></span>
									</a>
								<?php endif; ?>
							</div>
							<div class="sg-sp-pn-next">
								<?php if ( $next_post ) : ?>
									<a href="<?php echo esc_url( get_permalink( $next_post ) ); ?>" rel="next">
										<span><small><?php esc_html_e( 'Next Article', 'sg' ); ?></small><span class="sg-sp-pn-title"><?php echo esc_html( get_the_title( $next_post ) ); ?></span></span>
										<?php echo sg_sp_icon( 'arrow', 20 ); // phpcs:ignore ?>
									</a>
								<?php endif; ?>
							</div>
						</nav>
					<?php endif; ?>
				</article>

				<?php if ( $related ) : ?>
					<section class="sg-sp-related" aria-labelledby="sg-sp-related-title">
						<h2 class="sg-sp-sec-title" id="sg-sp-related-title"><?php esc_html_e( 'Related Articles', 'sg' ); ?></h2>
						<div class="sg-sp-related-grid">
							<?php foreach ( $related as $rp ) :
								$rp_cat = sg_sp_primary_category( $rp->ID );
								$rp_url = get_permalink( $rp );
								?>
								<article class="sg-sp-card sg-sp-post-card">
									<a class="sg-sp-post-card-img" href="<?php echo esc_url( $rp_url ); ?>" tabindex="-1" aria-hidden="true">
										<?php if ( has_post_thumbnail( $rp ) ) : ?>
											<?php echo get_the_post_thumbnail( $rp, 'medium_large', array( 'loading' => 'lazy', 'alt' => '' ) ); ?>
										<?php endif; ?>
									</a>
									<div class="sg-sp-post-card-body">
										<div class="sg-sp-meta">
											<?php if ( $rp_cat ) : ?><span class="sg-sp-chip"><?php echo esc_html( $rp_cat->name ); ?></span><?php endif; ?>
											<span class="sg-sp-meta-item"><?php echo sg_sp_icon( 'calendar', 13 ); // phpcs:ignore ?><time datetime="<?php echo esc_attr( get_the_date( 'c', $rp ) ); ?>"><?php echo esc_html( get_the_date( 'M j, Y', $rp ) ); ?></time></span>
										</div>
										<h3 class="sg-sp-card-title"><a href="<?php echo esc_url( $rp_url ); ?>"><?php echo esc_html( get_the_title( $rp ) ); ?></a></h3>
										<a class="sg-sp-more" href="<?php echo esc_url( $rp_url ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Read article: %s', 'sg' ), get_the_title( $rp ) ) ); ?>"><?php esc_html_e( 'Read Article', 'sg' ); ?> <?php echo sg_sp_icon( 'arrow', 14 ); // phpcs:ignore ?></a>
									</div>
								</article>
							<?php endforeach; ?>
						</div>
					</section>
				<?php endif; ?>
			</main>

			<aside class="sg-sp-side" aria-label="<?php esc_attr_e( 'Sidebar', 'sg' ); ?>">

				<?php if ( $car_items ) : ?>
					<section class="sg-sp-card sg-sp-box">
						<h2 class="sg-sp-sec-title"><?php esc_html_e( 'Vehicles Available for Export', 'sg' ); ?></h2>
						<div class="sg-sp-cars">
							<?php foreach ( $car_items as $ci ) : ?>
								<div class="sg-sp-car">
									<a class="sg-sp-car-img" href="<?php echo esc_url( $ci['url'] ); ?>" tabindex="-1" aria-hidden="true">
										<?php if ( $ci['img'] ) : ?><img src="<?php echo esc_url( $ci['img'] ); ?>" alt="" loading="lazy" decoding="async"><?php endif; ?>
									</a>
									<div>
										<a class="sg-sp-car-title" href="<?php echo esc_url( $ci['url'] ); ?>"><?php echo esc_html( $ci['title'] ); ?></a>
										<span class="sg-sp-price"><?php esc_html_e( 'FOB Price:', 'sg' ); ?> <strong><?php echo esc_html( $ci['price'] ); ?></strong></span><br>
										<a class="sg-sp-more" href="<?php echo esc_url( $ci['url'] ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'View vehicle: %s', 'sg' ), $ci['title'] ) ); ?>"><?php esc_html_e( 'View Vehicle', 'sg' ); ?> <?php echo sg_sp_icon( 'arrow', 14 ); // phpcs:ignore ?></a>
									</div>
								</div>
							<?php endforeach; ?>
						</div>
						<a class="sg-sp-btn sg-sp-btn--blue sg-sp-btn--block" href="<?php echo esc_url( $a['cars_url'] ); ?>"><?php esc_html_e( 'Explore All Used Cars', 'sg' ); ?> <?php echo sg_sp_icon( 'arrow' ); // phpcs:ignore ?></a>
					</section>
				<?php endif; ?>

				<section class="sg-sp-promo">
					<p class="sg-sp-cta-title"><?php esc_html_e( 'Importing Cars to the Caribbean?', 'sg' ); ?></p>
					<p><?php esc_html_e( 'Source, ship and receive quality used cars with ease.', 'sg' ); ?></p>
					<?php if ( $promo_img ) : ?>
						<div class="sg-sp-promo-img"><img src="<?php echo esc_url( $promo_img ); ?>" alt="" loading="lazy" decoding="async"></div>
					<?php endif; ?>
					<a class="sg-sp-btn sg-sp-btn--yellow sg-sp-btn--block" href="<?php echo esc_url( $a['cars_url'] ); ?>"><?php esc_html_e( 'Browse Car Inventory', 'sg' ); ?> <?php echo sg_sp_icon( 'arrow' ); // phpcs:ignore ?></a>
				</section>

				<?php if ( $cats ) : ?>
					<section class="sg-sp-card sg-sp-box">
						<h2 class="sg-sp-sec-title"><?php esc_html_e( 'Categories', 'sg' ); ?></h2>
						<ul class="sg-sp-cats">
							<?php foreach ( $cats as $cat ) : ?>
								<li><a class="<?php echo in_array( (int) $cat->term_id, array_map( 'intval', $cat_ids ), true ) ? 'is-current' : ''; ?>" href="<?php echo esc_url( get_category_link( $cat ) ); ?>"><?php echo sg_sp_icon( 'chev', 14 ); // phpcs:ignore ?><?php echo esc_html( $cat->name ); ?><span class="sg-sp-count">(<?php echo (int) $cat->count; ?>)</span></a></li>
							<?php endforeach; ?>
						</ul>
					</section>
				<?php endif; ?>

				<?php if ( '' !== trim( $a['newsletter'] ) ) : ?>
					<section class="sg-sp-card sg-sp-box sg-sp-news">
						<h2 class="sg-sp-sec-title"><?php esc_html_e( 'Newsletter', 'sg' ); ?></h2>
						<p><?php esc_html_e( 'Get the latest updates on vehicles, spare parts and global trade.', 'sg' ); ?></p>
						<?php echo do_shortcode( $a['newsletter'] ); // phpcs:ignore ?>
					</section>
				<?php endif; ?>

			</aside>
		</div>
	</div>

	<section class="sg-sp-band">
		<div class="sg-sp-wrap">
			<div class="sg-sp-band-text">
				<p class="sg-sp-cta-title"><?php esc_html_e( 'Looking for Quality Used Cars in the Caribbean?', 'sg' ); ?></p>
				<p><?php esc_html_e( 'Explore our latest vehicle inventory, get competitive FOB prices and reliable shipping to Caribbean markets.', 'sg' ); ?></p>
			</div>
			<div class="sg-sp-band-actions">
				<a class="sg-sp-btn sg-sp-btn--yellow" href="<?php echo esc_url( $a['cars_url'] ); ?>"><?php esc_html_e( 'Explore Available Cars', 'sg' ); ?> <?php echo sg_sp_icon( 'arrow' ); // phpcs:ignore ?></a>
				<?php if ( $wa_cars_url ) : ?>
					<a class="sg-sp-btn sg-sp-btn--wa" href="<?php echo esc_url( $wa_cars_url ); ?>" target="_blank" rel="noopener"><?php echo sg_sp_icon( 'whatsapp', 18 ); // phpcs:ignore ?> <?php esc_html_e( 'WhatsApp Us', 'sg' ); ?></a>
				<?php else : ?>
					<a class="sg-sp-btn sg-sp-btn--outline" href="<?php echo esc_url( $a['contact_url'] ); ?>"><?php echo sg_sp_icon( 'send' ); // phpcs:ignore ?> <?php esc_html_e( 'Contact Us', 'sg' ); ?></a>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<?php if ( 'yes' === $a['popup'] ) : ?>
		<div class="sg-sp-popup" role="dialog" aria-modal="false" aria-labelledby="sg-sp-popup-title" aria-hidden="true" data-delay="<?php echo (int) $a['popup_delay']; ?>">
			<button type="button" class="sg-sp-popup-close" data-sg-close aria-label="<?php esc_attr_e( 'Close', 'sg' ); ?>"><?php echo sg_sp_icon( 'close', 18 ); // phpcs:ignore ?></button>
			<?php if ( $promo_img ) : ?>
				<div class="sg-sp-popup-img"><img src="<?php echo esc_url( $promo_img ); ?>" alt="" loading="lazy" decoding="async"></div>
			<?php endif; ?>
			<span class="sg-sp-popup-eyebrow"><?php esc_html_e( 'Export Vehicles', 'sg' ); ?></span>
			<p class="sg-sp-popup-title" id="sg-sp-popup-title"><?php esc_html_e( 'Looking to Buy a Car for the Caribbean?', 'sg' ); ?></p>
			<p><?php esc_html_e( 'Explore our available vehicles, get competitive FOB prices and reliable shipping support.', 'sg' ); ?></p>
			<ul class="sg-sp-popup-feats">
				<li><?php echo sg_sp_icon( 'car', 24 ); // phpcs:ignore ?><?php esc_html_e( 'Wide Selection', 'sg' ); ?></li>
				<li><?php echo sg_sp_icon( 'ship', 24 ); // phpcs:ignore ?><?php esc_html_e( 'Export & Shipping', 'sg' ); ?></li>
				<li><?php echo sg_sp_icon( 'shield', 24 ); // phpcs:ignore ?><?php esc_html_e( 'Trusted Process', 'sg' ); ?></li>
			</ul>
			<a class="sg-sp-btn sg-sp-btn--yellow sg-sp-btn--block" href="<?php echo esc_url( $a['cars_url'] ); ?>"><?php esc_html_e( 'View Available Cars', 'sg' ); ?> <?php echo sg_sp_icon( 'arrow' ); // phpcs:ignore ?></a>
			<a class="sg-sp-btn sg-sp-btn--outline-navy sg-sp-btn--block" href="<?php echo esc_url( $a['contact_url'] ); ?>"><?php echo sg_sp_icon( 'send' ); // phpcs:ignore ?> <?php esc_html_e( 'Contact Us', 'sg' ); ?></a>
		</div>
	<?php endif; ?>

</div>
		<?php
		if ( ! $printed_assets ) {
			echo sg_sp_script(); // phpcs:ignore
			$printed_assets = true;
		}
		return ob_get_clean();
	}
}

add_shortcode( 'sg_single_post', 'sg_single_post_shortcode' );
