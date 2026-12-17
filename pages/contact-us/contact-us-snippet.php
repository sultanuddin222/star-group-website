<?php
/**
 * Snippet name: Contact Us Page - Shortcode
 * Shortcode:    [sg_contact_page]
 *
 * Renders the full Contact Us page body: hero with quick actions, three business-area
 * enquiry cards (Automotive, Transformer Spare Parts, Global Trade & Logistics),
 * contact details + built-in enquiry form (wp_mail, nonce, honeypot, optional hCaptcha), Google map with directions, and a
 * closing call-to-action band. Header and footer come from the theme as before.
 *
 * Place it on the Contact Us page in Elementor (Shortcode widget, full-width section,
 * no padding). Code Snippets: PHP, Run Everywhere (or "Only run on site front-end").
 *
 * Attributes (all optional, defaults shown):
 *   form=""                             Leave empty to use the built-in form (emails info@stargroupofcompanies.com,
 *                                       change it in sg_ct_settings() below). Or embed another form instead,
 *                                       e.g. form='[metform form_id="123"]' (single quotes around the value)
 *   phone="+971 52 810 6256"
 *   whatsapp="971528106256"             Digits only, with country code
 *   email="info@stargroupofcompanies.com"
 *   address="Al Hassan Al Basri St, Al Jerf 2, Ajman, United Arab Emirates"
 *   map_query="Al Hassan Al Basri St, Al Jerf 2, Ajman, United Arab Emirates"
 *   map_embed=""                        Optional full Google Maps embed URL (overrides map_query)
 *   hours=""                            e.g. hours="Mon to Sat, 9:00 AM to 6:00 PM (GST)" (hidden when empty)
 *   hero_image="https://stargroupofcompanies.com/wp-content/uploads/2026/10/bg-hero.png"
 *   auto_image=""                       Automotive card photo (default: featured image of the newest car)
 *   parts_image="https://stargroupofcompanies.com/wp-content/uploads/2026/07/Qualitrol-Blog-Transformer-Bushing-Monitoring-and-Bushing-Testing-1.jpg"
 *   logistics_image="https://stargroupofcompanies.com/wp-content/uploads/2026/10/Main-image-maritime-ports.png"
 *   cars_url="https://stargroupofcompanies.com/cars/"
 *   parts_url="https://stargroupofcompanies.com/shop/"   Transformer spare parts shop (empty hides the button)
 *   home_url=""                         Breadcrumb home link (default: site home)
 *   hero="yes" | "no"
 *   map="yes" | "no"
 *   cta="yes" | "no"
 *
 * Reads the newest post of the existing `cars` CPT for the automotive photo (featured image,
 * then ACF `car_gallery` / `second-image`). No CPTs or fields are registered here.
 * Area cards can preselect the form topic with ?enquiry=automotive|parts|logistics|other.
 */

if ( ! defined( 'ABSPATH' ) ) {
	return;
}

if ( ! function_exists( 'sg_ct_icon' ) ) {
	/** Small inline SVG icon set (stroke icons, inherit currentColor). */
	function sg_ct_icon( $name, $size = 18 ) {
		$paths = array(
			'home'   => '<path d="M3 10.5 12 3l9 7.5"/><path d="M5 9.5V21h5v-6h4v6h5V9.5"/>',
			'chev'   => '<path d="m9 6 6 6-6 6"/>',
			'arrow'  => '<path d="M5 12h14"/><path d="m13 6 6 6-6 6"/>',
			'pin'    => '<path d="M12 21s-7-6.2-7-11.5A7 7 0 0 1 19 9.5C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/>',
			'phone'  => '<path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L8 9.8a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.7 2z"/>',
			'mail'   => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
			'clock'  => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
			'nav'    => '<path d="M3 11 21 3l-8 18-2-8z"/>',
			'car'    => '<path d="M5 16V11l2-5h10l2 5v5"/><path d="M3 16h18v3H3z"/><circle cx="7.5" cy="13" r="1"/><circle cx="16.5" cy="13" r="1"/>',
			'bolt'   => '<path d="M13 2 4 14h7l-1 8 9-12h-7z"/>',
			'ship'   => '<path d="M3 17c2 2 4 2 6 0s4-2 6 0 4 2 6 0"/><path d="M5 14 4 10h16l-1 4"/><path d="M8 10V6h8v4M12 3v3"/>',
			'globe'  => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18"/><path d="M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18"/>',
			'send'   => '<path d="M22 2 11 13"/><path d="M22 2 15 22l-4-9-9-4 20-7z"/>',
		);
		if ( 'whatsapp' === $name ) {
			return '<svg class="sg-ct-ico" width="' . (int) $size . '" height="' . (int) $size . '" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm0 18.2a8.2 8.2 0 0 1-4.2-1.1l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2zm4.5-6.1c-.2-.1-1.5-.7-1.7-.8-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.3-.4.2-.4.7-1.4.1-.2 0-.3 0-.4l-.8-1.8c-.2-.5-.4-.4-.6-.4h-.5a1 1 0 0 0-.7.3 3 3 0 0 0-.9 2.2c0 1.3 1 2.6 1.1 2.8.1.2 1.9 2.9 4.6 4 1.7.7 2.4.8 3.2.7.5-.1 1.5-.6 1.8-1.2.2-.6.2-1.1.1-1.2l-.5-.3z"/></svg>';
		}
		if ( ! isset( $paths[ $name ] ) ) {
			return '';
		}
		return '<svg class="sg-ct-ico" width="' . (int) $size . '" height="' . (int) $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $paths[ $name ] . '</svg>';
	}
}

if ( ! function_exists( 'sg_ct_wa_link' ) ) {
	/** Builds a wa.me link with an optional prefilled message. */
	function sg_ct_wa_link( $number, $text = '' ) {
		$number = preg_replace( '/\D+/', '', (string) $number );
		$url    = 'https://wa.me/' . $number;
		if ( '' !== $text ) {
			$url .= '?text=' . rawurlencode( $text );
		}
		return $url;
	}
}

if ( ! function_exists( 'sg_ct_latest_car_image' ) ) {
	/** Photo of the newest published car (featured image, then ACF gallery / second image). */
	function sg_ct_latest_car_image() {
		$ids = get_posts(
			array(
				'post_type'      => 'cars',
				'post_status'    => 'publish',
				'posts_per_page' => 1,
				'fields'         => 'ids',
				'no_found_rows'  => true,
			)
		);
		if ( empty( $ids ) ) {
			return '';
		}
		$id  = (int) $ids[0];
		$src = get_the_post_thumbnail_url( $id, 'medium_large' );
		if ( $src ) {
			return $src;
		}
		if ( function_exists( 'get_field' ) ) {
			foreach ( array( 'car_gallery', 'second-image' ) as $field ) {
				$val = get_field( $field, $id );
				if ( is_array( $val ) && isset( $val[0] ) ) {
					$val = $val[0];
				}
				if ( is_numeric( $val ) ) {
					$val = wp_get_attachment_image_url( (int) $val, 'medium_large' );
				} elseif ( is_array( $val ) ) {
					$val = ! empty( $val['sizes']['medium_large'] ) ? $val['sizes']['medium_large'] : ( isset( $val['url'] ) ? $val['url'] : '' );
				}
				if ( $val && is_string( $val ) ) {
					return $val;
				}
			}
		}
		return '';
	}
}

if ( ! function_exists( 'sg_ct_settings' ) ) {
	/**
	 * Contact form settings. Edit the values here if needed.
	 *   to       Where enquiries are emailed.
	 *   hcaptcha true = show hCaptcha (uses the installed "hCaptcha for WP" plugin when available).
	 */
	function sg_ct_settings() {
		return array(
			'to'       => 'info@stargroupofcompanies.com',
			'hcaptcha' => true,
		);
	}
}

if ( ! function_exists( 'sg_ct_areas_list' ) ) {
	function sg_ct_areas_list() {
		return array(
			'automotive' => __( 'Automotive / Used Cars', 'sg' ),
			'parts'      => __( 'Transformer Spare Parts', 'sg' ),
			'logistics'  => __( 'Global Trade & Logistics', 'sg' ),
			'other'      => __( 'Partnership / Other', 'sg' ),
		);
	}
}

if ( ! function_exists( 'sg_ct_hcaptcha_enabled' ) ) {
	/** hCaptcha is used only when switched on AND the plugin can both render and verify it. */
	function sg_ct_hcaptcha_enabled() {
		$s = sg_ct_settings();
		if ( empty( $s['hcaptcha'] ) || ! function_exists( 'shortcode_exists' ) || ! shortcode_exists( 'hcaptcha' ) ) {
			return false;
		}
		return ( class_exists( '\HCaptcha\Helpers\API' ) && method_exists( '\HCaptcha\Helpers\API', 'verify_post' ) )
			|| function_exists( 'hcaptcha_verify_post' )
			|| function_exists( 'hcaptcha_request_verify' );
	}
}

if ( ! function_exists( 'sg_ct_hcaptcha_verify' ) ) {
	/** Returns null when hCaptcha passes, or an error string. */
	function sg_ct_hcaptcha_verify() {
		if ( class_exists( '\HCaptcha\Helpers\API' ) && method_exists( '\HCaptcha\Helpers\API', 'verify_post' ) ) {
			return \HCaptcha\Helpers\API::verify_post( 'sg_ct_hcaptcha_nonce', 'sg_ct_hcaptcha' );
		}
		if ( function_exists( 'hcaptcha_verify_post' ) ) {
			return hcaptcha_verify_post( 'sg_ct_hcaptcha_nonce', 'sg_ct_hcaptcha' );
		}
		if ( function_exists( 'hcaptcha_request_verify' ) ) {
			$token = isset( $_POST['h-captcha-response'] ) ? sanitize_text_field( wp_unslash( $_POST['h-captcha-response'] ) ) : ''; // phpcs:ignore
			return hcaptcha_request_verify( $token );
		}
		return 'unavailable';
	}
}

if ( ! function_exists( 'sg_ct_handle_form' ) ) {
	/** Processes the built-in contact form before the page renders. */
	function sg_ct_handle_form() {
		if ( 'POST' !== ( isset( $_SERVER['REQUEST_METHOD'] ) ? $_SERVER['REQUEST_METHOD'] : '' ) || empty( $_POST['sg_ct_submit'] ) ) { // phpcs:ignore
			return;
		}

		$state = array( 'errors' => array(), 'values' => array() );
		$post  = wp_unslash( $_POST ); // phpcs:ignore

		$v = array(
			'name'    => isset( $post['sg_ct_name'] ) ? sanitize_text_field( $post['sg_ct_name'] ) : '',
			'email'   => isset( $post['sg_ct_email'] ) ? sanitize_email( $post['sg_ct_email'] ) : '',
			'phone'   => isset( $post['sg_ct_phone'] ) ? sanitize_text_field( $post['sg_ct_phone'] ) : '',
			'country' => isset( $post['sg_ct_country'] ) ? sanitize_text_field( $post['sg_ct_country'] ) : '',
			'area'    => isset( $post['sg_ct_area'] ) ? sanitize_key( $post['sg_ct_area'] ) : '',
			'message' => isset( $post['sg_ct_message'] ) ? sanitize_textarea_field( $post['sg_ct_message'] ) : '',
		);
		$state['values'] = $v;

		$page_id       = get_queried_object_id();
		$redirect_base = $page_id ? get_permalink( $page_id ) : home_url( '/' );
		$sent_url      = add_query_arg( 'sg_ct', 'sent', $redirect_base ) . '#sg-ct-form';

		// Honeypot or too-fast submission: pretend it worked, send nothing.
		$started = isset( $post['sg_ct_ts'] ) ? (int) $post['sg_ct_ts'] : 0;
		if ( ! empty( $post['sg_ct_website'] ) || ( $started && ( time() - $started ) < 3 ) ) {
			wp_safe_redirect( $sent_url );
			exit;
		}

		if ( empty( $post['sg_ct_nonce'] ) || ! wp_verify_nonce( $post['sg_ct_nonce'], 'sg_ct_send' ) ) {
			$state['errors']['form'] = __( 'Your session expired. Please submit the form again.', 'sg' );
			$GLOBALS['sg_ct_state'] = $state;
			return;
		}

		$areas = sg_ct_areas_list();
		if ( '' === $v['name'] || strlen( $v['name'] ) > 100 ) {
			$state['errors']['name'] = __( 'Please enter your name.', 'sg' );
		}
		if ( ! is_email( $v['email'] ) ) {
			$state['errors']['email'] = __( 'Please enter a valid email address.', 'sg' );
		}
		if ( '' !== $v['phone'] && ! preg_match( '/^[0-9 +().\-]{6,25}$/', $v['phone'] ) ) {
			$state['errors']['phone'] = __( 'Please enter a valid phone number.', 'sg' );
		}
		if ( ! isset( $areas[ $v['area'] ] ) ) {
			$state['errors']['area'] = __( 'Please choose what your enquiry is about.', 'sg' );
		}
		if ( strlen( $v['message'] ) < 10 || strlen( $v['message'] ) > 5000 ) {
			$state['errors']['message'] = __( 'Please write a message (at least 10 characters).', 'sg' );
		}
		if ( strlen( $v['country'] ) > 80 ) {
			$state['errors']['country'] = __( 'Please shorten the country name.', 'sg' );
		}

		if ( empty( $state['errors'] ) && sg_ct_hcaptcha_enabled() ) {
			$captcha = sg_ct_hcaptcha_verify();
			if ( null !== $captcha ) {
				$state['errors']['form'] = __( 'Please complete the captcha check and try again.', 'sg' );
			}
		}

		// Basic flood protection: 5 messages per 15 minutes per visitor IP.
		$ip      = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
		$rl_key  = 'sg_ct_rl_' . md5( $ip );
		$rl_hits = (int) get_transient( $rl_key );
		if ( empty( $state['errors'] ) && $rl_hits >= 5 ) {
			$state['errors']['form'] = __( 'You have sent several messages already. Please try again in a few minutes or contact us on WhatsApp.', 'sg' );
		}

		if ( ! empty( $state['errors'] ) ) {
			$GLOBALS['sg_ct_state'] = $state;
			return;
		}

		$settings = sg_ct_settings();
		$to       = sanitize_email( $settings['to'] );
		$site     = wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES );
		$subject  = sprintf( '[%s] %s enquiry from %s', $site, $areas[ $v['area'] ], $v['name'] );
		$lines    = array(
			'New enquiry from the Contact Us page',
			'',
			'Name:        ' . $v['name'],
			'Email:       ' . $v['email'],
			'Phone:       ' . ( $v['phone'] ? $v['phone'] : '-' ),
			'Country:     ' . ( $v['country'] ? $v['country'] : '-' ),
			'Enquiry for: ' . $areas[ $v['area'] ],
			'',
			'Message:',
			$v['message'],
			'',
			'---',
			'Page: ' . $redirect_base,
			'IP:   ' . $ip,
			'Sent: ' . wp_date( 'Y-m-d H:i T' ),
		);
		$reply_name = trim( str_replace( array( '"', '<', '>', ',', ';', "\r", "\n" ), '', $v['name'] ) );
		$headers    = array(
			'Content-Type: text/plain; charset=UTF-8',
			'Reply-To: ' . ( $reply_name ? '"' . $reply_name . '" ' : '' ) . '<' . $v['email'] . '>',
		);

		$ok = $to && wp_mail( $to, $subject, implode( "\n", $lines ), $headers );

		if ( ! $ok ) {
			$state['errors']['form'] = __( 'Sorry, your message could not be sent right now. Please try again or contact us on WhatsApp.', 'sg' );
			$GLOBALS['sg_ct_state'] = $state;
			return;
		}

		set_transient( $rl_key, $rl_hits + 1, 15 * MINUTE_IN_SECONDS );
		wp_safe_redirect( $sent_url );
		exit;
	}
	add_action( 'template_redirect', 'sg_ct_handle_form' );
}

if ( ! function_exists( 'sg_ct_render_form' ) ) {
	/** Built-in enquiry form markup. */
	function sg_ct_render_form() {
		$state  = isset( $GLOBALS['sg_ct_state'] ) ? $GLOBALS['sg_ct_state'] : array( 'errors' => array(), 'values' => array() );
		$errors = $state['errors'];
		$val    = wp_parse_args( $state['values'], array( 'name' => '', 'email' => '', 'phone' => '', 'country' => '', 'area' => '', 'message' => '' ) );
		$sent   = isset( $_GET['sg_ct'] ) && 'sent' === $_GET['sg_ct'] && empty( $errors ); // phpcs:ignore
		if ( empty( $val['area'] ) && isset( $_GET['enquiry'] ) ) { // phpcs:ignore
			$val['area'] = sanitize_key( wp_unslash( $_GET['enquiry'] ) ); // phpcs:ignore
		}
		$areas = sg_ct_areas_list();

		$field_error = function ( $key ) use ( $errors ) {
			return isset( $errors[ $key ] ) ? '<span class="sg-ct-ferr" id="sg-ct-err-' . esc_attr( $key ) . '">' . esc_html( $errors[ $key ] ) . '</span>' : '';
		};
		$aria = function ( $key ) use ( $errors ) {
			return isset( $errors[ $key ] ) ? ' aria-invalid="true" aria-describedby="sg-ct-err-' . esc_attr( $key ) . '"' : '';
		};

		ob_start();
		if ( $sent ) :
			?>
			<div class="sg-ct-alert sg-ct-alert--ok" role="status" tabindex="-1">
				<strong><?php esc_html_e( 'Thank you, your message has been sent.', 'sg' ); ?></strong>
				<?php esc_html_e( 'Our team will get back to you as soon as possible. For a faster reply, you can also reach us on WhatsApp.', 'sg' ); ?>
			</div>
			<?php
		endif;
		if ( ! empty( $errors ) ) :
			?>
			<div class="sg-ct-alert sg-ct-alert--err" role="alert" tabindex="-1">
				<?php echo isset( $errors['form'] ) ? esc_html( $errors['form'] ) : esc_html__( 'Please check the highlighted fields and try again.', 'sg' ); ?>
			</div>
			<?php
		endif;
		?>
		<form class="sg-ct-cform" method="post" action="#sg-ct-form" novalidate>
			<div class="sg-ct-fgrid">
				<p class="sg-ct-field">
					<label for="sg-ct-name"><?php esc_html_e( 'Full Name', 'sg' ); ?> <span class="sg-ct-req" aria-hidden="true">*</span></label>
					<input type="text" id="sg-ct-name" name="sg_ct_name" value="<?php echo esc_attr( $val['name'] ); ?>" required maxlength="100" autocomplete="name"<?php echo $aria( 'name' ); // phpcs:ignore ?>>
					<?php echo $field_error( 'name' ); // phpcs:ignore ?>
				</p>
				<p class="sg-ct-field">
					<label for="sg-ct-email"><?php esc_html_e( 'Email Address', 'sg' ); ?> <span class="sg-ct-req" aria-hidden="true">*</span></label>
					<input type="email" id="sg-ct-email" name="sg_ct_email" value="<?php echo esc_attr( $val['email'] ); ?>" required maxlength="120" autocomplete="email"<?php echo $aria( 'email' ); // phpcs:ignore ?>>
					<?php echo $field_error( 'email' ); // phpcs:ignore ?>
				</p>
				<p class="sg-ct-field">
					<label for="sg-ct-phone"><?php esc_html_e( 'Phone / WhatsApp', 'sg' ); ?></label>
					<input type="tel" id="sg-ct-phone" name="sg_ct_phone" value="<?php echo esc_attr( $val['phone'] ); ?>" maxlength="25" autocomplete="tel" placeholder="+1 876 000 0000"<?php echo $aria( 'phone' ); // phpcs:ignore ?>>
					<?php echo $field_error( 'phone' ); // phpcs:ignore ?>
				</p>
				<p class="sg-ct-field">
					<label for="sg-ct-country"><?php esc_html_e( 'Country', 'sg' ); ?></label>
					<input type="text" id="sg-ct-country" name="sg_ct_country" value="<?php echo esc_attr( $val['country'] ); ?>" maxlength="80" autocomplete="country-name"<?php echo $aria( 'country' ); // phpcs:ignore ?>>
					<?php echo $field_error( 'country' ); // phpcs:ignore ?>
				</p>
				<p class="sg-ct-field sg-ct-field--full">
					<label for="sg-ct-area"><?php esc_html_e( 'Your Enquiry Is About', 'sg' ); ?> <span class="sg-ct-req" aria-hidden="true">*</span></label>
					<select id="sg-ct-area" name="sg_ct_area" required<?php echo $aria( 'area' ); // phpcs:ignore ?>>
						<option value=""><?php esc_html_e( 'Please choose', 'sg' ); ?></option>
						<?php foreach ( $areas as $key => $label ) : ?>
						<option value="<?php echo esc_attr( $key ); ?>"<?php selected( $val['area'], $key ); ?>><?php echo esc_html( $label ); ?></option>
						<?php endforeach; ?>
					</select>
					<?php echo $field_error( 'area' ); // phpcs:ignore ?>
				</p>
				<p class="sg-ct-field sg-ct-field--full">
					<label for="sg-ct-message"><?php esc_html_e( 'Message', 'sg' ); ?> <span class="sg-ct-req" aria-hidden="true">*</span></label>
					<textarea id="sg-ct-message" name="sg_ct_message" rows="5" required maxlength="5000" placeholder="<?php esc_attr_e( 'Vehicle model, part number, quantity, destination port or anything else that helps us respond.', 'sg' ); ?>"<?php echo $aria( 'message' ); // phpcs:ignore ?>><?php echo esc_textarea( $val['message'] ); ?></textarea>
					<?php echo $field_error( 'message' ); // phpcs:ignore ?>
				</p>
			</div>
			<p class="sg-ct-hp" aria-hidden="true">
				<label for="sg-ct-website">Website</label>
				<input type="text" id="sg-ct-website" name="sg_ct_website" value="" tabindex="-1" autocomplete="off">
			</p>
			<input type="hidden" name="sg_ct_ts" value="<?php echo esc_attr( time() ); ?>">
			<?php wp_nonce_field( 'sg_ct_send', 'sg_ct_nonce', false ); ?>
			<?php if ( sg_ct_hcaptcha_enabled() ) : ?>
			<div class="sg-ct-captcha"><?php echo do_shortcode( '[hcaptcha action="sg_ct_hcaptcha" name="sg_ct_hcaptcha_nonce"]' ); // phpcs:ignore ?></div>
			<?php endif; ?>
			<div class="sg-ct-fsubmit">
				<button type="submit" name="sg_ct_submit" value="1" class="sg-ct-btn sg-ct-btn--blue"><?php echo sg_ct_icon( 'send', 16 ); // phpcs:ignore ?> <?php esc_html_e( 'Send Message', 'sg' ); ?></button>
				<span class="sg-ct-fnote"><?php esc_html_e( 'Fields marked * are required. We never share your details.', 'sg' ); ?></span>
			</div>
		</form>
		<?php
		if ( $sent || ! empty( $errors ) ) :
			?>
			<script>(function(){var el=document.querySelector('.sg-ct-alert');if(el){el.focus({preventScroll:false});}})();</script>
			<?php
		endif;
		return ob_get_clean();
	}
}

if ( ! function_exists( 'sg_ct_styles' ) ) {
	function sg_ct_styles() {
		return <<<'CSS'
<style id="sg-contact-page-css">
.sg-ct{--sg-navy:#071B35;--sg-blue:#1761DF;--sg-yellow:#FFC629;--sg-white:#FFFFFF;--sg-light:#F3F6FA;--sg-text:#52627A;--sg-head:#071B35;--sg-wa:#08A832;--sg-border:#E1E7EF;--sg-chip:#E8F0FD;--sg-shadow:0 4px 16px rgba(7,27,53,.06);--sg-radius:8px;
font-family:Arial,Helvetica,sans-serif;color:var(--sg-text);font-size:16px;line-height:1.65;background:var(--sg-white);width:100%;overflow-x:clip}
.sg-ct *,.sg-ct *::before,.sg-ct *::after{box-sizing:border-box}
.sg-ct h1,.sg-ct h2,.sg-ct h3,.sg-ct h4,.sg-ct h5,.sg-ct h6,.sg-ct .sg-ct-eyebrow,.sg-ct .sg-ct-hero-title,.sg-ct .sg-ct-sec-title,.sg-ct .sg-ct-card-title,.sg-ct .sg-ct-band-title,.sg-ct .sg-ct-label{font-family:Arial,Helvetica,sans-serif;color:var(--sg-head);font-weight:700;letter-spacing:0px !important;text-transform:none}
.sg-ct p{margin:0 0 14px}
.sg-ct a{color:var(--sg-blue);text-decoration:none}
.sg-ct a:hover{text-decoration:underline}
.sg-ct .sg-ct-ico{flex-shrink:0;vertical-align:middle}
.sg-ct-wrap{max-width:1200px;margin:0 auto;padding:0 16px}
@media(min-width:768px){.sg-ct-wrap{padding:0 20px}}

/* Buttons */
.sg-ct .sg-ct-btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;min-height:46px;padding:0 22px;border-radius:6px;font-weight:700;font-size:15px;line-height:1.2;border:2px solid transparent;text-decoration:none !important;transition:background-color .2s,border-color .2s,color .2s;cursor:pointer;font-family:inherit;white-space:nowrap}
.sg-ct .sg-ct-btn--blue{background:var(--sg-blue);color:#fff}
.sg-ct .sg-ct-btn--blue:hover{background:#0F4FBF;color:#fff}
.sg-ct .sg-ct-btn--yellow{background:var(--sg-yellow);color:var(--sg-navy)}
.sg-ct .sg-ct-btn--yellow:hover{background:#F2B700;color:var(--sg-navy)}
.sg-ct .sg-ct-btn--wa{background:var(--sg-wa);color:#fff}
.sg-ct .sg-ct-btn--wa:hover{background:#06902A;color:#fff}
.sg-ct .sg-ct-btn--outline{background:transparent;color:#fff;border-color:rgba(255,255,255,.7)}
.sg-ct .sg-ct-btn--outline:hover{background:#fff;color:var(--sg-navy);border-color:#fff}
.sg-ct .sg-ct-btn--outline-navy{background:#fff;color:var(--sg-navy);border-color:var(--sg-border)}
.sg-ct .sg-ct-btn--outline-navy:hover{border-color:var(--sg-blue);color:var(--sg-blue)}

/* Eyebrow */
.sg-ct .sg-ct-eyebrow{display:inline-flex;align-items:center;gap:10px;margin:0 0 12px;font-size:13px;line-height:1.2;text-transform:uppercase;color:var(--sg-blue)}
.sg-ct .sg-ct-eyebrow::before{content:"";width:4px;height:18px;background:var(--sg-yellow);border-radius:2px}

/* Hero */
.sg-ct-hero{position:relative;background-color:var(--sg-navy);background-size:cover;background-position:center;color:#fff}
.sg-ct-hero::before{content:"";position:absolute;inset:0;background:rgba(7,27,53,.82)}
.sg-ct-hero::after{content:"";position:absolute;right:0;top:0;bottom:0;width:90px;background:var(--sg-yellow);clip-path:polygon(70% 0,100% 0,100% 100%,0 100%)}
.sg-ct-hero .sg-ct-wrap{position:relative;z-index:1;padding-top:56px;padding-bottom:60px}
.sg-ct-crumbs{display:flex;flex-wrap:wrap;align-items:center;gap:6px;margin:0 0 22px;padding:0;list-style:none;font-size:13px;color:rgba(255,255,255,.75)}
.sg-ct-crumbs li{display:inline-flex;align-items:center;gap:6px}
.sg-ct-crumbs a{color:#fff !important}
.sg-ct-crumbs .sg-ct-ico{opacity:.7}
.sg-ct-hero .sg-ct-eyebrow{color:var(--sg-yellow)}
.sg-ct .sg-ct-hero-title{color:#fff;font-size:44px;line-height:1.15;margin:0 0 14px;max-width:760px}
.sg-ct-hero-lead{font-size:18px;line-height:1.6;color:rgba(255,255,255,.86);max-width:680px;margin:0 0 26px !important}
.sg-ct-hero-actions{display:flex;flex-wrap:wrap;gap:12px}

/* Sections */
.sg-ct-sec{padding:64px 0}
.sg-ct-sec--light{background:var(--sg-light)}
.sg-ct-sec-head{max-width:720px;margin:0 0 30px}
.sg-ct .sg-ct-sec-title{font-size:32px;line-height:1.2;margin:0 0 10px}
.sg-ct-sec-head p{margin:0}

/* Business enquiry cards */
.sg-ct-areas{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:24px}
.sg-ct-area{display:flex;flex-direction:column;background:#fff;border:1px solid var(--sg-border);border-radius:var(--sg-radius);box-shadow:var(--sg-shadow);overflow:hidden}
.sg-ct-area-media{position:relative;height:190px;background:var(--sg-navy);border-bottom:4px solid var(--sg-yellow)}
.sg-ct-area-media img{display:block;width:100%;height:100%;object-fit:cover}
.sg-ct-area-icon{position:absolute;left:24px;bottom:-26px;display:inline-flex;align-items:center;justify-content:center;width:52px;height:52px;border-radius:8px;background:var(--sg-blue);color:#fff;box-shadow:0 6px 16px rgba(7,27,53,.25);border:3px solid #fff}
.sg-ct-area-body{display:flex;flex-direction:column;flex:1 1 auto;padding:40px 24px 24px}
.sg-ct .sg-ct-card-title{font-size:20px;line-height:1.3;margin:0 0 8px}
.sg-ct-area-body p{font-size:15px;margin-bottom:16px}
.sg-ct-area ul{list-style:none;margin:0 0 22px;padding:0;font-size:14px}
.sg-ct-area li{position:relative;padding-left:18px;margin-bottom:6px;color:var(--sg-text)}
.sg-ct-area li::before{content:"";position:absolute;left:0;top:8px;width:8px;height:8px;border-radius:2px;background:var(--sg-yellow)}
.sg-ct-area-actions{margin-top:auto;display:flex;flex-wrap:wrap;gap:10px}
.sg-ct-area-actions .sg-ct-btn{flex:1 1 auto;min-height:44px;padding:0 16px;font-size:14px}

/* Contact + form */
.sg-ct-main{display:grid;grid-template-columns:minmax(0,5fr) minmax(0,7fr);gap:28px;align-items:start}
.sg-ct-card{background:#fff;border:1px solid var(--sg-border);border-radius:var(--sg-radius);box-shadow:var(--sg-shadow);padding:30px}
.sg-ct-info .sg-ct-card-title{font-size:22px}
.sg-ct-info-intro{font-size:15px}
.sg-ct-list{list-style:none;margin:20px 0 0;padding:0}
.sg-ct-list li{display:flex;gap:14px;padding:16px 0;border-top:1px solid var(--sg-border)}
.sg-ct-list li:last-child{padding-bottom:0}
.sg-ct-list-icon{display:inline-flex;align-items:center;justify-content:center;width:42px;height:42px;border-radius:8px;background:var(--sg-chip);color:var(--sg-blue);flex-shrink:0}
.sg-ct-list-icon--wa{background:#E6F6EA;color:var(--sg-wa)}
.sg-ct .sg-ct-label{display:block;font-size:13px;line-height:1.3;color:var(--sg-head);margin:2px 0 3px;text-transform:uppercase}
.sg-ct-val{display:block;font-size:16px;line-height:1.5;color:var(--sg-text);word-break:break-word}
.sg-ct-val a{color:var(--sg-head);font-weight:700}
.sg-ct-val a:hover{color:var(--sg-blue)}
.sg-ct-val small{display:block;font-size:13px;color:var(--sg-text)}
.sg-ct-form .sg-ct-card-title{font-size:24px}
.sg-ct-form-intro{font-size:15px;margin-bottom:22px !important}
.sg-ct-fgrid{display:grid;grid-template-columns:1fr 1fr;gap:0 18px}
.sg-ct .sg-ct-field{margin:0 0 16px}
.sg-ct-field--full{grid-column:1 / -1}
.sg-ct-form-body .sg-ct-field label{display:block;margin:0 0 6px}
.sg-ct-req{color:#C62828}
.sg-ct-form-body select{appearance:none;-webkit-appearance:none;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%23071B35' stroke-width='2.5'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E") !important;background-repeat:no-repeat !important;background-position:right 14px center !important;padding-right:38px !important}
.sg-ct .sg-ct-form-body input[aria-invalid=true],.sg-ct .sg-ct-form-body select[aria-invalid=true],.sg-ct .sg-ct-form-body textarea[aria-invalid=true]{border-color:#C62828 !important}
.sg-ct-ferr{display:block;margin-top:5px;font-size:13px;color:#C62828}
.sg-ct-hp{position:absolute !important;left:-9999px !important;width:1px;height:1px;overflow:hidden}
.sg-ct-captcha{margin:2px 0 16px}
.sg-ct-fsubmit{display:flex;flex-wrap:wrap;align-items:center;gap:12px 18px}
.sg-ct-fnote{font-size:13px;color:var(--sg-text)}
.sg-ct-alert{padding:14px 16px;border-radius:6px;margin:0 0 20px;font-size:15px;line-height:1.5;outline:none}
.sg-ct-alert strong{display:block;margin-bottom:2px}
.sg-ct-alert--ok{background:#E6F6EA;border-left:4px solid var(--sg-wa);color:#0B4A1C}
.sg-ct-alert--err{background:#FDECEC;border-left:4px solid #C62828;color:#7A1414}
@media(max-width:600px){.sg-ct-fgrid{grid-template-columns:1fr}.sg-ct-fsubmit .sg-ct-btn{width:100%}}

/* Light styling for the embedded form (MetForm and other plugins) */
.sg-ct-form-body input[type=text],.sg-ct-form-body input[type=email],.sg-ct-form-body input[type=tel],.sg-ct-form-body input[type=number],.sg-ct-form-body input[type=url],.sg-ct-form-body select,.sg-ct-form-body textarea{width:100%;min-height:48px;padding:12px 14px;border:1px solid #CBD5E1 !important;border-radius:6px !important;background:#fff !important;color:var(--sg-head) !important;font-family:Arial,Helvetica,sans-serif !important;font-size:15px !important;box-shadow:none !important}
.sg-ct-form-body textarea{min-height:130px}
.sg-ct-form-body input:focus,.sg-ct-form-body select:focus,.sg-ct-form-body textarea:focus{outline:none;border-color:var(--sg-blue) !important;box-shadow:0 0 0 3px rgba(23,97,223,.15) !important}
.sg-ct-form-body ::placeholder{color:#8593A8;letter-spacing:0px !important;text-transform:none}
.sg-ct-form-body label{font-family:Arial,Helvetica,sans-serif !important;color:var(--sg-head) !important;font-weight:700;font-size:14px;letter-spacing:0px !important}
.sg-ct-form-body button[type=submit],.sg-ct-form-body input[type=submit],.sg-ct-form-body .metform-btn{min-height:48px;padding:0 28px !important;border:0 !important;border-radius:6px !important;background:var(--sg-blue) !important;color:#fff !important;font-family:Arial,Helvetica,sans-serif !important;font-weight:700 !important;font-size:15px !important;letter-spacing:0px !important;cursor:pointer}
.sg-ct-form-body button[type=submit]:hover,.sg-ct-form-body input[type=submit]:hover,.sg-ct-form-body .metform-btn:hover{background:#0F4FBF !important}

/* Map */
.sg-ct-map{position:relative;border-radius:var(--sg-radius);overflow:hidden;border:1px solid var(--sg-border);box-shadow:var(--sg-shadow);background:#E9EEF4}
.sg-ct-map iframe{display:block;width:100%;height:420px;border:0}
.sg-ct-map-card{position:absolute;left:20px;top:20px;max-width:320px;background:#fff;border-radius:var(--sg-radius);box-shadow:0 8px 24px rgba(7,27,53,.16);padding:18px 20px}
.sg-ct-map-card .sg-ct-card-title{font-size:17px;margin-bottom:6px}
.sg-ct-map-card p{font-size:14px;margin-bottom:14px}
.sg-ct-map-card .sg-ct-btn{min-height:42px;font-size:14px;padding:0 16px}

/* CTA band */
.sg-ct-band{position:relative;background:var(--sg-navy);color:#fff;overflow:hidden}
.sg-ct-band::after{content:"";position:absolute;right:0;top:0;bottom:0;width:90px;background:var(--sg-yellow);clip-path:polygon(70% 0,100% 0,100% 100%,0 100%)}
.sg-ct-band .sg-ct-wrap{position:relative;z-index:1;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:24px;padding-top:44px;padding-bottom:44px}
.sg-ct .sg-ct-band-title{color:#fff;font-size:28px;line-height:1.25;margin:0 0 6px}
.sg-ct-band p{color:rgba(255,255,255,.82);margin:0;max-width:620px}
.sg-ct-band-actions{display:flex;flex-wrap:wrap;gap:12px;padding-right:70px}

.sg-ct a:focus-visible,.sg-ct button:focus-visible{outline:3px solid var(--sg-yellow);outline-offset:2px}

@media(max-width:1024px){
.sg-ct-areas{grid-template-columns:1fr 1fr}
.sg-ct-areas .sg-ct-area:last-child{grid-column:1 / -1}
}
@media(max-width:900px){
.sg-ct-main{grid-template-columns:1fr}
.sg-ct-form{order:-1}
}
@media(max-width:767px){
.sg-ct-hero::after,.sg-ct-band::after{width:44px}
.sg-ct-hero .sg-ct-wrap{padding-top:36px;padding-bottom:40px;padding-right:56px}
.sg-ct .sg-ct-hero-title{font-size:32px}
.sg-ct-hero-lead{font-size:16px}
.sg-ct-hero-actions .sg-ct-btn{flex:1 1 100%}
.sg-ct-sec{padding:44px 0}
.sg-ct .sg-ct-sec-title{font-size:26px}
.sg-ct-areas{grid-template-columns:1fr}
.sg-ct-card{padding:22px 18px}
.sg-ct-map iframe{height:340px}
.sg-ct-map-card{position:static;max-width:none;border-radius:0;box-shadow:none;border-top:1px solid var(--sg-border)}
.sg-ct-map{display:flex;flex-direction:column}
.sg-ct-band-actions{padding-right:0;width:100%}
.sg-ct-band-actions .sg-ct-btn{flex:1 1 100%}
.sg-ct .sg-ct-band-title{font-size:23px}
.sg-ct-band .sg-ct-wrap{padding-right:56px}
}
@media(prefers-reduced-motion:reduce){.sg-ct *{transition:none !important}}
</style>
CSS;
	}
}

if ( ! function_exists( 'sg_contact_page_shortcode' ) ) {
	function sg_contact_page_shortcode( $atts ) {
		$default_address = 'Al Hassan Al Basri St, Al Jerf 2, Ajman, United Arab Emirates';
		$a = shortcode_atts(
			array(
				'form'       => '',
				'phone'      => '+971 52 810 6256',
				'whatsapp'   => '971528106256',
				'email'      => 'info@stargroupofcompanies.com',
				'address'    => $default_address,
				'map_query'  => $default_address,
				'map_embed'  => '',
				'hours'      => '',
				'hero_image'      => 'https://stargroupofcompanies.com/wp-content/uploads/2026/10/bg-hero.png',
				'auto_image'      => '',
				'parts_image'     => 'https://stargroupofcompanies.com/wp-content/uploads/2026/07/Qualitrol-Blog-Transformer-Bushing-Monitoring-and-Bushing-Testing-1.jpg',
				'logistics_image' => 'https://stargroupofcompanies.com/wp-content/uploads/2026/10/Main-image-maritime-ports.png',
				'cars_url'   => 'https://stargroupofcompanies.com/cars/',
				'parts_url'  => 'https://stargroupofcompanies.com/shop/',
				'home_url'   => '',
				'hero'       => 'yes',
				'map'        => 'yes',
				'cta'        => 'yes',
			),
			$atts,
			'sg_contact_page'
		);

		$phone_href = 'tel:' . preg_replace( '/[^\d+]/', '', $a['phone'] );
		$home_url   = $a['home_url'] ? $a['home_url'] : home_url( '/' );
		$map_src    = $a['map_embed'] ? $a['map_embed'] : 'https://maps.google.com/maps?q=' . rawurlencode( $a['map_query'] ) . '&z=15&output=embed';
		$dir_url    = 'https://www.google.com/maps/dir/?api=1&destination=' . rawurlencode( $a['map_query'] );
		$wa_general = sg_ct_wa_link( $a['whatsapp'], 'Hello Star Group of Companies, I would like to make an enquiry.' );

		$auto_image = $a['auto_image'] ? $a['auto_image'] : sg_ct_latest_car_image();

		$areas = array(
			array(
				'icon'  => 'car',
				'image' => $auto_image,
				'title' => __( 'Automotive Trading', 'sg' ),
				'text'  => __( 'Quality used vehicles sourced from Japan and other international markets, exported to buyers worldwide including the Caribbean.', 'sg' ),
				'items' => array( __( 'Vehicle availability and FOB prices', 'sg' ), __( 'Shipping to your port', 'sg' ), __( 'Inspection and export documents', 'sg' ) ),
				'wa'    => 'Hello Star Group, I am interested in buying a used vehicle. Please share availability and prices.',
				'link'  => $a['cars_url'],
				'label' => __( 'View Cars', 'sg' ),
			),
			array(
				'icon'  => 'bolt',
				'image' => $a['parts_image'],
				'title' => __( 'Transformer Spare Parts', 'sg' ),
				'text'  => __( 'Transformer spare parts and electrical components for power, industrial, utility and commercial applications.', 'sg' ),
				'items' => array( __( 'Quotations and part matching', 'sg' ), __( 'Bulk and project orders', 'sg' ), __( 'Technical specifications', 'sg' ) ),
				'wa'    => 'Hello Star Group, I would like a quotation for transformer spare parts.',
				'link'  => $a['parts_url'],
				'label' => __( 'View Products', 'sg' ),
			),
			array(
				'icon'  => 'ship',
				'image' => $a['logistics_image'],
				'title' => __( 'Global Trade & Logistics', 'sg' ),
				'text'  => __( 'International sourcing, shipping, logistics coordination and delivery between global markets.', 'sg' ),
				'items' => array( __( 'Sourcing from international suppliers', 'sg' ), __( 'Freight and shipping coordination', 'sg' ), __( 'Partnership and trade enquiries', 'sg' ) ),
				'wa'    => 'Hello Star Group, I have a sourcing / logistics enquiry.',
				'link'  => '',
				'label' => '',
			),
		);

		$hero_style = $a['hero_image'] ? ' style="background-image:url(' . esc_url( $a['hero_image'] ) . ')"' : '';

		static $printed_css = false;
		ob_start();
		if ( ! $printed_css ) {
			echo sg_ct_styles(); // phpcs:ignore
			$printed_css = true;
		}
		?>
<div class="sg-ct">

	<?php if ( 'no' !== $a['hero'] ) : ?>
	<section class="sg-ct-hero"<?php echo $hero_style; // phpcs:ignore ?>>
		<div class="sg-ct-wrap">
			<nav aria-label="<?php esc_attr_e( 'Breadcrumb', 'sg' ); ?>">
				<ol class="sg-ct-crumbs">
					<li><a href="<?php echo esc_url( $home_url ); ?>"><?php echo sg_ct_icon( 'home', 14 ); // phpcs:ignore ?> <?php esc_html_e( 'Home', 'sg' ); ?></a></li>
					<li aria-hidden="true"><?php echo sg_ct_icon( 'chev', 14 ); // phpcs:ignore ?></li>
					<li aria-current="page"><?php esc_html_e( 'Contact Us', 'sg' ); ?></li>
				</ol>
			</nav>
			<span class="sg-ct-eyebrow"><?php esc_html_e( 'Contact Us', 'sg' ); ?></span>
			<h1 class="sg-ct-hero-title"><?php esc_html_e( "Let's Talk About Your Next Shipment, Order or Partnership", 'sg' ); ?></h1>
			<p class="sg-ct-hero-lead"><?php esc_html_e( 'Whether you are buying a used vehicle, sourcing transformer spare parts or planning an international shipment, our team in Ajman, UAE is ready to help.', 'sg' ); ?></p>
			<div class="sg-ct-hero-actions">
				<a class="sg-ct-btn sg-ct-btn--wa" href="<?php echo esc_url( $wa_general ); ?>" target="_blank" rel="noopener"><?php echo sg_ct_icon( 'whatsapp' ); // phpcs:ignore ?> <?php esc_html_e( 'WhatsApp Us', 'sg' ); ?></a>
				<a class="sg-ct-btn sg-ct-btn--yellow" href="<?php echo esc_attr( $phone_href ); ?>"><?php echo sg_ct_icon( 'phone' ); // phpcs:ignore ?> <?php echo esc_html( $a['phone'] ); ?></a>
				<a class="sg-ct-btn sg-ct-btn--outline" href="#sg-ct-form"><?php echo sg_ct_icon( 'send' ); // phpcs:ignore ?> <?php esc_html_e( 'Send a Message', 'sg' ); ?></a>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<section class="sg-ct-sec sg-ct-sec--light" aria-labelledby="sg-ct-areas-title">
		<div class="sg-ct-wrap">
			<div class="sg-ct-sec-head">
				<span class="sg-ct-eyebrow"><?php esc_html_e( 'How Can We Help?', 'sg' ); ?></span>
				<h2 class="sg-ct-sec-title" id="sg-ct-areas-title"><?php esc_html_e( 'Choose the Right Team for Your Enquiry', 'sg' ); ?></h2>
				<p><?php esc_html_e( 'Star Group of Companies connects global markets through automotive trading, transformer spare parts, logistics and international sourcing. Pick your area and we will route your message to the right people.', 'sg' ); ?></p>
			</div>
			<div class="sg-ct-areas">
				<?php foreach ( $areas as $area ) : ?>
				<article class="sg-ct-area">
					<div class="sg-ct-area-media">
						<?php if ( $area['image'] ) : ?>
						<img src="<?php echo esc_url( $area['image'] ); ?>" alt="<?php echo esc_attr( $area['title'] ); ?>" loading="lazy" decoding="async">
						<?php endif; ?>
						<span class="sg-ct-area-icon"><?php echo sg_ct_icon( $area['icon'], 26 ); // phpcs:ignore ?></span>
					</div>
					<div class="sg-ct-area-body">
					<h3 class="sg-ct-card-title"><?php echo esc_html( $area['title'] ); ?></h3>
					<p><?php echo esc_html( $area['text'] ); ?></p>
					<ul>
						<?php foreach ( $area['items'] as $item ) : ?>
						<li><?php echo esc_html( $item ); ?></li>
						<?php endforeach; ?>
					</ul>
					<div class="sg-ct-area-actions">
						<a class="sg-ct-btn sg-ct-btn--wa" href="<?php echo esc_url( sg_ct_wa_link( $a['whatsapp'], $area['wa'] ) ); ?>" target="_blank" rel="noopener"><?php echo sg_ct_icon( 'whatsapp', 16 ); // phpcs:ignore ?> <?php esc_html_e( 'Enquire on WhatsApp', 'sg' ); ?></a>
						<?php if ( $area['link'] ) : ?>
						<a class="sg-ct-btn sg-ct-btn--outline-navy" href="<?php echo esc_url( $area['link'] ); ?>"><?php echo esc_html( $area['label'] ); ?> <?php echo sg_ct_icon( 'arrow', 16 ); // phpcs:ignore ?></a>
						<?php endif; ?>
					</div>
					</div>
				</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="sg-ct-sec" aria-label="<?php esc_attr_e( 'Contact details and enquiry form', 'sg' ); ?>">
		<div class="sg-ct-wrap sg-ct-main">

			<div class="sg-ct-card sg-ct-info">
				<span class="sg-ct-eyebrow"><?php esc_html_e( 'Contact Details', 'sg' ); ?></span>
				<h2 class="sg-ct-card-title"><?php esc_html_e( 'Star Group of Companies', 'sg' ); ?></h2>
				<p class="sg-ct-info-intro"><?php esc_html_e( 'Reach us by phone, WhatsApp or email, or visit our office in Ajman. We respond to enquiries from customers and partners around the world.', 'sg' ); ?></p>
				<ul class="sg-ct-list">
					<li>
						<span class="sg-ct-list-icon"><?php echo sg_ct_icon( 'pin', 20 ); // phpcs:ignore ?></span>
						<span><span class="sg-ct-label"><?php esc_html_e( 'Office Address', 'sg' ); ?></span><span class="sg-ct-val"><?php echo esc_html( $a['address'] ); ?></span></span>
					</li>
					<li>
						<span class="sg-ct-list-icon"><?php echo sg_ct_icon( 'phone', 20 ); // phpcs:ignore ?></span>
						<span><span class="sg-ct-label"><?php esc_html_e( 'Phone', 'sg' ); ?></span><span class="sg-ct-val"><a href="<?php echo esc_attr( $phone_href ); ?>"><?php echo esc_html( $a['phone'] ); ?></a></span></span>
					</li>
					<li>
						<span class="sg-ct-list-icon sg-ct-list-icon--wa"><?php echo sg_ct_icon( 'whatsapp', 20 ); // phpcs:ignore ?></span>
						<span><span class="sg-ct-label"><?php esc_html_e( 'WhatsApp', 'sg' ); ?></span><span class="sg-ct-val"><a href="<?php echo esc_url( $wa_general ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Chat with our team', 'sg' ); ?></a><small><?php esc_html_e( 'Fastest way to get vehicle prices and quotations', 'sg' ); ?></small></span></span>
					</li>
					<li>
						<span class="sg-ct-list-icon"><?php echo sg_ct_icon( 'mail', 20 ); // phpcs:ignore ?></span>
						<span><span class="sg-ct-label"><?php esc_html_e( 'Email', 'sg' ); ?></span><span class="sg-ct-val"><a href="<?php echo esc_attr( 'mailto:' . antispambot( $a['email'] ) ); ?>"><?php echo esc_html( antispambot( $a['email'] ) ); ?></a></span></span>
					</li>
					<?php if ( $a['hours'] ) : ?>
					<li>
						<span class="sg-ct-list-icon"><?php echo sg_ct_icon( 'clock', 20 ); // phpcs:ignore ?></span>
						<span><span class="sg-ct-label"><?php esc_html_e( 'Business Hours', 'sg' ); ?></span><span class="sg-ct-val"><?php echo esc_html( $a['hours'] ); ?></span></span>
					</li>
					<?php endif; ?>
				</ul>
			</div>

			<div class="sg-ct-card sg-ct-form" id="sg-ct-form">
				<span class="sg-ct-eyebrow"><?php esc_html_e( 'Send a Message', 'sg' ); ?></span>
				<h2 class="sg-ct-card-title"><?php esc_html_e( 'Get in Touch with Star Group of Companies', 'sg' ); ?></h2>
				<p class="sg-ct-form-intro"><?php esc_html_e( 'Tell us what you need: a vehicle, a parts quotation, a shipment or a partnership. Our team will get back to you as soon as possible.', 'sg' ); ?></p>
				<div class="sg-ct-form-body">
					<?php if ( $a['form'] ) : ?>
						<?php echo do_shortcode( $a['form'] ); // phpcs:ignore ?>
					<?php else : ?>
						<?php echo sg_ct_render_form(); // phpcs:ignore ?>
					<?php endif; ?>
				</div>
			</div>

		</div>
	</section>

	<?php if ( 'no' !== $a['map'] ) : ?>
	<section class="sg-ct-sec sg-ct-sec--light" aria-labelledby="sg-ct-map-title" style="padding-top:0;background:linear-gradient(#fff 0,#fff 60px,var(--sg-light) 60px)">
		<div class="sg-ct-wrap">
			<div class="sg-ct-map">
				<iframe src="<?php echo esc_url( $map_src ); ?>" title="<?php esc_attr_e( 'Star Group of Companies office location map', 'sg' ); ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
				<div class="sg-ct-map-card">
					<h2 class="sg-ct-card-title" id="sg-ct-map-title"><?php esc_html_e( 'Visit Our Office', 'sg' ); ?></h2>
					<p><?php echo esc_html( $a['address'] ); ?></p>
					<a class="sg-ct-btn sg-ct-btn--blue" href="<?php echo esc_url( $dir_url ); ?>" target="_blank" rel="noopener"><?php echo sg_ct_icon( 'nav', 16 ); // phpcs:ignore ?> <?php esc_html_e( 'Get Directions', 'sg' ); ?></a>
				</div>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<?php if ( 'no' !== $a['cta'] ) : ?>
	<section class="sg-ct-band">
		<div class="sg-ct-wrap">
			<div>
				<h2 class="sg-ct-band-title"><?php esc_html_e( 'Looking for a Quality Used Car?', 'sg' ); ?></h2>
				<p><?php esc_html_e( 'Browse our current stock of Japanese and international used vehicles, ready for export to the Caribbean and beyond.', 'sg' ); ?></p>
			</div>
			<div class="sg-ct-band-actions">
				<a class="sg-ct-btn sg-ct-btn--yellow" href="<?php echo esc_url( $a['cars_url'] ); ?>"><?php echo sg_ct_icon( 'car' ); // phpcs:ignore ?> <?php esc_html_e( 'View Available Cars', 'sg' ); ?></a>
				<a class="sg-ct-btn sg-ct-btn--outline" href="<?php echo esc_url( sg_ct_wa_link( $a['whatsapp'], $areas[0]['wa'] ) ); ?>" target="_blank" rel="noopener"><?php echo sg_ct_icon( 'whatsapp' ); // phpcs:ignore ?> <?php esc_html_e( 'Ask on WhatsApp', 'sg' ); ?></a>
			</div>
		</div>
	</section>
	<?php endif; ?>

</div>
		<?php
		return ob_get_clean();
	}
}

add_shortcode( 'sg_contact_page', 'sg_contact_page_shortcode' );
