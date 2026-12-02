<?php
/**
 * WordPress.org Section 6-compliant dismissible onboarding notice and SEO plugin status helper.
 *
 * Zero activation redirects, zero bundled ZIPs, zero silent installs,
 * permanent per-user dismissal with nonce verification, and auto-hide
 * whenever the companion plugin or any major SEO plugin is active.
 *
 * @package WBrandedUSA
 */

defined( 'ABSPATH' ) || exit;

/**
 * Return list of official WordPress.org SEO plugins compatible with WBrandedUSA.
 *
 * @return array<string, string>
 */
function wbrandedusa_get_compatible_seo_plugins() {
	return array(
		'wordpress-seo'         => 'Yoast SEO',
		'seo-by-rank-math'      => 'Rank Math SEO',
		'all-in-one-seo-pack'   => 'All in One SEO',
		'wp-seopress'           => 'SEOPress',
		'autodescription'       => 'The SEO Framework',
	);
}

/**
 * Detect status of the optional WBrandedUSA Companion plugin and major SEO plugins.
 *
 * @return array<string, mixed>
 */
function wbrandedusa_get_seo_companion_status() {
	$companion_file      = 'wbrandedusa-companion/wbrandedusa-companion.php';
	$companion_active    = defined( 'WBRANDEDUSA_COMPANION_VERSION' );
	$companion_installed = file_exists( WP_PLUGIN_DIR . '/' . $companion_file );
	$seo_plugin_name     = '';

	if ( defined( 'WPSEO_VERSION' ) || class_exists( 'WPSEO_Frontend', false ) ) {
		$seo_plugin_name = 'Yoast SEO';
	} elseif ( defined( 'RANK_MATH_VERSION' ) || class_exists( 'RankMath', false ) ) {
		$seo_plugin_name = 'Rank Math SEO';
	} elseif ( defined( 'AIOSEO_VERSION' ) || function_exists( 'aioseo' ) ) {
		$seo_plugin_name = 'All in One SEO';
	} elseif ( defined( 'SEOPRESS_VERSION' ) || function_exists( 'seopress_init' ) ) {
		$seo_plugin_name = 'SEOPress';
	} elseif ( defined( 'THE_SEO_FRAMEWORK_VERSION' ) || function_exists( 'the_seo_framework' ) ) {
		$seo_plugin_name = 'The SEO Framework';
	}

	return array(
		'companion_active'    => $companion_active,
		'companion_installed' => $companion_installed,
		'companion_file'      => $companion_file,
		'seo_plugin_name'     => $seo_plugin_name,
	);
}

/**
 * Reset notice dismissal when switching back to WBrandedUSA.
 *
 * @return void
 */
function wbrandedusa_reset_onboarding_notice() {
	$user_id = get_current_user_id();
	if ( $user_id > 0 ) {
		delete_user_meta( $user_id, 'wbrandedusa_onboarding_dismissed' );
	}
}
add_action( 'after_switch_theme', 'wbrandedusa_reset_onboarding_notice' );

/**
 * Handle nonce-protected permanent dismissal of the onboarding notice.
 *
 * @return void
 */
function wbrandedusa_handle_notice_dismiss() {
	if ( ! isset( $_GET['wbrandedusa_dismiss_notice'] ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}
	$nonce = isset( $_GET['_wpnonce'] ) ? sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, 'wbrandedusa_dismiss_onboarding' ) ) {
		return;
	}

	update_user_meta( get_current_user_id(), 'wbrandedusa_onboarding_dismissed', 1 );

	$redirect = remove_query_arg( array( 'wbrandedusa_dismiss_notice', '_wpnonce' ) );
	wp_safe_redirect( $redirect );
	exit;
}
add_action( 'admin_init', 'wbrandedusa_handle_notice_dismiss' );

/**
 * Render dismissible onboarding notice on relevant admin screens.
 *
 * @return void
 */
function wbrandedusa_render_onboarding_notice() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}

	if ( get_user_meta( get_current_user_id(), 'wbrandedusa_onboarding_dismissed', true ) ) {
		return;
	}

	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || ! in_array( $screen->id, array( 'dashboard', 'themes', 'plugins', 'appearance_page_wbrandedusa-settings' ), true ) ) {
		return;
	}

	$status = wbrandedusa_get_seo_companion_status();
	if ( ! empty( $status['companion_active'] ) || ! empty( $status['seo_plugin_name'] ) ) {
		return;
	}

	$settings_url = admin_url( 'themes.php?page=wbrandedusa-settings' );
	$dismiss_url  = wp_nonce_url(
		add_query_arg( 'wbrandedusa_dismiss_notice', '1' ),
		'wbrandedusa_dismiss_onboarding'
	);
	?>
	<div class="notice notice-info">
		<p>
			<strong><?php esc_html_e( 'WBrandedUSA is active.', 'wbrandedusa' ); ?></strong>
			<?php esc_html_e( 'Switch between Liquid Glass, Studio Lookbook, Editorial Flat Box, and Midnight Gold Glass presets or customize your About Us footer under Theme Settings.', 'wbrandedusa' ); ?>
		</p>
		<p>
			<a href="<?php echo esc_url( $settings_url ); ?>" class="button button-primary">
				<?php esc_html_e( 'Open WBrandedUSA Settings', 'wbrandedusa' ); ?>
			</a>
			<?php if ( ! empty( $status['companion_installed'] ) && current_user_can( 'activate_plugins' ) ) : ?>
				<?php
				$activate_url = wp_nonce_url(
					admin_url( 'plugins.php?action=activate&plugin=' . rawurlencode( $status['companion_file'] ) ),
					'activate-plugin_' . $status['companion_file']
				);
				?>
				<a href="<?php echo esc_url( $activate_url ); ?>" class="button button-secondary">
					<?php esc_html_e( 'Activate WBrandedUSA Companion', 'wbrandedusa' ); ?>
				</a>
			<?php elseif ( current_user_can( 'install_plugins' ) ) : ?>
				<a href="<?php echo esc_url( admin_url( 'plugin-install.php?s=woocommerce&tab=search&type=term' ) ); ?>" class="button button-secondary">
					<?php esc_html_e( 'Browse WooCommerce on WordPress.org', 'wbrandedusa' ); ?>
				</a>
			<?php endif; ?>
			<a href="<?php echo esc_url( $dismiss_url ); ?>" class="button-link" style="margin-left: 10px;">
				<?php esc_html_e( 'Dismiss', 'wbrandedusa' ); ?>
			</a>
		</p>
	</div>
	<?php
}
add_action( 'admin_notices', 'wbrandedusa_render_onboarding_notice' );
