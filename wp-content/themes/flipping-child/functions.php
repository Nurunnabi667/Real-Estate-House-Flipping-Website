<?php
/**
 * Flipping Child theme functions.
 *
 * @package FlippingChild
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // No direct access.
}

/**
 * Load the parent (Hello Elementor) and child stylesheets.
 */
function fc_enqueue_styles() {
	$parent = 'hello-elementor';

	wp_enqueue_style(
		$parent,
		get_template_directory_uri() . '/style.css',
		array(),
		wp_get_theme( 'hello-elementor' )->get( 'Version' )
	);

	wp_enqueue_style(
		'flipping-child',
		get_stylesheet_uri(),
		array( $parent ),
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', 'fc_enqueue_styles' );

/**
 * Performance: remove the emoji script and styles WordPress adds to every page.
 */
function fc_disable_emojis() {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
}
add_action( 'init', 'fc_disable_emojis' );

/**
 * Sticky "Call now" bar on mobile.
 * Set the phone number under Settings > General > "Business phone".
 */
function fc_register_phone_setting() {
	register_setting(
		'general',
		'fc_business_phone',
		array(
			'type'              => 'string',
			'sanitize_callback' => 'sanitize_text_field',
			'default'           => '',
		)
	);

	add_settings_field(
		'fc_business_phone',
		__( 'Business phone', 'flipping-child' ),
		'fc_render_phone_field',
		'general'
	);
}
add_action( 'admin_init', 'fc_register_phone_setting' );

/**
 * Render the phone input on the General Settings screen.
 */
function fc_render_phone_field() {
	printf(
		'<input type="tel" name="fc_business_phone" value="%s" class="regular-text" placeholder="+1 555 123 4567" />',
		esc_attr( get_option( 'fc_business_phone', '' ) )
	);
}

/**
 * Output the call bar in the footer when a phone number is set.
 */
function fc_render_call_bar() {
	$phone = get_option( 'fc_business_phone', '' );

	if ( '' === $phone ) {
		return;
	}

	$tel = preg_replace( '/[^0-9+]/', '', $phone );

	printf(
		'<div class="fc-call-bar"><a href="tel:%1$s">📞 %2$s %3$s</a></div>',
		esc_attr( $tel ),
		esc_html__( 'Call now:', 'flipping-child' ),
		esc_html( $phone )
	);
}
add_action( 'wp_footer', 'fc_render_call_bar' );

/**
 * Shortcode [fc_cta text="Submit a Property" url="/wholesalers"] for quick call-to-action buttons.
 *
 * @param array $atts Shortcode attributes.
 * @return string Button HTML.
 */
function fc_cta_shortcode( $atts ) {
	$atts = shortcode_atts(
		array(
			'text' => __( 'Get Started', 'flipping-child' ),
			'url'  => home_url( '/contact' ),
		),
		$atts,
		'fc_cta'
	);

	return sprintf(
		'<a class="wp-block-button__link" href="%1$s">%2$s</a>',
		esc_url( $atts['url'] ),
		esc_html( $atts['text'] )
	);
}
add_shortcode( 'fc_cta', 'fc_cta_shortcode' );
