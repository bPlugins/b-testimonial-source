<?php
/**
 * [b_testimonial_rating] - the average rating and how many people gave it.
 *
 * Every competitor ships this in their free tier, because it is what site owners
 * actually want above the fold: one line of social proof that does not need a slider.
 *
 * Usage:
 *
 *   [b_testimonial_rating]
 *   [b_testimonial_rating category="hosting" show="stars,average,count"]
 *   [b_testimonial_rating layout="inline" text="%1$s out of 5 from %3$s reviews"]
 *
 * @package b-testimonial
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Average, total and per-star breakdown for a set of testimonials.
 *
 * @param array $args {
 *     @type array $category Term ids or slugs to restrict to.
 *     @type array $include  Explicit testimonial ids.
 *     @type int   $limit    Maximum testimonials to consider. -1 for all.
 * }
 * @return array{average: float, count: int, total: int, breakdown: array<int,int>}
 */
function btstm_rating_summary_data( $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'category' => array(),
			'include'  => array(),
			'limit'    => -1,
		)
	);

	$query_args = array(
		'post_type'              => 'btstestimonial',
		'post_status'            => 'publish',
		'has_password'           => false,
		'posts_per_page'         => (int) $args['limit'],
		'fields'                 => 'ids',
		'ignore_sticky_posts'    => true,
		'no_found_rows'          => true,
		'update_post_term_cache' => false,
	);

	$include = array_filter( array_map( 'absint', (array) $args['include'] ) );

	if ( ! empty( $include ) ) {
		$query_args['post__in'] = $include;
	}

	$category = array_filter( array_map( 'sanitize_text_field', (array) $args['category'] ) );

	if ( ! empty( $category ) ) {
		// Accept ids and slugs alike: shortcode authors reach for whichever they know.
		$numeric = array_filter( $category, 'is_numeric' );

		$query_args['tax_query'] = array(
			array(
				'taxonomy' => 'btscategory',
				'field'    => count( $numeric ) === count( $category ) ? 'term_id' : 'slug',
				'terms'    => count( $numeric ) === count( $category ) ? array_map( 'absint', $category ) : $category,
			),
		);
	}

	$ids = get_posts( $query_args );

	$breakdown = array( 1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0 );
	$sum       = 0;
	$rated     = 0;

	foreach ( $ids as $id ) {
		$meta = get_post_meta( $id, 'bts_meta', true );

		if ( ! is_array( $meta ) || ! isset( $meta['bts_ratting'] ) ) {
			continue;
		}

		$stars = (int) round( (float) $meta['bts_ratting'] );

		if ( $stars < 1 || $stars > 5 ) {
			continue;
		}

		$breakdown[ $stars ]++;
		$sum += $stars;
		$rated++;
	}

	return array(
		'average'   => $rated ? round( $sum / $rated, 1 ) : 0.0,
		'count'     => $rated,
		'total'     => count( $ids ),
		'breakdown' => $breakdown,
	);
}

/**
 * Fills the custom-sentence placeholders without treating user text as a
 * sprintf() format string (a stray %4$s or huge width specifier would throw
 * or exhaust memory on PHP 8). Supports %1$s, %2$s, %3$s, sequential %s and
 * %% exactly like the previous sprintf() usage; any other % is left literal.
 *
 * @param string $template Sentence entered by the user.
 * @param array  $values   Replacement values, in placeholder order.
 * @return string
 */
function btstm_format_rating_sentence( $template, $values ) {
	$values = array_values( $values );
	$next   = 0;

	return preg_replace_callback(
		'/%(?:(\d+)\$)?s|%%/',
		function ( $m ) use ( $values, &$next ) {
			if ( '%%' === $m[0] ) {
				return '%';
			}
			if ( isset( $m[1] ) && '' !== $m[1] ) {
				$i = (int) $m[1] - 1;
			} else {
				$i = $next++;
			}
			return isset( $values[ $i ] ) ? (string) $values[ $i ] : '';
		},
		$template
	);
}

/**
 * Render [b_testimonial_rating].
 *
 * @param array $atts Shortcode attributes.
 * @return string
 */
function btstm_rating_summary_shortcode( $atts ) {
	$atts = shortcode_atts(
		array(
			'category' => '',
			'include'  => '',
			'limit'    => -1,
			'show'     => 'stars,average,count',
			'layout'   => 'inline',
			'text'     => '',
			'schema'   => 'yes',
		),
		$atts,
		'b_testimonial_rating'
	);

	$data = btstm_rating_summary_data(
		array(
			'category' => array_filter( array_map( 'trim', explode( ',', (string) $atts['category'] ) ) ),
			'include'  => array_filter( array_map( 'trim', explode( ',', (string) $atts['include'] ) ) ),
			'limit'    => (int) $atts['limit'],
		)
	);

	if ( ! $data['count'] ) {
		return '';
	}

	$show   = array_filter( array_map( 'trim', explode( ',', strtolower( (string) $atts['show'] ) ) ) );
	$layout = in_array( $atts['layout'], array( 'inline', 'stacked', 'breakdown' ), true ) ? $atts['layout'] : 'inline';

	wp_enqueue_style( 'btstm-brand' );
	wp_enqueue_style( 'btstm-template-style' );
	wp_enqueue_style( 'btstm-layout' );

	$parts = array();

	if ( in_array( 'stars', $show, true ) ) {
		$parts[] = '<span class="btstmRatingSummary__stars btstm-testimonial-rating"><ul class="btstm-d-flex">'
			. btstm_stars_markup( $data['average'] )
			. '</ul></span>';
	}

	if ( in_array( 'average', $show, true ) ) {
		$parts[] = '<span class="btstmRatingSummary__average">'
			. esc_html( number_format_i18n( $data['average'], 1 ) )
			. '</span>';
	}

	if ( in_array( 'count', $show, true ) ) {
		$parts[] = '<span class="btstmRatingSummary__count">'
			. esc_html(
				sprintf(
					/* translators: %s: number of reviews. */
					_n( '%s review', '%s reviews', $data['count'], 'b-testimonial' ),
					number_format_i18n( $data['count'] )
				)
			)
			. '</span>';
	}

	// A custom sentence replaces the assembled parts entirely.
	if ( '' !== trim( (string) $atts['text'] ) ) {
		$parts = array(
			'<span class="btstmRatingSummary__text">'
				. esc_html(
					btstm_format_rating_sentence(
						(string) $atts['text'],
						array(
							number_format_i18n( $data['average'], 1 ),
							5,
							number_format_i18n( $data['count'] ),
						)
					)
				)
				. '</span>',
		);

		if ( in_array( 'stars', $show, true ) ) {
			array_unshift(
				$parts,
				'<span class="btstmRatingSummary__stars btstm-testimonial-rating"><ul class="btstm-d-flex">'
					. btstm_stars_markup( $data['average'] )
					. '</ul></span>'
			);
		}
	}

	$html = '<div class="btstmRatingSummary btstmRatingSummary--' . esc_attr( $layout ) . '">' . implode( '', $parts );

	if ( 'breakdown' === $layout ) {
		$html .= '<ul class="btstmRatingSummary__breakdown">';

		for ( $stars = 5; $stars >= 1; $stars-- ) {
			$n       = $data['breakdown'][ $stars ];
			$percent = $data['count'] ? round( ( $n / $data['count'] ) * 100 ) : 0;

			$html .= sprintf(
				'<li><span class="btstmRatingSummary__label">%1$s</span>'
					. '<span class="btstmRatingSummary__bar"><span style="width:%2$d%%"></span></span>'
					. '<span class="btstmRatingSummary__n">%3$s</span></li>',
				esc_html( sprintf( /* translators: %s: number of stars. */ _n( '%s star', '%s stars', $stars, 'b-testimonial' ), number_format_i18n( $stars ) ) ),
				(int) $percent,
				esc_html( number_format_i18n( $n ) )
			);
		}

		$html .= '</ul>';
	}

	$html .= '</div>';

	/**
	 * AggregateRating markup, so the summary can earn rich results on its own -
	 * a page that shows only the average and no reviews still qualifies.
	 */
	if ( 'yes' === $atts['schema'] && btstm_schema_enabled() ) {
		$schema = array(
			'@context'        => 'https://schema.org',
			'@type'           => 'AggregateRating',
			'itemReviewed'    => array(
				'@type' => 'Product',
				'name'  => wp_strip_all_tags( (string) apply_filters( 'btstm_schema_item_name', get_bloginfo( 'name' ) ) ),
			),
			'ratingValue'     => $data['average'],
			'bestRating'      => 5,
			'worstRating'     => 1,
			'ratingCount'     => $data['count'],
			'reviewCount'     => $data['count'],
		);

		$html .= wp_get_inline_script_tag(
			wp_json_encode( $schema, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE ),
			array( 'type' => 'application/ld+json' )
		);
	}

	return $html;
}

add_shortcode( 'b_testimonial_rating', 'btstm_rating_summary_shortcode' );
