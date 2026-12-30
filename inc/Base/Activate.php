<?php
/**
 * Activation.
 *
 * Opens the plugin's own Demo & Help page once after a single activation. Nothing is
 * sent anywhere: the old opt-in screen posted to a bplugins.com route that has been
 * retired, so it collected nothing and only stood between the user and the plugin.
 *
 * @package b-testimonial
 */

namespace BTSTM\Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Activate {

	const REDIRECT_KEY = 'btstm_activation_redirect';

	public static function register() {
		register_activation_hook( BTSTM__FILE__, array( __CLASS__, 'activate' ) );
		add_action( 'admin_init', array( __CLASS__, 'maybe_redirect' ) );
	}

	public static function activate( $network_wide ) {
		// Not for WP-CLI, network or bulk activation.
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- WordPress checked the request; this only reads which button was used.
		if ( $network_wide || ( defined( 'WP_CLI' ) && WP_CLI ) || ! is_admin() || isset( $_REQUEST['checked'] ) ) {
			return;
		}

		set_transient( self::REDIRECT_KEY, get_current_user_id(), MINUTE_IN_SECONDS );
	}

	public static function maybe_redirect() {
		if ( wp_doing_ajax() || get_current_user_id() !== (int) get_transient( self::REDIRECT_KEY ) ) {
			return;
		}

		delete_transient( self::REDIRECT_KEY );

		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		wp_safe_redirect( admin_url( 'edit.php?post_type=btstestimonial&page=b-testimonial-dashboard' ) );
		exit;
	}
}

Activate::register();
