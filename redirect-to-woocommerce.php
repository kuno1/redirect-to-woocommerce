<?php
/**
 * Add filter to WooCommerce redirect.
 *
 * @author Kunoichi INC
 */

// Bail out if WordPress is not loaded (e.g. CLI tools like PHPUnit/PHPCS that
// require vendor/autoload.php outside of WordPress). Returning instead of die()
// keeps the autoloading process alive.
if ( ! function_exists( 'add_action' ) ) {
	return;
}

// If already loaded, simply return.
if ( defined( 'REDIRECT_TO_WOOCOMMERCE' ) ) {
	return;
}
define( 'REDIRECT_TO_WOOCOMMERCE', true );

/**
 * Add redirect_to field.
 */
function redirect_to_woocommerce_input_field() {
	$redirect_to = trim( (string) filter_input( INPUT_GET, 'redirect_to' ) );
	if ( $redirect_to ) {
		printf( '<input type="hidden" name="redirect" value="%s" />', esc_attr( $redirect_to ) );
	}
}
add_action( 'woocommerce_login_form_end', 'redirect_to_woocommerce_input_field' );
add_action( 'woocommerce_register_form_end', 'redirect_to_woocommerce_input_field' );
