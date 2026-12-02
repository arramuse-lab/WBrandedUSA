<?php
/**
 * WBrandedUSA theme bootstrap.
 *
 * Keeps core WordPress theme functionality strictly presentational and
 * WordPress.org compliant while loading modular theme subsystems.
 *
 * @package WBrandedUSA
 */

defined( 'ABSPATH' ) || exit;

if ( ! defined( 'WBRANDEDUSA_VERSION' ) ) {
	$wbrandedusa_theme = wp_get_theme( get_template() );
	define( 'WBRANDEDUSA_VERSION', $wbrandedusa_theme->get( 'Version' ) ? $wbrandedusa_theme->get( 'Version' ) : '1.0.0' );
}

require_once get_template_directory() . '/inc/settings.php';
require_once get_template_directory() . '/inc/setup.php';
require_once get_template_directory() . '/inc/breadcrumbs.php';
require_once get_template_directory() . '/inc/performance.php';
require_once get_template_directory() . '/inc/block-styles-patterns.php';
require_once get_template_directory() . '/inc/admin-notice.php';
