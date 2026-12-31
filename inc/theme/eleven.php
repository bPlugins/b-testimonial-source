<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<?php ob_start(); ?>
    /* this is for all template */
    <?php echo esc_html( $class ); ?> .item h4 {
        color: <?php echo esc_html( btstm_sanitize_css_color( $this->get_option( $sid, 'bts_name_color_eleven', '#ffffff' ), '#ffffff' ) ) ?> !important;
    }
    <?php echo esc_html( $class ); ?> .item h4 small {
        color: <?php echo esc_html( btstm_sanitize_css_color( $this->get_option( $sid, 'bts_designation_color_eleven', '#ffffff' ), '#ffffff' ) ) ?> !important;
    }
    <?php echo esc_html( $class ); ?> .item .description p{
        color: <?php echo esc_html( btstm_sanitize_css_color( $this->get_option( $sid, 'bts_content_color_eleven', '#222222' ), '#222222' ) ) ?> !important;
        margin-bottom: 45px !important;
    }
    <?php echo esc_html( $class ); ?> .item .description p a {
        color: <?php echo esc_html( btstm_sanitize_css_color( $this->get_option( $sid, 'bts_readmore_color_eleven', '#0274be' ), '#0274be' ) ) ?> !important;
    }
    /* Extra */
    <?php echo esc_html( $class ); ?> .testimonial-review {
        background: <?php echo esc_html( btstm_sanitize_css_color( $this->get_option( $sid, 'bts_review_background_color_eleven', '#ffffff' ), '#ffffff' ) ) ?> !important;
    }
    <?php echo esc_html( $class ); ?> .testimonial-review:before {
        border-top: 12px solid <?php echo esc_html( btstm_sanitize_css_color( $this->get_option( $sid, 'bts_review_background_color_eleven', '#ffffff' ), '#ffffff' ) ) ?> !important;
    }
   
   

<?php $this->css .= ob_get_clean(); ?>
<div class="<?php echo esc_attr( $layout_class ); ?> carousel<?php echo esc_attr($id); ?> rating show_all_less equal_height_description <?php echo esc_attr($nav_position); ?> bts<?php echo esc_attr($sid); ?> bts-t11">
    <?php while($query->have_posts()): $query->the_post(); $id = get_the_ID(); $star = $this->get_testimonial($id, 'bts_ratting', null, $rating);?>
    <div class="testimonial item" data-btstm-terms="<?php echo esc_attr( btstm_item_terms( $id ) ); ?>">
        <div class="testimonial-review">
            <div class="description">
                <p class="show_all"><?php echo wp_kses_post($this->get_testimonial($id, 'bts_feedback', '', $content)); ?>
                    <a href="#" class="bts3-show-less" data-id="<?php echo esc_attr( $id ); ?>"><?php echo esc_html($read_less); ?></a>
                </p>

                <p class="show_less"><?php echo wp_kses_post($this->read_more($this->get_testimonial($id, 'bts_feedback', '', $content), $char, $read_more, 'class="bts3-show-all" data-id="'.$id.'"')); ?></p>
            </div>
        </div>
        <div class="pic">
            <img src="<?php echo esc_url($this->get_testimonial($id, 'bts_image', '', $picture)) ?>" alt="">
            <h4 class="testimonial-title"><?php echo esc_html($this->get_testimonial($id, 'bts_name', '', $name)) ?>
                <small><?php echo esc_html($this->get_testimonial($id, 'bts_designation', '', $designation)) ?></small>
            </h4>
        </div>
    </div>
<?php endwhile; wp_reset_postdata(); ?>
</div>