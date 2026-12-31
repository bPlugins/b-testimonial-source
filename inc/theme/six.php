<?php
/**
 * Design 6 - photo, profile, then a coloured content box with a pointer.
 *
 * Ported from src/block/testimonial/template/six.js so the shortcode and the block
 * produce the same DOM for this design.
 *
 * @package b-testimonial
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$box    = btstm_sanitize_css_color( $this->get_option( $sid, 'bts_content_box_color_six', '#1F487E' ), '#1F487E' );
$shadow = btstm_sanitize_css_color( $this->get_option( $sid, 'bts_content_box_shadow_color_six', '#5D7AA7' ), '#5D7AA7' );
?>
<?php ob_start(); ?>
<?php echo esc_html( $class ); ?> .item h3 { color: <?php echo esc_html( btstm_sanitize_css_color( $this->get_option( $sid, 'bts_name_color_six', '#3a3a3a' ), '#3a3a3a' ) ); ?> !important; }
<?php echo esc_html( $class ); ?> .item .post { color: <?php echo esc_html( btstm_sanitize_css_color( $this->get_option( $sid, 'bts_designation_color_six', '#5d7aa7' ), '#5d7aa7' ) ); ?> !important; }
<?php echo esc_html( $class ); ?> .item .description p { color: <?php echo esc_html( btstm_sanitize_css_color( $this->get_option( $sid, 'bts_content_color_six', '#ffffff' ), '#ffffff' ) ); ?> !important; }
<?php echo esc_html( $class ); ?> .testimonial .description:before,
<?php echo esc_html( $class ); ?> .testimonial .description:after { border-color: <?php echo esc_html( $shadow ); ?> transparent transparent; }
<?php $this->css .= ob_get_clean(); ?>
<div class="<?php echo esc_attr( $layout_class ); ?> carousel<?php echo esc_attr( $id ); ?> show_all_less <?php echo esc_attr( $nav_position ); ?> bts<?php echo esc_attr( $sid ); ?> bts-t6">
	<?php
	while ( $query->have_posts() ) :
		$query->the_post();
		$id   = get_the_ID();
		$star = $this->get_testimonial( $id, 'bts_ratting', null, $rating );
		?>
	<div class="testimonial item" data-btstm-terms="<?php echo esc_attr( btstm_item_terms( $id ) ); ?>">
		<?php
		echo wp_kses( btstm_tpl_image( $this->get_testimonial( $id, 'bts_image', '', $picture ) ), $allowed_html );
		?>
		<div class="testimonial-profile">
			<?php
			echo wp_kses( btstm_tpl_name( $this->get_testimonial( $id, 'bts_name', '', $name ) ), $allowed_html );
			echo wp_kses( btstm_tpl_designation( $this->get_testimonial( $id, 'bts_designation', '', $designation ) ), $allowed_html );
			?>
		</div>
		<div class="description" style="<?php echo esc_attr( btstm_tpl_style( array( 'background' => $box ) ) ); ?>">
			<?php
			echo wp_kses( btstm_tpl_content(
				$this,
				$id,
				$this->get_testimonial( $id, 'bts_feedback', '', $content ),
				array(
					'char'         => $char,
					'read_more'    => $read_more,
					'read_less'    => $read_less,
					'parent_class' => '',
				)
			), $allowed_html );

			if ( $star ) {
				echo wp_kses( btstm_tpl_rating( $star, array( 'ul_style' => array( 'margin' => '0 auto' ) ) ), $allowed_html );
			}
			?>
		</div>
	</div>
	<?php endwhile; wp_reset_postdata(); ?>
</div>
