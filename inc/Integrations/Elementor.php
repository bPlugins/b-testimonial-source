<?php
/**
 * Elementor widgets.
 *
 * Elementor users cannot reach the block editor, and pasting a shortcode into a text
 * widget gives them no preview and no controls. Three native widgets - the slider, the
 * rating summary and the submission form - put the plugin where those users work.
 *
 * Everything is registered lazily: nothing here loads unless Elementor is active.
 *
 * @package b-testimonial
 */

namespace BTSTM\Integrations;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Elementor {

	const CATEGORY = 'b-testimonial';

	protected static $instance = null;

	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	public function __construct() {
		// elementor/widgets/register is the 3.5+ hook; nothing fires without Elementor.
		add_action( 'elementor/widgets/register', array( $this, 'register_widgets' ) );
		add_action( 'elementor/elements/categories_registered', array( $this, 'register_category' ) );

		// The editor loads each widget on its own, so its page has to bring the stars.
		add_action( 'elementor/preview/init', array( 'BTSTM', 'need_star_sprite' ) );
	}

	/**
	 * A category of our own, so the widgets are findable in Elementor's panel.
	 *
	 * @param \Elementor\Elements_Manager $manager Elementor's category manager.
	 */
	public function register_category( $manager ) {
		$manager->add_category(
			self::CATEGORY,
			array(
				'title' => __( 'Testimonial', 'b-testimonial' ),
				'icon'  => 'eicon-testimonial',
			)
		);
	}

	/**
	 * The shortcode posts a user can choose between.
	 *
	 * @return array<int,string> id => title.
	 */
	public static function shortcode_options() {
		$options = array();

		foreach ( get_posts(
			array(
				'post_type'      => 'btsshortcode',
				'post_status'    => 'publish',
				'posts_per_page' => -1,
				'orderby'        => 'title',
				'order'          => 'ASC',
				'no_found_rows'  => true,
			)
		) as $post ) {
			$options[ $post->ID ] = $post->post_title;
		}

		return $options;
	}

	/**
	 * The categories a user can filter by.
	 *
	 * @return array<string,string> slug => name.
	 */
	public static function category_options() {
		$options = array();
		$terms   = get_terms(
			array(
				'taxonomy'   => 'btscategory',
				'hide_empty' => false,
			)
		);

		if ( is_wp_error( $terms ) ) {
			return $options;
		}

		foreach ( $terms as $term ) {
			$options[ $term->slug ] = $term->name;
		}

		return $options;
	}

	/**
	 * @param \Elementor\Widgets_Manager $manager Elementor's widget manager.
	 */
	public function register_widgets( $manager ) {
		// Loaded here rather than at file scope: the parent class only exists once
		// Elementor has booted.
		require_once __DIR__ . '/Elementor/SliderWidget.php';
		require_once __DIR__ . '/Elementor/RatingWidget.php';
		require_once __DIR__ . '/Elementor/FormWidget.php';

		$manager->register( new Elementor\SliderWidget() );
		$manager->register( new Elementor\RatingWidget() );
		$manager->register( new Elementor\FormWidget() );
	}
}

Elementor::instance();
