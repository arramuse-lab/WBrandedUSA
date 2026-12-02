<?php
/**
 * Plugin Name:       WBrandedUSA Companion
 * Plugin URI:        https://github.com/arramuse-lab/WBrandedUSA
 * Description:       Optional theme-agnostic Technical SEO, connected Schema.org @graph JSON-LD (with BreadcrumbList & BlogPosting), WooCommerce MerchantReturnPolicy enrichment, dynamic /llms.txt Agentic Browsing endpoint, 5-plugin Auto-Yield (Yoast, Rank Math, AIOSEO, SEOPress, TSF), and opt-in performance trimming for WBrandedUSA.
 * Version:           1.0.1
 * Requires at least: 6.4
 * Requires PHP:      7.4
 * Author:            Arramuse Lab
 * Author URI:        https://github.com/arramuse-lab
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       wbrandedusa-companion
 * Domain Path:       /languages
 *
 * @package WBrandedUSA_Companion
 */

defined( 'ABSPATH' ) || exit;

define( 'WBRANDEDUSA_COMPANION_VERSION', '1.0.1' );
define( 'WBRANDEDUSA_COMPANION_DIR', plugin_dir_path( __FILE__ ) );

require_once WBRANDEDUSA_COMPANION_DIR . 'includes/settings.php';
require_once WBRANDEDUSA_COMPANION_DIR . 'includes/seo.php';
require_once WBRANDEDUSA_COMPANION_DIR . 'includes/agentic.php';
require_once WBRANDEDUSA_COMPANION_DIR . 'includes/performance.php';

/**
 * Load plugin translation domain.
 *
 * @return void
 */
function wbrandedusa_companion_load_textdomain() {
	load_plugin_textdomain(
		'wbrandedusa-companion',
		false,
		dirname( plugin_basename( __FILE__ ) ) . '/languages'
	);
}
add_action( 'init', 'wbrandedusa_companion_load_textdomain' );

/**
 * Add Settings shortcut to the Plugins list table row.
 *
 * @param string[] $links Existing action links.
 * @return string[]
 */
function wbrandedusa_companion_action_links( $links ) {
	$settings_link = '<a href="' . esc_url( admin_url( 'options-general.php?page=wbrandedusa-companion' ) ) . '">' . esc_html__( 'Settings', 'wbrandedusa-companion' ) . '</a>';
	array_unshift( $links, $settings_link );
	return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'wbrandedusa_companion_action_links' );
