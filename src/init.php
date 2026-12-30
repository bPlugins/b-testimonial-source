<?php
/**
 * Blocks Initializer
 *
 * Register the block and the assets that are specific to it. The shared frontend
 * assets (slider, template styles, frontend script) are registered once in
 * assets_cpt.php.
 *
 * @since   1.0.0
 * @package b-testimonial
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the block's assets and the block itself.
 */
function btstm_register_block_assets() {
	$url  = plugin_dir_url( dirname( __FILE__ ) );
	$path = plugin_dir_path( dirname( __FILE__ ) );

	wp_register_script(
		'btstm-block-js',
		$url . 'dist/blocks.js',
		array( 'wp-blocks', 'wp-i18n', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-data', 'wp-core-data' ),
		BTSTM_VER,
		true
	);

	wp_set_script_translations( 'btstm-block-js', 'b-testimonial', $path . 'languages' );

	// Default testimonial photo, shipped with the plugin.
	wp_add_inline_script(
		'btstm-block-js',
		'window.btstmBlock = ' . wp_json_encode( array( 'placeholder' => $url . 'assets/images/avatar.svg' ) ) . ';',
		'before'
	);

	// Editor styles, on top of the shared slider and design styles.
	wp_register_style(
		'btstm-block-style',
		$url . 'dist/blocks.css',
		array( 'btstm-style' ),
		BTSTM_VER
	);

	register_block_type(
		BTSTM_PLUGIN_PATH . 'blocks/b-testimonial',
		array(
			'style'         => 'btstm-style',
			'editor_style'  => 'btstm-block-style',
			// view_script, not script: the editor no longer runs a carousel, so this
			// only belongs on the frontend.
			'view_script'   => 'btstm-script',
			'editor_script' => 'btstm-block-js',
		)
	);
}

// Hook: Block assets.
add_action( 'init', 'btstm_register_block_assets' );
