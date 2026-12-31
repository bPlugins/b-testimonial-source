<?php
/**
 * Design 14.
 *
 * Ported from src/block/testimonial/template/fourteen.js, so the shortcode and the block
 * emit the same DOM and one entry in template.style.css serves both. Generated once
 * from that source - see the note in readme.md before editing by hand.
 *
 * @package b-testimonial
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$v_name_color = btstm_sanitize_css_color( $this->get_option( $sid, 'bts_name_color_fourteen', '#848484' ), '#848484' );
$v_designation_color = btstm_sanitize_css_color( $this->get_option( $sid, 'bts_designation_color_fourteen', '#848484' ), '#848484' );
$v_content_color = btstm_sanitize_css_color( $this->get_option( $sid, 'bts_content_color_fourteen', '#848484' ), '#848484' );
$v_readmore_color = btstm_sanitize_css_color( $this->get_option( $sid, 'bts_readmore_color_fourteen', '#0274be' ), '#0274be' );
$v_quote = btstm_sanitize_css_color( $this->get_option( $sid, 'bts_quote_color_fourteen', '#d7d7d7' ), '#d7d7d7' );
$v_border = btstm_sanitize_css_color( $this->get_option( $sid, 'bts_border_color_fourteen', '#ea816b' ), '#ea816b' );
?>
<?php ob_start(); ?>
<?php echo esc_html( $class ); ?> .item h3, <?php echo esc_html( $class ); ?> .item .title { color: <?php echo esc_html( $v_name_color ); ?> !important; }
<?php echo esc_html( $class ); ?> .item .post, <?php echo esc_html( $class ); ?> .item h4 { color: <?php echo esc_html( $v_designation_color ); ?> !important; }
<?php echo esc_html( $class ); ?> .item .description p { color: <?php echo esc_html( $v_content_color ); ?> !important; }
<?php echo esc_html( $class ); ?> .item .description p a { color: <?php echo esc_html( $v_readmore_color ); ?> !important; }
<?php echo esc_html( $class ); ?> .testimonial .description:before { color: <?php echo esc_html( $v_quote ); ?>; }
<?php echo esc_html( $class ); ?> .testimonial { border-color: <?php echo esc_html( $v_border ); ?>; }
<?php $this->css .= ob_get_clean(); ?>
<div class="btstm-section testimonial-bg bg">
<div class="<?php echo esc_attr( $layout_class ); ?> carousel<?php echo esc_attr( $id ); ?> show_all_less <?php echo esc_attr( $nav_position ); ?> bts<?php echo esc_attr( $sid ); ?> bts-t14">
	<?php
	while ( $query->have_posts() ) :
		$query->the_post();
		$id   = get_the_ID();
		$star = $this->get_testimonial( $id, 'bts_ratting', null, $rating );
		?>
	<div class="testimonial item" data-btstm-terms="<?php echo esc_attr( btstm_item_terms( $id ) ); ?>">
		<?php
		echo wp_kses( btstm_tpl_content(
			$this,
			$id,
			$this->get_testimonial( $id, 'bts_feedback', '', $content ),
			array( 'char' => $char, 'read_more' => $read_more, 'read_less' => $read_less, 'parent_class' => 'description' )
		), $allowed_html );
		echo wp_kses( btstm_tpl_image( $this->get_testimonial( $id, 'bts_image', '', $picture ) ), $allowed_html );
		echo wp_kses( btstm_tpl_name( $this->get_testimonial( $id, 'bts_name', '', $name ) ), $allowed_html );
		echo '<span class="bts-sep"> - </span>';
		echo wp_kses( btstm_tpl_designation( $this->get_testimonial( $id, 'bts_designation', '', $designation ) ), $allowed_html );
		if ( $star ) { echo wp_kses( btstm_tpl_rating( $star ), $allowed_html ); }
		?>
	</div>
	<?php endwhile; wp_reset_postdata(); ?>
</div>
</div>
