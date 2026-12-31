<?php
/*
 * Plugin Name: Testimonial – Build Trust with Rotating Customer Stories
 * Plugin URI:  https://bplugins.com
 * Description: Collect and show customer testimonials with a block or a shortcode. Slider, grid, masonry or list, a submission form, star ratings and review markup.
 * Version: 1.5.2
 * Author: bPlugins
 * Author URI: https://bplugins.com
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:  b-testimonial
 * Domain Path:  /languages
 * Requires at least: 6.5
 * Requires PHP: 7.4
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Another copy of the plugin is already running.
if ( defined( 'BTSTM_VERSION' ) ) {
	return;
}

define( 'BTSTM_VERSION', '1.5.2' );
define( 'BTSTM_VER', BTSTM_VERSION );
define( 'BTSTM_PLUGIN_PATH', plugin_dir_path( __FILE__ ) );
define( 'BTSTM_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'BTSTM__FILE__', __FILE__ );

require_once BTSTM_PLUGIN_PATH . 'src/init.php';
require_once BTSTM_PLUGIN_PATH . 'assets_cpt.php';
require_once BTSTM_PLUGIN_PATH . 'inc/new-markup.php';
require_once BTSTM_PLUGIN_PATH . 'inc/class-btstm.php';
require_once BTSTM_PLUGIN_PATH . 'inc/theme/parts.php';
require_once BTSTM_PLUGIN_PATH . 'inc/shortcode-free.php';
require_once BTSTM_PLUGIN_PATH . 'inc/metabox-free.php';
require_once BTSTM_PLUGIN_PATH . 'inc/block-markup.php';
require_once BTSTM_PLUGIN_PATH . 'inc/schema.php';
require_once BTSTM_PLUGIN_PATH . 'inc/rating-summary.php';
require_once BTSTM_PLUGIN_PATH . 'inc/filter.php';
require_once BTSTM_PLUGIN_PATH . 'inc/submission.php';
require_once BTSTM_PLUGIN_PATH . 'inc/PostType/btsshortcode.php';
require_once BTSTM_PLUGIN_PATH . 'inc/Base/Activate.php';
require_once BTSTM_PLUGIN_PATH . 'inc/Admin/Dashboard.php';
require_once BTSTM_PLUGIN_PATH . 'inc/Admin/ImportExport.php';
require_once BTSTM_PLUGIN_PATH . 'inc/Admin/Reorder.php';
require_once BTSTM_PLUGIN_PATH . 'inc/Integrations/Elementor.php';
