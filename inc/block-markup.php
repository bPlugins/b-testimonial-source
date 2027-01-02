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

	$block_content = btstm_restore_block_styles( $block_content, $block['attrs'] ?? array() );

	// id="bts3" becomes the class bts-t3. Not with a pattern: WordPress changes the order of the
	// attributes when somebody without "unfiltered_html" saves the block.
	$tags = new WP_HTML_Tag_Processor( $block_content );

	while ( $tags->next_tag() ) {
		$id = $tags->get_attribute( 'id' );

		if ( is_string( $id ) && preg_match( '/^bts(\d{1,2})$/', $id, $matches ) ) {
			$tags->remove_attribute( 'id' );
			$tags->add_class( 'bts-t' . $matches[1] );
		}
	}

	$block_content = $tags->get_updated_html();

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

	// Design 8 saved its hover colours for #bts8, the id that is replaced above.
	$block_content = preg_replace( '/(#block-[\w-]*\s+)#bts(\d{1,2})(?=\s)/', '$1.bts-t$2', $block_content );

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
		$block_content = btstm_block_layout_markup( $block_content, count( (array) ( $block['attrs']['sliderContent'] ?? array() ) ) );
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

	return (int) ( $block['attrs']['markup'] ?? 0 ) >= 2 ? btstm_new_markup( $block_content ) : $block_content;
}

/**
 * Give a block back what WordPress removed when it was saved.
 *
 * Users without the "unfiltered_html" capability (Authors, Contributors, site admins of a
 * network) lose the settings attribute and the <style> tags. The slider then never starts and
 * the CSS is printed as text. Both are built again from the block attributes, every value
 * cleaned. The content in the database stays as it is.
 *
 * @param string $html  Block HTML.
 * @param array  $attrs Block attributes.
 * @return string
 */
function btstm_restore_block_styles( $html, $attrs ) {
	// The id is the one the editor gives every block. An id typed by hand never ends up in a selector.
	if ( false !== strpos( $html, '<style' ) || ! preg_match( '/<div id="content-([0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12})"/', $html, $found ) ) {
		return $html;
	}

	$type = WP_Block_Type_Registry::get_instance()->get_registered( 'bplugins/b-testimonial' );

	foreach ( $type ? (array) $type->attributes : array() as $key => $schema ) {
		if ( ! isset( $attrs[ $key ] ) && isset( $schema['default'] ) ) {
			$attrs[ $key ] = $schema['default'];
		}
	}

	$template = is_string( $attrs['template'] ?? '' ) ? $attrs['template'] ?? '' : '';
	$colors   = array( 'section' => $attrs['sectionBackground'] ?? '' ) + (array) ( $attrs['navColor'] ?? array() ) + (array) ( $attrs['color'][ $template ] ?? array() );
	// Not the id in the HTML: a Contributor can type the id of another block on the page.
	// :is() keeps the weight an id has.
	$own      = wp_unique_id( 'btstm-own-' );
	$scope    = ':is(#btstm-own,.' . $own . ')';
	$css      = '@ .owl-nav .owl-next:before,@ .owl-nav .owl-prev:before{color:{navigationColor};background:{navigationBackground}}'
		. '@ .owl-nav .owl-next:hover:before,@ .owl-nav .owl-prev:hover:before{color:{navigationHoverColor};background:{navigationHoverBackground}}'
		. '@ .bTestimonial h3{color:{personNameColor} !important;font-size:{nameFontSize}px !important}'
		. '@ .bTestimonial span.post{color:{designationColor} !important;font-size:{designationFontSize}px !important}'
		. '@ .bTestimonial .description p{color:{reviewContentColor} !important;font-size:{contentFontSize}px !important}'
		. '@>[id^="content-"]{background:{section}}'
		. ( btstm_block_design_css()[ $template ] ?? '' );

	foreach ( array( 'dots' => 'paginationTopMargin', 'nav' => 'navigationTopMargin' ) as $part => $key ) {
		if ( absint( $attrs[ $key ] ?? 0 ) ) {
			$css .= '@ .owl-' . $part . '{margin-top:' . absint( $attrs[ $key ] ) . 'px}';
		}
	}

	$css = preg_replace_callback(
		'/\{(\w+)\}/',
		static function ( $matches ) use ( $attrs, $colors ) {
			if ( 'FontSize' === substr( $matches[1], -8 ) ) {
				return (string) btstm_sanitize_css_length( $attrs[ $matches[1] ] ?? 15, 15 );
			}

			$color = $colors[ $matches[1] ] ?? '';

			// The section background can be a gradient.
			if ( is_string( $color ) && preg_match( '/^(repeating-)?(linear|radial|conic)-gradient\([^<>{};:]+\)$/', $color ) && safecss_filter_attr( 'background:' . $color ) === 'background:' . $color ) {
				return $color;
			}

			return btstm_sanitize_css_color( $color, '' );
		},
		str_replace( '@', $scope, $css )
	);

	// The CSS that is left as text: after the content wrapper and in front of the slides.
	$html = preg_replace( '/(<div id="content-[^>]*>)[^<]*/', '$1', $html, 1 );
	$html = preg_replace( '/>[^<>]*#block-[^<]*(?=<div id="bts\d)/', '>', $html, 1 );
	$html = preg_replace( '/(<div id="content-[^>]*>)/', '$1<style>' . $css . '</style>', $html, 1 );

	$slider = (array) ( $attrs['sliderSettings'] ?? array() );
	$slider = array_map(
		static function ( $value ) {
			return 'on' === $value ? true : ( 'off' === $value ? false : $value );
		},
		$slider
	);

	// Which values hold on phones and which from 576px on, the same way the editor saves it.
	$slider['responsive'] = array( 576 => array_filter( array_diff_key( $slider, array( 'responsive' => 1 ) ), 'is_bool' ) );

	// New blocks: one column on phones, at most two on tablets.
	if ( (int) ( $attrs['markup'] ?? 0 ) >= 2 ) {
		$columns = max( 1, absint( $slider['items'] ?? 1 ) );
		$wide    = $slider['responsive'][576];

		foreach ( array( 'nav', 'dots', 'autoplay' ) as $part ) {
			if ( 'mobile' === ( $slider[ $part ] ?? '' ) ) {
				$wide[ $part ]   = true;
				$slider[ $part ] = false;
			}
		}

		$slider['responsive'] = array(
			0   => array( 'items' => 1 ),
			576 => array( 'items' => min( 2, $columns ) ) + $wide,
			992 => array( 'items' => $columns ) + $wide,
		);
	}

	// Values that WordPress would have removed from a style attribute, see src/block/testimonial/plain.js.
	$tags = new WP_HTML_Tag_Processor( $html );

	while ( $tags->next_tag() ) {
		$extra = $tags->get_attribute( 'data-btstm-style' );

		if ( is_string( $extra ) ) {
			$tags->remove_attribute( 'data-btstm-style' );
			$tags->set_attribute( 'style', trim( $tags->get_attribute( 'style' ) . ';' . btstm_safe_block_style( $extra ), ';' ) );
		}
	}

	$html = $tags->get_updated_html();

	// The quote drawings, at the places the editor marked.
	$html = preg_replace_callback(
		'#<span class="btstm-quote btstm-quote-(\d+)((?: btstm-quote-\w+)*)"></span>#',
		static function ( $mark ) use ( $colors ) {
			$style = 'fill:' . btstm_sanitize_css_color( $colors['quoteColor'] ?? '', 'currentColor' );
			$style .= strpos( $mark[2], '-turned' ) ? ';transform:rotate(180deg)' : '';
			preg_match( '/quote-(before|after)/', $mark[2], $side );

			return btstm_quote_left( $mark[1], $style, $side[1] ?? '' );
		},
		$html
	);

	$tags = new WP_HTML_Tag_Processor( $html );

	if ( $tags->next_tag( array( 'class_name' => 'bTestimonialSettings' ) ) ) {
		$tags->add_class( $own );

		if ( null === $tags->get_attribute( 'settings' ) ) {
			$tags->set_attribute( 'settings', wp_json_encode( $slider ) );
		}
	}

	return $tags->get_updated_html();
}

/**
 * Only colours, shadows and the display value, and nothing that could load a file.
 *
 * @param string $style Value of a data-btstm-style attribute. Any author can write it.
 * @return string
 */
function btstm_safe_block_style( $style ) {
	$rules = array_filter(
		explode( ';', $style ),
		static function ( $rule ) {
			return preg_match( '/^(?:color|background|border-color|box-shadow|display):(?:[\w#%.,\s-]|(?:rgba?|hsla?|(?:repeating-)?(?:linear|radial|conic)-gradient)\(|\))+$/', $rule );
		}
	);

	return implode( ';', $rules );
}

/**
 * The CSS the block templates save next to their slides. @ is the block, {name} a colour.
 *
 * @return string[]
 */
function btstm_block_design_css() {
	return array(
		'three'     => '@ .item .bts3-top-background{background:{itemTopBoxBackgroundColor}}@ .item{background:{itemBackgroundColor}}',
		'six'       => '@ .testimonial .description:before,@ .testimonial .description:after{border-color:{contentBoxShadowColor} transparent transparent}',
		'seven'     => '@ .testimonial{background:{contentBoxColor}}@ .testimonial:before,@ .testimonial:after{border-top:40px solid {contentBoxColor}}',
		'eight'     => '@ .bts-t8 .testimonial:hover,@ .bts-t8 .testimonial:hover .testimonial-content{border-color:{footerBoxHoverBackground}}@ .testimonial .testimonial-content:after{background:{footerBoxHoverBackground}}@ .testimonial:hover .pic{background:{footerBoxHoverBackground}}@ .bts-t8 .testimonial:hover h3.title{color:{nameHoverColor} !important}@ .bts-t8 .testimonial:hover span.post{color:{designationHoverColor} !important}',
		'ten'       => '@ .testimonial .description:before{color:{quoteColor}}',
		'eleven'    => '@ .testimonial-review:before{border-top-color:{testimonialBackground}}@ .testimonial-title{color:{personNameColor}}@ .testimonial-title small{color:{designationColor}}',
		'twelve'    => '@ .testimonial{background:{testimonialBackground}}@ .testimonial-title{color:{personNameColor} !important;font-size:{nameFontSize}px !important}@ .testimonial-title small{color:{designationColor} !important;font-size:{designationFontSize}px !important}',
		'thirteen'  => '@ .testimonial .content{background:{testimonialOneBackground}}@ div.owl-item:nth-child(2n) .content{background:{testimonialTwoBackground}}@ div.owl-item:nth-child(3n + 1) .content{background:{testimonialThreeBackground}}',
		'fourteen'  => '@ .testimonial-bg.bg:before{background:{section};color:{quoteColor}}@ .testimonial-bg.bg{border-color:{testimonialBorderColor}}@ .testimonial .description:after{background:{section};border-color:{reviewContentColor}}@ .testimonial .description:before{border-color:{reviewContentColor}}',
		'fifteen'   => '@ .testimonial:before{background:{testimonialRightAndBottomBg}}',
		'sixteen'   => '@ .testimonial:after{border-bottom-color:{imageStandColor}}@ .testimonial{border-left-color:{imageStandColor}}@ .testimonial .pic{border-color:{imageStandColor}}',
		'seventeen' => '@ .testimonial{border-top-color:{middleLineColor}}@ .testimonial h3 small{color:{designationColor} !important;font-size:{designationFontSize}px !important}',
		'eighteen'  => '@ .testimonial{background:{testimonialBackground}}@ .testimonial .pic{border-color:{testimonialBackground}}',
		'nineteen'  => '@ .testimonial{border-left-color:{borderColor}}@ .testimonial:before{border-top-color:{borderColor};border-right-color:{borderColor}}@ .testimonial:after{border-bottom-color:{borderColor};border-right-color:{borderColor}}',
		'twenty'    => '@ .testimonial .description,@ .testimonial .description:before,@ .testimonial .description:after,@ .testimonial .title:before{background:{testimonialBackground}}@ .testimonial .testimonial-content:after{border-top-color:{testimonialBackground}}@ .testimonial .testimonial-profile{border-color:{testimonialBackground}}',
		'twentyone' => '@ .testimonial{background:{testimonialBackground}}@ .testimonial:before{border-bottom-color:{topLeftCornerColor};border-left-color:{section}}',
	);
}

/**
 * Put the grid, masonry or list on the element that holds the testimonials. The block saves
 * it on its outer wrapper, where it cannot make columns.
 *
 * @param string $html  Block HTML.
 * @param int    $count Number of testimonials.
 * @return string
 */
function btstm_block_layout_markup( $html, $count = 0 ) {
	$tags = new WP_HTML_Tag_Processor( $html );

	if ( ! $tags->next_tag( array( 'class_name' => 'bts-layout' ) ) || ! preg_match( '/bts-layout--(grid|masonry|list)/', (string) $tags->get_attribute( 'class' ), $layout ) ) {
		return $html;
	}

	$settings = json_decode( (string) $tags->get_attribute( 'settings' ), true );
	$columns  = max( 1, absint( $settings['items'] ?? 1 ) );

	$tags->remove_class( $layout[0] );

	// Columns of the browser split the items unevenly when there are no more items than columns.
	if ( 'bts-layout--masonry' === $layout[0] && $count && $count <= $columns ) {
		$layout[0] = 'bts-layout--grid';
	}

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
 * The quote sign of the block designs. The same drawing as in src/block/components/icon.js.
 *
 * @param int    $size  Width and height.
 * @param string $style Value of the style attribute.
 * @param string $class Class name.
 * @return string
 */
function btstm_quote_left( $size, $style, $class = '' ) {
	return sprintf(
		'<svg style="%1$s" width="%2$d" height="%2$d" viewBox="0 0 24 24" aria-hidden="true" focusable="false"%3$s><path d="M10 3 9 5.5C6.5 6.5 5 8.5 5 11h5v9H1v-9c0-4.5 3-7 9-8zM23 3l-1 2.500c-2.5 1-4 3-4 5.500h5v9h-9v-9c0-4.5 3-7 9-8z"></path></svg>',
		esc_attr( $style ),
		(int) $size,
		'' === $class ? '' : ' class="' . esc_attr( $class ) . '"'
	);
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
