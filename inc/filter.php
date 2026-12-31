<?php
/**
 * Front-end category filter.
 *
 * A row of buttons above the testimonials. Everything is already on the page, so
 * filtering hides non-matching items rather than making a request - no spinner, works
 * with JavaScript disabled (the bar is hidden then), and no extra queries.
 *
 * @package b-testimonial
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The value of the `data-btstm-terms` attribute for one testimonial.
 *
 * Printed on every item whether or not the filter is switched on: it costs a few
 * bytes and means turning the filter on never needs the content re-saved.
 *
 * @param int $post_id Testimonial id.
 * @return string Space separated category slugs, not escaped. Empty when the post has no categories.
 */
function btstm_item_terms( $post_id ) {
	$terms = get_the_terms( $post_id, 'btscategory' );
	$slugs = ( empty( $terms ) || is_wp_error( $terms ) ) ? array() : wp_list_pluck( $terms, 'slug' );

	/**
	 * Printed even when the list is empty. An uncategorised testimonial must
	 * disappear when a category is selected - without the attribute the filter
	 * never sees it, and it would sit there under every category.
	 */
	return implode( ' ', $slugs );
}

/**
 * The categories actually represented in a result set.
 *
 * Listing every term in the taxonomy would offer filters that match nothing, so the
 * bar is built from what is on the page.
 *
 * @param WP_Query $query Rendered testimonials.
 * @return WP_Term[]
 */
function btstm_filter_terms_in_query( $query ) {
	if ( ! $query instanceof WP_Query || empty( $query->posts ) ) {
		return array();
	}

	$found = array();

	foreach ( $query->posts as $post ) {
		$id    = $post instanceof WP_Post ? $post->ID : (int) $post;
		$terms = get_the_terms( $id, 'btscategory' );

		if ( empty( $terms ) || is_wp_error( $terms ) ) {
			continue;
		}

		foreach ( $terms as $term ) {
			$found[ $term->term_id ] = $term;
		}
	}

	// Alphabetical: the order terms happen to appear in is meaningless to a reader.
	usort(
		$found,
		static function ( $a, $b ) {
			return strcasecmp( $a->name, $b->name );
		}
	);

	return array_values( $found );
}

/**
 * Render the filter bar.
 *
 * @param WP_Term[] $terms     Categories to offer.
 * @param string    $target    Class of the slide container the bar controls.
 * @param string    $all_label Label for the "everything" button.
 * @return string Empty when there is nothing worth filtering.
 */
function btstm_filter_bar( $terms, $target, $all_label = '' ) {
	// One category is not a filter, it is a label.
	if ( count( $terms ) < 2 ) {
		return '';
	}

	wp_enqueue_script( 'btstm-filter' );
	wp_enqueue_style( 'btstm-layout' );

	$all_label = '' !== trim( (string) $all_label ) ? $all_label : __( 'All', 'b-testimonial' );

	$html = sprintf(
		'<div class="btstmFilter" data-btstm-filter-for="%s" role="group" aria-label="%s">',
		esc_attr( $target ),
		esc_attr__( 'Filter testimonials by category', 'b-testimonial' )
	);

	$html .= sprintf(
		'<button type="button" class="btstmFilter__button is-active" data-btstm-term="" aria-pressed="true">%s</button>',
		esc_html( $all_label )
	);

	foreach ( $terms as $term ) {
		$html .= sprintf(
			'<button type="button" class="btstmFilter__button" data-btstm-term="%1$s" aria-pressed="false">%2$s</button>',
			esc_attr( $term->slug ),
			esc_html( $term->name )
		);
	}

	// The buttons do nothing without JavaScript.
	return $html . '</div><noscript><style>.btstmFilter{display:none}</style></noscript>';
}
