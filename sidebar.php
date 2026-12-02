<?php
/**
 * Primary Sidebar Template for WBrandedUSA.
 *
 * @package WBrandedUSA
 */

defined( 'ABSPATH' ) || exit;

if ( ! is_active_sidebar( 'wbrandedusa-sidebar-1' ) ) {
	return;
}
?>

<aside id="wbu-sidebar" class="wbu-sidebar" role="complementary" aria-label="<?php esc_attr_e( 'Primary Sidebar', 'wbrandedusa' ); ?>">
	<?php dynamic_sidebar( 'wbrandedusa-sidebar-1' ); ?>
</aside>
