<?php
/**
 * Fixes that would change the look of existing pages, so they only apply to new content.
 *
 * A shortcode made on the "Add New" screen from 1.5.2 on has the meta _btstm_since. A new
 * block has the attribute "markup": 2. Everything older has neither and stays as it was.
 *
 * @package b-testimonial
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class names without the plugin's prefix. Old content keeps them, new content prints them
 * with "btstm-" in front. The stylesheets hold both.
 */
const BTSTM_GENERAL_NAMES = 'after|before|bg|client-image|client-info|content|contentFullWidth|d-flex|description|equal_height(?:_description(?:_\d+)?|_item)?|footer|icon|item|left|name|nav_bottom|nav_middle|noClass|nothing|noting|pic|post|rating|reviewtitle|right|show_all_less|show_all|show_less|testimonial(?:-(?:bg|content|pic|prof|profile|rating|review|text|title))?|title';

/**
 * Mark a shortcode when its "Add New" screen opens. Imported and copied ones do not start as
 * an auto-draft, they bring their own meta along.
 */
add_action(
	'save_post_btsshortcode',
	static function ( $post_id, $post, $update ) {
		if ( ! $update && 'auto-draft' === $post->post_status ) {
			update_post_meta( $post_id, '_btstm_since', BTSTM_VER );
		}
	},
	10,
	3
);

/**
 * Whether a shortcode was made with 1.5.2 or later.
 *
 * @param int $id Shortcode id.
 * @return bool
 */
function btstm_is_new_shortcode( $id ) {
	return '' !== (string) get_post_meta( absint( $id ), '_btstm_since', true );
}

/**
 * Put the prefix in front of the general names in CSS.
 *
 * @param string $css CSS.
 * @return string
 */
function btstm_prefix_css( $css ) {
	return preg_replace( '/\.(' . BTSTM_GENERAL_NAMES . ')(?![\w-])/', '.btstm-$1', $css );
}

/**
 * Finish the HTML of new content: prefixed names, the quote sign of design 7 and a picture where the photo is missing.
 *
 * @param string $html  HTML of a shortcode or a block.
 * @param string $photo Address of the picture for testimonials without a photo, or '' for none.
 * @return string
 */
function btstm_new_markup( $html, $photo = '' ) {
	$html = '' === $photo
		? preg_replace( '/<img\b[^>]*\ssrc=""[^>]*>/', '', $html )
		: preg_replace( '/(<img\b[^>]*\ssrc=")(?=")/', '${1}' . esc_attr( $photo ), $html );
	$html = str_replace( '<span class="icon fa fa-quote-left"></span>', '<span class="icon">' . btstm_quote_left( 80, 'fill:currentColor' ) . '</span>', $html );
	// No dash after the name when the designation is empty or hidden (design 5 and 14).
	$html = preg_replace(
		array(
			'#\s-\s(<span><span class="post"></span></span>)#',
			'#(<span class="post">)\s*-\s*(</span>)#',
			'#<span class="bts-sep">\s*-\s*</span>(\s*<span><span class="post"[^>]*></span></span>)#',
		),
		array( '$1', '$1$2', '$1' ),
		$html
	);
	$html = preg_replace_callback(
		'#(<style\b[^>]*>)(.*?)(</style>)#s',
		static function ( $style ) {
			return $style[1] . btstm_prefix_css( $style[2] ) . $style[3];
		},
		$html
	);

	$tags = new WP_HTML_Tag_Processor( $html );

	while ( $tags->next_tag() ) {
		$class = $tags->get_attribute( 'class' );

		if ( is_string( $class ) ) {
			$new = preg_replace( '/(?<!\S)(' . BTSTM_GENERAL_NAMES . ')(?!\S)/', 'btstm-$1', $class );

			if ( $new !== $class ) {
				$tags->set_attribute( 'class', $new );
			}
		}
	}

	return $tags->get_updated_html();
}
