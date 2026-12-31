<?php
/**
 * Design 7.
 *
 * Ported from src/block/testimonial/template/seven.js, so the shortcode and the block
 * emit the same DOM and one entry in template.style.css serves both. Generated once
 * from that source - see the note in readme.md before editing by hand.
 *
 * @package b-testimonial
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$v_name_color = btstm_sanitize_css_color( $this->get_option( $sid, 'bts_name_color_seven', '#222222' ), '#222222' );
$v_designation_color = btstm_sanitize_css_color( $this->get_option( $sid, 'bts_designation_color_seven', '#222222' ), '#222222' );
$v_content_color = btstm_sanitize_css_color( $this->get_option( $sid, 'bts_content_color_seven', '#222222' ), '#222222' );
$v_readmore_color = btstm_sanitize_css_color( $this->get_option( $sid, 'bts_readmore_color_seven', '#0274be' ), '#0274be' );
$v_box = btstm_sanitize_css_color( $this->get_option( $sid, 'bts_content_box_color_seven', '#ffffff' ), '#ffffff' );
?>
<?php ob_start(); ?>
<?php echo esc_html( $class ); ?> .item h3, <?php echo esc_html( $class ); ?> .item .title { color: <?php echo esc_html( $v_name_color ); ?> !important; }
<?php echo esc_html( $class ); ?> .item .post, <?php echo esc_html( $class ); ?> .item h4 { color: <?php echo esc_html( $v_designation_color ); ?> !important; }
<?php echo esc_html( $class ); ?> .item .description p { color: <?php echo esc_html( $v_content_color ); ?> !important; }
<?php echo esc_html( $class ); ?> .item .description p a { color: <?php echo esc_html( $v_readmore_color ); ?> !important; }
<?php echo esc_html( $class ); ?> .testimonial { background: <?php echo esc_html( $v_box ); ?>; }
<?php echo esc_html( $class ); ?> .testimonial:before, <?php echo esc_html( $class ); ?> .testimonial:after { border-top: 40px solid <?php echo esc_html( $v_box ); ?>; }
<?php $this->css .= ob_get_clean(); ?>
<div class="<?php echo esc_attr( $layout_class ); ?> carousel<?php echo esc_attr( $id ); ?> show_all_less <?php echo esc_attr( $nav_position ); ?> bts<?php echo esc_attr( $sid ); ?> bts-t7">
	<?php
	while ( $query->have_posts() ) :
		$query->the_post();
		$id   = get_the_ID();
		$star = $this->get_testimonial( $id, 'bts_ratting', null, $rating );
		?>
	<div class="testimonial item" data-btstm-terms="<?php echo esc_attr( btstm_item_terms( $id ) ); ?>">
		<?php
		echo '<span class="icon fa fa-quote-left"></span>';
		echo '<div class="description">';
		echo wp_kses( btstm_tpl_content(
			$this,
			$id,
			$this->get_testimonial( $id, 'bts_feedback', '', $content ),
			array( 'char' => $char, 'read_more' => $read_more, 'read_less' => $read_less, 'parent_class' => 'nothing' )
		), $allowed_html );
		if ( $star ) { echo wp_kses( btstm_tpl_rating( $star ), $allowed_html ); }
		echo '</div>';
		echo '<div class="testimonial-content">';
		echo wp_kses( btstm_tpl_image( $this->get_testimonial( $id, 'bts_image', '', $picture ), array( 'img_style' => array( 'position' => 'relative', 'height' => '90px' ) ) ), $allowed_html );
		echo wp_kses( btstm_tpl_name( $this->get_testimonial( $id, 'bts_name', '', $name ) ), $allowed_html );
		echo wp_kses( btstm_tpl_designation( $this->get_testimonial( $id, 'bts_designation', '', $designation ) ), $allowed_html );
		echo '</div>';
		?>
	</div>
	<?php endwhile; wp_reset_postdata(); ?>
</div>
