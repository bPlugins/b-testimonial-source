<?php
/**
 * Settings screens of a testimonial and of a shortcode.
 *
 * @package b-testimonial
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Load Codestar after all plugins and the theme, and only when none of them brought a copy.
 * Two versions running together break the settings screens.
 */
function btstm_load_codestar() {
	if ( ! class_exists( 'CSF' ) && ! class_exists( 'CSF_Setup' ) ) {
		require_once BTSTM_PLUGIN_PATH . 'admin/codestar-framework/codestar-framework.php';
	} elseif ( class_exists( 'CSF_Abstract' ) && ! class_exists( 'CSF_Metabox' ) ) {
		// The free edition of Codestar has no metaboxes. The running copy picks this one up.
		require_once BTSTM_PLUGIN_PATH . 'admin/codestar-framework/classes/metabox-options.class.php';
	}
}
add_action( 'after_setup_theme', 'btstm_load_codestar', 20 );

/**
 * Add a field that the running Codestar copy left out.
 *
 * @param string $type Field type.
 */
function btstm_load_codestar_field( $type ) {
	$file = BTSTM_PLUGIN_PATH . "admin/codestar-framework/fields/$type/$type.php";

	if ( ! class_exists( "CSF_Field_$type" ) && class_exists( 'CSF_Fields' ) && method_exists( 'CSF', 'allowed_html' ) && file_exists( $file ) ) {
		require_once $file;
	}
}

/**
 * Whether the running Codestar copy hands over and saves slashed values. The bundled one does not.
 *
 * @return bool
 */
function btstm_codestar_uses_slashes() {
	return ! method_exists( 'CSF', 'allowed_html' ) && ! defined( 'CSF_Metabox::UNSLASHED' );
}

/**
 * Keep the saved value of every field that was not on the screen.
 *
 * @param array  $data    Values to save.
 * @param int    $post_id Post id.
 * @param object $metabox Codestar metabox.
 * @return array
 */
function btstm_keep_missing_fields( $data, $post_id, $metabox ) {
	// phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput -- Codestar checked the nonce. Only the keys are read.
	$sent  = isset( $_POST[ $metabox->unique ] ) && is_array( $_POST[ $metabox->unique ] ) ? array_fill_keys( array_keys( $_POST[ $metabox->unique ] ), true ) : array();
	$saved = get_post_meta( $post_id, $metabox->unique, true );

	if ( isset( $sent['_reset'] ) || ! is_array( $saved ) ) {
		return $data;
	}

	// An emptied multiple select sends nothing. Another select shows that the field was there.
	if ( isset( $sent['bts_template'] ) ) {
		$sent += array( 'bts_testimonials_manually' => true, 'bts_testimonial_category' => true );
	}

	$kept = array_diff_key( $saved, $sent );

	return array_merge( (array) $data, btstm_codestar_uses_slashes() ? wp_slash( $kept ) : $kept );
}
add_filter( 'csf_bts_meta_save', 'btstm_keep_missing_fields', 10, 3 );
add_filter( 'csf_btss_meta_save', 'btstm_keep_missing_fields', 10, 3 );

/**
 * How the value of a field is cleaned when it is saved.
 *
 * @param array $field Field.
 * @return callable
 */
function btstm_metabox_sanitizer( $field ) {
	switch ( $field['type'] ) {
		case 'color':
		case 'color_group':
			return static function ( $value ) {
				return map_deep(
					$value,
					static function ( $color ) {
						return btstm_sanitize_css_color( $color, '' );
					}
				);
			};

		case 'number':
			return static function ( $value ) {
				return is_numeric( $value ) ? (string) $value : '';
			};

		case 'upload':
			return static function ( $value ) {
				return is_string( $value ) ? sanitize_url( $value ) : '';
			};

		case 'textarea':
			return static function ( $value ) {
				return is_string( $value ) ? wp_kses_post( $value ) : '';
			};
	}

	return static function ( $value ) {
		return map_deep( $value, 'sanitize_text_field' );
	};
}

/**
 * Codestar prints "checked/>" and older WordPress versions drop an attribute that touches
 * the slash. The chosen option then looks empty and is lost on the next save.
 */
if ( is_admin() ) {
	add_filter(
		'pre_kses',
		static function ( $html ) {
			return is_string( $html ) ? str_replace( ' checked/>', ' checked />', $html ) : $html;
		}
	);
}

/**
 * Add a section, with a sanitizer on every field.
 *
 * @param string $prefix  Metabox id.
 * @param array  $section Section.
 */
function btstm_add_metabox_section( $prefix, $section ) {
	foreach ( $section['fields'] as $index => $field ) {
		btstm_load_codestar_field( $field['type'] );
		$sanitize = btstm_metabox_sanitizer( $field );

		$section['fields'][ $index ]['sanitize'] = btstm_codestar_uses_slashes() ? static function ( $value ) use ( $sanitize ) {
			return wp_slash( $sanitize( wp_unslash( $value ) ) );
		} : $sanitize;
	}

	CSF::createSection( $prefix, $section );
}

/**
 * The colour fields of every design. Each is shown with its own design.
 *
 * @return array
 */
function btstm_design_color_fields() {
	$designs = array(
		'one' => array(
			'name_color' => array( __( 'Name Color', 'b-testimonial' ), '#3a3a3a' ),
			'designation_color' => array( __( 'Designation Color', 'b-testimonial' ), '#3a3a3a' ),
			'content_color' => array( __( 'Content Color', 'b-testimonial' ), '#3a3a3a' ),
			'bg_color' => array( __( 'Item Background Color', 'b-testimonial' ), '#ffffff' ),
			'readmore_color' => array( __( 'Read More Text Color', 'b-testimonial' ), '#0274be' ),
		),
		'two' => array(
			'name_color' => array( __( 'Name Color', 'b-testimonial' ), '#3a3a3a' ),
			'designation_color' => array( __( 'Designation Color', 'b-testimonial' ), '#3a3a3a' ),
			'content_color' => array( __( 'Content Color', 'b-testimonial' ), '#3a3a3a' ),
			'bg_color' => array( __( 'Item Background Color', 'b-testimonial' ), '#ffffff' ),
			'readmore_color' => array( __( 'Read More Text Color', 'b-testimonial' ), '#0274be' ),
		),
		'three' => array(
			'name_color' => array( __( 'Name Color', 'b-testimonial' ), '#3a3a3a' ),
			'designation_color' => array( __( 'Designation Color', 'b-testimonial' ), '#3a3a3a' ),
			'content_color' => array( __( 'Content Color', 'b-testimonial' ), '#3a3a3a' ),
			'bg_color' => array( __( 'Item Background Color', 'b-testimonial' ), '#ffffff' ),
			'topbox_bg_color' => array( __( 'Item Top Box Background Color', 'b-testimonial' ), '#E3057B' ),
			'readmore_color' => array( __( 'Read More Text Color', 'b-testimonial' ), '#0274be' ),
		),
		'four' => array(
			'name_color' => array( __( 'Name Color', 'b-testimonial' ), '#3a3a3a' ),
			'designation_color' => array( __( 'Designation Color', 'b-testimonial' ), '#3a3a3a' ),
			'content_color' => array( __( 'Content Color', 'b-testimonial' ), '#3a3a3a' ),
			'readmore_color' => array( __( 'Read More Text Color', 'b-testimonial' ), '#0274be' ),
			'border_bottom_color' => array( __( 'Border Bottom Color', 'b-testimonial' ), '#6b2014' ),
			'boxshadow_color' => array( __( 'Box Shadow Color', 'b-testimonial' ), '#e4ac01' ),
		),
		'five' => array(
			'name_color' => array( __( 'Name Color', 'b-testimonial' ), '#3a3a3a' ),
			'designation_color' => array( __( 'Designation Color', 'b-testimonial' ), '#3a3a3a' ),
			'content_color' => array( __( 'Content Color', 'b-testimonial' ), '#3a3a3a' ),
			'readmore_color' => array( __( 'Read More Text Color', 'b-testimonial' ), '#0274be' ),
			'img_border_color' => array( __( 'Image Border Color', 'b-testimonial' ), '#c7373c' ),
			'testimonial_color' => array( __( 'Testimonial Border Color', 'b-testimonial' ), '#ea816b' ),
			'quote_color' => array( __( 'Quote Color', 'b-testimonial' ), '#d7d7d7' ),
		),
		'eleven' => array(
			'name_color' => array( __( 'Name Color', 'b-testimonial' ), '#333333' ),
			'designation_color' => array( __( 'Designation Color', 'b-testimonial' ), '#333333' ),
			'content_color' => array( __( 'Content Color', 'b-testimonial' ), '#222222' ),
			'readmore_color' => array( __( 'Read More Text Color', 'b-testimonial' ), '#0274be' ),
			'review_background_color' => array( __( 'Testimonial Background', 'b-testimonial' ), '#e6e6e6' ),
		),
		'six' => array(
			'name_color' => array( __( 'Name Color', 'b-testimonial' ), '#3a3a3a' ),
			'designation_color' => array( __( 'Designation Color', 'b-testimonial' ), '#5d7aa7' ),
			'content_color' => array( __( 'Content Color', 'b-testimonial' ), '#ffffff' ),
			'content_box_color' => array( __( 'Content Box Color', 'b-testimonial' ), '#1F487E' ),
			'content_box_shadow_color' => array( __( 'Content Box Shadow Color', 'b-testimonial' ), '#5D7AA7' ),
		),
		'seven' => array(
			'name_color' => array( __( 'Name Color', 'b-testimonial' ), '#222222' ),
			'designation_color' => array( __( 'Designation Color', 'b-testimonial' ), '#222222' ),
			'content_color' => array( __( 'Content Color', 'b-testimonial' ), '#222222' ),
			'readmore_color' => array( __( 'Read More Text Color', 'b-testimonial' ), '#0274be' ),
			'content_box_color' => array( __( 'Content Box Color', 'b-testimonial' ), '#ffffff' ),
		),
		'eight' => array(
			'name_color' => array( __( 'Name Color', 'b-testimonial' ), '#3d3d3d' ),
			'designation_color' => array( __( 'Designation Color', 'b-testimonial' ), '#eabd44' ),
			'content_color' => array( __( 'Content Color', 'b-testimonial' ), '#222222' ),
			'readmore_color' => array( __( 'Read More Text Color', 'b-testimonial' ), '#0274be' ),
			'footer_hover_background' => array( __( 'Footer Box Hover Background', 'b-testimonial' ), '#1d3033' ),
			'name_hover_color' => array( __( 'Name Hover Color', 'b-testimonial' ), '#ffffff' ),
			'designation_hover_color' => array( __( 'Designation Hover Color', 'b-testimonial' ), '#ffffff' ),
		),
		'nine' => array(
			'name_color' => array( __( 'Name Color', 'b-testimonial' ), '#ffc33c' ),
			'designation_color' => array( __( 'Designation Color', 'b-testimonial' ), '#222222' ),
			'content_color' => array( __( 'Content Color', 'b-testimonial' ), '#222222' ),
			'readmore_color' => array( __( 'Read More Text Color', 'b-testimonial' ), '#0274be' ),
			'top_bottom_border_color' => array( __( 'Top Bottom Border Color', 'b-testimonial' ), '#ffc33c' ),
		),
		'ten' => array(
			'name_color' => array( __( 'Name Color', 'b-testimonial' ), '#4a5184' ),
			'designation_color' => array( __( 'Designation Color', 'b-testimonial' ), '#4a5184' ),
			'content_color' => array( __( 'Content Color', 'b-testimonial' ), '#4a5184' ),
			'readmore_color' => array( __( 'Read More Text Color', 'b-testimonial' ), '#0274be' ),
			'edge_color' => array( __( 'Right And Bottom Border Color', 'b-testimonial' ), '#4a5184' ),
			'quote_color' => array( __( 'Quote Color', 'b-testimonial' ), '#d7d7d7' ),
			'background' => array( __( 'Testimonial Background', 'b-testimonial' ), '#ffffff' ),
		),
		'twelve' => array(
			'name_color' => array( __( 'Name Color', 'b-testimonial' ), '#ffffff' ),
			'designation_color' => array( __( 'Designation Color', 'b-testimonial' ), '#ffffff' ),
			'content_color' => array( __( 'Content Color', 'b-testimonial' ), '#ffffff' ),
			'readmore_color' => array( __( 'Read More Text Color', 'b-testimonial' ), '#0274be' ),
			'background' => array( __( 'Testimonial Background', 'b-testimonial' ), '#2b3a4f' ),
		),
		'thirteen' => array(
			'name_color' => array( __( 'Name Color', 'b-testimonial' ), '#ffffff' ),
			'designation_color' => array( __( 'Designation Color', 'b-testimonial' ), '#ffffff' ),
			'content_color' => array( __( 'Content Color', 'b-testimonial' ), '#ffffff' ),
			'readmore_color' => array( __( 'Read More Text Color', 'b-testimonial' ), '#0274be' ),
		),
		'fourteen' => array(
			'name_color' => array( __( 'Name Color', 'b-testimonial' ), '#848484' ),
			'designation_color' => array( __( 'Designation Color', 'b-testimonial' ), '#848484' ),
			'content_color' => array( __( 'Content Color', 'b-testimonial' ), '#848484' ),
			'readmore_color' => array( __( 'Read More Text Color', 'b-testimonial' ), '#0274be' ),
			'quote_color' => array( __( 'Quote Color', 'b-testimonial' ), '#d7d7d7' ),
			'border_color' => array( __( 'Border Color', 'b-testimonial' ), '#ea816b' ),
		),
		'fifteen' => array(
			'name_color' => array( __( 'Name Color', 'b-testimonial' ), '#ffffff' ),
			'designation_color' => array( __( 'Designation Color', 'b-testimonial' ), '#ffffff' ),
			'content_color' => array( __( 'Content Color', 'b-testimonial' ), '#ffffff' ),
			'readmore_color' => array( __( 'Read More Text Color', 'b-testimonial' ), '#0274be' ),
			'background' => array( __( 'Testimonial Background', 'b-testimonial' ), '#2b3a4f' ),
		),
		'sixteen' => array(
			'name_color' => array( __( 'Name Color', 'b-testimonial' ), '#3a3a3a' ),
			'designation_color' => array( __( 'Designation Color', 'b-testimonial' ), '#3a3a3a' ),
			'content_color' => array( __( 'Content Color', 'b-testimonial' ), '#3a3a3a' ),
			'readmore_color' => array( __( 'Read More Text Color', 'b-testimonial' ), '#0274be' ),
			'image_stand_color' => array( __( 'Image Stand Color', 'b-testimonial' ), '#ea816b' ),
		),
		'seventeen' => array(
			'name_color' => array( __( 'Name Color', 'b-testimonial' ), '#3a3a3a' ),
			'designation_color' => array( __( 'Designation Color', 'b-testimonial' ), '#848484' ),
			'content_color' => array( __( 'Content Color', 'b-testimonial' ), '#3a3a3a' ),
			'readmore_color' => array( __( 'Read More Text Color', 'b-testimonial' ), '#0274be' ),
			'middle_line_color' => array( __( 'Middle Line Color', 'b-testimonial' ), '#ea816b' ),
			'quote_color' => array( __( 'Quote Color', 'b-testimonial' ), '#d7d7d7' ),
		),
		'eighteen' => array(
			'name_color' => array( __( 'Name Color', 'b-testimonial' ), '#ffffff' ),
			'designation_color' => array( __( 'Designation Color', 'b-testimonial' ), '#c8c8c8' ),
			'content_color' => array( __( 'Content Color', 'b-testimonial' ), '#ffffff' ),
			'readmore_color' => array( __( 'Read More Text Color', 'b-testimonial' ), '#0274be' ),
			'background' => array( __( 'Testimonial Background', 'b-testimonial' ), '#2b3a4f' ),
			'quote_color' => array( __( 'Quote Color', 'b-testimonial' ), '#48566a' ),
		),
		'nineteen' => array(
			'name_color' => array( __( 'Name Color', 'b-testimonial' ), '#3a3a3a' ),
			'designation_color' => array( __( 'Designation Color', 'b-testimonial' ), '#848484' ),
			'content_color' => array( __( 'Content Color', 'b-testimonial' ), '#3a3a3a' ),
			'readmore_color' => array( __( 'Read More Text Color', 'b-testimonial' ), '#0274be' ),
			'border_color' => array( __( 'Border Color', 'b-testimonial' ), '#6ab33e' ),
			'quote_color' => array( __( 'Quote Color', 'b-testimonial' ), '#d7d7d7' ),
		),
		'twenty' => array(
			'name_color' => array( __( 'Name Color', 'b-testimonial' ), '#ffffff' ),
			'designation_color' => array( __( 'Designation Color', 'b-testimonial' ), '#c8c8c8' ),
			'content_color' => array( __( 'Content Color', 'b-testimonial' ), '#ffffff' ),
			'readmore_color' => array( __( 'Read More Text Color', 'b-testimonial' ), '#0274be' ),
			'background' => array( __( 'Testimonial Background', 'b-testimonial' ), '#2b3a4f' ),
			'quote_color' => array( __( 'Quote Color', 'b-testimonial' ), '#48566a' ),
		),
		'twentyone' => array(
			'name_color' => array( __( 'Name Color', 'b-testimonial' ), '#ffffff' ),
			'designation_color' => array( __( 'Designation Color', 'b-testimonial' ), '#c8c8c8' ),
			'content_color' => array( __( 'Content Color', 'b-testimonial' ), '#ffffff' ),
			'readmore_color' => array( __( 'Read More Text Color', 'b-testimonial' ), '#0274be' ),
			'background' => array( __( 'Testimonial Background', 'b-testimonial' ), '#2b3a4f' ),
			'corner_color' => array( __( 'Top Left Corner Color', 'b-testimonial' ), '#6ab33e' ),
		),
	);

	$fields = array();

	foreach ( $designs as $design => $colors ) {
		foreach ( $colors as $key => $color ) {
			$fields[] = array(
				'id' => 'bts_' . $key . '_' . $design,
				'type' => 'color',
				'title' => $color[0],
				'default' => $color[1],
				'dependency' => array( 'bts_template', '==', $design, 'all' ),
			);
		}
	}

	return $fields;
}

/**
 * Register both metaboxes. On init, because the labels are translated.
 */
function btstm_register_metaboxes() {
	if ( ! class_exists( 'CSF' ) ) {
		return;
	}

	$prefix = 'bts_meta';
	CSF::createMetabox( $prefix, array(
		'title' => __( 'Options', 'b-testimonial' ),
		'post_type' => 'btstestimonial',
		'class' => 'spt-main-class',
		'priority' => 'high',
	));

	btstm_add_metabox_section( $prefix, array(
		'fields' => array(
			array(
				'id' => 'bts_image',
				'type' => 'upload',
				'title' => __( 'Person Image', 'b-testimonial' ),
				'placeholder' => __( 'image', 'b-testimonial' ),
				'button_title' => __( 'Add Image', 'b-testimonial' ),
				'library' => array('image')
			),
			array(
				'id' => 'bts_name',
				'type' => 'text',
				'title' => __( 'Name', 'b-testimonial' ),
				'placeholder' => __( 'Name', 'b-testimonial' ),
			),
			array(
				'id' => 'bts_designation',
				'type' => 'text',
				'title' => __( 'Designation', 'b-testimonial' ),
				'placeholder' => __( 'Designation', 'b-testimonial' )
			),
			array(
				'id' => 'bts_ratting',
				'type' => 'button_set',
				'title' => __( 'Rating', 'b-testimonial' ),
				'options' => array(
					'1' => '1 &#11088;',
					'2' => '2 &#11088;',
					'3' => '3 &#11088;',
					'4' => '4 &#11088;',
					'5' => '5 &#11088;',
				),
				'default' => '5'
			),
			array(
				'id' => 'bts_feedback',
				'type' => 'textarea',
				'title' => __( 'Feedback Content', 'b-testimonial' ),
				'placeholder' => __( 'Feedback Content', 'b-testimonial' ),
				'attributes' => array('style' => 'min-height: 75px;')
			)
		)
	));

	$prefix = 'btss_meta';
	CSF::createMetabox( $prefix, array(
		'title' => ' ',
		'class' => 'spt-main-class',
		'post_type' => 'btsshortcode',
		'theme' => 'light',
		'priority' => 'high',
		'show_restore' => true
	));

	btstm_add_metabox_section( $prefix, array(
		'title' => __( 'General', 'b-testimonial' ),
		'icon' => 'dashicons dashicons-admin-generic',
		'fields' => array(
			array(
				'id' => 'bts_layout',
				'type' => 'button_set',
				'title' => __( 'Layout', 'b-testimonial' ),
				'subtitle' => __( 'Slider rotates the testimonials; the other three show them all at once and do not load the slider script.', 'b-testimonial' ),
				'options' => array(
					'slider' => __( 'Slider', 'b-testimonial' ),
					'grid' => __( 'Grid', 'b-testimonial' ),
					'masonry' => __( 'Masonry', 'b-testimonial' ),
					'list' => __( 'List', 'b-testimonial' ),
				),
				'default' => 'slider',
			),
			array(
				'id' => 'bts_template',
				'type' => 'select',
				'title' => __( 'Select Template', 'b-testimonial' ),
				'attributes' => array('id' => 'bts_template'),
				'subtitle' => __( 'Select a Template which you like', 'b-testimonial' ),
				'options' => array(
					'one' => __( 'Design 1', 'b-testimonial' ),
					'two' => __( 'Design 2', 'b-testimonial' ),
					'three' => __( 'Design 3', 'b-testimonial' ),
					'four' => __( 'Design 4', 'b-testimonial' ),
					'five' => __( 'Design 5', 'b-testimonial' ),
					'six' => __( 'Design 6', 'b-testimonial' ),
					'seven' => __( 'Design 7', 'b-testimonial' ),
					'eight' => __( 'Design 8', 'b-testimonial' ),
					'nine' => __( 'Design 9', 'b-testimonial' ),
					'ten' => __( 'Design 10', 'b-testimonial' ),
					'eleven' => __( 'Design 11', 'b-testimonial' ),
					'twelve' => __( 'Design 12', 'b-testimonial' ),
					'thirteen' => __( 'Design 13', 'b-testimonial' ),
					'fourteen' => __( 'Design 14', 'b-testimonial' ),
					'fifteen' => __( 'Design 15', 'b-testimonial' ),
					'sixteen' => __( 'Design 16', 'b-testimonial' ),
					'seventeen' => __( 'Design 17', 'b-testimonial' ),
					'eighteen' => __( 'Design 18', 'b-testimonial' ),
					'nineteen' => __( 'Design 19', 'b-testimonial' ),
					'twenty' => __( 'Design 20', 'b-testimonial' ),
					'twentyone' => __( 'Design 21', 'b-testimonial' ),
				)
			),
			array(
				'id' => 'bts_show_filter',
				'type' => 'switcher',
				'title' => __( 'Category Filter', 'b-testimonial' ),
				'subtitle' => __( 'Show buttons above the testimonials so visitors can filter by category. Needs at least two categories in the result.', 'b-testimonial' ),
				'text_on' => __( 'Yes', 'b-testimonial' ),
				'text_off' => __( 'No', 'b-testimonial' ),
				'default' => false,
			),
			array(
				'id' => 'bts_filter_all_text',
				'type' => 'text',
				'title' => __( 'Filter "All" Label', 'b-testimonial' ),
				'default' => __( 'All', 'b-testimonial' ),
				'dependency' => array('bts_show_filter', '==', true),
			),
			array(
				'id' => 'bts_column',
				'type' => 'spacing',
				'title' => __( 'Responsive Columns', 'b-testimonial' ),
				'subtitle' => __( 'Set number of columns for different devices to get a responsive view', 'b-testimonial' ),
				'default' => array(
					'top' => '1', //desktop
					'right' => '1', //laptop
					'bottom' => '1', //tab
					'left' => '1', //mobile
				),
				'show_units' => false,
				'top_icon' => '<i class="dashicons dashicons-desktop"></i>',
				'right_icon' => '<i class="dashicons dashicons-laptop"></i>',
				'bottom_icon' => '<i class="dashicons dashicons-tablet"></i>',
				'left_icon' => '<i class="dashicons dashicons-smartphone"></i>',
				),
				array(
				'id' => 'bts_testimonial_select',
				'type' => 'button_set',
				'title' => __( 'Select Testimonials', 'b-testimonial' ),
				'options' => array(
					'manually' => __( 'Manually', 'b-testimonial' ),
					'category' => __( 'Category', 'b-testimonial' ),
					'all' => __( 'All', 'b-testimonial' ),
				),
				'default' => 'all'
				),
				array(
					'id' => 'bts_testimonials_manually',
					'type' => 'select',
					'title' => __( 'Select Testimonials Manually', 'b-testimonial' ),
					'options' => 'posts',
					'query_args' => array(
						'post_type' => 'btstestimonial',
						'posts_per_page' => -1,
						'no_found_rows' => true,
					),
					'sortable' => true,
					'multiple' => true,
					'chosen' => true,
					'dependency' => array('bts_testimonial_select', '==', 'manually'),
					'placeholder' => __( 'Select Testimonials', 'b-testimonial' )
				),
				array(
				'id' => 'bts_testimonial_category',
				'type' => 'select',
				'title' => __( 'Select Testimonials Category', 'b-testimonial' ),
				'options' => 'categories',
				'query_args' => array(
					'taxonomy' => 'btscategory',
				),
				'dependency' => array('bts_testimonial_select', '==', 'category'),
				'placeholder' => __( 'Select Category', 'b-testimonial' ),
				'multiple' => true,
				'chosen' => true
				),
			array(
				'id' => 'bts_char_limit',
				'type' => 'number',
				'title' => __( 'Character Show Limit', 'b-testimonial' ),
				'subtitle' => __( 'Set how many characters of the review to show', 'b-testimonial' ),
				'default' => '200',
				'desc' => __( 'number like 200,300, 400 or any numeric value', 'b-testimonial' )
			),
			array(
				'id' => 'bts_limit',
				'type' => 'number',
				'title' => __( 'Limit', 'b-testimonial' ),
				'desc' => __( 'set -1 to show all testimonial', 'b-testimonial' ),
				'subtitle' => __( 'Limit number of testimonial to show', 'b-testimonial' ),
				'default' => '-1'
			),
			array(
				'id' => 'bts_orderby',
				'type' => 'select',
				'title' => __( 'Order By', 'b-testimonial' ),
				'subtitle' => __( 'select order by option', 'b-testimonial' ),
				'options' => array(
					'menu_order' => __( 'Custom order (drag and drop)', 'b-testimonial' ),
					'id' => __( 'Testimonial ID', 'b-testimonial' ),
					'date' => __( 'Date', 'b-testimonial' ),
					'title' => __( 'Title', 'b-testimonial' ),
					'modified' => __( 'Modified', 'b-testimonial' ),
					'rand' => __( 'Random Order', 'b-testimonial' ),
				),
				'default' => 'date'
			),
			array(
				'id' => 'bts_ordertype',
				'type' => 'select',
				'title' => __( 'Order Type', 'b-testimonial' ),
				'options' => array(
					'DESC' => __( 'Descending', 'b-testimonial' ),
					'ASC' => __( 'Ascending', 'b-testimonial' ),
				),
				'default' => 'DESC'
			),
			array(
				'id' => 'bts_readmore_text',
				'type' => 'text',
				'title' => __( 'Read More Text', 'b-testimonial' ),
				'default' => __( 'Read More', 'b-testimonial' )
			),
			array(
				'id' => 'bts_readless_text',
				'type' => 'text',
				'title' => __( 'Read Less Text', 'b-testimonial' ),
				'default' => __( 'Read Less', 'b-testimonial' )
			),
		)
	));

	btstm_add_metabox_section( $prefix, array(
		'title' => __( 'Slider Settings', 'b-testimonial' ),
		'icon' => 'dashicons dashicons-slides',
		'fields' => array(
			array(
				'id' => 'bts_autoplay',
				'type' => 'button_set',
				'title' => __( 'Autoplay', 'b-testimonial' ),
				'options' => array(
					'on' => __( 'On', 'b-testimonial' ),
					'off' => __( 'Off', 'b-testimonial' ),
					'mobile' => __( 'Off on Mobile', 'b-testimonial' ),
				),
				'default' => 'on',
				'dependency' => array('bts_layout', '==', 'slider', 'all'),
			),
			array(
				'id' => 'bts_autoplay_timeout',
				'type' => 'number',
				'title' => __( 'Autoplay Speed', 'b-testimonial' ),
				'desc' => __( 'Set the autoplay speed in milliseconds', 'b-testimonial' ),
				'default' => 3000,
				'dependency' => array('bts_layout', '==', 'slider', 'all'),
			),
			array(
				'id' => 'bts_pagination_speed',
				'type' => 'number',
				'title' => __( 'Pagination Speed', 'b-testimonial' ),
				'desc' => __( 'Set Pagination Speed in millisecond', 'b-testimonial' ),
				'default' => '600',
				'dependency' => array('bts_layout', '==', 'slider', 'all'),
			),
			array(
				'id' => 'bts_margin',
				'type' => 'spacing',
				'title' => __( 'Margin Right', 'b-testimonial' ),
				'subtitle' => __( 'Space after every Testimonial', 'b-testimonial' ),
				'left' => false,
				'top' => false,
				'bottom' => false,
				'default' => array(
					'right' => 10
				),
				'right_icon' => '<i class="dashicons dashicons-arrow-right-alt"></i>',
				'units' => array('px')
			),
			array(
				'id' => 'bts_loop',
				'type' => 'switcher',
				'title' => __( 'Loop', 'b-testimonial' ),
				'text_on' => __( 'Yes', 'b-testimonial' ),
				'text_off' => __( 'No', 'b-testimonial' ),
				'default' => '0',
				'dependency' => array('bts_layout', '==', 'slider', 'all'),
			),
			array(
				'id' => 'bts_mousedrag',
				'type' => 'switcher',
				'title' => __( 'Mouse Drag', 'b-testimonial' ),
				'text_on' => __( 'Yes', 'b-testimonial' ),
				'text_off' => __( 'No', 'b-testimonial' ),
				'default' => '1',
				'dependency' => array('bts_layout', '==', 'slider', 'all'),
			),
			array(
				'id' => 'bts_touchdrag',
				'type' => 'switcher',
				'title' => __( 'Touch Drag', 'b-testimonial' ),
				'text_on' => __( 'Yes', 'b-testimonial' ),
				'text_off' => __( 'No', 'b-testimonial' ),
				'default' => '1',
				'dependency' => array('bts_layout', '==', 'slider', 'all'),
			),
			array(
				'id' => 'bts_start_position',
				'type' => 'number',
				'title' => __( 'Start Position', 'b-testimonial' ),
				'subtitle' => __( 'Set Start Position', 'b-testimonial' ),
				'default' => 0,
				'dependency' => array('bts_layout', '==', 'slider', 'all'),
			),
			array(
				'id' => 'bts_nav',
				'type' => 'button_set',
				'title' => __( 'Navigation', 'b-testimonial' ),
				'options' => array(
					'show' => __( 'Show', 'b-testimonial' ),
					'hide' => __( 'Hide', 'b-testimonial' ),
					'mobile' => __( 'Hide On Mobile', 'b-testimonial' ),
				),
				'default' => 'hide',
				'dependency' => array('bts_layout', '==', 'slider', 'all'),
			),
			array(
				'id' => 'bts_nav_position',
				'type' => 'button_set',
				'title' => __( 'Navigation Position', 'b-testimonial' ),
				'options' => array(
					'nav_bottom' => __( 'Bottom', 'b-testimonial' ),
					'nav_middle' => __( 'Middle', 'b-testimonial' ),
				),
				'default' => 'nav_bottom',
				'dependency' => array( array('bts_nav', '!=', 'hide'), array('bts_layout', '==', 'slider', 'all') ),
			),
			array(
				'id' => 'bts_dots',
				'type' => 'button_set',
				'title' => __( 'Pagination', 'b-testimonial' ),
				'options' => array(
					'show' => __( 'Show', 'b-testimonial' ),
					'hide' => __( 'Hide', 'b-testimonial' ),
					'mobile' => __( 'Hide On Mobile', 'b-testimonial' ),
				),
				'default' => 'show',
				'dependency' => array('bts_layout', '==', 'slider', 'all'),
			),
			array(
				'id' => 'bts_pause_on_hover',
				'type' => 'switcher',
				'title' => __( 'Auto Play pause on mouse hover', 'b-testimonial' ),
				'text_on' => __( 'Yes', 'b-testimonial' ),
				'text_off' => __( 'No', 'b-testimonial' ),
				'default' => '1',
				'dependency' => array('bts_layout', '==', 'slider', 'all'),
			),
		)
	));

	btstm_add_metabox_section( $prefix, array(
		'title' => __( 'Style', 'b-testimonial' ),
		'icon' => 'dashicons dashicons-art',
		'fields' => array_merge( btstm_design_color_fields(), array(
			array(
				'id' => 'bts_nav_style',
				'type' => 'color_group',
				'title' => __( 'Navigation Color', 'b-testimonial' ),
				'options' => array(
					'color' => __( 'Color', 'b-testimonial' ),
					'hover' => __( 'Hover Color', 'b-testimonial' ),
					'background' => __( 'Background', 'b-testimonial' ),
					'hover_bg' => __( 'Hover Background', 'b-testimonial' )
				),
				'default' => array(
					'color' => '#ffffff',
					'background' => '#444444',
					'hover' => '#ffffff',
					'hover_bg' => '#0b81ee'
				)
			),
			array(
				'id' => 'bts_nav_fontsize',
				'type' => 'number',
				'title' => __( 'Navigation Font Size', 'b-testimonial' ),
				'default' => '25',
				'unit' => 'px',
			),
			array(
				'id' => 'bts_container_padding',
				'type' => 'number',
				'title' => __( 'Testimonial Container Padding', 'b-testimonial' ),
				'default' => '10',
				'unit' => 'px'
			),
		) )
	));

	btstm_add_metabox_section( $prefix, array(
		'title' => __( 'Display Settings', 'b-testimonial' ),
		'icon' => 'dashicons dashicons-visibility',
		'fields' => array(
			array(
				'id' => 'bts_show_picture',
				'type' => 'switcher',
				'title' => __( 'Show Picture', 'b-testimonial' ),
				'default' => '1',
				'text_on' => __( 'Yes', 'b-testimonial' ),
				'text_off' => __( 'No', 'b-testimonial' )
			),
			array(
				'id' => 'bts_show_name',
				'type' => 'switcher',
				'title' => __( 'Show Name', 'b-testimonial' ),
				'default' => '1',
				'text_on' => __( 'Yes', 'b-testimonial' ),
				'text_off' => __( 'No', 'b-testimonial' )
			),
			array(
				'id' => 'bts_show_designation',
				'type' => 'switcher',
				'title' => __( 'Show Designation', 'b-testimonial' ),
				'default' => '1',
				'text_on' => __( 'Yes', 'b-testimonial' ),
				'text_off' => __( 'No', 'b-testimonial' )
			),
			array(
				'id' => 'bts_show_content',
				'type' => 'switcher',
				'title' => __( 'Show Content', 'b-testimonial' ),
				'default' => '1',
				'text_on' => __( 'Yes', 'b-testimonial' ),
				'text_off' => __( 'No', 'b-testimonial' )
			),
			array(
				'id' => 'bts_show_rating',
				'type' => 'switcher',
				'title' => __( 'Show Rating', 'b-testimonial' ),
				'subtitle' => __( 'Designs 9, 10 and 11 have no star rating.', 'b-testimonial' ),
				'default' => '1',
				'text_on' => __( 'Yes', 'b-testimonial' ),
				'text_off' => __( 'No', 'b-testimonial' )
			),
		)
	));
}
add_action( 'init', 'btstm_register_metaboxes', 5 );
