<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<?php ob_start(); ?>
    <?php echo esc_html( $class ); ?> {
        background : <?php echo esc_html( btstm_sanitize_css_color( $this->get_option( $sid, 'bts_bg_color_one', 'transparent' ), 'transparent' ) ) ?>
    }
    <?php echo esc_html( $class ); ?> .item h3 {
        color: <?php echo esc_html( btstm_sanitize_css_color( $this->get_option( $sid, 'bts_name_color_one', '#3a3a3a' ), '#3a3a3a' ) ) ?>;
    }
    <?php echo esc_html( $class ); ?> .item h4 {
        color: <?php echo esc_html( btstm_sanitize_css_color( $this->get_option( $sid, 'bts_designation_color_one', '#3a3a3a' ), '#3a3a3a' ) ) ?>;
    }
    <?php echo esc_html( $class ); ?> .item .description p{
        color: <?php echo esc_html( btstm_sanitize_css_color( $this->get_option( $sid, 'bts_content_color_one', '#3a3a3a' ), '#3a3a3a' ) ) ?>;
    }
    <?php echo esc_html( $class ); ?> .item .description p a {
        color: <?php echo esc_html( btstm_sanitize_css_color( $this->get_option( $sid, 'bts_readmore_color_one', '#0274be' ), '#0274be' ) ) ?>;
    }
<?php $this->css .= ob_get_clean(); ?>
<div class="<?php echo esc_attr( $layout_class ); ?> carousel<?php echo esc_attr($id); ?> show_all_less <?php echo esc_attr($nav_position); ?> bts<?php echo esc_attr($sid) ?> bts-t1">
    <?php
    // This design got its stars in 1.5.0. A shortcode saved before that, so without a
    // layout, keeps the look it had.
    $rating = $rating && null !== $this->get_option( $sid, 'bts_layout' );
    ?>
    <?php while($query->have_posts()): $query->the_post(); ?>
    <?php $id = get_the_ID(); $star = $this->get_testimonial($id, 'bts_ratting', null, $rating); ?>
    <div class="item" data-btstm-terms="<?php echo esc_attr( btstm_item_terms( $id ) ); ?>">
        <img src="<?php echo esc_url($this->get_testimonial($id, 'bts_image', '', $picture)) ?>" alt="">
        <h3><?php echo esc_html($this->get_testimonial($id, 'bts_name', '', $name)) ?></h3>
        <h4><?php echo esc_html($this->get_testimonial($id, 'bts_designation', '', $designation)) ?></h4>
        <?php if ( $star ) : ?>
        <div class="testimonial-rating bTestimonialRating">
            <ul class="d-flex"><?php echo wp_kses( btstm_stars_markup( $star ), btstm_star_allowed_html() ); ?></ul>
        </div>
        <?php endif; ?>
        <div class="description">
            <p class="show_all"><?php echo wp_kses_post($this->get_testimonial($id, 'bts_feedback', '', $content)); ?><a href="#" class="bts3-show-less" data-id="<?php echo esc_attr( $id ); ?>"><?php echo esc_html($read_less); ?></a></p>

            <p class="show_less"><?php echo wp_kses_post($this->read_more($this->get_testimonial($id, 'bts_feedback', '', $content), $char, $read_more, 'class="bts3-show-all" data-id="'.$id.'"')); ?></p>
        </div>
    </div>    
<?php endwhile; wp_reset_postdata(); ?>
</div>
