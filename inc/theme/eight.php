<?php
/**
 * Design 8.
 *
 * Ported from src/block/testimonial/template/eight.js, so the shortcode and the block
 * emit the same DOM and one entry in template.style.css serves both. Generated once
 * from that source - see the note in readme.md before editing by hand.
 *
 * @package b-testimonial
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$v_name_color = btstm_sanitize_css_color( $this->get_option( $sid, 'bts_name_color_eight', '#3d3d3d' ), '#3d3d3d' );
$v_designation_color = btstm_sanitize_css_color( $this->get_option( $sid, 'bts_designation_color_eight', '#eabd44' ), '#eabd44' );
$v_content_color = btstm_sanitize_css_color( $this->get_option( $sid, 'bts_content_color_eight', '#222222' ), '#222222' );
$v_readmore_color = btstm_sanitize_css_color( $this->get_option( $sid, 'bts_readmore_color_eight', '#0274be' ), '#0274be' );
$v_hover_bg = btstm_sanitize_css_color( $this->get_option( $sid, 'bts_footer_hover_background_eight', '#1d3033' ), '#1d3033' );
$v_name_hover = btstm_sanitize_css_color( $this->get_option( $sid, 'bts_name_hover_color_eight', '#ffffff' ), '#ffffff' );
$v_desig_hover = btstm_sanitize_css_color( $this->get_option( $sid, 'bts_designation_hover_color_eight', '#ffffff' ), '#ffffff' );
?>
<?php ob_start(); ?>
<?php echo esc_html( $class ); ?> .item h3, <?php echo esc_html( $class ); ?> .item .title { color: <?php echo esc_html( $v_name_color ); ?> !important; }
<?php echo esc_html( $class ); ?> .item .post, <?php echo esc_html( $class ); ?> .item h4 { color: <?php echo esc_html( $v_designation_color ); ?> !important; }
<?php echo esc_html( $class ); ?> .item .description p { color: <?php echo esc_html( $v_content_color ); ?> !important; }
<?php echo esc_html( $class ); ?> .item .description p a { color: <?php echo esc_html( $v_readmore_color ); ?> !important; }
<?php echo esc_html( $class ); ?> .testimonial:hover, <?php echo esc_html( $class ); ?> .testimonial:hover .testimonial-content { border-color: <?php echo esc_html( $v_hover_bg ); ?>; }
<?php echo esc_html( $class ); ?> .testimonial .testimonial-content:after { background: <?php echo esc_html( $v_hover_bg ); ?>; }
<?php echo esc_html( $class ); ?> .testimonial:hover .pic { background: <?php echo esc_html( $v_hover_bg ); ?>; }
<?php echo esc_html( $class ); ?> .testimonial:hover h3.title { color: <?php echo esc_html( $v_name_hover ); ?> !important; }
<?php echo esc_html( $class ); ?> .testimonial:hover span.post { color: <?php echo esc_html( $v_desig_hover ); ?> !important; }
<?php $this->css .= ob_get_clean(); ?>
<div class="<?php echo esc_attr( $layout_class ); ?> carousel<?php echo esc_attr( $id ); ?> show_all_less <?php echo esc_attr( $nav_position ); ?> bts<?php echo esc_attr( $sid ); ?> bts-t8">
	<?php
	while ( $query->have_posts() ) :
		$query->the_post();
		$id   = get_the_ID();
		$star = $this->get_testimonial( $id, 'bts_ratting', null, $rating );
		?>
	<div class="testimonial item" data-btstm-terms="<?php echo esc_attr( btstm_item_terms( $id ) ); ?>">
		<?php
		echo wp_kses( btstm_tpl_image( $this->get_testimonial( $id, 'bts_image', '', $picture ), array( 'wrap_style' => array( 'position' => 'absolute' ), 'img_style' => array( 'height' => 'auto' ) ) ), $allowed_html );
		echo wp_kses( btstm_tpl_content(
			$this,
			$id,
			$this->get_testimonial( $id, 'bts_feedback', '', $content ),
			array( 'char' => $char, 'read_more' => $read_more, 'read_less' => $read_less, 'parent_class' => 'description' )
		), $allowed_html );
		echo '<div class="testimonial-content">';
		echo '<div class="testimonial-profile">';
		echo wp_kses( btstm_tpl_name( $this->get_testimonial( $id, 'bts_name', '', $name ) ), $allowed_html );
		echo wp_kses( btstm_tpl_designation( $this->get_testimonial( $id, 'bts_designation', '', $designation ) ), $allowed_html );
		echo '</div>';
		if ( $star ) { echo wp_kses( btstm_tpl_rating( $star, array( 'style' => array( 'margin-left' => 'auto' ) ) ), $allowed_html ); }
		echo '</div>';
		?>
	</div>
	<?php endwhile; wp_reset_postdata(); ?>
</div>
