<?php
/**
 * Snippet name: About Us Page - Shortcode
 * Shortcode:    [sg_about_page]
 *
 * Renders the full About Us page body: hero with breadcrumb, company introduction,
 * the three business areas (Automotive Trading, Transformer Spare Parts,
 * Global Trade & Logistics), mission & vision, group companies, values,
 * testimonial with contact form, and a closing call to action.
 * The site header and footer are NOT included (they stay as they are).
 *
 * Place it on the About page in Elementor (Shortcode widget, full-width section,
 * no padding). Code Snippets: Run Everywhere (or "Only run on site front-end").
 *
 * Optional attributes (all have sensible defaults):
 *   form=""                 Existing form shortcode, e.g. form='[metform form_id="123"]'
 *                           (when empty, a contact card with phone / email / WhatsApp is shown)
 *   hero_image="..."        Hero background (default: bg-hero.png)
 *   intro_image=""          Image beside the introduction (default: site logo)
 *   mission_image=""        Photo beside Mission & Vision
 *   auto_image=""           Automotive card photo (default: latest car photo from `cars`)
 *   parts_image="..."       Transformer card photo (default: transformer bushing photo)
 *   logistics_image="..."   Trade & logistics card photo (default: maritime ports photo)
 *   cars_url="/cars/"       Vehicle inventory page
 *   parts_url="/shop/"      Transformer spare parts page (default: WooCommerce Shop page)
 *   contact_url="/contact-us/"
 *   phone="+971 52 810 6256"
 *   email="info@stargroupofcompanies.com"
 *   whatsapp="971528106256"
 *   address="Al Hassan Al Basri St - Al Jerf 2 - Ajman, U.A.E"
 *   hero="yes" | "no"
 *
 * Uses only existing structures (post type `cars`, ACF `car_gallery` / `second-image`
 * for the default automotive photo). No CPTs or fields are registered here.
 */

if ( ! defined( 'ABSPATH' ) ) {
	return;
}

if ( ! function_exists( 'sg_ab_icon' ) ) {
	/** Small inline SVG icon set (stroke icons, inherit currentColor). */
	function sg_ab_icon( $name, $size = 20 ) {
		$paths = array(
			'home'     => '<path d="M3 10.5 12 3l9 7.5"/><path d="M5 9.5V21h5v-6h4v6h5V9.5"/>',
			'chev'     => '<path d="m9 6 6 6-6 6"/>',
			'arrow'    => '<path d="M5 12h14"/><path d="m13 6 6 6-6 6"/>',
			'check'    => '<path d="m5 12 5 5L20 7"/>',
			'car'      => '<path d="M5 16V11l2-5h10l2 5v5"/><path d="M3 16h18v3H3z"/><circle cx="7.5" cy="13" r="1"/><circle cx="16.5" cy="13" r="1"/>',
			'bolt'     => '<path d="M13 2 4 14h7l-1 8 9-12h-7z"/>',
			'ship'     => '<path d="M3 17c2 2 4 2 6 0s4-2 6 0 4 2 6 0"/><path d="M5 14 4 10h16l-1 4"/><path d="M8 10V6h8v4M12 3v3"/>',
			'target'   => '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1"/>',
			'eye'      => '<path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/>',
			'shield'   => '<path d="M12 3 4 6v6c0 5 3.5 8 8 9 4.5-1 8-4 8-9V6z"/><path d="m9 12 2 2 4-4"/>',
			'search'   => '<circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/>',
			'award'    => '<circle cx="12" cy="9" r="6"/><path d="m8.5 14-1.5 8 5-3 5 3-1.5-8"/>',
			'clock'    => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
			'globe'    => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.5 2.5 3.8 5.5 3.8 9s-1.3 6.5-3.8 9c-2.5-2.5-3.8-5.5-3.8-9S9.5 5.5 12 3z"/>',
			'building' => '<rect x="4" y="3" width="16" height="18" rx="1"/><path d="M9 7h1M14 7h1M9 11h1M14 11h1M9 15h1M14 15h1M10 21v-3h4v3"/>',
			'phone'    => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/>',
			'mail'     => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
			'pin'      => '<path d="M12 21s7-6.1 7-11.5A7 7 0 0 0 5 9.5C5 14.9 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/>',
			'send'     => '<path d="M22 2 11 13"/><path d="M22 2 15 22l-4-9-9-4 20-7z"/>',
		);
		if ( 'whatsapp' === $name ) {
			return '<svg class="sg-ab-ico" width="' . (int) $size . '" height="' . (int) $size . '" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm0 18.2a8.2 8.2 0 0 1-4.2-1.1l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2zm4.5-6.1c-.2-.1-1.5-.7-1.7-.8-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.3-.4.2-.4.7-1.4.1-.2 0-.3 0-.4l-.8-1.8c-.2-.5-.4-.4-.6-.4h-.5a1 1 0 0 0-.7.3 3 3 0 0 0-.9 2.2c0 1.3 1 2.6 1.1 2.8.1.2 1.9 2.9 4.6 4 1.7.7 2.4.8 3.2.7.5-.1 1.5-.6 1.8-1.2.2-.6.2-1.1.1-1.2l-.5-.3z"/></svg>';
		}
		if ( 'quote' === $name ) {
			return '<svg class="sg-ab-ico" width="' . (int) $size . '" height="' . (int) $size . '" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M4 18v-5.5C4 8.4 6.2 5.7 10 5l.6 1.6C8.4 7.4 7.4 9 7.3 11H10v7zm10 0v-5.5c0-4.1 2.2-6.8 6-7.5l.6 1.6c-2.2.8-3.2 2.4-3.3 4.4H20v7z"/></svg>';
		}
		if ( ! isset( $paths[ $name ] ) ) {
			return '';
		}
		return '<svg class="sg-ab-ico" width="' . (int) $size . '" height="' . (int) $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $paths[ $name ] . '</svg>';
	}
}

if ( ! function_exists( 'sg_ab_image_url' ) ) {
	/** Normalises an ACF image value (ID, array or URL) into a URL. */
	function sg_ab_image_url( $value, $size = 'large' ) {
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

if ( ! function_exists( 'sg_ab_latest_car_image' ) ) {
	/** Photo of the most recent published car (featured image, then gallery, then second image). */
	function sg_ab_latest_car_image() {
		$ids = get_posts(
			array(
				'post_type'      => 'cars',
				'post_status'    => 'publish',
				'posts_per_page' => 5,
				'fields'         => 'ids',
				'no_found_rows'  => true,
			)
		);
		foreach ( (array) $ids as $car_id ) {
			$src = get_the_post_thumbnail_url( $car_id, 'large' );
			if ( $src ) {
				return $src;
			}
			$get     = function_exists( 'get_field' ) ? 'get_field' : null;
			$gallery = $get ? $get( 'car_gallery', $car_id ) : get_post_meta( $car_id, 'car_gallery', true );
			if ( is_array( $gallery ) && ! empty( $gallery ) ) {
				$src = sg_ab_image_url( reset( $gallery ) );
				if ( $src ) {
					return $src;
				}
			}
			$second = $get ? $get( 'second-image', $car_id ) : get_post_meta( $car_id, 'second-image', true );
			$src    = sg_ab_image_url( $second );
			if ( $src ) {
				return $src;
			}
		}
		return '';
	}
}

if ( ! function_exists( 'sg_ab_styles' ) ) {
	function sg_ab_styles() {
		return <<<'CSS'
<style id="sg-about-css">
.sg-ab{--sg-navy:#071B35;--sg-blue:#1761DF;--sg-yellow:#FFC629;--sg-white:#FFFFFF;--sg-light:#F3F6FA;--sg-text:#52627A;--sg-head:#071B35;--sg-wa:#08A832;--sg-border:#E1E7EF;--sg-chip:#E8F0FD;--sg-shadow:0 4px 16px rgba(7,27,53,.06);--sg-radius:8px;
font-family:Arial,Helvetica,sans-serif;color:var(--sg-text);font-size:16px;line-height:1.65;background:var(--sg-white);width:100%;overflow-x:clip}
.sg-ab *,.sg-ab *::before,.sg-ab *::after{box-sizing:border-box}
.sg-ab h1,.sg-ab h2,.sg-ab h3,.sg-ab h4,.sg-ab h5,.sg-ab h6,.sg-ab .sg-ab-eyebrow,.sg-ab .sg-ab-title,.sg-ab .sg-ab-card-title,.sg-ab .sg-ab-quote-name,.sg-ab .sg-ab-stat-title{font-family:Arial,Helvetica,sans-serif;color:var(--sg-head);font-weight:700;letter-spacing:0px !important;text-transform:none;margin:0}
.sg-ab p{margin:0 0 14px}
.sg-ab p:last-child{margin-bottom:0}
.sg-ab a{color:var(--sg-blue);text-decoration:none}
.sg-ab img{max-width:100%;height:auto;display:block}
.sg-ab .sg-ab-ico{flex-shrink:0;vertical-align:middle}
.sg-ab-wrap{max-width:1200px;margin:0 auto;padding:0 16px}
@media(min-width:768px){.sg-ab-wrap{padding:0 20px}}
.sg-ab-section{padding:56px 0}
@media(min-width:992px){.sg-ab-section{padding:88px 0}}
.sg-ab-section--light{background:var(--sg-light)}

/* Headings */
.sg-ab .sg-ab-eyebrow{display:inline-flex;align-items:center;gap:10px;font-size:13px;line-height:1.2;font-weight:700;color:var(--sg-blue);text-transform:uppercase;margin-bottom:14px}
.sg-ab .sg-ab-eyebrow::before{content:"";width:4px;height:18px;background:var(--sg-yellow);border-radius:2px}
.sg-ab .sg-ab-title{font-size:28px;line-height:1.22;margin-bottom:16px}
@media(min-width:768px){.sg-ab .sg-ab-title{font-size:36px}}
.sg-ab-head{max-width:720px;margin-bottom:36px}
.sg-ab-head--center{margin-left:auto;margin-right:auto;text-align:center}
.sg-ab-lead{font-size:17px}

/* Buttons */
.sg-ab .sg-ab-btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;min-height:46px;padding:0 22px;border-radius:6px;font-weight:700;font-size:15px;line-height:1.2;border:2px solid transparent;text-decoration:none !important;transition:background-color .2s,border-color .2s,color .2s;cursor:pointer;font-family:inherit}
.sg-ab .sg-ab-btn--blue{background:var(--sg-blue);color:#fff}
.sg-ab .sg-ab-btn--blue:hover{background:#0F4FBF;color:#fff}
.sg-ab .sg-ab-btn--yellow{background:var(--sg-yellow);color:var(--sg-navy)}
.sg-ab .sg-ab-btn--yellow:hover{background:#F2B700;color:var(--sg-navy)}
.sg-ab .sg-ab-btn--outline{background:transparent;color:#fff;border-color:rgba(255,255,255,.85)}
.sg-ab .sg-ab-btn--outline:hover{background:#fff;color:var(--sg-navy)}
.sg-ab .sg-ab-btn--wa{background:var(--sg-wa);color:#fff}
.sg-ab .sg-ab-btn--wa:hover{background:#06902A;color:#fff}
.sg-ab .sg-ab-btn--block{width:100%}
.sg-ab-btns{display:flex;flex-wrap:wrap;gap:12px}

/* Hero */
.sg-ab-hero{position:relative;background-color:var(--sg-navy);background-size:cover;background-position:center;color:#fff}
.sg-ab-hero::before{content:"";position:absolute;inset:0;background:rgba(7,27,53,.78)}
.sg-ab-hero .sg-ab-wrap{position:relative;padding-top:64px;padding-bottom:64px}
@media(min-width:992px){.sg-ab-hero .sg-ab-wrap{padding-top:96px;padding-bottom:96px}}
.sg-ab-crumbs{display:flex;flex-wrap:wrap;align-items:center;gap:6px;font-size:14px;margin:0 0 18px;padding:0;list-style:none;color:rgba(255,255,255,.75)}
.sg-ab-crumbs a{color:#fff !important;display:inline-flex;align-items:center;gap:6px}
.sg-ab-crumbs a:hover{color:var(--sg-yellow) !important}
.sg-ab .sg-ab-hero h1{color:#fff;font-size:34px;line-height:1.15;margin-bottom:16px;max-width:760px}
@media(min-width:768px){.sg-ab .sg-ab-hero h1{font-size:48px}}
.sg-ab .sg-ab-hero h1 span{color:var(--sg-yellow)}
.sg-ab-hero-lead{font-size:17px;color:rgba(255,255,255,.88);max-width:640px;margin-bottom:26px !important}
.sg-ab-hero-pills{display:flex;flex-wrap:wrap;gap:10px;margin:0 0 28px;padding:0;list-style:none}
.sg-ab-hero-pills li{display:inline-flex;align-items:center;gap:8px;padding:8px 14px;border:1px solid rgba(255,255,255,.25);background:rgba(255,255,255,.06);border-radius:999px;font-size:14px;font-weight:700;color:#fff}
.sg-ab-hero-pills li .sg-ab-ico{color:var(--sg-yellow)}

/* Intro */
.sg-ab-intro{display:grid;gap:40px;align-items:center}
@media(min-width:992px){.sg-ab-intro{grid-template-columns:1.1fr .9fr;gap:64px}}
.sg-ab-intro-media{background:#fff;border:1px solid var(--sg-border);border-radius:var(--sg-radius);box-shadow:var(--sg-shadow);padding:32px;display:flex;align-items:center;justify-content:center;min-height:260px}
.sg-ab-intro-media--photo{padding:0;overflow:hidden}
.sg-ab-intro-media--photo img{width:100%;height:100%;object-fit:cover;min-height:320px}
.sg-ab-intro-media .sg-ab-logo{max-height:140px;width:auto}
.sg-ab-intro-media .sg-ab-logo-text{font-size:30px;font-weight:700;color:var(--sg-navy);text-align:center;letter-spacing:0px !important}
.sg-ab-facts{display:grid;grid-template-columns:1fr;gap:12px;margin:26px 0 0;padding:0;list-style:none}
@media(min-width:576px){.sg-ab-facts{grid-template-columns:1fr 1fr}}
.sg-ab-facts li{display:flex;gap:12px;align-items:flex-start;background:var(--sg-light);border-radius:var(--sg-radius);padding:14px 16px;font-size:15px;line-height:1.45}
.sg-ab-facts li .sg-ab-ico{color:var(--sg-blue);margin-top:1px}
.sg-ab-facts strong{display:block;color:var(--sg-head)}

/* Business areas */
.sg-ab-areas{display:grid;gap:24px}
@media(min-width:768px){.sg-ab-areas{grid-template-columns:repeat(2,1fr)}}
@media(min-width:1024px){.sg-ab-areas{grid-template-columns:repeat(3,1fr)}}
.sg-ab-card{background:#fff;border:1px solid var(--sg-border);border-radius:var(--sg-radius);box-shadow:var(--sg-shadow);overflow:hidden;display:flex;flex-direction:column;transition:box-shadow .2s,border-color .2s}
.sg-ab-card:hover{box-shadow:0 10px 28px rgba(7,27,53,.10);border-color:#CFD9E6}
.sg-ab-card-media{position:relative;aspect-ratio:16/10;background:var(--sg-navy);display:flex;align-items:center;justify-content:center;color:var(--sg-yellow)}
.sg-ab-card-media img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover}
.sg-ab-card-media .sg-ab-ico{opacity:.9}
.sg-ab-card-tag{position:absolute;left:16px;top:16px;z-index:1;background:var(--sg-yellow);color:var(--sg-navy);font-size:12px;font-weight:700;text-transform:uppercase;padding:5px 10px;border-radius:4px;letter-spacing:0px !important}
.sg-ab-card-body{padding:24px;display:flex;flex-direction:column;flex:1}
.sg-ab-card-icon{width:48px;height:48px;border-radius:8px;background:var(--sg-chip);color:var(--sg-blue);display:flex;align-items:center;justify-content:center;margin:-48px 0 14px;position:relative;z-index:1;border:3px solid #fff;box-sizing:content-box}
.sg-ab .sg-ab-card-title{font-size:21px;line-height:1.3;margin-bottom:10px}
.sg-ab-card-body p{font-size:15px}
.sg-ab-list{margin:4px 0 22px;padding:0;list-style:none;display:grid;gap:8px}
.sg-ab-list li{display:flex;gap:10px;align-items:flex-start;font-size:15px;line-height:1.45;color:var(--sg-head)}
.sg-ab-list li .sg-ab-ico{color:var(--sg-blue);margin-top:2px}
.sg-ab-card-foot{margin-top:auto}
.sg-ab-card-link{display:inline-flex;align-items:center;gap:8px;font-weight:700;font-size:15px}
.sg-ab-card-link:hover{text-decoration:underline}

/* Mission & vision */
.sg-ab-mv{display:grid;gap:32px;align-items:stretch}
@media(min-width:992px){.sg-ab-mv{grid-template-columns:1fr 1fr;gap:56px}}
.sg-ab-mv-media{border-radius:var(--sg-radius);overflow:hidden;min-height:280px;background:var(--sg-navy) center/cover no-repeat;position:relative}
.sg-ab-mv-badge{position:absolute;left:20px;bottom:20px;right:20px;background:var(--sg-navy);color:#fff;border-left:4px solid var(--sg-yellow);border-radius:6px;padding:16px 18px;font-size:15px;line-height:1.5;max-width:360px}
.sg-ab-mv-badge strong{display:block;color:var(--sg-yellow);font-size:16px;margin-bottom:2px}
.sg-ab-mv-cards{display:grid;gap:18px;align-content:center}
.sg-ab-mv-card{display:flex;gap:18px;background:#fff;border:1px solid var(--sg-border);border-radius:var(--sg-radius);box-shadow:var(--sg-shadow);padding:24px}
.sg-ab-mv-card .sg-ab-card-title{font-size:20px;margin-bottom:6px}
.sg-ab-mv-icon{width:52px;height:52px;border-radius:8px;flex-shrink:0;display:flex;align-items:center;justify-content:center;background:var(--sg-navy);color:var(--sg-yellow)}

/* Companies */
.sg-ab-cos{display:grid;gap:20px}
@media(min-width:768px){.sg-ab-cos{grid-template-columns:repeat(3,1fr)}}
.sg-ab-co{background:#fff;border:1px solid var(--sg-border);border-top:4px solid var(--sg-blue);border-radius:var(--sg-radius);box-shadow:var(--sg-shadow);padding:24px}
.sg-ab-co .sg-ab-card-title{font-size:19px;margin-bottom:4px}
.sg-ab-co-logo{height:110px;display:flex;align-items:center;justify-content:center;background:var(--sg-light);border-radius:6px;padding:16px 20px;margin-bottom:18px}
.sg-ab .sg-ab-co-logo img{max-height:78px;max-width:100%;width:auto;height:auto;object-fit:contain}
.sg-ab-co-role{display:inline-block;font-size:13px;font-weight:700;color:var(--sg-blue);background:var(--sg-chip);border-radius:4px;padding:3px 8px;margin-bottom:12px}
.sg-ab-co p{font-size:15px}
.sg-ab .sg-ab-co-link{margin-top:14px}

/* Values */
.sg-ab-values{display:grid;gap:20px}
@media(min-width:576px){.sg-ab-values{grid-template-columns:repeat(2,1fr)}}
@media(min-width:1024px){.sg-ab-values{grid-template-columns:repeat(4,1fr)}}
.sg-ab-value{background:#fff;border:1px solid var(--sg-border);border-radius:var(--sg-radius);padding:24px}
.sg-ab-value-icon{width:44px;height:44px;border-radius:50%;background:#FFF6DB;color:var(--sg-navy);display:flex;align-items:center;justify-content:center;margin-bottom:14px}
.sg-ab-value .sg-ab-card-title{font-size:18px;margin-bottom:6px}
.sg-ab-value p{font-size:15px}

/* Testimonial + form */
.sg-ab-contact{display:grid;gap:32px;align-items:start}
@media(min-width:992px){.sg-ab-contact{grid-template-columns:1fr 1fr;gap:56px}}
.sg-ab-quote{position:relative;background:var(--sg-light);border-left:4px solid var(--sg-yellow);border-radius:var(--sg-radius);padding:28px 28px 26px;margin:24px 0 0}
.sg-ab-quote-mark{color:var(--sg-blue);opacity:.18;position:absolute;right:20px;bottom:16px}
.sg-ab-quote blockquote{margin:0 0 18px;padding:0;border:0;font-size:18px;line-height:1.6;color:var(--sg-head);font-style:italic}
.sg-ab .sg-ab-quote-name{font-size:16px;display:block}
.sg-ab-quote-role{font-size:13px;font-weight:700;color:var(--sg-blue);text-transform:uppercase}
.sg-ab-form{background:var(--sg-navy);color:rgba(255,255,255,.85);border-radius:var(--sg-radius);padding:28px;box-shadow:0 10px 30px rgba(7,27,53,.18)}
@media(min-width:768px){.sg-ab-form{padding:36px}}
.sg-ab .sg-ab-form h2{color:#fff;font-size:26px;line-height:1.25;margin-bottom:10px}
.sg-ab .sg-ab-form h2 span{color:var(--sg-yellow)}
.sg-ab-form > p{font-size:15px;margin-bottom:22px}
.sg-ab-form-embed{margin-top:4px}
.sg-ab-form-embed label,.sg-ab-form-embed .mf-input-label{color:#fff !important}
.sg-ab-form-embed input:not([type=submit]):not([type=checkbox]):not([type=radio]),.sg-ab-form-embed textarea,.sg-ab-form-embed select{width:100%;background:#fff !important;color:var(--sg-head) !important;border:1px solid var(--sg-border) !important;border-radius:6px !important;min-height:46px;padding:10px 14px !important;font-family:Arial,Helvetica,sans-serif !important;font-size:15px}
.sg-ab-form-embed textarea{min-height:120px}
.sg-ab-form-embed button,.sg-ab-form-embed input[type=submit],.sg-ab-form-embed .metform-btn{width:100%;min-height:46px;background:var(--sg-yellow) !important;color:var(--sg-navy) !important;border:0 !important;border-radius:6px !important;font-weight:700 !important;font-family:Arial,Helvetica,sans-serif !important;cursor:pointer}
.sg-ab-form-embed button:hover,.sg-ab-form-embed input[type=submit]:hover,.sg-ab-form-embed .metform-btn:hover{background:#F2B700 !important}
.sg-ab-contact-list{list-style:none;margin:0 0 22px;padding:0;display:grid;gap:12px}
.sg-ab-contact-list li{display:flex;gap:12px;align-items:flex-start;font-size:15px;line-height:1.45}
.sg-ab-contact-list .sg-ab-ico{color:var(--sg-yellow);margin-top:1px}
.sg-ab-contact-list a{color:#fff !important}
.sg-ab-contact-list a:hover{color:var(--sg-yellow) !important}
.sg-ab-form .sg-ab-btns .sg-ab-btn{flex:1 1 180px}

/* CTA band */
.sg-ab-cta{background:var(--sg-navy);color:rgba(255,255,255,.85)}
.sg-ab-cta .sg-ab-wrap{padding-top:52px;padding-bottom:52px;display:grid;gap:24px;align-items:center}
@media(min-width:992px){.sg-ab-cta .sg-ab-wrap{grid-template-columns:1fr auto;gap:40px}}
.sg-ab .sg-ab-cta h2{color:#fff;font-size:26px;line-height:1.25;margin-bottom:8px}
@media(min-width:768px){.sg-ab .sg-ab-cta h2{font-size:30px}}
.sg-ab .sg-ab-cta h2 span{color:var(--sg-yellow)}
@media(min-width:992px){.sg-ab-cta .sg-ab-btns{justify-content:flex-end}}

@media(max-width:575px){
.sg-ab .sg-ab-btns .sg-ab-btn{width:100%}
.sg-ab-quote blockquote{font-size:16px}
}
</style>
CSS;
	}
}

if ( ! function_exists( 'sg_about_page_shortcode' ) ) {
	function sg_about_page_shortcode( $atts ) {
		static $printed_assets = false;

		$cars_archive = function_exists( 'get_post_type_archive_link' ) ? get_post_type_archive_link( 'cars' ) : '';

		$a = shortcode_atts(
			array(
				'form'            => '',
				'hero_image'      => 'https://stargroupofcompanies.com/wp-content/uploads/2026/10/bg-hero.png',
				'intro_image'     => '',
				'mission_image'   => '',
				'auto_image'      => '',
				'parts_image'     => 'https://stargroupofcompanies.com/wp-content/uploads/2026/07/Qualitrol-Blog-Transformer-Bushing-Monitoring-and-Bushing-Testing-1.jpg',
				'logistics_image' => 'https://stargroupofcompanies.com/wp-content/uploads/2026/10/Main-image-maritime-ports.png',
				'cars_url'        => $cars_archive ? $cars_archive : home_url( '/cars/' ),
				'parts_url'       => function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' ),
				'contact_url'     => home_url( '/contact-us/' ),
				'phone'           => '+971 52 810 6256',
				'email'           => 'info@stargroupofcompanies.com',
				'whatsapp'        => '971528106256',
				'address'         => 'Al Hassan Al Basri St - Al Jerf 2 - Ajman, U.A.E',
				'hero'            => 'yes',
			),
			$atts,
			'sg_about_page'
		);

		$wa_number = preg_replace( '/\D/', '', $a['whatsapp'] );
		$wa_url    = $wa_number ? 'https://wa.me/' . $wa_number . '?text=' . rawurlencode( 'Hello Star Group, I would like to make an enquiry.' ) : '';
		$tel       = preg_replace( '/[^\d+]/', '', $a['phone'] );

		$auto_img = $a['auto_image'] ? $a['auto_image'] : sg_ab_latest_car_image();

		// Intro visual: custom image, else the site logo, else the company name.
		$intro_img = $a['intro_image'];
		$logo_img  = '';
		if ( ! $intro_img ) {
			$logo_id = (int) get_theme_mod( 'custom_logo' );
			if ( $logo_id ) {
				$logo_img = wp_get_attachment_image_url( $logo_id, 'full' );
			}
		}

		$areas = array(
			array(
				'tag'   => __( 'Automotive', 'sg' ),
				'icon'  => 'car',
				'img'   => $auto_img,
				'title' => __( 'Automotive Trading', 'sg' ),
				'text'  => __( 'Through Inter Dunia Co. LTD and Aqua Logi Co. LTD, we source and export quality used vehicles from Japan and other international markets, with verified sourcing, detailed inspections and streamlined documentation.', 'sg' ),
				'list'  => array(
					__( 'Quality used cars from Japan and global markets', 'sg' ),
					__( 'Inspected vehicles with clear FOB pricing', 'sg' ),
					__( 'Export support for Caribbean and international buyers', 'sg' ),
				),
				'link'  => $a['cars_url'],
				'cta'   => __( 'Browse Available Cars', 'sg' ),
			),
			array(
				'tag'   => __( 'Power & Industry', 'sg' ),
				'icon'  => 'bolt',
				'img'   => $a['parts_image'],
				'title' => __( 'Transformer Spare Parts', 'sg' ),
				'text'  => __( 'We supply transformer spare parts and electrical components for power, industrial, utility and commercial applications, sourced to meet international quality and compliance standards.', 'sg' ),
				'list'  => array(
					__( 'Transformer parts and electrical components', 'sg' ),
					__( 'For power, utility, industrial and commercial use', 'sg' ),
					__( 'Reliable sourcing and timely delivery', 'sg' ),
				),
				'link'  => $a['parts_url'],
				'cta'   => __( 'Shop Spare Parts', 'sg' ),
			),
			array(
				'tag'   => __( 'Trade & Logistics', 'sg' ),
				'icon'  => 'ship',
				'img'   => $a['logistics_image'],
				'title' => __( 'Global Trade & Logistics', 'sg' ),
				'text'  => __( 'Led by Star Freight & Trading FZC LLC, our trade and logistics arm handles international sourcing, transportation, warehousing and freight forwarding, so every shipment reaches its destination safely and on time.', 'sg' ),
				'list'  => array(
					__( 'International sourcing and trade operations', 'sg' ),
					__( 'Shipping, warehousing and freight forwarding', 'sg' ),
					__( 'Transparent, compliant cross-border handling', 'sg' ),
				),
				'link'  => $a['contact_url'],
				'cta'   => __( 'Discuss Your Shipment', 'sg' ),
			),
		);

		$companies = array(
			array(
				'name' => 'Star Freight & Trading FZC LLC',
				'logo' => 'https://stargroupofcompanies.com/wp-content/uploads/2026/11/Star-Freight-Trading-Logo.png',
				'url'  => 'https://starfreighttrading.com/',
				'role' => __( 'Trade & Logistics', 'sg' ),
				'text' => __( 'Complete solutions for transportation, warehousing and freight forwarding, with a focus on precision, safety and timeliness.', 'sg' ),
			),
			array(
				'name' => 'Inter Dunia Co. LTD',
				'logo' => 'https://stargroupofcompanies.com/wp-content/uploads/2025/11/Ai-file-02.png',
				'role' => __( 'Automotive Trading', 'sg' ),
				'text' => __( 'Import and export of high-quality used vehicles, backed by verified sourcing and detailed inspections.', 'sg' ),
			),
			array(
				'name' => 'Aqua Logi Co. LTD',
				'logo' => 'https://stargroupofcompanies.com/wp-content/uploads/2025/11/pngs-02.png',
				'role' => __( 'Automotive Trading', 'sg' ),
				'text' => __( 'Vehicle sourcing and export partner, ensuring smooth documentation and a reliable car trading experience.', 'sg' ),
			),
		);

		$values = array(
			array( 'shield', __( 'Integrity & Trust', 'sg' ), __( 'Honest dealings and long-term relationships with every client and partner.', 'sg' ) ),
			array( 'search', __( 'Transparency', 'sg' ), __( 'Clear pricing, clear documentation and constant updates at every step.', 'sg' ) ),
			array( 'award', __( 'Quality & Compliance', 'sg' ), __( 'Industry best practices that meet international quality and compliance standards.', 'sg' ) ),
			array( 'clock', __( 'Timely Delivery', 'sg' ), __( 'From sourcing critical components to final delivery, we keep projects on schedule.', 'sg' ) ),
		);

		ob_start();
		if ( ! $printed_assets ) {
			echo sg_ab_styles(); // phpcs:ignore
			$printed_assets = true;
		}
		?>
<div class="sg-ab">

	<?php if ( 'yes' === $a['hero'] ) : ?>
	<section class="sg-ab-hero"<?php echo $a['hero_image'] ? ' style="background-image:url(\'' . esc_url( $a['hero_image'] ) . '\')"' : ''; ?>>
		<div class="sg-ab-wrap">
			<nav aria-label="<?php esc_attr_e( 'Breadcrumb', 'sg' ); ?>">
				<ol class="sg-ab-crumbs">
					<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo sg_ab_icon( 'home', 15 ); // phpcs:ignore ?><?php esc_html_e( 'Home', 'sg' ); ?></a></li>
					<li aria-hidden="true"><?php echo sg_ab_icon( 'chev', 14 ); // phpcs:ignore ?></li>
					<li aria-current="page"><?php esc_html_e( 'About Us', 'sg' ); ?></li>
				</ol>
			</nav>
			<span class="sg-ab-eyebrow" style="color:#fff"><?php esc_html_e( 'About Star Group', 'sg' ); ?></span>
			<h1><?php esc_html_e( 'One International Network for', 'sg' ); ?> <span><?php esc_html_e( 'Cars, Power Parts and Trade', 'sg' ); ?></span></h1>
			<p class="sg-ab-hero-lead"><?php esc_html_e( 'Star Group of Companies connects global markets through automotive trading, transformer spare parts, logistics and international sourcing.', 'sg' ); ?></p>
			<ul class="sg-ab-hero-pills">
				<li><?php echo sg_ab_icon( 'car', 18 ); // phpcs:ignore ?><?php esc_html_e( 'Automotive Trading', 'sg' ); ?></li>
				<li><?php echo sg_ab_icon( 'bolt', 18 ); // phpcs:ignore ?><?php esc_html_e( 'Transformer Spare Parts', 'sg' ); ?></li>
				<li><?php echo sg_ab_icon( 'ship', 18 ); // phpcs:ignore ?><?php esc_html_e( 'Global Trade & Logistics', 'sg' ); ?></li>
			</ul>
			<div class="sg-ab-btns">
				<a class="sg-ab-btn sg-ab-btn--yellow" href="#sg-ab-areas"><?php esc_html_e( 'Explore Our Business', 'sg' ); ?> <?php echo sg_ab_icon( 'arrow', 18 ); // phpcs:ignore ?></a>
				<a class="sg-ab-btn sg-ab-btn--outline" href="#sg-ab-contact"><?php esc_html_e( 'Get in Touch', 'sg' ); ?></a>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<section class="sg-ab-section">
		<div class="sg-ab-wrap sg-ab-intro">
			<div>
				<span class="sg-ab-eyebrow"><?php esc_html_e( 'Who We Are', 'sg' ); ?></span>
				<h2 class="sg-ab-title"><?php esc_html_e( 'Connecting Global Industries Through Integrity, Innovation, and Partnership', 'sg' ); ?></h2>
				<p class="sg-ab-lead"><?php esc_html_e( 'Star Group of Companies is a diversified business conglomerate built on the values of trust, transparency, and excellence. With a strong presence in global trade, logistics, and automotive exports, we connect markets and industries through a network of trusted enterprises operating under one unified vision.', 'sg' ); ?></p>
				<p><?php esc_html_e( 'Our team of skilled professionals combines technical expertise with industry best practices, guaranteeing that every project, from sourcing critical components to managing timely deliveries, meets the highest standards of quality and compliance.', 'sg' ); ?></p>
				<ul class="sg-ab-facts">
					<li><?php echo sg_ab_icon( 'pin' ); // phpcs:ignore ?><span><strong><?php esc_html_e( 'Based in the UAE', 'sg' ); ?></strong><?php esc_html_e( 'Headquartered in Ajman', 'sg' ); ?></span></li>
					<li><?php echo sg_ab_icon( 'building' ); // phpcs:ignore ?><span><strong><?php esc_html_e( 'Three Group Companies', 'sg' ); ?></strong><?php esc_html_e( 'Working under one vision', 'sg' ); ?></span></li>
					<li><?php echo sg_ab_icon( 'car' ); // phpcs:ignore ?><span><strong><?php esc_html_e( 'Japan & Global Sourcing', 'sg' ); ?></strong><?php esc_html_e( 'Quality used vehicles', 'sg' ); ?></span></li>
					<li><?php echo sg_ab_icon( 'bolt' ); // phpcs:ignore ?><span><strong><?php esc_html_e( 'Transformer Parts Experts', 'sg' ); ?></strong><?php esc_html_e( 'Parts and services', 'sg' ); ?></span></li>
				</ul>
			</div>
			<?php if ( $intro_img ) : ?>
				<div class="sg-ab-intro-media sg-ab-intro-media--photo"><img src="<?php echo esc_url( $intro_img ); ?>" alt="<?php esc_attr_e( 'Star Group of Companies', 'sg' ); ?>" loading="lazy" decoding="async"></div>
			<?php else : ?>
				<div class="sg-ab-intro-media">
					<?php if ( $logo_img ) : ?>
						<img class="sg-ab-logo" src="<?php echo esc_url( $logo_img ); ?>" alt="<?php esc_attr_e( 'Star Group of Companies', 'sg' ); ?>" loading="lazy" decoding="async">
					<?php else : ?>
						<span class="sg-ab-logo-text"><?php esc_html_e( 'Star Group of Companies', 'sg' ); ?></span>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<section class="sg-ab-section sg-ab-section--light" id="sg-ab-areas">
		<div class="sg-ab-wrap">
			<div class="sg-ab-head sg-ab-head--center">
				<span class="sg-ab-eyebrow"><?php esc_html_e( 'Our Business Areas', 'sg' ); ?></span>
				<h2 class="sg-ab-title"><?php esc_html_e( 'Comprehensive Solutions Across Industries', 'sg' ); ?></h2>
				<p><?php esc_html_e( 'Three connected business areas, one dependable partner for sourcing, supply and delivery.', 'sg' ); ?></p>
			</div>
			<div class="sg-ab-areas">
				<?php foreach ( $areas as $area ) : ?>
					<article class="sg-ab-card">
						<div class="sg-ab-card-media">
							<span class="sg-ab-card-tag"><?php echo esc_html( $area['tag'] ); ?></span>
							<?php if ( $area['img'] ) : ?>
								<img src="<?php echo esc_url( $area['img'] ); ?>" alt="<?php echo esc_attr( $area['title'] ); ?>" loading="lazy" decoding="async">
							<?php else : ?>
								<?php echo sg_ab_icon( $area['icon'], 64 ); // phpcs:ignore ?>
							<?php endif; ?>
						</div>
						<div class="sg-ab-card-body">
							<div class="sg-ab-card-icon"><?php echo sg_ab_icon( $area['icon'], 24 ); // phpcs:ignore ?></div>
							<h3 class="sg-ab-card-title"><?php echo esc_html( $area['title'] ); ?></h3>
							<p><?php echo esc_html( $area['text'] ); ?></p>
							<ul class="sg-ab-list">
								<?php foreach ( $area['list'] as $item ) : ?>
									<li><?php echo sg_ab_icon( 'check', 16 ); // phpcs:ignore ?><?php echo esc_html( $item ); ?></li>
								<?php endforeach; ?>
							</ul>
							<div class="sg-ab-card-foot">
								<a class="sg-ab-card-link" href="<?php echo esc_url( $area['link'] ); ?>"><?php echo esc_html( $area['cta'] ); ?> <?php echo sg_ab_icon( 'arrow', 16 ); // phpcs:ignore ?></a>
							</div>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="sg-ab-section">
		<div class="sg-ab-wrap sg-ab-mv">
			<div class="sg-ab-mv-media"<?php echo $a['mission_image'] ? ' style="background-image:url(\'' . esc_url( $a['mission_image'] ) . '\')"' : ( $auto_img ? ' style="background-image:url(\'' . esc_url( $auto_img ) . '\')"' : '' ); ?>>
				<div class="sg-ab-mv-badge"><strong><?php esc_html_e( 'Driving Reliability and Excellence', 'sg' ); ?></strong><?php esc_html_e( 'Across automotive, power solutions and international trade.', 'sg' ); ?></div>
			</div>
			<div>
				<span class="sg-ab-eyebrow"><?php esc_html_e( 'Mission & Vision', 'sg' ); ?></span>
				<h2 class="sg-ab-title"><?php esc_html_e( 'What Drives Us Forward', 'sg' ); ?></h2>
				<div class="sg-ab-mv-cards">
					<div class="sg-ab-mv-card">
						<div class="sg-ab-mv-icon"><?php echo sg_ab_icon( 'target', 26 ); // phpcs:ignore ?></div>
						<div>
							<h3 class="sg-ab-card-title"><?php esc_html_e( 'Our Mission', 'sg' ); ?></h3>
							<p><?php esc_html_e( 'To deliver exceptional value to our clients and partners by offering reliable trade, logistics, and export services that meet international standards.', 'sg' ); ?></p>
						</div>
					</div>
					<div class="sg-ab-mv-card">
						<div class="sg-ab-mv-icon"><?php echo sg_ab_icon( 'eye', 26 ); // phpcs:ignore ?></div>
						<div>
							<h3 class="sg-ab-card-title"><?php esc_html_e( 'Our Vision', 'sg' ); ?></h3>
							<p><?php esc_html_e( 'To become a globally recognized business group that drives growth through innovation, ethical practices, and trusted partnerships.', 'sg' ); ?></p>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<section class="sg-ab-section sg-ab-section--light">
		<div class="sg-ab-wrap">
			<div class="sg-ab-head">
				<span class="sg-ab-eyebrow"><?php esc_html_e( 'Our Companies', 'sg' ); ?></span>
				<h2 class="sg-ab-title"><?php esc_html_e( 'A Connected Group of Trusted Enterprises', 'sg' ); ?></h2>
				<p><?php esc_html_e( 'Each company brings its own expertise, and together they give our clients one point of contact from sourcing to delivery.', 'sg' ); ?></p>
			</div>
			<div class="sg-ab-cos">
				<?php foreach ( $companies as $co ) : ?>
					<div class="sg-ab-co">
						<?php if ( ! empty( $co['logo'] ) ) : ?>
							<?php $logo_img = '<img src="' . esc_url( $co['logo'] ) . '" alt="' . esc_attr( $co['name'] ) . ' logo" loading="lazy" decoding="async">'; ?>
							<?php if ( ! empty( $co['url'] ) ) : ?>
								<a class="sg-ab-co-logo" href="<?php echo esc_url( $co['url'] ); ?>" target="_blank" rel="noopener"><?php echo $logo_img; // phpcs:ignore ?></a>
							<?php else : ?>
								<div class="sg-ab-co-logo"><?php echo $logo_img; // phpcs:ignore ?></div>
							<?php endif; ?>
						<?php endif; ?>
						<h3 class="sg-ab-card-title"><?php echo esc_html( $co['name'] ); ?></h3>
						<span class="sg-ab-co-role"><?php echo esc_html( $co['role'] ); ?></span>
						<p><?php echo esc_html( $co['text'] ); ?></p>
						<?php if ( ! empty( $co['url'] ) ) : ?>
							<a class="sg-ab-card-link sg-ab-co-link" href="<?php echo esc_url( $co['url'] ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Visit Website', 'sg' ); ?> <?php echo sg_ab_icon( 'arrow', 16 ); // phpcs:ignore ?></a>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="sg-ab-section">
		<div class="sg-ab-wrap">
			<div class="sg-ab-head sg-ab-head--center">
				<span class="sg-ab-eyebrow"><?php esc_html_e( 'Why Choose Us', 'sg' ); ?></span>
				<h2 class="sg-ab-title"><?php esc_html_e( 'Built on Trust, Transparency and Excellence', 'sg' ); ?></h2>
			</div>
			<div class="sg-ab-values">
				<?php foreach ( $values as $v ) : ?>
					<div class="sg-ab-value">
						<div class="sg-ab-value-icon"><?php echo sg_ab_icon( $v[0], 22 ); // phpcs:ignore ?></div>
						<h3 class="sg-ab-card-title"><?php echo esc_html( $v[1] ); ?></h3>
						<p><?php echo esc_html( $v[2] ); ?></p>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="sg-ab-section sg-ab-section--light" id="sg-ab-contact">
		<div class="sg-ab-wrap sg-ab-contact">
			<div>
				<span class="sg-ab-eyebrow"><?php esc_html_e( 'What Our Clients Say', 'sg' ); ?></span>
				<h2 class="sg-ab-title"><?php esc_html_e( 'Trusted by Businesses Around the World', 'sg' ); ?></h2>
				<p><?php esc_html_e( 'Over the years, we have built strong, lasting relationships with businesses and individuals across the globe by delivering consistent quality, reliability, and value.', 'sg' ); ?></p>
				<figure class="sg-ab-quote">
					<span class="sg-ab-quote-mark"><?php echo sg_ab_icon( 'quote', 72 ); // phpcs:ignore ?></span>
					<blockquote><?php esc_html_e( 'Star Freight & Trading FZC LLC has proven to be an incredibly reliable logistics partner. Their team handled our transformer spare parts shipment efficiently and provided constant updates throughout the process.', 'sg' ); ?></blockquote>
					<figcaption>
						<span class="sg-ab-quote-name">Michael Brown</span>
						<span class="sg-ab-quote-role"><?php esc_html_e( 'CEO, Horizon Trade & Logistics', 'sg' ); ?></span>
					</figcaption>
				</figure>
			</div>
			<div class="sg-ab-form">
				<h2><?php esc_html_e( 'Get in Touch with', 'sg' ); ?> <span><?php esc_html_e( 'Star Group of Companies', 'sg' ); ?></span></h2>
				<p><?php esc_html_e( 'Connect with us for enquiries, partnerships, or service details. Our team is ready to assist you with trade, logistics, transformer parts and automotive solutions.', 'sg' ); ?></p>
				<?php if ( trim( $a['form'] ) ) : ?>
					<div class="sg-ab-form-embed"><?php echo do_shortcode( $a['form'] ); // phpcs:ignore ?></div>
				<?php else : ?>
					<ul class="sg-ab-contact-list">
						<?php if ( $a['phone'] ) : ?>
							<li><?php echo sg_ab_icon( 'phone' ); // phpcs:ignore ?><a href="tel:<?php echo esc_attr( $tel ); ?>"><?php echo esc_html( $a['phone'] ); ?></a></li>
						<?php endif; ?>
						<?php if ( $a['email'] ) : ?>
							<li><?php echo sg_ab_icon( 'mail' ); // phpcs:ignore ?><a href="mailto:<?php echo esc_attr( antispambot( $a['email'] ) ); ?>"><?php echo esc_html( antispambot( $a['email'] ) ); ?></a></li>
						<?php endif; ?>
						<?php if ( $a['address'] ) : ?>
							<li><?php echo sg_ab_icon( 'pin' ); // phpcs:ignore ?><span><?php echo esc_html( $a['address'] ); ?></span></li>
						<?php endif; ?>
					</ul>
					<div class="sg-ab-btns">
						<a class="sg-ab-btn sg-ab-btn--yellow" href="<?php echo esc_url( $a['contact_url'] ); ?>"><?php echo sg_ab_icon( 'send', 18 ); // phpcs:ignore ?> <?php esc_html_e( 'Send an Enquiry', 'sg' ); ?></a>
						<?php if ( $wa_url ) : ?>
							<a class="sg-ab-btn sg-ab-btn--wa" href="<?php echo esc_url( $wa_url ); ?>" target="_blank" rel="noopener"><?php echo sg_ab_icon( 'whatsapp', 18 ); // phpcs:ignore ?> <?php esc_html_e( 'WhatsApp Us', 'sg' ); ?></a>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<section class="sg-ab-cta">
		<div class="sg-ab-wrap">
			<div>
				<h2><?php esc_html_e( 'Looking for a Reliable', 'sg' ); ?> <span><?php esc_html_e( 'International Partner?', 'sg' ); ?></span></h2>
				<p><?php esc_html_e( 'Whether you need a quality used car, transformer spare parts or shipping support, our team is ready to help.', 'sg' ); ?></p>
			</div>
			<div class="sg-ab-btns">
				<a class="sg-ab-btn sg-ab-btn--yellow" href="<?php echo esc_url( $a['cars_url'] ); ?>"><?php esc_html_e( 'View Available Cars', 'sg' ); ?> <?php echo sg_ab_icon( 'arrow', 18 ); // phpcs:ignore ?></a>
				<a class="sg-ab-btn sg-ab-btn--outline" href="<?php echo esc_url( $a['parts_url'] ); ?>"><?php esc_html_e( 'Transformer Parts', 'sg' ); ?></a>
				<?php if ( $wa_url ) : ?>
					<a class="sg-ab-btn sg-ab-btn--wa" href="<?php echo esc_url( $wa_url ); ?>" target="_blank" rel="noopener"><?php echo sg_ab_icon( 'whatsapp', 18 ); // phpcs:ignore ?> <?php esc_html_e( 'WhatsApp', 'sg' ); ?></a>
				<?php endif; ?>
			</div>
		</div>
	</section>

</div>
		<?php
		return ob_get_clean();
	}
}

add_shortcode( 'sg_about_page', 'sg_about_page_shortcode' );
