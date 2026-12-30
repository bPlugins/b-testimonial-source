<?php
/**
 * Drag-and-drop ordering for the testimonial list.
 *
 * A testimonial slider is a curated thing - the best review belongs first - and until
 * now the only way to control the order was to fudge the publish dates. Rows on the
 * list table can now be dragged, and the shortcode gets a "Custom order" option.
 *
 * @package b-testimonial
 */

namespace BTSTM\Admin;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Reorder {

	const AJAX_ACTION = 'btstm_save_order';

	protected static $instance = null;

	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	public function __construct() {
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue' ) );
		add_action( 'wp_ajax_' . self::AJAX_ACTION, array( $this, 'save_order' ) );

		// Dragging is meaningless unless the list is in menu_order, so default it there.
		add_action( 'pre_get_posts', array( $this, 'default_admin_order' ) );
	}

	/**
	 * Whether the current screen is the testimonial list table.
	 */
	protected function is_list_screen() {
		if ( ! function_exists( 'get_current_screen' ) ) {
			return false;
		}

		$screen = get_current_screen();

		return $screen && 'edit' === $screen->base && 'btstestimonial' === $screen->post_type;
	}

	/**
	 * Sort the admin list by the stored order.
	 *
	 * Only when the user has not asked for a different sort - clicking a column header
	 * must still work.
	 *
	 * @param \WP_Query $query Current query.
	 */
	public function default_admin_order( $query ) {
		if ( ! is_admin() || ! $query->is_main_query() ) {
			return;
		}

		if ( 'btstestimonial' !== $query->get( 'post_type' ) ) {
			return;
		}

		if ( $query->get( 'orderby' ) ) {
			return;
		}

		$query->set( 'orderby', array( 'menu_order' => 'ASC', 'date' => 'DESC' ) );
	}

	public function enqueue( $hook ) {
		// Rows sorted by a column are not in the stored order, so they cannot be dragged.
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Only checks how the list is sorted.
		if ( ! $this->is_list_screen() || ! empty( $_GET['orderby'] ) || ! current_user_can( 'edit_others_posts' ) ) {
			return;
		}

		wp_enqueue_script(
			'btstm-reorder',
			BTSTM_PLUGIN_URL . 'admin/assets/js/reorder.js',
			array(),
			BTSTM_VER,
			true
		);

		wp_localize_script(
			'btstm-reorder',
			'btstmReorder',
			array(
				'ajaxUrl' => admin_url( 'admin-ajax.php' ),
				'action'  => self::AJAX_ACTION,
				'nonce'   => wp_create_nonce( self::AJAX_ACTION ),
				'i18n'    => array(
					'hint'    => __( 'Drag a row to reorder. The order is used by sliders set to "Custom order".', 'b-testimonial' ),
					'saved'   => __( 'Order saved.', 'b-testimonial' ),
					'failed'  => __( 'The new order could not be saved.', 'b-testimonial' ),
					'handle'  => __( 'Reorder this testimonial', 'b-testimonial' ),
				),
			)
		);
	}

	/**
	 * Save a new order.
	 *
	 * The rows on the screen trade places among themselves, then the whole list is numbered
	 * again. Numbering only the visible rows would mix them with the other pages.
	 */
	public function save_order() {
		check_ajax_referer( self::AJAX_ACTION, 'nonce' );

		if ( ! current_user_can( 'edit_others_posts' ) ) {
			wp_send_json_error( __( 'You are not allowed to reorder testimonials.', 'b-testimonial' ), 403 );
		}

		$ids = isset( $_POST['order'] ) ? array_map( 'absint', (array) wp_unslash( $_POST['order'] ) ) : array();
		$ids = array_values( array_filter( $ids ) );

		if ( empty( $ids ) ) {
			wp_send_json_error( __( 'Nothing to save.', 'b-testimonial' ) );
		}

		global $wpdb;

		$posts = array_column(
			get_posts(
				array(
					'post_type'              => 'btstestimonial',
					'post_status'            => 'any',
					'numberposts'            => -1,
					'orderby'                => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
					'update_post_meta_cache' => false,
					'update_post_term_cache' => false,
				)
			),
			'menu_order',
			'ID'
		);
		$order = array_keys( $posts );
		$ids   = array_values( array_intersect( array_unique( $ids ), $order ) );
		$slots = array_keys( array_intersect( $order, $ids ) );
		$saved = 0;

		foreach ( $slots as $index => $slot ) {
			$order[ $slot ] = $ids[ $index ];
		}

		foreach ( $order as $position => $id ) {
			if ( $position === (int) $posts[ $id ] || ! current_user_can( 'edit_post', $id ) ) {
				continue;
			}

			// Not wp_update_post(): moving a testimonial must not change its modified date.
			$wpdb->update( $wpdb->posts, array( 'menu_order' => $position ), array( 'ID' => $id ), array( '%d' ), array( '%d' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery
			clean_post_cache( $id );

			$saved++;
		}

		wp_send_json_success(
			array(
				'saved'   => $saved,
				'message' => __( 'Order saved.', 'b-testimonial' ),
			)
		);
	}
}

Reorder::instance();
