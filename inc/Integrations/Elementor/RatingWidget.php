<?php
/**
 * Elementor widget: the average rating and review count.
 *
 * @package b-testimonial
 */

namespace BTSTM\Integrations\Elementor;

use BTSTM\Integrations\Elementor as Integration;
use Elementor\Controls_Manager;
use Elementor\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class RatingWidget extends Widget_Base {

	public function get_name() {
		return 'btstm-rating-summary';
	}

	public function get_title() {
		return __( 'Rating Summary', 'b-testimonial' );
	}

	public function get_icon() {
		return 'eicon-rating';
	}

	public function get_categories() {
		return array( Integration::CATEGORY );
	}

	public function get_keywords() {
		return array( 'rating', 'stars', 'average', 'review', 'aggregate' );
	}

	protected function register_controls() {
		$this->start_controls_section(
			'content',
			array( 'label' => __( 'Rating Summary', 'b-testimonial' ) )
		);

		$this->add_control(
			'layout',
			array(
				'label'   => __( 'Layout', 'b-testimonial' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'inline',
				'options' => array(
					'inline'    => __( 'Inline', 'b-testimonial' ),
					'stacked'   => __( 'Stacked', 'b-testimonial' ),
					'breakdown' => __( 'Breakdown bars', 'b-testimonial' ),
				),
			)
		);

		$this->add_control(
			'show',
			array(
				'label'    => __( 'Show', 'b-testimonial' ),
				'type'     => Controls_Manager::SELECT2,
				'multiple' => true,
				'default'  => array( 'stars', 'average', 'count' ),
				'options'  => array(
					'stars'   => __( 'Stars', 'b-testimonial' ),
					'average' => __( 'Average', 'b-testimonial' ),
					'count'   => __( 'Review count', 'b-testimonial' ),
				),
			)
		);

		$this->add_control(
			'category',
			array(
				'label'       => __( 'Only these categories', 'b-testimonial' ),
				'type'        => Controls_Manager::SELECT2,
				'multiple'    => true,
				'options'     => Integration::category_options(),
				'description' => __( 'Leave empty to average every testimonial.', 'b-testimonial' ),
			)
		);

		$this->add_control(
			'text',
			array(
				'label'       => __( 'Custom sentence', 'b-testimonial' ),
				'type'        => Controls_Manager::TEXT,
				/* translators: Example sentence shown as is. %1$s: average rating, %2$s: rating scale, %3$s: number of reviews. Keep the placeholders. */
				'placeholder' => __( 'Rated %1$s out of %2$s by %3$s customers', 'b-testimonial' ),
				/* translators: Help text shown as is. Keep the placeholders %1$s, %2$s and %3$s. */
				'description' => __( '%1$s is the average, %2$s the scale, %3$s the number of reviews.', 'b-testimonial' ),
			)
		);

		$this->add_control(
			'schema',
			array(
				'label'        => __( 'Rich-result markup', 'b-testimonial' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'description'  => __( 'Turn off if another plugin already outputs review markup on this page.', 'b-testimonial' ),
				'label_on'     => __( 'On', 'b-testimonial' ),
				'label_off'    => __( 'Off', 'b-testimonial' ),
				'return_value' => 'yes',
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();

		// The renderer is called directly with an array, so no setting can break out
		// of a shortcode tag and nothing is escaped twice.
		$atts = array(
			'layout'   => $s['layout'] ?? 'inline',
			'show'     => implode( ',', (array) ( $s['show'] ?? array() ) ),
			'category' => implode( ',', (array) ( $s['category'] ?? array() ) ),
			'schema'   => ! empty( $s['schema'] ) ? 'yes' : 'no',
		);

		if ( ! empty( $s['text'] ) ) {
			$atts['text'] = $s['text'];
		}

		$html = btstm_rating_summary_shortcode( $atts );

		if ( '' === $html && \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
			echo '<p>' . esc_html__( 'No rated testimonials match these settings yet.', 'b-testimonial' ) . '</p>';

			return;
		}

		echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- shortcode output, escaped inside.
	}

	public function get_style_depends() {
		return array( 'btstm-brand', 'btstm-layout', 'btstm-template-style' );
	}
}
