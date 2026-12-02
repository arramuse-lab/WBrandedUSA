<?php
/**
 * Settings API for WBrandedUSA Companion.
 *
 * @package WBrandedUSA_Companion
 */

defined( 'ABSPATH' ) || exit;

/**
 * Return default companion plugin options.
 *
 * @return array<string, mixed>
 */
function wbrandedusa_companion_default_options() {
	return array(
		'seo_enabled'         => 1,
		'llms_enabled'        => 1,
		'perf_disable_emojis' => 0,
		'perf_trim_block_css' => 0,
		'return_country'      => 'ID',
		'return_days'         => 7,
		'return_category'     => 'https://schema.org/MerchantReturnFiniteReturnWindow',
		'return_method'       => 'https://schema.org/ReturnByMail',
		'return_fees'         => 'https://schema.org/ReturnFeesCustomerResponsibility',
	);
}

/**
 * Retrieve merged companion options.
 *
 * @return array<string, mixed>
 */
function wbrandedusa_companion_get_options() {
	$saved = get_option( 'wbrandedusa_companion_options', array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}
	return wp_parse_args( $saved, wbrandedusa_companion_default_options() );
}

/**
 * Sanitize submitted companion options.
 *
 * @param mixed $input Raw input.
 * @return array<string, mixed>
 */
function wbrandedusa_companion_sanitize_options( $input ) {
	$defaults = wbrandedusa_companion_default_options();
	if ( ! is_array( $input ) ) {
		return $defaults;
	}

	$country = isset( $input['return_country'] ) ? strtoupper( preg_replace( '/[^A-Za-z]/', '', (string) $input['return_country'] ) ) : $defaults['return_country'];
	if ( 2 !== strlen( $country ) ) {
		$country = $defaults['return_country'];
	}

	$allowed_cats = array(
		'https://schema.org/MerchantReturnFiniteReturnWindow',
		'https://schema.org/MerchantReturnNotPermitted',
		'https://schema.org/MerchantReturnUnlimitedWindow',
	);
	$cat          = isset( $input['return_category'] ) && in_array( $input['return_category'], $allowed_cats, true )
		? $input['return_category']
		: $defaults['return_category'];

	$allowed_methods = array(
		'https://schema.org/ReturnByMail',
		'https://schema.org/ReturnInStore',
		'https://schema.org/ReturnAtKiosk',
	);
	$method          = isset( $input['return_method'] ) && in_array( $input['return_method'], $allowed_methods, true )
		? $input['return_method']
		: $defaults['return_method'];

	$allowed_fees = array(
		'https://schema.org/FreeReturn',
		'https://schema.org/ReturnFeesCustomerResponsibility',
		'https://schema.org/OriginalShippingFees',
		'https://schema.org/ReturnShippingFees',
	);
	$fees         = isset( $input['return_fees'] ) && in_array( $input['return_fees'], $allowed_fees, true )
		? $input['return_fees']
		: $defaults['return_fees'];

	return array(
		'seo_enabled'         => ! empty( $input['seo_enabled'] ) ? 1 : 0,
		'llms_enabled'        => ! empty( $input['llms_enabled'] ) ? 1 : 0,
		'perf_disable_emojis' => ! empty( $input['perf_disable_emojis'] ) ? 1 : 0,
		'perf_trim_block_css' => ! empty( $input['perf_trim_block_css'] ) ? 1 : 0,
		'return_country'      => $country,
		'return_days'         => isset( $input['return_days'] ) ? max( 0, min( 365, (int) $input['return_days'] ) ) : $defaults['return_days'],
		'return_category'     => $cat,
		'return_method'       => $method,
		'return_fees'         => $fees,
	);
}

/**
 * Register settings option.
 *
 * @return void
 */
function wbrandedusa_companion_register_settings() {
	register_setting(
		'wbrandedusa_companion_group',
		'wbrandedusa_companion_options',
		array(
			'type'              => 'array',
			'sanitize_callback' => 'wbrandedusa_companion_sanitize_options',
			'default'           => wbrandedusa_companion_default_options(),
		)
	);
}
add_action( 'admin_init', 'wbrandedusa_companion_register_settings' );

/**
 * Register Settings -> WBrandedUSA Companion admin screen.
 *
 * @return void
 */
function wbrandedusa_companion_add_menu() {
	add_options_page(
		__( 'WBrandedUSA Companion', 'wbrandedusa-companion' ),
		__( 'WBrandedUSA Companion', 'wbrandedusa-companion' ),
		'manage_options',
		'wbrandedusa-companion',
		'wbrandedusa_companion_render_settings'
	);
}
add_action( 'admin_menu', 'wbrandedusa_companion_add_menu' );

/**
 * Render Settings -> WBrandedUSA Companion page.
 *
 * @return void
 */
function wbrandedusa_companion_render_settings() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$opts    = wbrandedusa_companion_get_options();
	$has_seo = wbrandedusa_companion_has_seo_plugin();
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'WBrandedUSA Companion Settings', 'wbrandedusa-companion' ); ?></h1>
		<?php if ( $has_seo ) : ?>
			<div class="notice notice-info inline">
				<p><?php esc_html_e( 'Auto-Yield Active: A dedicated WordPress SEO plugin (Yoast SEO, Rank Math, AIOSEO, SEOPress, or The SEO Framework) was detected. Built-in meta descriptions, non-singular canonicals, wp_robots, Open Graph/Twitter Cards, Schema.org @graph JSON-LD, and WooCommerce MerchantReturnPolicy output have automatically yielded to prevent duplicate tags.', 'wbrandedusa-companion' ); ?></p>
			</div>
		<?php endif; ?>
		<form method="post" action="options.php">
			<?php settings_fields( 'wbrandedusa_companion_group' ); ?>
			<table class="form-table" role="presentation">
				<tbody>
					<tr>
						<th scope="row"><?php esc_html_e( 'Technical SEO & Schema @graph', 'wbrandedusa-companion' ); ?></th>
						<td>
							<label>
								<input type="checkbox" name="wbrandedusa_companion_options[seo_enabled]" value="1" <?php checked( $opts['seo_enabled'], 1 ); ?>>
								<?php esc_html_e( 'Enable meta descriptions, non-singular canonicals, wp_robots (noindex, follow on search & 404), Open Graph/Twitter Cards, connected Schema.org @graph JSON-LD (with BreadcrumbList), and WooCommerce MerchantReturnPolicy (auto-yields to Yoast, Rank Math, AIOSEO, SEOPress, TSF).', 'wbrandedusa-companion' ); ?>
							</label>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Agentic Browsing (/llms.txt)', 'wbrandedusa-companion' ); ?></th>
						<td>
							<label>
								<input type="checkbox" name="wbrandedusa_companion_options[llms_enabled]" value="1" <?php checked( $opts['llms_enabled'], 1 ); ?>>
								<?php esc_html_e( 'Serve dynamic /llms.txt Markdown index (automatically yields if a physical llms.txt exists in ABSPATH).', 'wbrandedusa-companion' ); ?>
							</label>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Opt-In Performance Trimming', 'wbrandedusa-companion' ); ?></th>
						<td>
							<p>
								<label>
									<input type="checkbox" name="wbrandedusa_companion_options[perf_disable_emojis]" value="1" <?php checked( $opts['perf_disable_emojis'], 1 ); ?>>
									<?php esc_html_e( 'Remove legacy WordPress emoji scripts, generator tag, RSD, WLW manifest, and shortlink head tags.', 'wbrandedusa-companion' ); ?>
								</label>
							</p>
							<p>
								<label>
									<input type="checkbox" name="wbrandedusa_companion_options[perf_trim_block_css]" value="1" <?php checked( $opts['perf_trim_block_css'], 1 ); ?>>
									<?php esc_html_e( 'Dequeue unused core block CSS on non-singular archive/listing pages.', 'wbrandedusa-companion' ); ?>
								</label>
							</p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="wbu-return-country"><?php esc_html_e( 'WooCommerce Return Policy Country (ISO-2)', 'wbrandedusa-companion' ); ?></label></th>
						<td>
							<input type="text" id="wbu-return-country" name="wbrandedusa_companion_options[return_country]" value="<?php echo esc_attr( $opts['return_country'] ); ?>" class="small-text" maxlength="2">
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="wbu-return-category"><?php esc_html_e( 'Return Policy Category', 'wbrandedusa-companion' ); ?></label></th>
						<td>
							<select id="wbu-return-category" name="wbrandedusa_companion_options[return_category]">
								<option value="https://schema.org/MerchantReturnFiniteReturnWindow" <?php selected( $opts['return_category'], 'https://schema.org/MerchantReturnFiniteReturnWindow' ); ?>><?php esc_html_e( 'Finite Return Window', 'wbrandedusa-companion' ); ?></option>
								<option value="https://schema.org/MerchantReturnNotPermitted" <?php selected( $opts['return_category'], 'https://schema.org/MerchantReturnNotPermitted' ); ?>><?php esc_html_e( 'Returns Not Permitted', 'wbrandedusa-companion' ); ?></option>
								<option value="https://schema.org/MerchantReturnUnlimitedWindow" <?php selected( $opts['return_category'], 'https://schema.org/MerchantReturnUnlimitedWindow' ); ?>><?php esc_html_e( 'Unlimited Return Window', 'wbrandedusa-companion' ); ?></option>
							</select>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="wbu-return-days"><?php esc_html_e( 'Return Window (Days)', 'wbrandedusa-companion' ); ?></label></th>
						<td>
							<input type="number" id="wbu-return-days" name="wbrandedusa_companion_options[return_days]" value="<?php echo (int) $opts['return_days']; ?>" min="0" max="365" class="small-text">
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="wbu-return-method"><?php esc_html_e( 'Return Method', 'wbrandedusa-companion' ); ?></label></th>
						<td>
							<select id="wbu-return-method" name="wbrandedusa_companion_options[return_method]">
								<option value="https://schema.org/ReturnByMail" <?php selected( $opts['return_method'], 'https://schema.org/ReturnByMail' ); ?>><?php esc_html_e( 'Return by Mail', 'wbrandedusa-companion' ); ?></option>
								<option value="https://schema.org/ReturnInStore" <?php selected( $opts['return_method'], 'https://schema.org/ReturnInStore' ); ?>><?php esc_html_e( 'Return in Store', 'wbrandedusa-companion' ); ?></option>
								<option value="https://schema.org/ReturnAtKiosk" <?php selected( $opts['return_method'], 'https://schema.org/ReturnAtKiosk' ); ?>><?php esc_html_e( 'Return at Kiosk', 'wbrandedusa-companion' ); ?></option>
							</select>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="wbu-return-fees"><?php esc_html_e( 'Return Shipping Fees', 'wbrandedusa-companion' ); ?></label></th>
						<td>
							<select id="wbu-return-fees" name="wbrandedusa_companion_options[return_fees]">
								<option value="https://schema.org/ReturnFeesCustomerResponsibility" <?php selected( $opts['return_fees'], 'https://schema.org/ReturnFeesCustomerResponsibility' ); ?>><?php esc_html_e( 'Customer Responsibility', 'wbrandedusa-companion' ); ?></option>
								<option value="https://schema.org/FreeReturn" <?php selected( $opts['return_fees'], 'https://schema.org/FreeReturn' ); ?>><?php esc_html_e( 'Free Return', 'wbrandedusa-companion' ); ?></option>
								<option value="https://schema.org/OriginalShippingFees" <?php selected( $opts['return_fees'], 'https://schema.org/OriginalShippingFees' ); ?>><?php esc_html_e( 'Original Shipping Fees', 'wbrandedusa-companion' ); ?></option>
								<option value="https://schema.org/ReturnShippingFees" <?php selected( $opts['return_fees'], 'https://schema.org/ReturnShippingFees' ); ?>><?php esc_html_e( 'Return Shipping Fees', 'wbrandedusa-companion' ); ?></option>
							</select>
						</td>
					</tr>
				</tbody>
			</table>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}
