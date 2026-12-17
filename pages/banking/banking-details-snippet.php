<?php
/**
 * Snippet name: Banking Details Page - Shortcode
 * Shortcode:    [sg_banking_page]
 *
 * Renders the Banking Details page body: hero, breadcrumb, payment safety note,
 * two bank account cards (Star Freight & Trading FZC LLC and Inter Dunia Co. Ltd)
 * with copy buttons, a "How to pay" strip and a contact CTA.
 * The site header and footer are left untouched.
 *
 * Place it on the Banking Details page in Elementor (Shortcode widget, full width section).
 *
 * Optional attributes:
 *   title="Our Banking Details"
 *   subtitle="..."
 *   hero_image="https://.../banking-hero.jpg"     Hero background (default: site bg-hero.png; hero_image="" for plain navy)
 *   contact_url="https://stargroupofcompanies.com/contact-us/"
 *   phone="+971 52 810 6256"
 *   whatsapp="971528106256"                        Digits only, used for wa.me link
 *   email="info@stargroupofcompanies.com"
 *   notice="yes" | "no"                            Payment safety note
 *   steps="yes" | "no"                             "How to pay" strip
 *
 * The bank details live in sg_bk_accounts() below. Edit them there only.
 */

if ( ! defined( 'ABSPATH' ) ) {
	return;
}

if ( ! function_exists( 'sg_bk_accounts' ) ) {
	/**
	 * Bank accounts shown on the page.
	 * Each row: label, value (use \n for line breaks), copy (true = show copy button),
	 * copy_value (optional, what gets copied instead of the shown value).
	 */
	function sg_bk_accounts() {
		return array(
			array(
				'id'      => 'star-freight',
				'company' => 'Star Freight & Trading FZC LLC',
				'tag'     => 'UAE Account',
				'bank'    => 'Emirates NBD Bank',
				'groups'  => array(
					'Beneficiary'       => array(
						array( 'label' => 'Account Title', 'value' => 'STAR FREIGHT & TRADING FZC LLC', 'copy' => true ),
						array( 'label' => 'Account Number (IBAN)', 'value' => 'AE 85026 0001 0157 7166 9001', 'copy' => true, 'copy_value' => 'AE850260001015771669001', 'mono' => true ),
						array( 'label' => 'Company Address', 'value' => 'A-60-01-05-09 Flamingo Villas, Ajman, UAE' ),
					),
					'Bank'              => array(
						array( 'label' => 'Bank Name', 'value' => 'Emirates NBD Bank', 'copy' => true ),
						array( 'label' => 'SWIFT Code', 'value' => 'EBILAEAD', 'copy' => true, 'mono' => true ),
						array( 'label' => 'Routing #', 'value' => '302620122', 'copy' => true, 'mono' => true ),
						array( 'label' => 'Bank Address', 'value' => 'Electra Street Branch, Abu Dhabi, UAE' ),
					),
					'Intermediary Bank' => array(
						array( 'label' => 'Intermediary Bank', 'value' => 'Citibank NA, New York' ),
						array( 'label' => 'Intermediary Bank Address', 'value' => '366 Park Avenue, New York, USA' ),
						array( 'label' => 'Intermediary Bank SWIFT Code', 'value' => 'CITIUS33', 'copy' => true, 'mono' => true ),
					),
				),
			),
			array(
				'id'      => 'inter-dunia',
				'company' => 'Inter Dunia Co. Ltd',
				'tag'     => 'Japan Account',
				'bank'    => 'Bank of Tokyo Mitsubishi UFJ',
				'groups'  => array(
					'Beneficiary'       => array(
						array( 'label' => 'Account Name', 'value' => 'INTER DUNIA CO. LTD', 'copy' => true ),
						array( 'label' => 'Account Number', 'value' => '1469509', 'copy' => true, 'mono' => true ),
					),
					'Bank'              => array(
						array( 'label' => 'Bank Name', 'value' => 'Bank of Tokyo Mitsubishi UFJ', 'copy' => true ),
						array( 'label' => 'SWIFT/BIC', 'value' => 'BOTKJPJT', 'copy' => true, 'mono' => true ),
						array( 'label' => 'Branch Name', 'value' => 'Tsurumi Branch, Japan' ),
						array( 'label' => 'Branch Code', 'value' => '621', 'copy' => true, 'mono' => true ),
						array( 'label' => 'Bank Address', 'value' => "1-3-17, Tsurumichuo,\nTsurumi-ku,\nYokohama-shi,\nKanagawa, Japan" ),
					),
					'Intermediary Bank' => array(
						array( 'label' => 'Intermediary Bank', 'value' => 'Citi Bank NA, New York' ),
						array( 'label' => 'Intermediary Bank Address', 'value' => "366 Park Avenue,\nNew York, USA" ),
						array( 'label' => 'Intermediary Bank SWIFT Code', 'value' => 'CITIUS33', 'copy' => true, 'mono' => true ),
					),
				),
			),
		);
	}
}

if ( ! function_exists( 'sg_bk_icon' ) ) {
	/** Small inline SVG icon set (stroke icons, inherit currentColor). */
	function sg_bk_icon( $name, $size = 16 ) {
		$paths = array(
			'home'   => '<path d="M3 10.5 12 3l9 7.5"/><path d="M5 9.5V21h5v-6h4v6h5V9.5"/>',
			'chev'   => '<path d="m9 6 6 6-6 6"/>',
			'copy'   => '<rect x="9" y="9" width="12" height="12" rx="2"/><path d="M5 15H4a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v1"/>',
			'check'  => '<path d="m5 12.5 4.5 4.5L19 7.5"/>',
			'bank'   => '<path d="M3 10 12 4l9 6"/><path d="M5 10v8M9.5 10v8M14.5 10v8M19 10v8"/><path d="M3 21h18"/>',
			'shield' => '<path d="M12 3 4 6v6c0 4.5 3.4 8.3 8 9 4.6-.7 8-4.5 8-9V6l-8-3Z"/><path d="m9 12 2 2 4-4"/>',
			'phone'  => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/>',
			'mail'   => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
			'print'  => '<path d="M6 9V3h12v6"/><rect x="3" y="9" width="18" height="8" rx="2"/><path d="M6 14h12v7H6z"/>',
			'arrow'  => '<path d="M5 12h14"/><path d="m13 6 6 6-6 6"/>',
			'globe'  => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18"/>',
		);
		if ( 'wa' === $name ) {
			return '<svg class="sg-bk-ico" width="' . (int) $size . '" height="' . (int) $size . '" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12.04 2a9.9 9.9 0 0 0-8.5 15l-1.4 5 5.2-1.36A9.9 9.9 0 1 0 12.04 2Zm0 18.1a8.2 8.2 0 0 1-4.18-1.15l-.3-.18-3.09.81.83-3-.2-.31a8.2 8.2 0 1 1 6.94 3.83Zm4.5-6.14c-.25-.12-1.46-.72-1.69-.8-.23-.08-.39-.12-.55.12-.16.25-.63.8-.78.96-.14.17-.29.19-.53.06a6.7 6.7 0 0 1-3.32-2.9c-.25-.43.25-.4.71-1.32.08-.16.04-.3-.02-.43-.06-.12-.55-1.33-.76-1.82-.2-.48-.4-.41-.55-.42h-.47a.9.9 0 0 0-.65.3 2.74 2.74 0 0 0-.85 2.03 4.76 4.76 0 0 0 1 2.53 10.9 10.9 0 0 0 4.18 3.69c1.55.67 2.16.73 2.94.61.47-.07 1.46-.6 1.66-1.17.2-.58.2-1.07.15-1.17-.06-.1-.22-.17-.47-.29Z"/></svg>';
		}
		$d = isset( $paths[ $name ] ) ? $paths[ $name ] : '';
		return '<svg class="sg-bk-ico" width="' . (int) $size . '" height="' . (int) $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $d . '</svg>';
	}
}

if ( ! function_exists( 'sg_bk_css' ) ) {
	function sg_bk_css() {
		ob_start();
		?>
<style id="sg-banking-css">
.sg-bk{--sg-navy:#071B35;--sg-blue:#1761DF;--sg-yellow:#FFC629;--sg-white:#FFFFFF;--sg-light:#F3F6FA;--sg-text:#52627A;--sg-head:#071B35;--sg-wa:#08A832;--sg-border:#E1E7EF;--sg-chip:#E8F0FD;--sg-shadow:0 4px 16px rgba(7,27,53,.06);--sg-radius:8px;
font-family:Arial,Helvetica,sans-serif;color:var(--sg-text);font-size:16px;line-height:1.6;background:var(--sg-white);width:100%;overflow-x:clip}
.sg-bk *,.sg-bk *::before,.sg-bk *::after{box-sizing:border-box}
.sg-bk h1,.sg-bk h2,.sg-bk h3,.sg-bk h4,.sg-bk h5,.sg-bk h6,.sg-bk .sg-bk-hero-title,.sg-bk .sg-bk-eyebrow,.sg-bk .sg-bk-card-title,.sg-bk .sg-bk-group-title,.sg-bk .sg-bk-sec-title,.sg-bk .sg-bk-step-title,.sg-bk .sg-bk-cta-title{font-family:Arial,Helvetica,sans-serif;color:var(--sg-head);font-weight:700;letter-spacing:0px !important;text-transform:none}
.sg-bk a{color:var(--sg-blue);text-decoration:none}
.sg-bk a:hover{text-decoration:underline}
.sg-bk .sg-bk-ico{flex-shrink:0;vertical-align:middle}
.sg-bk-wrap{max-width:1200px;margin:0 auto;padding:0 16px}
@media(min-width:768px){.sg-bk-wrap{padding:0 20px}}

/* Buttons */
.sg-bk .sg-bk-btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;min-height:46px;padding:0 22px;border-radius:6px;font-weight:700;font-size:15px;line-height:1.2;border:2px solid transparent;text-decoration:none !important;transition:background-color .2s,border-color .2s,color .2s;cursor:pointer;font-family:inherit}
.sg-bk .sg-bk-btn--blue{background:var(--sg-blue);color:#fff}
.sg-bk .sg-bk-btn--blue:hover{background:#0F4FBF;color:#fff}
.sg-bk .sg-bk-btn--yellow{background:var(--sg-yellow);color:var(--sg-navy)}
.sg-bk .sg-bk-btn--yellow:hover{background:#F2B700;color:var(--sg-navy)}
.sg-bk .sg-bk-btn--wa{background:var(--sg-wa);color:#fff}
.sg-bk .sg-bk-btn--wa:hover{background:#06902a;color:#fff}
.sg-bk .sg-bk-btn--outline{background:transparent;color:#fff;border-color:rgba(255,255,255,.7)}
.sg-bk .sg-bk-btn--outline:hover{background:#fff;color:var(--sg-navy)}
.sg-bk .sg-bk-btn--ghost{background:#fff;color:var(--sg-navy);border-color:var(--sg-border);min-height:40px;padding:0 14px;font-size:14px}
.sg-bk .sg-bk-btn--ghost:hover{border-color:var(--sg-blue);color:var(--sg-blue)}

/* Hero */
.sg-bk-hero{position:relative;background-color:var(--sg-navy);background-size:cover;background-position:center right;color:#fff}
.sg-bk-hero::before{content:"";position:absolute;inset:0;background:linear-gradient(90deg,rgba(7,27,53,.96) 0%,rgba(7,27,53,.85) 45%,rgba(7,27,53,.45) 100%)}
.sg-bk-hero::after{content:"";position:absolute;right:0;bottom:0;width:90px;height:100%;background:var(--sg-yellow);clip-path:polygon(100% 0,100% 100%,0 100%);opacity:.95}
.sg-bk-hero .sg-bk-wrap{position:relative;z-index:1;padding-top:56px;padding-bottom:56px}
.sg-bk .sg-bk-eyebrow{display:inline-flex;align-items:center;gap:10px;margin:0 0 10px;font-size:14px;font-weight:700;color:#fff;text-transform:uppercase}
.sg-bk .sg-bk-eyebrow::before{content:"";width:5px;height:18px;background:var(--sg-yellow);border-radius:1px}
.sg-bk .sg-bk-hero-title{margin:0 0 12px;font-size:44px;line-height:1.1;color:#fff}
.sg-bk-hero-sub{margin:0;max-width:600px;color:#DCE4F0;font-size:17px;line-height:1.55}
.sg-bk-hero-chips{display:flex;flex-wrap:wrap;gap:10px;margin-top:22px}
.sg-bk .sg-bk-hero-chip{display:inline-flex;align-items:center;gap:8px;padding:8px 14px;border:1px solid rgba(255,255,255,.25);border-radius:6px;background:rgba(255,255,255,.06);font-size:14px;color:#fff}
.sg-bk .sg-bk-hero-chip .sg-bk-ico{color:var(--sg-yellow)}
.sg-bk .sg-bk-hero-chip:hover{text-decoration:none;border-color:var(--sg-yellow);color:#fff}

/* Breadcrumb */
.sg-bk-crumbs{background:var(--sg-light);border-bottom:1px solid var(--sg-border);font-size:14px}
.sg-bk-crumbs ol{list-style:none;margin:0;padding:12px 0;display:flex;flex-wrap:wrap;align-items:center;gap:6px}
.sg-bk-crumbs li{display:inline-flex;align-items:center;gap:6px;color:var(--sg-head)}
.sg-bk-crumbs a{color:var(--sg-head)}
.sg-bk-crumbs li[aria-current]{color:var(--sg-text)}

/* Body */
.sg-bk-body{padding:40px 0 64px;background:var(--sg-light)}

/* Notice */
.sg-bk-notice{display:flex;gap:14px;align-items:flex-start;background:#fff;border:1px solid var(--sg-border);border-left:5px solid var(--sg-yellow);border-radius:var(--sg-radius);padding:16px 20px;margin:0 0 28px;box-shadow:var(--sg-shadow)}
.sg-bk-notice .sg-bk-ico{color:var(--sg-blue);margin-top:2px}
.sg-bk-notice p{margin:0;font-size:15px;line-height:1.55}
.sg-bk-notice strong{color:var(--sg-head)}

/* Toolbar */
.sg-bk-toolbar{display:flex;flex-wrap:wrap;align-items:flex-end;justify-content:space-between;gap:14px;margin:0 0 20px}
.sg-bk .sg-bk-sec-title{margin:0;font-size:28px;line-height:1.2}
.sg-bk-sec-sub{margin:6px 0 0;font-size:15px}

/* Cards */
.sg-bk-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:28px;align-items:start}
@media(max-width:900px){.sg-bk-grid{grid-template-columns:1fr}}
.sg-bk-card{background:#fff;border:1px solid var(--sg-border);border-radius:var(--sg-radius);box-shadow:var(--sg-shadow);overflow:hidden}
.sg-bk-card-head{position:relative;background:var(--sg-navy);color:#fff;padding:24px 24px 22px;border-bottom:4px solid var(--sg-yellow)}
.sg-bk-card-top{display:flex;align-items:center;justify-content:space-between;gap:10px;margin-bottom:12px}
.sg-bk-tag{display:inline-flex;align-items:center;gap:6px;background:rgba(255,198,41,.14);color:var(--sg-yellow);font-size:12px;font-weight:700;text-transform:uppercase;padding:5px 10px;border-radius:4px}
.sg-bk-bankico{display:inline-flex;align-items:center;justify-content:center;width:40px;height:40px;border-radius:8px;background:rgba(255,255,255,.08);color:#fff}
.sg-bk .sg-bk-card-title{margin:0 0 4px;font-size:26px;line-height:1.2;color:#fff}
.sg-bk-card-bank{margin:0;color:#C9D4E5;font-size:15px}
.sg-bk-card-body{padding:8px 24px 20px}
.sg-bk-group{padding:16px 0 4px;border-bottom:1px solid var(--sg-border)}
.sg-bk-group:last-child{border-bottom:0}
.sg-bk .sg-bk-group-title{margin:0 0 6px;font-size:13px;line-height:1.3;color:var(--sg-blue);text-transform:uppercase}
.sg-bk-rows{margin:0}
.sg-bk-row{display:grid;grid-template-columns:minmax(0,190px) minmax(0,1fr) auto;gap:6px 14px;align-items:start;padding:10px 0;border-top:1px dashed #E8EDF4}
.sg-bk-row:first-child{border-top:0}
.sg-bk-row dt{margin:0;font-size:14px;font-weight:700;color:var(--sg-head);line-height:1.5}
.sg-bk-row dd{margin:0;font-size:15px;color:var(--sg-text);line-height:1.5;overflow-wrap:anywhere}
.sg-bk-row dd.is-mono{font-family:"Courier New",Courier,monospace;font-weight:700;color:var(--sg-head);font-size:15px}
.sg-bk-row dd.is-key{color:var(--sg-head);font-weight:700}
.sg-bk-row .sg-bk-copy-slot{min-width:34px;display:flex;justify-content:flex-end}
@media(max-width:560px){
 .sg-bk-row{grid-template-columns:minmax(0,1fr) auto}
 .sg-bk-row dt{grid-column:1 / 2}
 .sg-bk-row dd{grid-column:1 / 2}
 .sg-bk-row .sg-bk-copy-slot{grid-column:2;grid-row:1 / span 2;align-self:center}
}
.sg-bk .sg-bk-copy{display:inline-flex;align-items:center;justify-content:center;width:34px;height:34px;padding:0;border:1px solid var(--sg-border);border-radius:6px;background:#fff;color:var(--sg-blue);cursor:pointer;transition:background-color .2s,border-color .2s,color .2s;font:inherit}
.sg-bk .sg-bk-copy:hover{border-color:var(--sg-blue);background:var(--sg-chip)}
.sg-bk .sg-bk-copy:focus-visible,.sg-bk .sg-bk-btn:focus-visible{outline:2px solid var(--sg-blue);outline-offset:2px}
.sg-bk .sg-bk-copy.is-done{background:var(--sg-wa);border-color:var(--sg-wa);color:#fff}
.sg-bk-card-foot{display:flex;flex-wrap:wrap;gap:10px;padding:16px 24px;background:var(--sg-light);border-top:1px solid var(--sg-border)}
.sg-bk-card-foot .sg-bk-btn{flex:1 1 auto}

/* Steps */
.sg-bk-steps{margin-top:44px}
.sg-bk-steps-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:20px;margin-top:20px;counter-reset:sgbk}
@media(max-width:1024px){.sg-bk-steps-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:560px){.sg-bk-steps-grid{grid-template-columns:1fr}}
.sg-bk-step{background:#fff;border:1px solid var(--sg-border);border-radius:var(--sg-radius);padding:22px;box-shadow:var(--sg-shadow)}
.sg-bk-step-num{display:inline-flex;align-items:center;justify-content:center;width:36px;height:36px;border-radius:50%;background:var(--sg-yellow);color:var(--sg-navy);font-weight:700;margin-bottom:12px}
.sg-bk .sg-bk-step-title{margin:0 0 6px;font-size:17px;line-height:1.3}
.sg-bk-step p{margin:0;font-size:14px;line-height:1.55}

/* CTA */
.sg-bk-cta{margin-top:44px;background:var(--sg-navy);border-radius:var(--sg-radius);padding:32px;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:20px;position:relative;overflow:hidden}
.sg-bk-cta::after{content:"";position:absolute;right:0;top:0;width:70px;height:100%;background:var(--sg-yellow);clip-path:polygon(100% 0,100% 100%,40% 100%);opacity:.95}
.sg-bk-cta-text{position:relative;z-index:1;max-width:560px}
.sg-bk .sg-bk-cta-title{margin:0 0 6px;font-size:26px;line-height:1.2;color:#fff}
.sg-bk-cta-text p{margin:0;color:#C9D4E5;font-size:15px}
.sg-bk-cta-actions{position:relative;z-index:1;display:flex;flex-wrap:wrap;gap:12px;padding-right:50px}
@media(max-width:767px){
 .sg-bk .sg-bk-hero-title{font-size:32px}
 .sg-bk-hero .sg-bk-wrap{padding-top:38px;padding-bottom:38px}
 .sg-bk-hero::after{width:44px}
 .sg-bk .sg-bk-sec-title{font-size:24px}
 .sg-bk .sg-bk-card-title{font-size:22px}
 .sg-bk-card-head,.sg-bk-card-body,.sg-bk-card-foot{padding-left:18px;padding-right:18px}
 .sg-bk-cta{padding:24px 20px}
 .sg-bk-cta::after{display:none}
 .sg-bk-cta-actions{padding-right:0;width:100%}
 .sg-bk-cta-actions .sg-bk-btn{flex:1 1 100%}
}

/* Toast */
.sg-bk-toast{position:fixed;left:50%;bottom:24px;transform:translate(-50%,20px);background:var(--sg-navy);color:#fff;padding:10px 18px;border-radius:6px;font-size:14px;font-weight:700;box-shadow:0 8px 24px rgba(7,27,53,.25);opacity:0;pointer-events:none;transition:opacity .2s,transform .2s;z-index:99999;font-family:Arial,Helvetica,sans-serif}
.sg-bk-toast.is-show{opacity:1;transform:translate(-50%,0)}

/* Print: only the account cards */
@media print{
 body *{visibility:hidden}
 .sg-bk-print,.sg-bk-print *{visibility:visible}
 .sg-bk-print{position:absolute;left:0;top:0;width:100%}
 .sg-bk-copy,.sg-bk-card-foot,.sg-bk-toolbar .sg-bk-btn{display:none !important}
 .sg-bk-grid{grid-template-columns:1fr 1fr;gap:16px}
 .sg-bk-card{box-shadow:none;break-inside:avoid}
 .sg-bk-card-head{-webkit-print-color-adjust:exact;print-color-adjust:exact}
}
</style>
		<?php
		return ob_get_clean();
	}
}

if ( ! function_exists( 'sg_bk_js' ) ) {
	function sg_bk_js() {
		ob_start();
		?>
<script id="sg-banking-js">
(function(){
	if (window.sgBkInit) { return; }
	window.sgBkInit = true;
	var toast;
	function showToast(msg){
		if (!toast) { toast = document.createElement('div'); toast.className = 'sg-bk-toast'; toast.setAttribute('role','status'); toast.setAttribute('aria-live','polite'); document.body.appendChild(toast); }
		toast.textContent = msg;
		toast.classList.add('is-show');
		clearTimeout(toast._t);
		toast._t = setTimeout(function(){ toast.classList.remove('is-show'); }, 1800);
	}
	function fallbackCopy(text){
		var ta = document.createElement('textarea');
		ta.value = text; ta.setAttribute('readonly',''); ta.style.position = 'fixed'; ta.style.top = '-1000px';
		document.body.appendChild(ta); ta.select();
		var ok = false;
		try { ok = document.execCommand('copy'); } catch (e) {}
		document.body.removeChild(ta);
		return ok;
	}
	function copyText(text, done){
		if (navigator.clipboard && window.isSecureContext) {
			navigator.clipboard.writeText(text).then(function(){ done(true); }, function(){ done(fallbackCopy(text)); });
		} else {
			done(fallbackCopy(text));
		}
	}
	document.addEventListener('click', function(e){
		var btn = e.target.closest ? e.target.closest('[data-sg-bk-copy]') : null;
		if (btn) {
			e.preventDefault();
			var text = btn.getAttribute('data-sg-bk-copy');
			if (btn.hasAttribute('data-sg-bk-all')) {
				var src = document.getElementById(btn.getAttribute('data-sg-bk-all'));
				text = src ? src.value : '';
			}
			copyText(text, function(ok){
				showToast(ok ? (btn.getAttribute('data-sg-bk-msg') || 'Copied') : 'Copy failed, please select the text');
				if (ok && btn.classList.contains('sg-bk-copy')) {
					btn.classList.add('is-done');
					setTimeout(function(){ btn.classList.remove('is-done'); }, 1500);
				}
			});
			return;
		}
		var pr = e.target.closest ? e.target.closest('[data-sg-bk-print]') : null;
		if (pr) { e.preventDefault(); window.print(); }
	});
})();
</script>
		<?php
		return ob_get_clean();
	}
}

if ( ! function_exists( 'sg_banking_page_shortcode' ) ) {
	function sg_banking_page_shortcode( $atts ) {
		$a = shortcode_atts(
			array(
				'title'       => 'Our Banking Details',
				'subtitle'    => 'Official bank accounts of Star Group of Companies for vehicle, spare parts and trade payments.',
				'hero_image'  => 'https://stargroupofcompanies.com/wp-content/uploads/2026/10/bg-hero.png',
				'contact_url' => home_url( '/contact-us/' ),
				'phone'       => '+971 52 810 6256',
				'whatsapp'    => '971528106256',
				'email'       => 'info@stargroupofcompanies.com',
				'notice'      => 'yes',
				'steps'       => 'yes',
			),
			$atts,
			'sg_banking_page'
		);

		$accounts = sg_bk_accounts();
		$wa_digits = preg_replace( '/\D+/', '', $a['whatsapp'] );
		$tel       = preg_replace( '/[^\d+]/', '', $a['phone'] );
		$copy_ico  = sg_bk_icon( 'copy', 16 );

		static $printed = false;
		$out = '';
		if ( ! $printed ) {
			$out    .= sg_bk_css();
			$printed = true;
			add_action( 'wp_footer', function () { echo sg_bk_js(); }, 50 );
		}

		ob_start();
		?>
<div class="sg-bk">
	<section class="sg-bk-hero"<?php echo $a['hero_image'] ? ' style="background-image:url(\'' . esc_url( $a['hero_image'] ) . '\')"' : ''; ?>>
		<div class="sg-bk-wrap">
			<p class="sg-bk-eyebrow">Banking Details</p>
			<h1 class="sg-bk-hero-title"><?php echo esc_html( $a['title'] ); ?></h1>
			<p class="sg-bk-hero-sub"><?php echo esc_html( $a['subtitle'] ); ?></p>
			<div class="sg-bk-hero-chips">
				<?php foreach ( $accounts as $acc ) : ?>
					<a class="sg-bk-hero-chip" href="#sg-bk-<?php echo esc_attr( $acc['id'] ); ?>"><?php echo sg_bk_icon( 'bank', 16 ); ?><?php echo esc_html( $acc['company'] ); ?></a>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<nav class="sg-bk-crumbs" aria-label="Breadcrumb">
		<div class="sg-bk-wrap">
			<ol>
				<li><?php echo sg_bk_icon( 'home', 15 ); ?><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li>
				<li><?php echo sg_bk_icon( 'chev', 14 ); ?></li>
				<li aria-current="page">Banking Details</li>
			</ol>
		</div>
	</nav>

	<div class="sg-bk-body">
		<div class="sg-bk-wrap">
			<?php if ( 'yes' === $a['notice'] ) : ?>
				<div class="sg-bk-notice" role="note">
					<?php echo sg_bk_icon( 'shield', 22 ); ?>
					<p><strong>Before you transfer:</strong> please confirm the account with our team by phone or WhatsApp on <a href="tel:<?php echo esc_attr( $tel ); ?>"><?php echo esc_html( $a['phone'] ); ?></a>, and use your invoice or proforma number as the payment reference.</p>
				</div>
			<?php endif; ?>

			<div class="sg-bk-print">
				<div class="sg-bk-toolbar">
					<div>
						<h2 class="sg-bk-sec-title">Company Bank Accounts</h2>
						<p class="sg-bk-sec-sub">Tap the copy icon next to any number to copy it.</p>
					</div>
					<button type="button" class="sg-bk-btn sg-bk-btn--ghost" data-sg-bk-print><?php echo sg_bk_icon( 'print', 16 ); ?>Print / Save as PDF</button>
				</div>

				<div class="sg-bk-grid">
					<?php foreach ( $accounts as $acc ) :
						$plain = $acc['company'] . "\n";
						foreach ( $acc['groups'] as $g_title => $rows ) {
							$plain .= "\n" . strtoupper( $g_title ) . "\n";
							foreach ( $rows as $r ) {
								$plain .= $r['label'] . ': ' . str_replace( "\n", ' ', $r['value'] ) . "\n";
							}
						}
						$all_id = 'sg-bk-all-' . $acc['id'];
						?>
						<article class="sg-bk-card" id="sg-bk-<?php echo esc_attr( $acc['id'] ); ?>">
							<header class="sg-bk-card-head">
								<div class="sg-bk-card-top">
									<span class="sg-bk-tag"><?php echo sg_bk_icon( 'globe', 13 ); ?><?php echo esc_html( $acc['tag'] ); ?></span>
									<span class="sg-bk-bankico"><?php echo sg_bk_icon( 'bank', 20 ); ?></span>
								</div>
								<h3 class="sg-bk-card-title"><?php echo esc_html( $acc['company'] ); ?></h3>
								<p class="sg-bk-card-bank"><?php echo esc_html( $acc['bank'] ); ?></p>
							</header>
							<div class="sg-bk-card-body">
								<?php foreach ( $acc['groups'] as $g_title => $rows ) : ?>
									<div class="sg-bk-group">
										<h4 class="sg-bk-group-title"><?php echo esc_html( $g_title ); ?></h4>
										<dl class="sg-bk-rows">
											<?php foreach ( $rows as $r ) :
												$copy_val = isset( $r['copy_value'] ) ? $r['copy_value'] : $r['value'];
												$classes  = ! empty( $r['mono'] ) ? 'is-mono' : ( ! empty( $r['copy'] ) ? 'is-key' : '' );
												?>
												<div class="sg-bk-row">
													<dt><?php echo esc_html( $r['label'] ); ?></dt>
													<dd class="<?php echo esc_attr( $classes ); ?>"><?php echo nl2br( esc_html( $r['value'] ), false ); ?></dd>
													<div class="sg-bk-copy-slot">
														<?php if ( ! empty( $r['copy'] ) ) : ?>
															<button type="button" class="sg-bk-copy" data-sg-bk-copy="<?php echo esc_attr( $copy_val ); ?>" data-sg-bk-msg="<?php echo esc_attr( $r['label'] . ' copied' ); ?>" aria-label="<?php echo esc_attr( 'Copy ' . $r['label'] ); ?>" title="<?php echo esc_attr( 'Copy ' . $r['label'] ); ?>"><?php echo $copy_ico; ?></button>
														<?php endif; ?>
													</div>
												</div>
											<?php endforeach; ?>
										</dl>
									</div>
								<?php endforeach; ?>
							</div>
							<footer class="sg-bk-card-foot">
								<textarea id="<?php echo esc_attr( $all_id ); ?>" hidden readonly><?php echo esc_textarea( $plain ); ?></textarea>
								<button type="button" class="sg-bk-btn sg-bk-btn--blue" data-sg-bk-copy="" data-sg-bk-all="<?php echo esc_attr( $all_id ); ?>" data-sg-bk-msg="All bank details copied"><?php echo $copy_ico; ?>Copy all details</button>
								<?php if ( $wa_digits ) : ?>
									<a class="sg-bk-btn sg-bk-btn--wa" href="<?php echo esc_url( 'https://wa.me/' . $wa_digits . '?text=' . rawurlencode( 'Hello, I would like to confirm the bank details for ' . $acc['company'] . ' before making a payment.' ) ); ?>" target="_blank" rel="noopener"><?php echo sg_bk_icon( 'wa', 18 ); ?>Confirm on WhatsApp</a>
								<?php endif; ?>
							</footer>
						</article>
					<?php endforeach; ?>
				</div>
			</div>

			<?php if ( 'yes' === $a['steps'] ) : ?>
				<section class="sg-bk-steps" aria-labelledby="sg-bk-steps-title">
					<h2 class="sg-bk-sec-title" id="sg-bk-steps-title">How to Make a Payment</h2>
					<div class="sg-bk-steps-grid">
						<div class="sg-bk-step"><span class="sg-bk-step-num">1</span><h3 class="sg-bk-step-title">Get your invoice</h3><p>Receive your invoice or proforma from our sales team for your vehicle, parts or shipment.</p></div>
						<div class="sg-bk-step"><span class="sg-bk-step-num">2</span><h3 class="sg-bk-step-title">Confirm the account</h3><p>Check with our team which of the accounts above to pay into before you transfer.</p></div>
						<div class="sg-bk-step"><span class="sg-bk-step-num">3</span><h3 class="sg-bk-step-title">Make the transfer</h3><p>Send the payment by bank transfer, using your invoice number as the payment reference.</p></div>
						<div class="sg-bk-step"><span class="sg-bk-step-num">4</span><h3 class="sg-bk-step-title">Share the receipt</h3><p>Send the bank transfer slip by email or WhatsApp so we can match your payment quickly.</p></div>
					</div>
				</section>
			<?php endif; ?>

			<section class="sg-bk-cta">
				<div class="sg-bk-cta-text">
					<h2 class="sg-bk-cta-title">Need help with a payment?</h2>
					<p>Our team can confirm account details, send your invoice or help with an international transfer.</p>
				</div>
				<div class="sg-bk-cta-actions">
					<?php if ( $wa_digits ) : ?>
						<a class="sg-bk-btn sg-bk-btn--wa" href="<?php echo esc_url( 'https://wa.me/' . $wa_digits ); ?>" target="_blank" rel="noopener"><?php echo sg_bk_icon( 'wa', 18 ); ?>WhatsApp Us</a>
					<?php endif; ?>
					<?php if ( $a['email'] ) : ?>
						<a class="sg-bk-btn sg-bk-btn--outline" href="mailto:<?php echo esc_attr( $a['email'] ); ?>"><?php echo sg_bk_icon( 'mail', 18 ); ?>Email Us</a>
					<?php endif; ?>
					<a class="sg-bk-btn sg-bk-btn--yellow" href="<?php echo esc_url( $a['contact_url'] ); ?>">Contact Us<?php echo sg_bk_icon( 'arrow', 16 ); ?></a>
				</div>
			</section>
		</div>
	</div>
</div>
		<?php
		return $out . ob_get_clean();
	}
}

add_shortcode( 'sg_banking_page', 'sg_banking_page_shortcode' );
