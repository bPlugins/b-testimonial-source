<?php
/**
 * Design 10.
 *
 * Ported from src/block/testimonial/template/ten.js, so the shortcode and the block
 * emit the same DOM and one entry in template.style.css serves both. Generated once
 * from that source - see the note in readme.md before editing by hand.
 *
 * @package b-testimonial
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$v_name_color = btstm_sanitize_css_color( $this->get_option( $sid, 'bts_name_color_ten', '#4a5184' ), '#4a5184' );
$v_designation_color = btstm_sanitize_css_color( $this->get_option( $sid, 'bts_designation_color_ten', '#4a5184' ), '#4a5184' );
$v_content_color = btstm_sanitize_css_color( $this->get_option( $sid, 'bts_content_color_ten', '#4a5184' ), '#4a5184' );
$v_readmore_color = btstm_sanitize_css_color( $this->get_option( $sid, 'bts_readmore_color_ten', '#0274be' ), '#0274be' );
$v_edge = btstm_sanitize_css_color( $this->get_option( $sid, 'bts_edge_color_ten', '#4a5184' ), '#4a5184' );
$v_quote = btstm_sanitize_css_color( $this->get_option( $sid, 'bts_quote_color_ten', '#d7d7d7' ), '#d7d7d7' );
$v_bg = btstm_sanitize_css_color( $this->get_option( $sid, 'bts_background_ten', '#ffffff' ), '#ffffff' );
?>
<?php ob_start(); ?>
<?php echo esc_html( $class ); ?> .item h3, <?php echo esc_html( $class ); ?> .item .title { color: <?php echo esc_html( $v_name_color ); ?> !important; }
<?php echo esc_html( $class ); ?> .item .post, <?php echo esc_html( $class ); ?> .item h4 { color: <?php echo esc_html( $v_designation_color ); ?> !important; }
<?php echo esc_html( $class ); ?> .item .description p { color: <?php echo esc_html( $v_content_color ); ?> !important; }
<?php echo esc_html( $class ); ?> .item .description p a { color: <?php echo esc_html( $v_readmore_color ); ?> !important; }
<?php echo esc_html( $class ); ?> .testimonial .description:before { color: <?php echo esc_html( $v_quote ); ?>; }
<?php $this->css .= ob_get_clean(); ?>
<div class="<?php echo esc_attr( $layout_class ); ?> carousel<?php echo esc_attr( $id ); ?> show_all_less <?php echo esc_attr( $nav_position ); ?> bts<?php echo esc_attr( $sid ); ?> bts-t10">
	<?php
	while ( $query->have_posts() ) :
		$query->the_post();
		$id   = get_the_ID();
		$star = $this->get_testimonial( $id, 'bts_ratting', null, $rating );
		?>
	<div class="testimonial item" style="<?php echo esc_attr( btstm_tpl_style( array( 'box-shadow' => '8px 4px 0 0 ' . $v_edge, 'background' => $v_bg ) ) ); ?>" data-btstm-terms="<?php echo esc_attr( btstm_item_terms( $id ) ); ?>">
		<?php
		echo wp_kses( btstm_tpl_image( $this->get_testimonial( $id, 'bts_image', '', $picture ), array( 'wrap_style' => array( 'position' => 'absolute', 'border-color' => $v_edge ), 'img_style' => array( 'object-fit' => 'cover', 'height' => '110px' ) ) ), $allowed_html );
		echo wp_kses( btstm_tpl_content(
			$this,
			$id,
			$this->get_testimonial( $id, 'bts_feedback', '', $content ),
			array( 'char' => $char, 'read_more' => $read_more, 'read_less' => $read_less, 'parent_class' => 'description' )
		), $allowed_html );
		echo '<div class="testimonial-profile">';
		echo wp_kses( btstm_tpl_name( $this->get_testimonial( $id, 'bts_name', '', $name ) ), $allowed_html );
		echo ' - ';
		echo wp_kses( btstm_tpl_designation( $this->get_testimonial( $id, 'bts_designation', '', $designation ) ), $allowed_html );
		echo '</div>';
		?>
	</div>
	<?php endwhile; wp_reset_postdata(); ?>
</div>
