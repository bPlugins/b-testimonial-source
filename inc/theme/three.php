<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<?php ob_start(); ?>
    <?php echo esc_html( $class ); ?> .item .bts3-top-background {
        background : <?php echo esc_html( btstm_sanitize_css_color( $this->get_option( $sid, 'bts_topbox_bg_color_three', '#E3057B' ), '#E3057B' ) ) ?> !important;
    }
    <?php echo esc_html( $class ); ?> .item {
        background : <?php echo esc_html( btstm_sanitize_css_color( $this->get_option( $sid, 'bts_bg_color_three', 'transparent' ), 'transparent' ) ) ?> !important;
    }
    <?php echo esc_html( $class ); ?> .item h3 {
        color: <?php echo esc_html( btstm_sanitize_css_color( $this->get_option( $sid, 'bts_name_color_three', '#3a3a3a' ), '#3a3a3a' ) ) ?>;
    }
    <?php echo esc_html( $class ); ?> .item h4 {
        color: <?php echo esc_html( btstm_sanitize_css_color( $this->get_option( $sid, 'bts_designation_color_three', '#3a3a3a' ), '#3a3a3a' ) ) ?> !important;
    }
    <?php echo esc_html( $class ); ?> .item .description p{
        color: <?php echo esc_html( btstm_sanitize_css_color( $this->get_option( $sid, 'bts_content_color_three', '#3a3a3a' ), '#3a3a3a' ) ) ?> !important;
    }
    <?php echo esc_html( $class ); ?> .item .description p a {
        color: <?php echo esc_html( btstm_sanitize_css_color( $this->get_option( $sid, 'bts_readmore_color_three', '#0274be' ), '#0274be' ) ) ?>;
        display: block;
    }
<?php $this->css .= ob_get_clean(); ?>
<div class="<?php echo esc_attr( $layout_class ); ?> carousel<?php echo esc_attr($id); ?> <?php echo esc_attr($nav_position); ?> bts<?php echo esc_attr($sid); ?> bts-t3">
    <?php while($query->have_posts()): $query->the_post(); ?>
    <?php $id = get_the_ID(); $star = $this->get_testimonial($id, 'bts_ratting', null, $rating); ?>

    <div class="item" data-btstm-terms="<?php echo esc_attr( btstm_item_terms( $id ) ); ?>">
        <div class="bts3-top-background"></div>
        <div class="client-image">
            <img src="<?php echo esc_url($this->get_testimonial($id, 'bts_image', '', $picture)) ?>" alt="">
        </div>
        <div class="client-info">
            <h3><?php echo esc_html($this->get_testimonial($id, 'bts_name', '', $name)) ?></h3>
            <div class="testimonial-rating">
                <ul class="d-flex">
                    <?php if ( $star ) { echo wp_kses( btstm_stars_markup( $star ), btstm_star_allowed_html() ); } ?>
                </ul>
            </div>
            <h4><?php echo esc_html($this->get_testimonial($id, 'bts_designation', '', $designation)) ?></h4>
        </div>
        <div class="testimonial-text description">
            <p class="show_all"><?php echo wp_kses_post($this->get_testimonial($id, 'bts_feedback', '', $content)); ?><a href="#" class="bts3-show-less" data-id="<?php echo esc_attr( $id ); ?>"><?php echo esc_html($read_less); ?></a></p>

            <p class="show_less"><?php echo wp_kses_post($this->read_more($this->get_testimonial($id, 'bts_feedback', '', $content), $char, $read_more, 'class="bts3-show-all" data-id="'.$id.'"')); ?></p>
        </div>
    </div>
       
<?php endwhile; wp_reset_postdata(); ?>
</div>
