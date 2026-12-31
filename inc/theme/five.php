<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<?php ob_start(); ?>
    /* this is for all template */
    <?php echo esc_html( $class ); ?> .item h3 {
        color: <?php echo esc_html( btstm_sanitize_css_color( $this->get_option( $sid, 'bts_name_color_five', '#3a3a3a' ), '#3a3a3a' ) ) ?> !important;
    }
    <?php echo esc_html( $class ); ?> .item span {
        color: <?php echo esc_html( btstm_sanitize_css_color( $this->get_option( $sid, 'bts_designation_color_five', '#3a3a3a' ), '#3a3a3a' ) ) ?> !important;
    }
    <?php echo esc_html( $class ); ?> .item .description p{
        color: <?php echo esc_html( btstm_sanitize_css_color( $this->get_option( $sid, 'bts_content_color_five', '#3a3a3a' ), '#3a3a3a' ) ) ?> !important;
        margin-bottom: 45px !important;
    }
    <?php echo esc_html( $class ); ?> .item .description p a {
        color: <?php echo esc_html( btstm_sanitize_css_color( $this->get_option( $sid, 'bts_readmore_color_five', '#0274be' ), '#0274be' ) ) ?>;
    }
    /* Extra */
    <?php echo esc_html( $class ); ?> .item,
    <?php echo esc_html( $class ); ?> .item .title{
        border: 1px solid <?php echo esc_html( btstm_sanitize_css_color( $this->get_option( $sid, 'bts_testimonial_color_five', '#ea816b' ), '#ea816b' ) ) ?> !important;
    }
    <?php echo esc_html( $class ); ?> .item .pic {
        border: 5px solid <?php echo esc_html( btstm_sanitize_css_color( $this->get_option( $sid, 'bts_img_border_color_five', '#c7373c' ), '#c7373c' ) ) ?> !important;
    }
    <?php echo esc_html( $class ); ?> .item .description:before {
        color: <?php echo esc_html( btstm_sanitize_css_color( $this->get_option( $sid, 'bts_quote_color_five', '#d7d7d7' ), '#d7d7d7' ) ) ?> !important;
    }
<?php $this->css .= ob_get_clean(); ?>
<div class="<?php echo esc_attr( $layout_class ); ?> carousel<?php echo esc_attr($id); ?> <?php echo esc_attr($nav_position); ?> equal_height_description_40 show_all_less bts<?php echo esc_attr($sid); ?> bts-t5">
    <?php while($query->have_posts()): $query->the_post(); $id = get_the_ID(); $star = $this->get_testimonial($id, 'bts_ratting', null, $rating);?>
    <div class="testimonial item" data-btstm-terms="<?php echo esc_attr( btstm_item_terms( $id ) ); ?>">
        <div class="pic">
            <img src="<?php echo esc_url($this->get_testimonial($id, 'bts_image', '', $picture)) ?>" alt="">
        </div>
        <div class="description">
            <p class="show_all"><?php echo wp_kses_post($this->get_testimonial($id, 'bts_feedback', '', $content)); ?><a href="#" class="bts3-show-less" data-id="<?php echo esc_attr( $id ); ?>"><?php echo esc_html($read_less); ?></a></p>

            <p class="show_less"><?php echo wp_kses_post($this->read_more($this->get_testimonial($id, 'bts_feedback', '', $content), $char, $read_more, 'class="bts3-show-all" data-id="'.$id.'"')); ?></p>
            <div class="testimonial-rating">
                <ul class="d-flex">
                    <?php if ( $star ) { echo wp_kses( btstm_stars_markup( $star ), btstm_star_allowed_html() ); } ?>
                </ul>
            </div>
        </div>
        <h3 class="title"><?php echo esc_html($this->get_testimonial($id, 'bts_name', '', $name)) ?>
            <span class="post"> - <?php echo esc_html($this->get_testimonial($id, 'bts_designation', '', $designation)) ?></span>
        </h3>
    </div>
<?php endwhile; wp_reset_postdata(); ?>
</div>