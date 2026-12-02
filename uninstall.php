<?php
/**
 * Uninstall routine for WBrandedUSA Companion.
 *
 * @package WBrandedUSA_Companion
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

delete_option( 'wbrandedusa_companion_options' );
