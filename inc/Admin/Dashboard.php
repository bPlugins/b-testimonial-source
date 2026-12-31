<?php
/**
 * Admin dashboard page.
 *
 * Mounts the React dashboard built from bpl-tools' shared Admin components, so this
 * plugin's admin screen matches every other bPlugins product.
 *
 * @package b-testimonial
 */

namespace BTSTM\Admin;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Dashboard {

	const PAGE_SLUG = 'b-testimonial-dashboard';

	/** Option that decides whether uninstall wipes the plugin's data. */
	const DELETE_DATA_OPTION = 'btstm_delete_data_on_uninstall';

	/** Where releases before 1.5.2 kept the same setting. */
	const LEGACY_DELETE_DATA_OPTION = 'bts_delete_data_on_uninstall';

	/** AJAX action behind the Settings page toggle. */
	const AJAX_ACTION = 'btstm_save_uninstall_option';

	protected static $instance = null;

	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	public function __construct() {
		add_action( 'admin_menu', array( $this, 'register_page' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue' ) );
		add_action( 'wp_ajax_' . self::AJAX_ACTION, array( $this, 'save_uninstall_option' ) );
	}

	/**
	 * Add "Dashboard" under the Testimonial menu.
	 */
	public function register_page() {
		add_submenu_page(
			'edit.php?post_type=btstestimonial',
			__( 'Testimonial Dashboard', 'b-testimonial' ),
			__( 'Demo & Help', 'b-testimonial' ),
			'manage_options',
			self::PAGE_SLUG,
			array( $this, 'render' )
		);
	}

	/**
	 * Whether the current admin screen is this dashboard.
	 */
	protected function is_dashboard_screen( $hook ) {
		return false !== strpos( (string) $hook, self::PAGE_SLUG );
	}

	public function enqueue( $hook ) {
		if ( ! $this->is_dashboard_screen( $hook ) ) {
			return;
		}

		$url = BTSTM_PLUGIN_URL;

		/**
		 * wp-util is required: the shared Settings component talks to admin-ajax through
		 * bpl-tools' useWPAjax hook, which bails out (returning undefined and taking the
		 * page down with it) when wp.ajax is missing.
		 */
		$deps = array( 'react', 'wp-element', 'wp-i18n', 'wp-data', 'wp-components', 'wp-api-fetch', 'wp-util' );

		wp_enqueue_style( 'btstm-dashboard', $url . 'dist/admin.css', array( 'dashicons', 'btstm-admin-fonts' ), BTSTM_VER );
		wp_enqueue_script( 'btstm-dashboard', $url . 'dist/admin.js', $deps, BTSTM_VER, true );
		wp_set_script_translations( 'btstm-dashboard', 'b-testimonial', BTSTM_PLUGIN_PATH . 'languages' );
	}

	/**
	 * The root element. All configuration is handed over as one JSON attribute, which
	 * the entry script reads and then removes.
	 */
	public function render() {
		$data = array(
			'version'        => BTSTM_VERSION,
			'adminUrl'       => admin_url(),
			'newPageNonce'   => wp_create_nonce( 'btstm_create_page' ),
			'uninstallNonce' => wp_create_nonce( self::AJAX_ACTION ),
			'deleteData'     => (bool) get_option( self::DELETE_DATA_OPTION, get_option( self::LEGACY_DELETE_DATA_OPTION, false ) ),
			'logo'           => BTSTM_PLUGIN_URL . 'assets/images/icon.svg',
			'banner'         => BTSTM_PLUGIN_URL . 'assets/images/banner.jpg',
			'ajaxAction'     => self::AJAX_ACTION,
		);

		printf(
			'<div id="btstmDashboard" data-info="%s"></div>',
			esc_attr( wp_json_encode( $data ) )
		);
	}

	/**
	 * Persist the "delete everything on uninstall" toggle.
	 */
	public function save_uninstall_option() {
		$nonce = isset( $_POST['nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['nonce'] ) ) : '';

		if ( ! wp_verify_nonce( $nonce, self::AJAX_ACTION ) ) {
			wp_send_json_error( __( 'Invalid nonce.', 'b-testimonial' ), 403 );
		}

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( __( 'You are not allowed to change this setting.', 'b-testimonial' ), 403 );
		}

		$enabled = isset( $_POST['enabled'] ) && 'true' === sanitize_text_field( wp_unslash( $_POST['enabled'] ) );

		update_option( self::DELETE_DATA_OPTION, $enabled );
		delete_option( self::LEGACY_DELETE_DATA_OPTION );

		wp_send_json_success(
			array(
				'enabled' => $enabled,
				'message' => $enabled
					? __( 'Data deletion enabled. Uninstalling will remove your testimonials.', 'b-testimonial' )
					: __( 'Your data will be kept if the plugin is uninstalled.', 'b-testimonial' ),
			)
		);
	}
}

Dashboard::instance();

/**
 * The dashboard's "Start Now" button links to a new page pre-filled with the block.
 * Both filters verify the nonce the dashboard generated before trusting the query args.
 */
add_filter(
	'default_title',
	function ( $title, $post ) {
		if ( 'page' === $post->post_type && isset( $_GET['title'], $_GET['nonce'] )
			&& wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['nonce'] ) ), 'btstm_create_page' ) ) {
			return sanitize_text_field( wp_unslash( $_GET['title'] ) );
		}

		return $title;
	},
	10,
	2
);

add_filter(
	'default_content',
	function ( $content, $post ) {
		if ( 'page' === $post->post_type && isset( $_GET['content'], $_GET['nonce'] )
			&& wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['nonce'] ) ), 'btstm_create_page' ) ) {
			// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			return wp_kses_post( wp_unslash( $_GET['content'] ) );
		}

		return $content;
	},
	10,
	2
);
