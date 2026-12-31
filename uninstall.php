<?php
/**
 * Uninstall routine.
 *
 * @package b-testimonial
 */

// This file must only ever run through WordPress' uninstall routine.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

/**
 * Whether another copy of this plugin is active on the current site. It uses the same
 * content and options, so nothing may be removed then. Kept in variables, because two
 * copies can be deleted in one request and a second function would stop PHP.
 */
if ( ! function_exists( 'get_plugins' ) ) {
	require_once ABSPATH . 'wp-admin/includes/plugin.php';
}

$btstm_copies = array();

foreach ( get_plugins() as $btstm_file => $btstm_data ) {
	// Releases before 1.5.2 have the text domain bts.
	if ( 'init.php' === basename( $btstm_file ) && in_array( $btstm_data['TextDomain'], array( 'b-testimonial', 'bts' ), true ) && WP_UNINSTALL_PLUGIN !== $btstm_file ) {
		$btstm_copies[] = $btstm_file;
	}
}

/**
 * Content is only removed when the site owner explicitly asked for it on the
 * dashboard's Settings screen. Everything else here is plugin bookkeeping.
 * Releases before 1.5.2 stored the setting under the bts_ name.
 */
$btstm_uninstall_site = static function () use ( $btstm_copies ) {
	$btstm_active = (array) get_option( 'active_plugins', array() );

	if ( is_multisite() ) {
		$btstm_active = array_merge( $btstm_active, array_keys( (array) get_site_option( 'active_sitewide_plugins', array() ) ) );
	}

	if ( array_intersect( $btstm_copies, $btstm_active ) ) {
		return;
	}

	if ( get_option( 'btstm_delete_data_on_uninstall', get_option( 'bts_delete_data_on_uninstall', false ) ) ) {
		$btstm_posts = get_posts(
			array(
				'post_type'   => array( 'btstestimonial', 'btsshortcode' ),
				// Every status, trash and auto-drafts included.
				'post_status' => array_keys( get_post_stati() ),
				'numberposts' => -1,
				'fields'      => 'ids',
			)
		);

		foreach ( $btstm_posts as $btstm_post_id ) {
			wp_delete_post( $btstm_post_id, true );
		}

		// The taxonomy is not registered while uninstalling, and get_terms() needs it.
		register_taxonomy( 'btscategory', 'btstestimonial' );

		$btstm_terms = get_terms(
			array(
				'taxonomy'   => 'btscategory',
				'hide_empty' => false,
				'fields'     => 'ids',
			)
		);

		if ( ! is_wp_error( $btstm_terms ) ) {
			foreach ( $btstm_terms as $btstm_term_id ) {
				wp_delete_term( $btstm_term_id, 'btscategory' );
			}
		}

		// The term cache WordPress keeps per taxonomy.
		delete_option( 'btscategory_children' );
	}

	// Plugin options always go, including those left by the retired opt-in screen.
	foreach ( array( 'opt_in', 'redirect', 'marketing-allowed', 'info-check' ) as $btstm_key ) {
		delete_option( 'b-testimonial-' . $btstm_key );
	}

	delete_option( 'btstm_activation_redirect' );
	delete_option( 'btstm_rewrite_version' );
	delete_option( 'btstm_delete_data_on_uninstall' );
	delete_option( 'bts_rewrite_version' );
	delete_option( 'bts_delete_data_on_uninstall' );
};

if ( is_multisite() ) {
	foreach ( get_sites( array( 'fields' => 'ids', 'number' => 0 ) ) as $btstm_site_id ) {
		switch_to_blog( $btstm_site_id );
		$btstm_uninstall_site();
		restore_current_blog();
	}
} else {
	$btstm_uninstall_site();
}
