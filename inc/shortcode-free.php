<?php
/**
 * BTS Shortcode Class
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Sanitize a value that will be printed inside a <style> block as a colour.
 *
 * Codestar colour fields can return hex, rgb()/rgba() or a CSS keyword, so
 * sanitize_hex_color() alone is not enough. Anything that does not match a
 * known-safe shape falls back to the default, which makes it impossible to
 * break out of the style element.
 *
 * @param mixed  $value   Raw stored value.
 * @param string $default Fallback colour.
 * @return string
 */
function btstm_sanitize_css_color( $value, $default = 'inherit' ) {
	$value = is_scalar( $value ) ? trim( (string) $value ) : '';

	if ( '' === $value ) {
		return $default;
	}

	// #fff, #ffffff, #ffffffff
	if ( preg_match( '/^#(?:[0-9a-fA-F]{3,4}|[0-9a-fA-F]{6}|[0-9a-fA-F]{8})$/', $value ) ) {
		return $value;
	}

	// rgb( 0, 0, 0 ) / rgba( 0, 0, 0, .5 )
	if ( preg_match( '/^rgba?\(\s*[0-9.]+\s*,\s*[0-9.]+\s*,\s*[0-9.]+\s*(?:,\s*[0-9.]+\s*)?\)$/', $value ) ) {
		return $value;
	}

	// Plain CSS keywords such as transparent, currentColor, red.
	if ( preg_match( '/^[a-zA-Z]+$/', $value ) ) {
		return $value;
	}

	return $default;
}

/**
 * Sanitize a numeric CSS length (printed with an explicit unit by the caller).
 *
 * @param mixed $value   Raw stored value.
 * @param int   $default Fallback.
 * @return int
 */
function btstm_sanitize_css_length( $value, $default = 0 ) {
	if ( is_scalar( $value ) && is_numeric( $value ) ) {
		return (int) $value;
	}

	return (int) $default;
}

class BTSTM_Shortcode {

	/**
	 * CSS of the shortcode being rendered. The design templates add theirs to it.
	 *
	 * @var string
	 */
	protected $css = '';

	public function __construct() {
		add_shortcode( 'b_testimonial', array( $this, 'bts_b_testimonial_shortcode_register' ) );
	}

	/**
	 * Get shortcode settings.
	 */
	public function get_option( $id, $key, $default = null, $true = false ) {
		$id   = absint( $id );
		$meta = metadata_exists( 'post', $id, 'btss_meta' ) ? get_post_meta( $id, 'btss_meta', true ) : '';

		if ( is_array( $meta ) && isset( $meta[ $key ] ) && '' !== $meta[ $key ] ) {
			if ( true === $true ) {
				return '1' === (string) $meta[ $key ];
			}

			return $meta[ $key ];
		}

		return $default;
	}

	/**
	 * Get a single testimonial field.
	 */
	public function get_testimonial( $id, $key, $default = null, $show = true ) {
		if ( true !== $show ) {
			return '';
		}

		$id   = absint( $id );
		$meta = metadata_exists( 'post', $id, 'bts_meta' ) ? get_post_meta( $id, 'bts_meta', true ) : '';

		if ( is_array( $meta ) && isset( $meta[ $key ] ) && '' !== $meta[ $key ] ) {
			$value = $meta[ $key ];

			/**
			 * Every field on this metabox stores a string, but a site upgraded from an
			 * older release - or one whose meta another plugin has written to - can hold
			 * an array here. The templates hand this straight to esc_url() and esc_html(),
			 * and on PHP 8 those throw a TypeError rather than warn, which takes the whole
			 * page down. Coerce instead.
			 */
			if ( is_array( $value ) ) {
				$value = isset( $value['url'] ) ? $value['url'] : reset( $value );
			}

			return is_scalar( $value ) ? (string) $value : $default;
		}

		return $default;
	}

	/**
	 * Truncate content and append a "read more" link.
	 *
	 * Uses mb_substr so multibyte content (Bangla, Arabic, accented Latin, emoji)
	 * is never cut in the middle of a character. substr() produced mojibake.
	 */
	// Public because the shared template helpers in inc/theme/parts.php call it.
	public function read_more( $content, $char = 100, $read_more_text = null, $atts = null ) {
		$content = is_scalar( $content ) ? (string) $content : '';
		$char    = max( 1, (int) $char );

		if ( function_exists( 'mb_substr' ) ) {
			$length = mb_strlen( $content, 'UTF-8' );
			$substr = mb_substr( $content, 0, $char, 'UTF-8' );
		} else {
			$length = strlen( $content );
			$substr = substr( $content, 0, $char );
		}

		if ( null !== $read_more_text && $length > $char ) {
			// A cut in the middle of a tag must not leak into the rest of the card.
			$substr = force_balance_tags( preg_replace( '/<[^>]*$/', '', $substr ) );

			return $substr . '... <a href="#" ' . $atts . '>' . esc_html( $read_more_text ) . '</a>';
		}

		return $substr;
	}

	/**
	 * Load the CSS of one shortcode.
	 *
	 * AJAX and REST responses have no footer to print it in, so there it goes out with
	 * the markup. That is what the Elementor preview uses.
	 *
	 * @param int $sid Shortcode id.
	 */
	protected function enqueue_css( $sid ) {
		$handle = 'btstm-shortcode-' . $sid;

		if ( ! wp_style_is( $handle, 'registered' ) ) {
			// In AJAX and REST answers the page already has the base style, and it is not registered.
			$needs = wp_style_is( 'btstm-style', 'registered' ) ? array( 'btstm-style' ) : array();
			wp_register_style( $handle, false, $needs, BTSTM_VER );
			wp_add_inline_style( $handle, $this->css );
		}

		if ( wp_doing_ajax() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
			wp_print_styles( $handle );
		} else {
			wp_enqueue_style( $handle );
		}
	}

	public function get_nav_style( $id, $key, $default = null ) {
		$id   = absint( $id );
		$meta = metadata_exists( 'post', $id, 'btss_meta' ) ? get_post_meta( $id, 'btss_meta', true ) : '';

		if ( is_array( $meta ) && isset( $meta['bts_nav_style'][ $key ] ) && '' !== $meta['bts_nav_style'][ $key ] ) {
			return btstm_sanitize_css_color( $meta['bts_nav_style'][ $key ], $default );
		}

		return btstm_sanitize_css_color( $default, 'inherit' );
	}

	public function bts_b_testimonial_shortcode_register( $atts ) {
		$atts = shortcode_atts(
			array(
				'id' => 0,
			),
			$atts,
			'b_testimonial'
		);

		$sid = absint( $atts['id'] );

		if ( ! $sid ) {
			return '';
		}

		$post = get_post( $sid );

		// 'btestimonial' is where releases before 1.2.4 kept their shortcodes.
		if ( ! $post || ! in_array( $post->post_type, array( 'btsshortcode', 'btestimonial' ), true ) ) {
			return '';
		}

		// Drafts, private and trashed shortcodes are only shown to people who can edit them.
		if ( ( 'publish' !== $post->post_status || '' !== $post->post_password ) && ! current_user_can( 'edit_post', $sid ) ) {
			return '';
		}

		// A shortcode post created through the block editor stores the whole design
		// as blocks; render those directly.
		if ( ! empty( $post->post_content ) ) {
			$blocks = parse_blocks( $post->post_content );
			$output = '';

			foreach ( $blocks as $block ) {
				if ( 'bplugins/b-testimonial' === $block['blockName'] ) {
					$output .= render_block( $block );
				}
			}

			if ( '' !== $output ) {
				return $output;
			}
		}

		// Scripts and styles: registered in assets_cpt.php, enqueued only when a
		// shortcode is actually on the page.
		wp_enqueue_script( 'btstm-script' );
		wp_enqueue_style( 'btstm-style' );
		wp_enqueue_style( 'btstm-template-style' );

		/**
		 * Layout. "slider" is the historical behaviour and stays the default; the
		 * static layouts need no JavaScript at all, so no slider is registered and
		 * the carousel classes are never printed.
		 */
		$layout = sanitize_key( (string) $this->get_option( $sid, 'bts_layout', 'slider' ) );
		$layout = in_array( $layout, array( 'slider', 'grid', 'masonry', 'list' ), true ) ? $layout : 'slider';

		if ( 'slider' === $layout ) {
			// The engine is a separate file, so a page with only static layouts on it
			// never downloads it.
			wp_enqueue_script( 'btstm-slider' );
			wp_enqueue_style( 'btstm-slider' );

			// Hand this slider's settings to the frontend script (printed in the footer).
			BTSTM::register_slider( $sid );
		} else {
			wp_enqueue_style( 'btstm-layout' );
		}

		$is_new  = btstm_is_new_shortcode( $sid );
		$limit   = (int) $this->get_option( $sid, 'bts_limit', -1 );
		$orderby = sanitize_key( $this->get_option( $sid, 'bts_orderby', 'date' ) );

		// WP_Query validates orderby itself, but an explicit list documents what the
		// settings screen can actually produce and keeps a stale value from silently
		// changing the order.
		$orderby = in_array( $orderby, array( 'menu_order', 'id', 'date', 'title', 'modified', 'rand' ), true ) ? $orderby : 'date';
		// WordPress only knows ID in capital letters. Older shortcodes keep the order by date they always had.
		$orderby = 'id' === $orderby ? ( $is_new ? 'ID' : 'date' ) : $orderby;
		$order   = strtoupper( (string) $this->get_option( $sid, 'bts_ordertype', 'DESC' ) );
		$order   = in_array( $order, array( 'ASC', 'DESC' ), true ) ? $order : 'DESC';

		$query_args = array(
			'post_type'              => 'btstestimonial',
			'post_status'            => 'publish',
			// A testimonial with a password stays off every list.
			'has_password'           => false,
			'posts_per_page'         => $limit,
			// menu_order alone ties for everything never dragged, so date breaks it.
			'orderby'                => 'menu_order' === $orderby ? array( 'menu_order' => 'ASC', 'date' => $order ) : $orderby,
			'order'                  => $order,
			'ignore_sticky_posts'    => true,
			'no_found_rows'          => true,
		);

		$select = $this->get_option( $sid, 'bts_testimonial_select', 'all' );

		if ( 'manually' === $select ) {
			$ids = array_filter( array_map( 'absint', (array) $this->get_option( $sid, 'bts_testimonials_manually', array() ) ) );

			if ( empty( $ids ) ) {
				return '';
			}

			$query_args['post__in'] = $ids;
			// In the order of the list. Older shortcodes show the newest first, as before 1.5.2.
			$query_args['orderby']  = $is_new ? 'post__in' : 'date';
			$query_args['order']    = 'DESC';
		} elseif ( 'category' === $select ) {
			$terms = array_filter( array_map( 'absint', (array) $this->get_option( $sid, 'bts_testimonial_category', array() ) ) );

			if ( ! empty( $terms ) ) {
				$query_args['tax_query'] = array(
					array(
						'taxonomy' => 'btscategory',
						'field'    => 'term_id',
						'terms'    => $terms,
					),
				);
			}
		}

		$query = new WP_Query( $query_args );

		if ( ! $query->have_posts() ) {
			return '';
		}

		// Design settings used by the template partials below. The template name
		// comes from post meta, so it is matched against a fixed whitelist rather
		// than being concatenated straight into an include path.
		$allowed_templates = array( 'one', 'two', 'three', 'four', 'five', 'six', 'seven', 'eight', 'nine', 'ten', 'eleven', 'twelve', 'thirteen', 'fourteen', 'fifteen', 'sixteen', 'seventeen', 'eighteen', 'nineteen', 'twenty', 'twentyone' );
		$template          = (string) $this->get_option( $sid, 'bts_template', 'one' );
		$template          = in_array( $template, $allowed_templates, true ) ? $template : 'one';
		$nav_position = sanitize_html_class( (string) $this->get_option( $sid, 'bts_nav_position', 'nav_bottom' ) );

		$name        = $this->get_option( $sid, 'bts_show_name', true, true );
		$picture     = $this->get_option( $sid, 'bts_show_picture', true, true );
		$designation = $this->get_option( $sid, 'bts_show_designation', true, true );
		$content     = $this->get_option( $sid, 'bts_show_content', true, true );
		$rating      = $this->get_option( $sid, 'bts_show_rating', true, true );

		$read_more = $this->get_option( $sid, 'bts_readmore_text', __( 'Read More', 'b-testimonial' ) );
		$read_less = $this->get_option( $sid, 'bts_readless_text', __( 'Read Less', 'b-testimonial' ) );
		$char      = (int) $this->get_option( $sid, 'bts_char_limit', 200 );

		// Wrapper class shared by the <style> block and the markup below.
		$class = '.bts' . $sid;
		$id    = $sid;

		/**
		 * What the templates print in place of the carousel classes. Every design
		 * stylesheet targets .bts-tN and .item, neither of which changes, so the
		 * designs render identically in all four layouts.
		 */
		// The responsive column counts drive the slider; reuse them for the static
		// layouts so one setting controls every layout.
		$columns = (array) $this->get_option(
			$sid,
			'bts_column',
			array(
				'top'    => '1',
				'right'  => '1',
				'bottom' => '1',
				'left'   => '1',
			)
		);

		// Columns of the browser split the items unevenly when there are no more items than columns.
		if ( 'masonry' === $layout && $query->post_count <= max( 1, (int) ( $columns['top'] ?? 1 ) ) ) {
			$layout = 'grid';
		}

		$layout_class = 'slider' === $layout
			? 'btstm-shortcode btstm-slider owl-carousel owl-theme'
			: 'btstm-shortcode bts-layout bts-layout--' . $layout;

		// Cards next to each other are narrow: the wide designs of new shortcodes stack their parts.
		if ( $is_new && 'list' !== $layout && (int) ( $columns['top'] ?? 1 ) > 1 ) {
			$layout_class .= ' btstm-compact';
		}

		$column_css = '';

		if ( 'slider' !== $layout ) {
			$margin = (array) $this->get_option( $sid, 'bts_margin', array( 'right' => '10' ) );
			$gap    = (int) btstm_sanitize_css_length( $margin['right'] ?? 10, 10 );

			$column_css = sprintf(
				'%1$s{--btstm-cols:%2$d;--btstm-cols-lg:%3$d;--btstm-cols-md:%4$d;--btstm-cols-sm:%5$d;--btstm-gap:%6$dpx}',
				$class,
				max( 1, (int) ( $columns['top'] ?? 1 ) ),
				max( 1, (int) ( $columns['right'] ?? 1 ) ),
				max( 1, (int) ( $columns['bottom'] ?? 1 ) ),
				max( 1, (int) ( $columns['left'] ?? 1 ) ),
				$gap
			);
		}

		$nav = array(
			'color'      => $this->get_nav_style( $sid, 'color', '#ffffff' ),
			'background' => $this->get_nav_style( $sid, 'background', '#444444' ),
			'hover'      => $this->get_nav_style( $sid, 'hover', '#ffffff' ),
			'hover_bg'   => $this->get_nav_style( $sid, 'hover_bg', '#0b81ee' ),
		);

		$this->css = $column_css . sprintf(
			'%1$s{padding:%2$dpx}'
			. '%1$s .owl-dots .owl-dot span{display:none}'
			. '%1$s .owl-nav .owl-prev:before,%1$s .owl-nav .owl-next:before{color:%3$s !important;font-size:%4$dpx !important;background:%5$s !important;padding:5px;border-radius:3px}'
			. '%1$s .owl-nav .owl-prev:hover:before,%1$s .owl-nav .owl-next:hover:before{color:%6$s !important;background:%7$s !important}',
			$class,
			btstm_sanitize_css_length( $this->get_option( $sid, 'bts_container_padding', 10 ), 10 ),
			$nav['color'],
			btstm_sanitize_css_length( $this->get_option( $sid, 'bts_nav_fontsize', 20 ), 20 ),
			$nav['background'],
			$nav['hover'],
			$nav['hover_bg']
		);

		$allowed_html = btstm_card_allowed_html();
		$filter       = '';

		/**
		 * Category filter. Built from the categories actually present in this
		 * result set, so no button ever matches nothing.
		 */
		if ( $this->get_option( $sid, 'bts_show_filter', false, true ) ) {
			$filter = btstm_filter_bar(
				btstm_filter_terms_in_query( $query ),
				'bts' . $sid,
				(string) $this->get_option( $sid, 'bts_filter_all_text', '' )
			);
		}

		ob_start();

		include BTSTM_PLUGIN_PATH . 'inc/theme/' . $template . '.php';

		$html = ob_get_clean();

		if ( $is_new ) {
			$photo = $picture ? BTSTM_PLUGIN_URL . 'assets/images/avatar.svg' : '';

			// The name of design 3 stands on the photo, so its place stays when photos are hidden.
			if ( ! $picture && 'three' === $template ) {
				$photo = 'data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7';
			}

			$html      = btstm_new_markup( $html, $photo );
			$this->css = btstm_prefix_css( $this->css );
		}

		$html = btstm_escape_brackets( $html );

		ob_start();
		$this->enqueue_css( $sid );
		$html = ob_get_clean() . $html;

		wp_reset_postdata();

		$hidden = array_keys( array_filter( compact( 'name', 'content', 'designation', 'rating' ), static function ( $shown ) {
			return ! $shown;
		} ) );

		// These designs have no stars, so their ratings are not in the structured data.
		if ( in_array( $template, array( 'nine', 'ten', 'eleven' ), true ) ) {
			$hidden[] = 'rating';
		}

		// The last part is the structured data for Google rich results.
		return $filter . $html . btstm_testimonial_schema_from_query( $query, $hidden );
	}
}

new BTSTM_Shortcode();
