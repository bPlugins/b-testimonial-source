<?php
/**
 * Normalise the block's rendered markup.
 *
 * The block saves static HTML, so every design template hard-codes an element id -
 * id="bts1" … id="bts11" - onto its slide container, and every star rating carries
 * id="bTestimonialRating". Two sliders of the same design on one page therefore emitted
 * the same id several times: invalid HTML, and a trap for anyone writing custom CSS.
 *
 * Rewriting the ids in `save()` would invalidate every block already stored in a
 * database, so the ids are rewritten here instead, on output. That fixes old and new
 * content alike, with nothing for site owners to re-save.
 *
 * The design stylesheets were migrated from `#btsN` to `.bts-tN` to match.
 *
 * @package b-testimonial
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * @param string $block_content Rendered block HTML.
 * @param array  $block         Parsed block.
 * @return string
 */
function btstm_normalise_block_markup( $block_content, $block ) {
	if ( empty( $block['blockName'] ) || 'bplugins/b-testimonial' !== $block['blockName'] ) {
		return $block_content;
	}

	if ( false === strpos( $block_content, 'bts' ) ) {
		return $block_content;
	}

	// id="bts3" class="bTestimonial owl-carousel …"  ->  class="bts-t3 bTestimonial …"
	$block_content = preg_replace_callback(
		'/\sid="bts(\d{1,2})"(\s+class="([^"]*)")?/',
		static function ( $matches ) {
			$template = 'bts-t' . $matches[1];
			$classes  = isset( $matches[3] ) ? trim( $matches[3] ) : '';

			if ( '' !== $classes && false !== strpos( ' ' . $classes . ' ', ' ' . $template . ' ' ) ) {
				// Already carries the class (markup saved by a newer version).
				return ' class="' . $classes . '"';
			}

			$classes = trim( $template . ' ' . $classes );

			return ' class="' . $classes . '"';
		},
		$block_content
	);

	/**
	 * Every star rating in a slider carried the same id="bTestimonialRating". The
	 * stylesheet that targeted it has been switched to a class, so the id is turned
	 * into that class here and then dropped.
	 */
	if ( false !== strpos( $block_content, 'bTestimonialRating' ) ) {
		$block_content = preg_replace(
			'/class="([^"]*)"((?:\s+[a-zA-Z-]+="[^"]*")*?)\s+id="bTestimonialRating"/',
			'class="$1 bTestimonialRating"$2',
			$block_content
		);

		// Any that were not in the expected attribute order simply lose the id.
		$block_content = str_replace( ' id="bTestimonialRating"', '', $block_content );
	}

	// Releases before 1.5.2 saved a remote stock photo as the default photo. The
	// bundled avatar is shown instead, so the remote image is never loaded.
	if ( false !== strpos( $block_content, 'picsum.photos' ) ) {
		$block_content = preg_replace(
			'#https?://picsum\.photos/[0-9/]+#',
			esc_url( BTSTM_PLUGIN_URL . 'assets/images/avatar.svg' ),
			$block_content
		);
	}

	// The two top margins were never written into the saved styles.
	foreach ( array( 'dots' => 'paginationTopMargin', 'nav' => 'navigationTopMargin' ) as $part => $key ) {
		$margin = absint( $block['attrs'][ $key ] ?? 0 );

		if ( $margin ) {
			$block_content = preg_replace( '/(\.owl-' . $part . '\s*\{\s*margin-top:\s*)undefinedpx/', '${1}' . $margin . 'px', $block_content );
		}
	}

	/**
	 * Star ratings were saved as dashicons spans, but WordPress only loads the
	 * dashicons stylesheet in wp-admin: logged-out visitors saw five empty boxes.
	 * Loading a 45KB icon font for five stars is the wrong fix, so the spans are
	 * swapped for the same SVG sprite the shortcode templates already use. Doing it
	 * here rather than in save() means every block already in a database is fixed
	 * too, with nothing to re-save.
	 */
	// Only the slider needs its script. A static layout saved a layout class.
	if ( false === strpos( $block_content, 'bts-layout' ) ) {
		wp_enqueue_script( 'btstm-slider' );
		wp_enqueue_style( 'btstm-slider' );

		// Ties the slider styles to this container only.
		$block_content = preg_replace( '/class="([^"]*\bowl-carousel\b)/', 'class="btstm-slider $1', $block_content, 1 );
	} else {
		wp_enqueue_style( 'btstm-layout' );
		$block_content = btstm_block_layout_markup( $block_content );
	}

	if ( false !== strpos( $block_content, 'dashicons-star-' ) ) {
		$block_content = str_replace(
			array(
				'<span class="dashicons dashicons-star-filled"></span>',
				'<span class="dashicons dashicons-star-empty"></span>',
				'<span class="dashicons dashicons-star-half"></span>',
			),
			array(
				btstm_star_markup( true ),
				btstm_star_markup( false ),
				btstm_star_markup( true ),
			),
			$block_content
		);

		BTSTM::need_star_sprite();
	}

	return $block_content;
}

/**
 * Put the grid, masonry or list on the element that holds the testimonials. The block saves
 * it on its outer wrapper, where it cannot make columns.
 *
 * @param string $html Block HTML.
 * @return string
 */
function btstm_block_layout_markup( $html ) {
	$tags = new WP_HTML_Tag_Processor( $html );

	if ( ! $tags->next_tag( array( 'class_name' => 'bts-layout' ) ) || ! preg_match( '/bts-layout--(grid|masonry|list)/', (string) $tags->get_attribute( 'class' ), $layout ) ) {
		return $html;
	}

	$settings = json_decode( (string) $tags->get_attribute( 'settings' ), true );
	$columns  = max( 1, absint( $settings['items'] ?? 1 ) );

	$tags->remove_class( $layout[0] );

	if ( ! $tags->next_tag( array( 'class_name' => 'bTestimonial' ) ) ) {
		return $html;
	}

	$tags->remove_class( 'owl-carousel' );
	$tags->add_class( 'bts-layout' );
	$tags->add_class( $layout[0] );
	$tags->set_attribute( 'style', sprintf( '--btstm-cols:%d;--btstm-cols-md:%d;--btstm-gap:%dpx', $columns, min( 2, $columns ), absint( $settings['margin'] ?? 10 ) ) );

	return $tags->get_updated_html();
}

/**
 * One star, filled or outlined, from the sprite printed in the footer.
 *
 * @param bool $filled Whether the star is earned.
 * @return string
 */
function btstm_star_markup( $filled = true ) {
	$symbol = $filled ? '#btstm-star' : '#btstm-star-o';
	$class  = $filled ? 'gs-Star-Solid' : 'gs-Star-Empty';

	return '<span class="' . $class . '"><svg class="icon" aria-hidden="true" focusable="false"><use xlink:href="' . $symbol . '" href="' . $symbol . '"></use></svg></span>';
}

/**
 * A full five-star rating: `$rating` filled stars followed by outlined ones.
 *
 * The shortcode templates used to print only the earned stars, so a three-star
 * review rendered three stars rather than three out of five - which reads as a
 * perfect score. The block always drew five, so this also brings the two in line.
 *
 * @param int|float $rating Stars earned, 0-5.
 * @param int       $total  Stars in the scale.
 * @return string Safe HTML, built entirely from constants.
 */
function btstm_stars_markup( $rating, $total = 5 ) {
	$rating = max( 0, min( (int) $total, (int) round( (float) $rating ) ) );
	$out    = '';

	for ( $i = 1; $i <= (int) $total; $i++ ) {
		$out .= '<li>' . btstm_star_markup( $i <= $rating ) . '</li>';
	}

	BTSTM::need_star_sprite();

	return $out;
}

/**
 * Tags and attributes a star rating uses, for wp_kses() at output.
 *
 * @return array
 */
function btstm_star_allowed_html() {
	return array(
		'li'   => array(),
		'span' => array( 'class' => true ),
		'svg'  => array(
			'class'       => true,
			'aria-hidden' => true,
			'focusable'   => true,
		),
		'use'  => array(
			'href'       => true,
			'xlink:href' => true,
		),
	);
}

// Runs before btstm_block_schema() so the schema is appended to already-clean markup.
add_filter( 'render_block', 'btstm_normalise_block_markup', 9, 2 );
