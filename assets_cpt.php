<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class BTSTM_Assets_CPT{
    public function __construct(){
        add_action('admin_enqueue_scripts', [$this, 'bts_admin_assets']);
        // Registered on init (not wp_enqueue_scripts) so the block, which is also
        // registered on init, can list these handles as dependencies.
        add_action('init', [$this, 'bts_assets'], 5);
        add_action('init', [$this, 'bts_do_alltime_init']);
        add_action('wp_loaded', [$this, 'bts_maybe_flush_rewrites']);
        add_filter('rest_pre_dispatch', [$this, 'bts_restrict_internal_rest'], 10, 3);
    }

    /**
     * These post types are internal (public => false) but need show_in_rest for the
     * block editor. WP core REST still serves published items to anonymous visitors,
     * so require an editing capability for their REST routes. Front-end shortcodes
     * use WP_Query server-side and are unaffected.
     *
     * @param mixed           $result  Response to replace the dispatched one, or null.
     * @param WP_REST_Server  $server  Server instance.
     * @param WP_REST_Request $request Request being dispatched.
     * @return mixed
     */
    public function bts_restrict_internal_rest($result, $server, $request){
        if ( null !== $result ) {
            return $result;
        }

        // Routes are matched without regard to case, so this check is too.
        if ( ! preg_match( '#^/wp/v2/(?:btstestimonial|btsshortcode|btscategory)(?:/|$)#i', $request->get_route() ) || current_user_can( 'edit_posts' ) ) {
            return $result;
        }

        // A response, not a WP_Error: the batch route cannot handle an error object here.
        return rest_convert_error_to_response(
            new WP_Error(
                'rest_forbidden',
                __( 'Sorry, you are not allowed to do that.', 'b-testimonial' ),
                array( 'status' => rest_authorization_required_code() )
            )
        );
    }

    /**
     * Admin Assets
     */
    public function bts_admin_assets(){
        $url = plugin_dir_url(__FILE__);

        /**
         * Screen-based, not $post-based: the old check missed the shortcode list table
         * (which has no global $post), so the copy-to-clipboard column went unstyled.
         */
        $screen    = get_current_screen();
        $post_type = $screen ? $screen->post_type : '';

        if(in_array($post_type, array('btsshortcode', 'btstestimonial'), true)){
            // brand.css carries the palette; admin.css the shared visual hierarchy.
            wp_enqueue_style('btstm-brand', $url.'assets/css/brand.css', array(), BTSTM_VER);
            wp_enqueue_style('btstm-admin', $url.'admin/assets/css/admin.css', array('btstm-brand'), BTSTM_VER);
            wp_style_add_data('btstm-admin', 'rtl', 'replace');
            wp_enqueue_style('btstm-spt-class', $url.'assets/css/csf.min.css', array('btstm-brand', 'btstm-admin'), BTSTM_VER);
            wp_enqueue_script('btstm-admin-script', $url.'admin/assets/js/script.js', array(), BTSTM_VER, true);
            wp_localize_script('btstm-admin-script', 'btstmAdminText', array(
                'columns' => array(
                    'top'    => __('Desktop', 'b-testimonial'),
                    'right'  => __('Laptop', 'b-testimonial'),
                    'bottom' => __('Tablet', 'b-testimonial'),
                    'left'   => __('Mobile', 'b-testimonial'),
                ),
                'copy'    => __('Click to copy', 'b-testimonial'),
                'copied'  => __('Copied', 'b-testimonial'),
            ));
        }

    }

     /**
     * Register the shared assets. Hooked to `init` so both the block (registered on
     * init too) and the shortcode can depend on the same handles; nothing is enqueued
     * here, only registered.
     */
    public function bts_assets(){
        $url = plugin_dir_url(__FILE__);

        /**
         * jQuery and Owl Carousel 2.3.4 (unmaintained since 2018) have been replaced by
         * assets/js/bts-slider.js, which builds the same DOM and uses the same class
         * names, so every existing design and every already-saved block keeps working.
         */
        wp_register_script('btstm-slider', $url.'assets/js/bts-slider.js', array(), BTSTM_VER, true);
        wp_register_script('btstm-script', $url.'assets/js/bts-frontend.js', array(), BTSTM_VER, true);
        wp_localize_script('btstm-slider', 'btstmSliderText', array(
            'region' => __( 'Testimonials', 'b-testimonial' ),
            'prev'   => __( 'Previous testimonial', 'b-testimonial' ),
            'next'   => __( 'Next testimonial', 'b-testimonial' ),
            /* translators: %d: number of the testimonial. */
            'dot'    => __( 'Go to testimonial %d', 'b-testimonial' ),
        ));
        // Front-end category filter. Enqueued only when a filter bar is actually printed.
        wp_register_script('btstm-filter', $url.'assets/js/bts-filter.js', array(), BTSTM_VER, true);

        //css
        // Brand palette: one file, read by the frontend, the editor and the admin.
        wp_register_style('btstm-brand', $url.'assets/css/brand.css', array(), BTSTM_VER);
        // Dashboard fonts, bundled instead of loaded from Google.
        wp_register_style('btstm-admin-fonts', $url.'assets/css/admin-fonts.css', array(), BTSTM_VER);
        wp_register_style('btstm-slider', $url.'assets/css/bts-slider.css', array(), BTSTM_VER);

        // No dashicons: stars are an SVG sprite and the arrows are plain characters.
        wp_register_style('btstm-template-style', $url.'src/assets/css/template.style.css', array(), BTSTM_VER);
        // Submission form. Only enqueued when [b_testimonial_form] is on the page.
        wp_register_style('btstm-form', $url.'assets/css/bts-form.css', array('btstm-brand'), BTSTM_VER);
        // Static layouts (grid / masonry / list). Only enqueued when one is chosen.
        wp_register_style('btstm-layout', $url.'assets/css/bts-layout.css', array(), BTSTM_VER);
        // 'btstm-slider' is deliberately not a dependency: it is enqueued next to the slider
        // engine, so grid / masonry / list pages ship neither.
        wp_register_style('btstm-style', $url.'assets/css/style.css', array('btstm-brand', 'btstm-template-style'), BTSTM_VER);

        /**
         * Right-to-left. The -rtl.css files are generated by build-rtl.js from the
         * ones above; 'replace' makes WordPress load them instead on an RTL locale,
         * so Arabic, Hebrew, Farsi and Urdu sites cost nothing extra on LTR ones.
         */
        foreach (array('btstm-slider', 'btstm-layout', 'btstm-form', 'btstm-template-style', 'btstm-style') as $handle) {
            wp_style_add_data($handle, 'rtl', 'replace');
        }

    }

    
    /**
     * init
     * @ Register Custom Post Type
     */
    public function bts_do_alltime_init(){

        // Register Testimonial Post type
        $labels = array(
            'name'                  => _x( 'Testimonial', 'Post type general name', 'b-testimonial' ),
            'singular_name'         => _x( 'Testimonial', 'Post type singular name', 'b-testimonial' ),
            'menu_name'             => _x( 'Testimonial', 'Admin Menu text', 'b-testimonial' ),
            'name_admin_bar'        => _x( 'Testimonial', 'Add New on Toolbar', 'b-testimonial' ),
            'add_new'               => __( 'Add New', 'b-testimonial' ),
            'add_new_item'          => __( 'Add New Testimonial', 'b-testimonial' ),
            'new_item'              => __( 'New Testimonial', 'b-testimonial' ),
            'edit_item'             => __( 'Edit Testimonial', 'b-testimonial' ),
            'view_item'             => __( 'View Testimonial', 'b-testimonial' ),
            'all_items'             => __( 'All Testimonials', 'b-testimonial' ),
            'search_items'          => __( 'Search Testimonials', 'b-testimonial' ),
            'parent_item_colon'     => __( 'Parent Testimonial:', 'b-testimonial' ),
            'not_found'             => __( 'No Testimonial found.', 'b-testimonial' ),
            'not_found_in_trash'    => __( 'No Testimonial found in Trash.', 'b-testimonial' ),
            'featured_image'        => _x( 'Testimonial Cover Image', 'Overrides the “Featured Image” phrase for this post type. Added in 4.3', 'b-testimonial' ),
            'set_featured_image'    => _x( 'Set cover image', 'Overrides the “Set featured image” phrase for this post type. Added in 4.3', 'b-testimonial' ),
            'remove_featured_image' => _x( 'Remove cover image', 'Overrides the “Remove featured image” phrase for this post type. Added in 4.3', 'b-testimonial' ),
            'use_featured_image'    => _x( 'Use as cover image', 'Overrides the “Use as featured image” phrase for this post type. Added in 4.3', 'b-testimonial' ),
            'archives'              => _x( 'Testimonial archives', 'The post type archive label used in nav menus. Default “Post Archives”. Added in 4.4', 'b-testimonial' ),
            'insert_into_item'      => _x( 'Insert into Testimonial', 'Overrides the “Insert into post”/”Insert into page” phrase (used when inserting media into a post). Added in 4.4', 'b-testimonial' ),
            'uploaded_to_this_item' => _x( 'Uploaded to this Testimonial', 'Overrides the “Uploaded to this post”/”Uploaded to this page” phrase (used when viewing media attached to a post). Added in 4.4', 'b-testimonial' ),
            'filter_items_list'     => _x( 'Filter Testimonial list', 'Screen reader text for the filter links heading on the post type listing screen. Default “Filter posts list”/”Filter pages list”. Added in 4.4', 'b-testimonial' ),
            'items_list_navigation' => _x( 'Testimonial list navigation', 'Screen reader text for the pagination heading on the post type listing screen. Default “Posts list navigation”/”Pages list navigation”. Added in 4.4', 'b-testimonial' ),
            'items_list'            => _x( 'Testimonial list', 'Screen reader text for the items list heading on the post type listing screen. Default “Posts list”/”Pages list”. Added in 4.4', 'b-testimonial' ),
        );     
        /**
         * Testimonials are only ever shown through a shortcode or the block, never as
         * standalone URLs. The old args mixed `public => false` with
         * `publicly_queryable => true` and `has_archive => true`, which registered
         * rewrite rules for URLs that always 404'd.
         */
        $args = array(
            'labels'             => $labels,
            'description'        => __( 'Customer testimonials.', 'b-testimonial' ),
            'public'             => false,
            'publicly_queryable' => false,
            'exclude_from_search'=> true,
            'show_ui'            => true,
            'show_in_menu'       => true,
            'query_var'          => false,
            'rewrite'            => false,
            'capability_type'    => 'post',
            'has_archive'        => false,
            'hierarchical'       => false,
            'menu_icon'          => 'dashicons-testimonial',
            // page-attributes is what gives the post type a menu_order, which is how the
            // drag-and-drop ordering on the list table is stored.
            'supports'           => array( 'title', 'page-attributes' ),
            'show_in_rest'       => true
        );
        register_post_type( 'btstestimonial', $args );

        //register custom taxonomy
        register_taxonomy( 'btscategory', 'btstestimonial', array(
            'label'             => __( 'Category', 'b-testimonial' ),
            'public'            => false,
            'show_ui'           => true,
            'show_admin_column' => true,
            'query_var'         => false,
            'rewrite'           => false,
            'hierarchical'      => true,
            'show_in_rest'      => true,
        ) );

    }

    /**
     * The post types no longer register rewrite rules. Flush once per version, on
     * wp_loaded so every post type has finished registering first, to drop the stale
     * always-404 rules left behind by earlier releases.
     */
    public function bts_maybe_flush_rewrites(){
        if ( get_option( 'btstm_rewrite_version' ) !== BTSTM_VERSION ) {
            update_option( 'btstm_rewrite_version', BTSTM_VERSION );
            delete_option( 'bts_rewrite_version' );
            flush_rewrite_rules( false );
        }
    }
}
new BTSTM_Assets_CPT();
