<?php
/**
 * Design 16.
 *
 * Ported from src/block/testimonial/template/sixteen.js, so the shortcode and the block
 * emit the same DOM and one entry in template.style.css serves both. Generated once
 * from that source - see the note in readme.md before editing by hand.
 *
 * @package b-testimonial
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$v_name_color = btstm_sanitize_css_color( $this->get_option( $sid, 'bts_name_color_sixteen', '#3a3a3a' ), '#3a3a3a' );
$v_designation_color = btstm_sanitize_css_color( $this->get_option( $sid, 'bts_designation_color_sixteen', '#3a3a3a' ), '#3a3a3a' );
$v_content_color = btstm_sanitize_css_color( $this->get_option( $sid, 'bts_content_color_sixteen', '#3a3a3a' ), '#3a3a3a' );
$v_readmore_color = btstm_sanitize_css_color( $this->get_option( $sid, 'bts_readmore_color_sixteen', '#0274be' ), '#0274be' );
$v_stand = btstm_sanitize_css_color( $this->get_option( $sid, 'bts_image_stand_color_sixteen', '#ea816b' ), '#ea816b' );
?>
<?php ob_start(); ?>
<?php echo esc_html( $class ); ?> .item h3, <?php echo esc_html( $class ); ?> .item .title { color: <?php echo esc_html( $v_name_color ); ?> !important; }
<?php echo esc_html( $class ); ?> .item .post, <?php echo esc_html( $class ); ?> .item h4 { color: <?php echo esc_html( $v_designation_color ); ?> !important; }
<?php echo esc_html( $class ); ?> .item .description p { color: <?php echo esc_html( $v_content_color ); ?> !important; }
<?php echo esc_html( $class ); ?> .item .description p a { color: <?php echo esc_html( $v_readmore_color ); ?> !important; }
<?php echo esc_html( $class ); ?> .testimonial .pic:after { background: <?php echo esc_html( $v_stand ); ?>; }
<?php $this->css .= ob_get_clean(); ?>
<div class="<?php echo esc_attr( $layout_class ); ?> carousel<?php echo esc_attr( $id ); ?> show_all_less <?php echo esc_attr( $nav_position ); ?> bts<?php echo esc_attr( $sid ); ?> bts-t16">
	<?php
	while ( $query->have_posts() ) :
		$query->the_post();
		$id   = get_the_ID();
		$star = $this->get_testimonial( $id, 'bts_ratting', null, $rating );
		?>
	<div class="testimonial item" data-btstm-terms="<?php echo esc_attr( btstm_item_terms( $id ) ); ?>">
		<?php
		echo wp_kses( btstm_tpl_image( $this->get_testimonial( $id, 'bts_image', '', $picture ), array( 'wrap_style' => array( 'position' => 'absolute' ),  ) ), $allowed_html );
		echo wp_kses( btstm_tpl_name( $this->get_testimonial( $id, 'bts_name', '', $name ) ), $allowed_html );
		echo wp_kses( btstm_tpl_designation( $this->get_testimonial( $id, 'bts_designation', '', $designation ) ), $allowed_html );
		echo wp_kses( btstm_tpl_content(
			$this,
			$id,
			$this->get_testimonial( $id, 'bts_feedback', '', $content ),
			array( 'char' => $char, 'read_more' => $read_more, 'read_less' => $read_less, 'parent_class' => 'description' )
		), $allowed_html );
		if ( $star ) { echo wp_kses( btstm_tpl_rating( $star ), $allowed_html ); }
		?>
	</div>
	<?php endwhile; wp_reset_postdata(); ?>
</div>
