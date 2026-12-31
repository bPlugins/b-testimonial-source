<?php
/**
 * Elementor widget: the visitor submission form.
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

class FormWidget extends Widget_Base {

	public function get_name() {
		return 'btstm-testimonial-form';
	}

	public function get_title() {
		return __( 'Testimonial Form', 'b-testimonial' );
	}

	public function get_icon() {
		return 'eicon-form-horizontal';
	}

	public function get_categories() {
		return array( Integration::CATEGORY );
	}

	public function get_keywords() {
		return array( 'testimonial', 'review', 'form', 'submit', 'collect' );
	}

	protected function register_controls() {
		$this->start_controls_section(
			'content',
			array( 'label' => __( 'Form', 'b-testimonial' ) )
		);

		$this->add_control(
			'title',
			array(
				'label'   => __( 'Heading', 'b-testimonial' ),
				'type'    => Controls_Manager::TEXT,
				'default' => '',
			)
		);

		$this->add_control(
			'button',
			array(
				'label'       => __( 'Button label', 'b-testimonial' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => __( 'Submit testimonial', 'b-testimonial' ),
			)
		);

		$this->add_control(
			'rating',
			array(
				'label'        => __( 'Ask for a rating', 'b-testimonial' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
			)
		);

		$this->add_control(
			'login',
			array(
				'label'        => __( 'Logged-in visitors only', 'b-testimonial' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => '',
				'return_value' => 'yes',
			)
		);

		$this->add_control(
			'category',
			array(
				'label'       => __( 'File submissions under', 'b-testimonial' ),
				'type'        => Controls_Manager::SELECT2,
				'multiple'    => true,
				'options'     => Integration::category_options(),
				'description' => __( 'Categories to apply to every submission from this form.', 'b-testimonial' ),
			)
		);

		$this->add_control(
			'auto_publish',
			array(
				'label'       => __( 'Publish automatically from', 'b-testimonial' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => '0',
				'options'     => array(
					'0' => __( 'Never - always review first', 'b-testimonial' ),
					'5' => __( '5 stars', 'b-testimonial' ),
					'4' => __( '4 stars and up', 'b-testimonial' ),
				),
				'description' => __( 'Anything below the threshold still waits for approval.', 'b-testimonial' ),
			)
		);

		$this->add_control(
			'success',
			array(
				'label'       => __( 'Thank-you message', 'b-testimonial' ),
				'type'        => Controls_Manager::TEXTAREA,
				'placeholder' => __( 'Thank you. Your testimonial has been sent for review.', 'b-testimonial' ),
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();

		// The renderer is called directly with an array, so no setting can break out
		// of a shortcode tag and nothing is escaped twice.
		$atts = array(
			'rating'       => ! empty( $s['rating'] ) ? 'yes' : 'no',
			'login'        => ! empty( $s['login'] ) ? 'yes' : 'no',
			'auto_publish' => (int) ( $s['auto_publish'] ?? 0 ),
			'category'     => implode( ',', (array) ( $s['category'] ?? array() ) ),
		);

		foreach ( array( 'title', 'button', 'success' ) as $key ) {
			if ( ! empty( $s[ $key ] ) ) {
				$atts[ $key ] = $s[ $key ];
			}
		}

		echo btstm_submission_form_shortcode( $atts ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- form markup, escaped inside.
	}

	public function get_style_depends() {
		return array( 'btstm-brand', 'btstm-form' );
	}
}
