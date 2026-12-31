<?php
/*
 * Plugin Name: Testimonial – Build Trust with Rotating Customer Stories
 * Plugin URI:  https://bplugins.com
 * Description: Collect and show customer testimonials with a block or a shortcode. Slider, grid, masonry or list, a submission form, star ratings and review markup.
 * Version: 1.5.2
 * Author: bPlugins
 * Author URI: https://bplugins.com
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:  b-testimonial
 * Domain Path:  /languages
 * Requires at least: 6.5
 * Requires PHP: 7.4
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Another copy of the plugin is already running.
if ( defined( 'BTSTM_VERSION' ) ) {
	return;
}

define( 'BTSTM_VERSION', '1.5.2' );
define( 'BTSTM_VER', BTSTM_VERSION );
define( 'BTSTM_PLUGIN_PATH', plugin_dir_path( __FILE__ ) );
define( 'BTSTM_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'BTSTM__FILE__', __FILE__ );

require_once BTSTM_PLUGIN_PATH . 'src/init.php';
require_once BTSTM_PLUGIN_PATH . 'assets_cpt.php';

class BTSTM {

	protected static $instance = null;

	protected static $sliders = [];

	/**
	 * Set as soon as anything on the page renders a star, so the sprite is only
	 * printed on pages that actually use it.
	 */
	protected static $needs_sprite = false;

	public function __construct() {
		add_action( 'wp_footer', array( $this, 'print_slider_data' ), 5 );
		add_action( 'wp_footer', array( $this, 'print_star_sprite' ), 6 );
		add_filter( 'admin_footer_text', array( $this, 'bts_admin_footer' ) );
	}

	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	/**
	 * Get a setting from a shortcode-generator post.
	 */
	public function get_shortcode_meta( $id, $key, $default = null, $true = false ) {
		$id   = absint( $id );
		$meta = metadata_exists( 'post', $id, 'btss_meta' ) ? get_post_meta( $id, 'btss_meta', true ) : '';

		if ( is_array( $meta ) && isset( $meta[ $key ] ) && '' !== $meta[ $key ] ) {
			if ( true === $true ) {
				return '1' === (string) $meta[ $key ];
			}

			return $meta[ $key ];
		}

		return $default;
	}

	public static function register_slider( $id ) {
		$id = absint( $id );

		if ( ! $id || isset( self::$sliders[ $id ] ) ) {
			return;
		}

		self::$sliders[ $id ] = self::instance()->build_slider_settings( $id );

		self::need_star_sprite();
	}

	/**
	 * Build the carousel option set for one shortcode.
	 */
	public function build_slider_settings( $id ) {
		$id = absint( $id );

		$bts_autoplay = $this->get_shortcode_meta( $id, 'bts_autoplay', 'on' );
		$bts_dots     = $this->get_shortcode_meta( $id, 'bts_dots', 'show' );
		$bts_nav      = $this->get_shortcode_meta( $id, 'bts_nav', 'hide' );

		$margin  = $this->get_shortcode_meta( $id, 'bts_margin', array( 'right' => '10' ) );
		$columns = $this->get_shortcode_meta(
			$id,
			'bts_column',
			array(
				'bottom' => '1',
				'left'   => '1',
				'right'  => '1',
				'top'    => '1',
			)
		);

		$margin  = is_array( $margin ) ? $margin : array();
		$columns = is_array( $columns ) ? $columns : array();

		return array(
			'carousel'           => 'carousel' . $id,
			'margin'             => isset( $margin['right'] ) ? absint( $margin['right'] ) : 10,
			'loop'               => (bool) $this->get_shortcode_meta( $id, 'bts_loop', false, true ),
			'mouseDrag'          => (bool) $this->get_shortcode_meta( $id, 'bts_mousedrag', true, true ),
			'touchDrag'          => (bool) $this->get_shortcode_meta( $id, 'bts_touchdrag', true, true ),
			'startPosition'      => absint( $this->get_shortcode_meta( $id, 'bts_start_position', 0 ) ),
			'autoplayHoverPause' => (bool) $this->get_shortcode_meta( $id, 'bts_pause_on_hover', true, true ),
			'items'              => array(
				'top'    => max( 1, absint( isset( $columns['top'] ) ? $columns['top'] : 1 ) ),
				'right'  => max( 1, absint( isset( $columns['right'] ) ? $columns['right'] : 1 ) ),
				'bottom' => max( 1, absint( isset( $columns['bottom'] ) ? $columns['bottom'] : 1 ) ),
				'left'   => max( 1, absint( isset( $columns['left'] ) ? $columns['left'] : 1 ) ),
			),
			'autoplayTimeout'    => absint( $this->get_shortcode_meta( $id, 'bts_autoplay_timeout', 3000 ) ),
			'smartSpeed'         => absint( $this->get_shortcode_meta( $id, 'bts_pagination_speed', 600 ) ),
			'dots'               => ( 'show' === $bts_dots || 'mobile' === $bts_dots ),
			'dotsMobile'         => ( 'mobile' !== $bts_dots ),
			'nav'                => ( 'show' === $bts_nav || 'mobile' === $bts_nav ),
			'navMobile'          => ( 'mobile' !== $bts_nav ),
			'autoplay'           => ( 'on' === $bts_autoplay || 'mobile' === $bts_autoplay ),
			'autoplayMobile'     => ( 'mobile' !== $bts_autoplay ),
		);
	}

	/**
	 * Print the collected slider settings.
	 */
	public function print_slider_data() {
		if ( empty( self::$sliders ) ) {
			return;
		}

		wp_add_inline_script(
			'btstm-script',
			'window.btstmSliders = ' . wp_json_encode( array_values( self::$sliders ) ) . ';',
			'before'
		);
	}

	/**
	 * Flag that this request renders at least one star rating.
	 */
	public static function need_star_sprite() {
		self::$needs_sprite = true;
	}

	/**
	 * The shared star sprite.
	 *
	 * Both the shortcode templates and the block reference these symbols, so the
	 * five stars of a rating cost a `<use>` element each instead of an icon font.
	 * The paths use `currentColor`, which is what lets the stylesheet - and therefore
	 * the user's own colour setting - control the colour.
	 */
	public function print_star_sprite() {
		if ( ! self::$needs_sprite ) {
			return;
		}

		?>
		<svg width="0" height="0" class="bts-sprite" aria-hidden="true" focusable="false" style="position:absolute;overflow:hidden">
			<symbol xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 480" id="btstm-star">
				<path fill="currentColor" stroke="currentColor" stroke-width="44" stroke-linejoin="round" d="M256 36 322 170 470 191 363 295 388 443 256 373 124 443 149 295 42 191 190 170Z"></path>
			</symbol>
			<symbol xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 480" id="btstm-star-o">
				<path fill="none" stroke="currentColor" stroke-width="34" stroke-linejoin="round" d="M256 36 322 170 470 191 363 295 388 443 256 373 124 443 149 295 42 191 190 170Z"></path>
			</symbol>
		</svg>
		<?php
	}

	/**
	 * Footer review request, shown only on this plugin's own screens.
	 */
	public function bts_admin_footer( $text ) {
		$screen = get_current_screen();

		if ( $screen && in_array( $screen->post_type, array( 'btstestimonial', 'btsshortcode' ), true ) ) {
			$url = 'https://wordpress.org/support/plugin/b-testimonial/reviews/#new-post';

			$text = sprintf(
				/* translators: %s: link to the plugin review form. */
				__( 'If you like <strong>Testimonial</strong>, please <a href="%s" target="_blank">leave a review</a> on WordPress.org. It helps us a lot.', 'b-testimonial' ),
				esc_url( $url )
			);
			$text = wp_kses( $text, array( 'strong' => array(), 'a' => array( 'href' => true, 'target' => true ) ) );
		}

		return $text;
	}
}

BTSTM::instance();

require_once BTSTM_PLUGIN_PATH . 'inc/theme/parts.php';
require_once BTSTM_PLUGIN_PATH . 'inc/shortcode-free.php';
require_once BTSTM_PLUGIN_PATH . 'inc/metabox-free.php';
require_once BTSTM_PLUGIN_PATH . 'inc/block-markup.php';
require_once BTSTM_PLUGIN_PATH . 'inc/schema.php';
require_once BTSTM_PLUGIN_PATH . 'inc/rating-summary.php';
require_once BTSTM_PLUGIN_PATH . 'inc/filter.php';
require_once BTSTM_PLUGIN_PATH . 'inc/submission.php';
require_once BTSTM_PLUGIN_PATH . 'inc/PostType/btsshortcode.php';
require_once BTSTM_PLUGIN_PATH . 'inc/Base/Activate.php';
require_once BTSTM_PLUGIN_PATH . 'inc/Admin/Dashboard.php';
require_once BTSTM_PLUGIN_PATH . 'inc/Admin/ImportExport.php';
require_once BTSTM_PLUGIN_PATH . 'inc/Admin/Reorder.php';
require_once BTSTM_PLUGIN_PATH . 'inc/Integrations/Elementor.php';
