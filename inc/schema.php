<?php
/**
 * Schema.org structured data for testimonials.
 *
 * Both competitors that dominate this niche (Strong Testimonials, Real Testimonials)
 * ship Review / AggregateRating JSON-LD in their free tier. This adds the same, for
 * the shortcode output and for the block, without touching any saved markup.
 *
 * @package b-testimonial
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Whether JSON-LD output is enabled. Site owners who already emit review markup
 * from another plugin can turn it off with:
 *
 *     add_filter( 'btstm_schema_enabled', '__return_false' );
 *
 * @return bool
 */
function btstm_schema_enabled() {
	return (bool) apply_filters( 'btstm_schema_enabled', true );
}

/**
 * Plain text for the structured data. WordPress stores & as &amp; for authors and in the site title.
 *
 * @param string $value Text, HTML allowed.
 * @return string
 */
function btstm_schema_text( $value ) {
	return html_entity_decode( wp_strip_all_tags( (string) $value ), ENT_QUOTES, 'UTF-8' );
}

/**
 * Build the JSON-LD script tag from a normalised list of reviews.
 *
 * @param array $reviews List of arrays with name, content, rating, designation keys.
 * @return string HTML script tag, or an empty string.
 */
function btstm_build_testimonial_schema( $reviews ) {
	if ( ! btstm_schema_enabled() || empty( $reviews ) ) {
		return '';
	}

	$item_name = btstm_schema_text( get_bloginfo( 'name' ) );
	$item_name = apply_filters( 'btstm_schema_item_name', $item_name );

	$structured = array();
	$rated      = array();

	foreach ( $reviews as $review ) {
		// A block can be saved with lists where texts belong.
		$review = array_filter( $review, 'is_scalar' );

		$body = isset( $review['content'] ) ? btstm_schema_text( $review['content'] ) : '';
		$name = isset( $review['name'] ) ? btstm_schema_text( $review['name'] ) : '';

		if ( '' === $body && '' === $name ) {
			continue;
		}

		$entry = array(
			'@type'  => 'Review',
			'author' => array(
				'@type' => 'Person',
				'name'  => '' !== $name ? $name : __( 'Anonymous', 'b-testimonial' ),
			),
		);

		if ( '' !== $body ) {
			$entry['reviewBody'] = $body;
		}

		if ( ! empty( $review['designation'] ) ) {
			$entry['author']['jobTitle'] = btstm_schema_text( $review['designation'] );
		}

		$rating = isset( $review['rating'] ) ? (float) $review['rating'] : 0;

		if ( $rating > 0 && $rating <= 5 ) {
			$rated[]                = $rating;
			$entry['reviewRating']  = array(
				'@type'       => 'Rating',
				'ratingValue' => $rating,
				'bestRating'  => 5,
				'worstRating' => 1,
			);
		}

		$structured[] = $entry;
	}

	if ( empty( $structured ) ) {
		return '';
	}

	$data = array(
		'@context' => 'https://schema.org',
		'@type'    => 'Product',
		'name'     => '' !== $item_name ? $item_name : __( 'Our service', 'b-testimonial' ),
		'review'   => $structured,
	);

	// Google only accepts aggregateRating when there is at least one real rating.
	if ( ! empty( $rated ) ) {
		$data['aggregateRating'] = array(
			'@type'       => 'AggregateRating',
			'ratingValue' => round( array_sum( $rated ) / count( $rated ), 1 ),
			'reviewCount' => count( $rated ),
			'bestRating'  => 5,
			'worstRating' => 1,
		);
	}

	return btstm_schema_script( apply_filters( 'btstm_schema_data', $data, $reviews ) );
}

/**
 * JSON-LD script tag. Square brackets inside the texts become escapes, so they never run as a shortcode.
 *
 * @param array $data Structured data.
 * @return string
 */
function btstm_schema_script( $data ) {
	$json = preg_replace_callback(
		'/"(?:[^"\\\\]++|\\\\.)*+"/',
		static function ( $text ) {
			return str_replace( array( '[', ']' ), array( '\u005b', '\u005d' ), $text[0] );
		},
		(string) wp_json_encode( $data, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE )
	);

	return wp_get_inline_script_tag( $json, array( 'type' => 'application/ld+json' ) );
}

/**
 * Build JSON-LD from the WP_Query the shortcode rendered.
 *
 * @param WP_Query $query  Query of btstestimonial posts.
 * @param string[] $hidden Fields the page does not show: name, content, designation, rating.
 * @return string
 */
function btstm_testimonial_schema_from_query( $query, $hidden = array() ) {
	if ( ! btstm_schema_enabled() || ! ( $query instanceof WP_Query ) || empty( $query->posts ) ) {
		return '';
	}

	$reviews = array();

	foreach ( $query->posts as $post ) {
		$meta = get_post_meta( $post->ID, 'bts_meta', true );

		if ( ! is_array( $meta ) ) {
			continue;
		}

		// Meta written by an older release can hold arrays; JSON-LD needs strings.
		$text = function ( $key, $fallback = '' ) use ( $meta ) {
			$value = isset( $meta[ $key ] ) ? $meta[ $key ] : $fallback;

			return is_scalar( $value ) ? (string) $value : (string) $fallback;
		};

		$review = array(
			'name'        => $text( 'bts_name', get_the_title( $post ) ),
			'content'     => $text( 'bts_feedback' ),
			'designation' => $text( 'bts_designation' ),
			'rating'      => $text( 'bts_ratting', 0 ),
		);

		$reviews[] = array_diff_key( $review, array_flip( $hidden ) );
	}

	return btstm_build_testimonial_schema( $reviews );
}

/**
 * Append JSON-LD to the rendered block.
 *
 * The block saves its markup statically, so the structured data is added here via
 * render_block instead - no change to any stored block markup, therefore no block
 * validation errors for existing content.
 *
 * @param string $block_content Rendered block HTML.
 * @param array  $block         Parsed block.
 * @return string
 */
function btstm_block_schema( $block_content, $block ) {
	if ( empty( $block['blockName'] ) || 'bplugins/b-testimonial' !== $block['blockName'] ) {
		return $block_content;
	}

	if ( ! btstm_schema_enabled() || is_admin() ) {
		return $block_content;
	}

	/**
	 * Deliberately no fallback to the attribute's default value. The block ships
	 * with three lorem-ipsum placeholders, and the editor only writes
	 * `sliderContent` into the block comment once someone has actually edited a
	 * testimonial. Reading the default here would publish placeholder text as
	 * genuine review markup, which is exactly what Google penalises.
	 */
	$items = isset( $block['attrs']['sliderContent'] ) ? $block['attrs']['sliderContent'] : array();

	if ( ! is_array( $items ) || empty( $items ) ) {
		return $block_content;
	}

	$reviews  = array();
	$text     = html_entity_decode( wp_strip_all_tags( $block_content ), ENT_QUOTES, 'UTF-8' );
	$stars    = false !== strpos( $block_content, '#btstm-star' );
	$type     = WP_Block_Type_Registry::get_instance()->get_registered( 'bplugins/b-testimonial' );
	$examples = array();

	foreach ( $type->attributes['sliderContent']['default'] ?? array() as $example ) {
		$examples[] = array( trim( $example['personName'] ), trim( $example['reviewContent'] ) );
	}

	// From markup 3 on, a hidden job title or rating is hidden by a class and still in the HTML.
	$hides    = (int) ( $block['attrs']['markup'] ?? 0 ) >= 3;
	$hide_job = $hides && ( $block['attrs']['hideDesignation'] ?? true ); // On by default, so not stored.
	$stars    = $stars && ! ( $hides && ! empty( $block['attrs']['hideRating'] ) );

	foreach ( $items as $item ) {
		if ( ! is_array( $item ) ) {
			continue;
		}

		$item = array_filter( $item, 'is_scalar' ) + array( 'personName' => '', 'reviewContent' => '', 'designation' => '', 'ratingStar' => 0 );

		// The three example reviews of a new block are not reviews. The editor stores them
		// as soon as it adds the default photos.
		if ( in_array( array( trim( $item['personName'] ), trim( $item['reviewContent'] ) ), $examples, true ) ) {
			continue;
		}

		$job = $hide_job ? '' : trim( wp_strip_all_tags( $item['designation'] ) );

		// Only what the page shows. Some designs have no job title or no stars.
		$reviews[] = array(
			'name'        => $item['personName'],
			'content'     => $item['reviewContent'],
			'designation' => '' !== $job && false !== strpos( $text, html_entity_decode( $job, ENT_QUOTES, 'UTF-8' ) ) ? $job : '',
			'rating'      => $stars ? $item['ratingStar'] : 0,
		);
	}

	return $block_content . btstm_build_testimonial_schema( $reviews );
}

add_filter( 'render_block', 'btstm_block_schema', 10, 2 );
