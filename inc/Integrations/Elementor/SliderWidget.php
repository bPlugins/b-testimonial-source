<?php
/**
 * Elementor widget: a saved testimonial slider.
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

class SliderWidget extends Widget_Base {

	public function get_name() {
		return 'btstm-testimonial-slider';
	}

	public function get_title() {
		return __( 'Testimonial Slider', 'b-testimonial' );
	}

	public function get_icon() {
		return 'eicon-testimonial-carousel';
	}

	public function get_categories() {
		return array( Integration::CATEGORY );
	}

	public function get_keywords() {
		return array( 'testimonial', 'review', 'slider', 'carousel', 'grid', 'rating' );
	}

	protected function register_controls() {
		$shortcodes = Integration::shortcode_options();

		$this->start_controls_section(
			'content',
			array( 'label' => __( 'Testimonials', 'b-testimonial' ) )
		);

		if ( empty( $shortcodes ) ) {
			/**
			 * Nothing to pick yet. Saying so beats an empty select the user cannot
			 * make sense of.
			 */
			$this->add_control(
				'no_shortcodes',
				array(
					'type'            => Controls_Manager::RAW_HTML,
					'raw'             => wp_kses(
						sprintf(
							/* translators: %s: link to the shortcode screen. */
							__( 'No testimonial designs yet. <a href="%s" target="_blank">Create one first</a>, then choose it here.', 'b-testimonial' ),
							esc_url( admin_url( 'post-new.php?post_type=btsshortcode' ) )
						),
						array(
							'a' => array(
								'href'   => true,
								'target' => true,
							),
						)
					),
					'content_classes' => 'elementor-panel-alert elementor-panel-alert-info',
				)
			);
		} else {
			$this->add_control(
				'shortcode_id',
				array(
					'label'   => __( 'Design', 'b-testimonial' ),
					'type'    => Controls_Manager::SELECT,
					'options' => $shortcodes,
					'default' => (string) array_key_first( $shortcodes ),
				)
			);
		}

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$id       = absint( $settings['shortcode_id'] ?? 0 );

		if ( ! $id ) {
			// In the editor, say why nothing is showing; on the front end, show nothing.
			if ( \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
				echo '<p>' . esc_html__( 'Choose a testimonial design in the panel on the left.', 'b-testimonial' ) . '</p>';
			}

			return;
		}

		// do_shortcode rather than calling the renderer: one code path, so the widget
		// can never drift from what the shortcode does.
		echo do_shortcode( '[b_testimonial id=' . $id . ']' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- shortcode output, escaped inside.
	}

	/**
	 * Elementor caches this markup, so the slider must not be rendered from PHP into
	 * the editor preview. Returning nothing keeps the editor on the server-rendered
	 * output above.
	 */
	public function get_script_depends() {
		return array( 'btstm-script', 'btstm-slider' );
	}

	public function get_style_depends() {
		return array( 'btstm-style', 'btstm-slider', 'btstm-template-style' );
	}
}
