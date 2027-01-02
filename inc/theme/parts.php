<?php
/**
 * Shared building blocks for the shortcode design templates.
 *
 * The block editor builds each design out of five components (wp.componentForSave in
 * src/block/testimonial/template/child/saveSingleComponent.js). These are the same five
 * for PHP, so a design's shortcode template can be a direct port of its block save
 * instead of a second, subtly different implementation - which is how the two sides
 * drifted apart in the first place.
 *
 * Every function returns a string; nothing echoes, so a caller can always wrap.
 *
 * @package b-testimonial
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Square brackets as HTML entities. A page builder that runs the page through do_shortcode()
 * again then never runs text a visitor typed as a shortcode. Hex form, since do_shortcode()
 * turns &#91; back into a bracket. So a typed &#91; gets the hex form too: WordPress 7.2 no
 * longer changes it to &#091;. It looks the same on the page.
 * Style and script blocks stay as they are.
 *
 * @param string $html HTML.
 * @return string
 */
function btstm_escape_brackets( $html ) {
	return preg_replace_callback(
		'~<(style|script)\b.*?</\1>|[\[\]]|&#0*9[13];~is',
		static function ( $found ) {
			if ( '<' === $found[0][0] ) {
				return $found[0];
			}

			return '[' === $found[0] || '1;' === substr( $found[0], -2 ) ? '&#x5b;' : '&#x5d;';
		},
		$html
	);
}

/**
 * Tags and attributes the designs use, for wp_kses() at output.
 *
 * @return array
 */
function btstm_card_allowed_html() {
	$html = array_merge( wp_kses_allowed_html( 'post' ), btstm_star_allowed_html() );

	$html['li']   = array( 'class' => true );
	$html['span'] = array( 'class' => true, 'style' => true );
	$html['svg'] += array( 'width' => true, 'height' => true, 'viewbox' => true, 'fill' => true );
	$html['path'] = array( 'd' => true );

	return $html;
}

/**
 * Turn a property map into the value of a style attribute, dropping empty values.
 *
 * @param array $rules property => value.
 * @return string Not escaped.
 */
function btstm_tpl_style( $rules ) {
	$out = '';

	foreach ( (array) $rules as $property => $value ) {
		$value = trim( (string) $value );

		if ( '' === $value ) {
			continue;
		}

		$out .= sanitize_key( $property ) . ':' . $value . ';';
	}

	return $out;
}

/**
 * The same as a whole attribute.
 *
 * @param array $rules property => value.
 * @return string ' style="…"', or '' when nothing survived.
 */
function btstm_tpl_style_attr( $rules ) {
	$style = btstm_tpl_style( $rules );

	return '' === $style ? '' : ' style="' . esc_attr( $style ) . '"';
}

/**
 * The person's photo.
 *
 * @param string $url        Image URL.
 * @param array  $args       wrap_class, wrap_style, img_style.
 * @return string
 */
function btstm_tpl_image( $url, $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'wrap_class' => 'pic',
			'wrap_style' => array( 'position' => 'relative' ),
			'img_style'  => array(
				'object-fit' => 'cover',
				'height'     => '100px',
			),
		)
	);

	return '<div class="' . esc_attr( $args['wrap_class'] ) . '"' . btstm_tpl_style_attr( $args['wrap_style'] ) . '>'
		. '<img' . btstm_tpl_style_attr( $args['img_style'] ) . ' src="' . esc_url( $url ) . '" alt="" />'
		. '</div>';
}

/**
 * The person's name.
 *
 * @param string $name  Name.
 * @param array  $args  tag, class, style, wrap (whether to wrap in a span, as the
 *                      block's PersonName does).
 * @return string
 */
function btstm_tpl_name( $name, $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'tag'   => 'h3',
			'class' => 'title',
			'style' => array(),
			'wrap'  => true,
		)
	);

	$tag  = sanitize_key( $args['tag'] );
	$html = '<' . $tag . ' class="' . esc_attr( $args['class'] ) . '"' . btstm_tpl_style_attr( $args['style'] ) . '>'
		. esc_html( $name )
		. '</' . $tag . '>';

	return $args['wrap'] ? '<span>' . $html . '</span>' : $html;
}

/**
 * The person's job title or company.
 *
 * @param string $designation Designation.
 * @param array  $args        tag, class, style, wrap.
 * @return string
 */
function btstm_tpl_designation( $designation, $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'tag'   => 'span',
			'class' => 'post',
			'style' => array(),
			'wrap'  => true,
		)
	);

	$tag  = sanitize_key( $args['tag'] );
	$html = '<' . $tag . ' class="' . esc_attr( $args['class'] ) . '"' . btstm_tpl_style_attr( $args['style'] ) . '>'
		. esc_html( $designation )
		. '</' . $tag . '>';

	return $args['wrap'] ? '<span>' . $html . '</span>' : $html;
}

/**
 * The star rating.
 *
 * The block save puts id="bTestimonialRating" here; the shortcode never did, and
 * inc/block-markup.php rewrites the block's copy to a class, so this prints the
 * class directly.
 *
 * @param int   $stars Rating out of five.
 * @param array $args  class, style, ul_style.
 * @return string
 */
function btstm_tpl_rating( $stars, $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'class'    => 'testimonial-rating bTestimonialRating',
			'style'    => array(),
			'ul_style' => array(
				'margin'  => '0',
				'padding' => '0',
			),
		)
	);

	return '<div class="' . esc_attr( $args['class'] ) . '"' . btstm_tpl_style_attr( $args['style'] ) . '>'
		. '<ul class="d-flex"' . btstm_tpl_style_attr( $args['ul_style'] ) . '>'
		. btstm_stars_markup( $stars )
		. '</ul></div>';
}

/**
 * The review text, with the read more / read less pair the shortcode designs use.
 *
 * @param BTSTM_Shortcode $ctx       The shortcode instance, for read_more().
 * @param int           $post_id   Testimonial id.
 * @param string        $text      Review text.
 * @param array         $args      char, read_more, read_less, parent_class, class.
 * @return string
 */
function btstm_tpl_content( $ctx, $post_id, $text, $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'char'         => 200,
			'read_more'    => '',
			'read_less'    => '',
			'parent_class' => 'description',
			'class'        => '',
		)
	);

	$class = '' !== $args['class'] ? ' class="' . esc_attr( $args['class'] ) . '"' : '';

	$full  = '<p class="show_all">'
		. wp_kses_post( $text )
		. '<a href="#" class="bts3-show-less" data-id="' . esc_attr( $post_id ) . '">' . esc_html( $args['read_less'] ) . '</a>'
		. '</p>';

	$short = '<p class="show_less">'
		. wp_kses_post( $ctx->read_more( $text, (int) $args['char'], $args['read_more'], 'class="bts3-show-all" data-id="' . $post_id . '"' ) )
		. '</p>';

	$open  = '' !== $args['parent_class'] ? '<div class="' . esc_attr( $args['parent_class'] ) . '">' : '';
	$close = '' !== $args['parent_class'] ? '</div>' : '';

	// The inner class, when a design asks for one, goes on a wrapper around the pair
	// rather than on each paragraph: the read-more script targets the paragraphs.
	if ( '' !== $class ) {
		return $open . '<div' . $class . '>' . $full . $short . '</div>' . $close;
	}

	return $open . $full . $short . $close;
}

/**
 * The decorative quote mark used by designs 17 to 20.
 *
 * Mirrors the Quote component in src/block/components/icon.js.
 *
 * @param array $args size, class, fill.
 * @return string
 */
function btstm_tpl_quote( $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'size'  => 50,
			'class' => '',
			'fill'  => '',
		)
	);

	$fill = '' !== $args['fill'] ? ' fill="' . esc_attr( $args['fill'] ) . '"' : '';

	return '<svg class="' . esc_attr( $args['class'] ) . '" width="' . (int) $args['size'] . '" height="' . (int) $args['size'] . '"'
		. ' viewBox="0 0 24 24" aria-hidden="true" focusable="false"' . $fill . '>'
		. '<path d="M2 4h8v8c0 4.5-2.5 7.5-7 9l-1-2.5c2.5-1 4-3 4-5.5H2zM14 4h8v8c0 4.5-2.5 7.5-7 9l-1-2.5c2.5-1 4-3 4-5.5h-4z"/>'
		. '</svg>';
}
