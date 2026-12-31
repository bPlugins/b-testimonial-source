<?php if ( ! defined( 'ABSPATH' ) ) { die; } // Cannot access directly.
// Modified by bPlugins (2026): see CHANGES.md in the framework folder. Based on Codestar Framework 2.3.1, GPLv2.
/**
 *
 * Field: select
 *
 * @since 1.0.0
 * @version 1.0.0
 *
 */
if ( ! class_exists( 'CSF_Field_select' ) ) {
  class CSF_Field_select extends CSF_Fields {

    public function __construct( $field, $value = '', $unique = '', $where = '', $parent = '' ) {
      parent::__construct( $field, $value, $unique, $where, $parent );
    }

    public function render() {

      $args = wp_parse_args( $this->field, array(
        'placeholder' => '',
        'chosen'      => false,
        'multiple'    => false,
        'sortable'    => false,
        'ajax'        => false,
        'settings'    => array(),
        'query_args'  => array(),
      ) );

      $this->value = ( is_array( $this->value ) ) ? $this->value : array_filter( (array) $this->value );

      echo wp_kses( $this->field_before(), CSF::allowed_html() );

      if ( isset( $this->field['options'] ) ) {

        if ( ! empty( $args['ajax'] ) ) {
          $query_args_json = ! empty( $args['query_args'] ) ? wp_json_encode( $args['query_args'] ) : '';
          $args['settings']['data']['type']       = $args['options'];
          $args['settings']['data']['nonce']      = wp_create_nonce( 'csf_chosen_ajax_nonce' );
          $args['settings']['data']['query_args'] = $query_args_json;
          $args['settings']['data']['sig']        = csf_chosen_sign( is_string( $args['options'] ) ? $args['options'] : '', $query_args_json );
        }

        // 'chosen' is the framework's name for the select with search. A single one without ajax is a plain select.
        $is_picker        = ( $args['chosen'] && ( $args['multiple'] || $args['ajax'] ) );
        $multiple_name    = ( $args['multiple'] ) ? '[]' : '';
        $multiple_attr    = ( $args['multiple'] ) ? ' multiple="multiple"' : '';
        $picker_sortable  = ( $args['sortable'] ) ? ' csf-picker-sortable' : '';
        $picker_ajax      = ( $args['ajax'] ) ? ' csf-picker-ajax' : '';
        $placeholder_attr = ( $is_picker && $args['placeholder'] ) ? ' data-placeholder="'. esc_attr( $args['placeholder'] ) .'"' : '';
        $field_class      = ( $is_picker ) ? ' class="csf-picker'. esc_attr( $picker_sortable . $picker_ajax ) .'"' : '';
        $field_name       = $this->field_name( $multiple_name );
        $field_attr       = $this->field_attributes();
        $maybe_options    = $this->field['options'];
        $settings_attr    = ( $is_picker && ! empty( $args['settings'] ) ) ? ' data-picker-settings="'. esc_attr( wp_json_encode( $args['settings'] ) ) .'"' : '';

        if ( is_string( $maybe_options ) && $is_picker && ! empty( $args['ajax'] ) ) {
          $options = $this->field_wp_query_data_title( $maybe_options, $this->value );
        } else if ( is_string( $maybe_options ) ) {
          $options = $this->field_data( $maybe_options, false, $args['query_args'] );

          // Saved entries the query does not return, such as drafts, stay visible with their title.
          if ( $is_picker && ! is_callable( $maybe_options ) ) {
            $options  = is_array( $options ) ? $options : array();
            $options += $this->field_wp_query_data_title( $maybe_options, array_diff( $this->value, array_keys( $options ) ) );
          }
        } else {
          $options = $maybe_options;
        }

        if ( ( is_array( $options ) && ! empty( $options ) ) || ( $is_picker && ! empty( $args['ajax'] ) ) ) {

          if ( $is_picker && ! empty( $args['multiple'] ) ) {

            echo wp_kses( '<select name="'. esc_attr( $field_name ) .'" class="csf-hide-select hidden"'. $multiple_attr . $field_attr .'>', CSF::allowed_html() );
            foreach ( $this->value as $option_key ) {
              echo '<option value="'. esc_attr( $option_key ) .'" selected>'. esc_attr( $option_key ) .'</option>';
            }
            echo '</select>';

            $field_name = '_pseudo';
            $field_attr = '';

          }

          // These attributes has been serialized above.
          echo wp_kses( '<select name="'. esc_attr( $field_name ) .'"'. $field_class . $multiple_attr . $placeholder_attr . $field_attr . $settings_attr .'>', CSF::allowed_html() );

          if ( $args['placeholder'] && empty( $args['multiple'] ) ) {
            if ( $is_picker ) {
              echo '<option value=""></option>';
            } else {
              echo '<option value="">'. esc_attr( $args['placeholder'] ) .'</option>';
            }
          }

          foreach ( $options as $option_key => $option ) {

            if ( is_array( $option ) && ! empty( $option ) ) {

              echo '<optgroup label="'. esc_attr( $option_key ) .'">';

              foreach ( $option as $sub_key => $sub_value ) {
                $selected = ( in_array( $sub_key, $this->value ) ) ? ' selected' : '';
                echo '<option value="'. esc_attr( $sub_key ) .'" '. esc_attr( $selected ) .'>'. esc_attr( $sub_value ) .'</option>';
              }

              echo '</optgroup>';

            } else {
              $selected = ( in_array( $option_key, $this->value ) ) ? ' selected' : '';
              echo '<option value="'. esc_attr( $option_key ) .'" '. esc_attr( $selected ) .'>'. esc_attr( $option ) .'</option>';
            }

          }

          echo '</select>';

        } else {

          echo ( ! empty( $this->field['empty_message'] ) ) ? esc_attr( $this->field['empty_message'] ) : esc_html__( 'No data available.', 'b-testimonial' );

        }

      }

      echo wp_kses( $this->field_after(), CSF::allowed_html() );

    }

    public function enqueue() {

      if ( ! wp_script_is( 'jquery-ui-sortable' ) ) {
        wp_enqueue_script( 'jquery-ui-sortable' );
      }

    }

  }
}
