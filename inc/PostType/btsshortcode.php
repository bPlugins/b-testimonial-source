<?php
namespace BTSTM\PostType;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class btsshortcode{
    protected static $_instance = null;
    protected $post_type = 'btsshortcode';

    /**
     * construct function
     */
    public function __construct(){
        add_action('init', [$this, 'init']);
        if ( is_admin() ) {
            add_filter( 'post_row_actions', [$this, 'bts_remove_row_actions'], 10, 2 );
            add_action('edit_form_after_title', [$this, 'bts_shortcode_area']);
            add_filter('manage_btsshortcode_posts_columns', [$this, 'bts_columns_head_only_podcast'], 10);
            add_action('manage_btsshortcode_posts_custom_column', [$this, 'bts_columns_content_only_podcast'], 10, 2);
            add_filter('post_updated_messages', [$this, 'bts_updated_messages']);

            add_filter( 'gettext', [$this, 'bts_change_publish_button'], 10, 2 );
            
        }
    }

    /**
     * Create instance function
     */
    public static function instance(){
        if(self::$_instance === null){
            self::$_instance = new self();
        }
        return self::$_instance;
    }

    /**
     * init
     */
    public function init(){

         //Register Generate shortcode Post type
         $labels = array(
            'name'                  => _x( 'Shortcode', 'Post type general name', 'b-testimonial' ),
            'singular_name'         => _x( 'Shortcode', 'Post type singular name', 'b-testimonial' ),
            'menu_name'             => _x( 'Shortcode', 'Admin Menu text', 'b-testimonial' ),
            'name_admin_bar'        => _x( 'Shortcode', 'Add New on Toolbar', 'b-testimonial' ),
            'add_new'               => __( 'Generate New Shortcode', 'b-testimonial' ),
            'add_new_item'          => __( 'Generate New Shortcode', 'b-testimonial' ),
            'new_item'              => __( 'New Shortcode', 'b-testimonial' ),
            'edit_item'             => __( 'Edit Shortcode', 'b-testimonial' ),
            'view_item'             => __( 'View Shortcode', 'b-testimonial' ),
            'all_items'             => __( 'Shortcode Generator', 'b-testimonial' ),
            'search_items'          => __( 'Search Shortcodes', 'b-testimonial' ),
            'parent_item_colon'     => __( 'Parent Shortcode:', 'b-testimonial' ),
            'not_found'             => __( 'No Shortcode found.', 'b-testimonial' ),
            'not_found_in_trash'    => __( 'No Shortcode found in Trash.', 'b-testimonial' ),
            'featured_image'        => _x( 'Shortcode Cover Image', 'Overrides the “Featured Image” phrase for this post type. Added in 4.3', 'b-testimonial' ),
            'set_featured_image'    => _x( 'Set cover image', 'Overrides the “Set featured image” phrase for this post type. Added in 4.3', 'b-testimonial' ),
            'remove_featured_image' => _x( 'Remove cover image', 'Overrides the “Remove featured image” phrase for this post type. Added in 4.3', 'b-testimonial' ),
            'use_featured_image'    => _x( 'Use as cover image', 'Overrides the “Use as featured image” phrase for this post type. Added in 4.3', 'b-testimonial' ),
            'archives'              => _x( 'Shortcode archives', 'The post type archive label used in nav menus. Default “Post Archives”. Added in 4.4', 'b-testimonial' ),
            'insert_into_item'      => _x( 'Insert into Shortcode', 'Overrides the “Insert into post”/”Insert into page” phrase (used when inserting media into a post). Added in 4.4', 'b-testimonial' ),
            'uploaded_to_this_item' => _x( 'Uploaded to this Shortcode', 'Overrides the “Uploaded to this post”/”Uploaded to this page” phrase (used when viewing media attached to a post). Added in 4.4', 'b-testimonial' ),
            'filter_items_list'     => _x( 'Filter Shortcode list', 'Screen reader text for the filter links heading on the post type listing screen. Default “Filter posts list”/”Filter pages list”. Added in 4.4', 'b-testimonial' ),
            'items_list_navigation' => _x( 'Shortcode list navigation', 'Screen reader text for the pagination heading on the post type listing screen. Default “Posts list navigation”/”Pages list navigation”. Added in 4.4', 'b-testimonial' ),
            'items_list'            => _x( 'Shortcode list', 'Screen reader text for the items list heading on the post type listing screen. Default “Posts list”/”Pages list”. Added in 4.4', 'b-testimonial' ),
        );

        /**
         * Shortcode presets are admin-only records. The old args registered public
         * rewrite rules and an archive that could never resolve to anything.
         */
        $args = array(
            'labels'             => $labels,
            'description'        => __( 'Saved testimonial shortcodes.', 'b-testimonial' ),
            'public'             => false,
            'publicly_queryable' => false,
            'exclude_from_search'=> true,
            'show_ui'            => true,
            'show_in_menu'       => 'edit.php?post_type=btstestimonial',
            'query_var'          => false,
            'rewrite'            => false,
            'capability_type'    => 'post',
            'has_archive'        => false,
            'hierarchical'       => false,
            'menu_icon'          => 'dashicons-shortcode',
            'supports'           => array( 'title'),
            'show_in_rest'       => true
        );

        register_post_type('btsshortcode', $args);
    }

    /**
     * Remove Row
     */
    function bts_remove_row_actions( $idtions ) {
        global $post;
        if( is_a( $post, 'WP_Post' ) && $post->post_type == $this->post_type ) {
            unset( $idtions['view'] );
            unset( $idtions['inline hide-if-no-js'] );
        }
        return $idtions;
    }
    
    // CREATE TWO FUNCTIONS TO HANDLE THE COLUMN
    function bts_columns_head_only_podcast($defaults) {
        unset($defaults['date']);
        $defaults['shortcode'] = __( 'Shortcode', 'b-testimonial' );
        $defaults['date'] = __( 'Date', 'b-testimonial' );
        return $defaults;
    }

    function bts_columns_content_only_podcast($column_name, $post_ID) {
        if ($column_name == 'shortcode') {
            $shortcode = sprintf( "[b_testimonial id='%d']", (int) $post_ID );

            // A real click-to-copy button rather than a coloured read-only input with a
            // "Copy To Clipboard" label that never copied anything.
            printf(
                '<button type="button" class="btstmAdminCode btstmCopy btstmCopy--compact" data-btstm-copy="%1$s">%2$s</button>',
                esc_attr( $shortcode ),
                esc_html( $shortcode )
            );
        }
    }
    
    function bts_updated_messages( $messages ) {
        $messages[$this->post_type][1] = __( 'Shortcode updated', 'b-testimonial' );
        return $messages;
    }

    /**
     * The "how do I use this?" card shown under the title on a shortcode screen.
     *
     * Styling now lives in admin/assets/css/admin.css and follows the bpl-tools
     * dashboard language: a flat white card with a gradient header bar, brand colour
     * reserved for the copyable code chips.
     */
    public function bts_shortcode_area(){
        global $post;
        if( is_a( $post, 'WP_Post' ) && $post->post_type == 'btsshortcode' ){
            $shortcode = sprintf( "[b_testimonial id='%d']", (int) $post->ID );
            $template  = sprintf( '<?php echo do_shortcode( \'[b_testimonial id="%d"]\' ); ?>', (int) $post->ID );
        ?>
        <div class="btstmAdminCard btstmShortcodeCard">
            <div class="btstmAdminCard__header">
                <h2 class="btstmAdminCard__title">
                    <span class="dashicons dashicons-testimonial"></span>
                    <?php esc_html_e( 'Use this testimonial slider', 'b-testimonial' ); ?>
                </h2>
                <a class="btstmAdminCard__link" href="https://bplugins.com/support/" target="_blank" rel="noopener noreferrer">
                    <?php esc_html_e( 'Get support', 'b-testimonial' ); ?> &rarr;
                </a>
            </div>

            <div class="btstmShortcodeCard__grid">
                <div class="btstmShortcodeCard__col">
                    <h3 class="btstmAdminHeading"><?php esc_html_e( 'Shortcode', 'b-testimonial' ); ?></h3>
                    <p class="btstmAdminText"><?php esc_html_e( 'Paste this into any post, page or widget.', 'b-testimonial' ); ?></p>
                    <button type="button" class="btstmAdminCode btstmCopy" data-btstm-copy="<?php echo esc_attr( $shortcode ); ?>">
                        <?php echo esc_html( $shortcode ); ?>
                    </button>
                </div>

                <div class="btstmShortcodeCard__col">
                    <h3 class="btstmAdminHeading"><?php esc_html_e( 'Template include', 'b-testimonial' ); ?></h3>
                    <p class="btstmAdminText"><?php esc_html_e( 'Or call it directly from a PHP template file.', 'b-testimonial' ); ?></p>
                    <button type="button" class="btstmAdminCode btstmCopy" data-btstm-copy="<?php echo esc_attr( $template ); ?>">
                        <?php echo esc_html( $template ); ?>
                    </button>
                </div>
            </div>
        </div>
        <?php
        }
    }


    function bts_change_publish_button( $translation, $text ) {
        // The text is checked first: this runs for every translated string.
        return 'Publish' === $text && $this->post_type === get_post_type() ? __( 'Save', 'b-testimonial' ) : $translation;
    }

}
btsshortcode::instance();
