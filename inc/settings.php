<?php
/**
 * WBrandedUSA Dashboard Settings & Dynamic CSS Token Engine.
 *
 * Registers Appearance -> WBrandedUSA Settings with 4 one-click presets
 * (Liquid Glass, Studio Lookbook, Editorial Flat Box, Midnight Gold Glass),
 * live surface & layout controls, showcase customization, and About Us footer settings.
 *
 * @package WBrandedUSA
 */

defined( 'ABSPATH' ) || exit;

/**
 * Return built-in 1-click theme design presets.
 *
 * @return array<string, array<string, mixed>>
 */
function wbrandedusa_get_presets() {
	return array(
		'liquid-glass'    => array(
			'label'              => __( 'Liquid Glass', 'wbrandedusa' ),
			'description'        => __( 'Luminous frosted glass panels over cool studio mist with soft champagne-pearl radial lighting.', 'wbrandedusa' ),
			'is_dark'            => 0,
			'borderless'         => 0,
			'ambient_glow'       => 1,
			'box_radius'         => 14,
			'glass_opacity'      => 42,
			'glass_blur'         => 20,
			'color_canvas'       => '#e5ebf0',
			'color_surface'      => '#ffffff',
			'color_accent'       => '#141d26',
			'color_accent_hover' => '#2a3948',
			'color_heading'      => '#111821',
			'color_body'         => '#2e3b47',
			'color_muted'        => '#52606d',
		),
		'studio-lookbook' => array(
			'label'              => __( 'Studio Lookbook', 'wbrandedusa' ),
			'description'        => __( 'Signature editorial studio canvas (#DEE4E8), crisp top bar, sharp Shop CTA, and pure white quick pill.', 'wbrandedusa' ),
			'is_dark'            => 0,
			'borderless'         => 0,
			'ambient_glow'       => 0,
			'box_radius'         => 10,
			'glass_opacity'      => 96,
			'glass_blur'         => 6,
			'color_canvas'       => '#dee4e8',
			'color_surface'      => '#ffffff',
			'color_accent'       => '#18222d',
			'color_accent_hover' => '#28384a',
			'color_heading'      => '#18222d',
			'color_body'         => '#2c3844',
			'color_muted'        => '#56616a',
		),
		'flat-box'        => array(
			'label'              => __( 'Editorial Flat Box', 'wbrandedusa' ),
			'description'        => __( 'Architectural 0px corners, gallery-white surfaces, and razor-sharp monochrome borders.', 'wbrandedusa' ),
			'is_dark'            => 0,
			'borderless'         => 0,
			'ambient_glow'       => 0,
			'box_radius'         => 0,
			'glass_opacity'      => 100,
			'glass_blur'         => 0,
			'color_canvas'       => '#f5f6f7',
			'color_surface'      => '#ffffff',
			'color_accent'       => '#111111',
			'color_accent_hover' => '#333333',
			'color_heading'      => '#111111',
			'color_body'         => '#262626',
			'color_muted'        => '#555555',
		),
		'midnight-glass'  => array(
			'label'              => __( 'Midnight Gold Glass', 'wbrandedusa' ),
			'description'        => __( 'Smoked obsidian glass paired with champagne-gold accents matching the WBrandedUSA emblem.', 'wbrandedusa' ),
			'is_dark'            => 1,
			'borderless'         => 0,
			'ambient_glow'       => 1,
			'box_radius'         => 14,
			'glass_opacity'      => 16,
			'glass_blur'         => 22,
			'color_canvas'       => '#090a0d',
			'color_surface'      => '#1c2029',
			'color_accent'       => '#c9b38c',
			'color_accent_hover' => '#dfceae',
			'color_heading'      => '#f8f6f2',
			'color_body'         => '#d8d3c8',
			'color_muted'        => '#a39e93',
		),
	);
}

/**
 * Return default curated showcase pieces bundled with the theme.
 *
 * @return array<int, array<string, string>>
 */
function wbrandedusa_get_default_showcase_items() {
	$img_base = get_template_directory_uri() . '/assets/images/';

	return array(
		array(
			'brand'       => 'KARL LAGERFELD PARIS',
			'title'       => 'Logo-Tape Zip Sweater',
			'color'       => 'Crimson Red',
			'status'      => 'Readystock',
			'price'       => 'Rp 2.450.000',
			'description' => __( 'Ribbed knit quarter-zip sweater in vibrant crimson red featuring signature metallic silver Karl Lagerfeld Paris logo taping along the placket and sleeves. 100% authentic, sourced directly from New York, USA.', 'wbrandedusa' ),
			'image'       => $img_base . 'showcase-1.webp',
			'thumb'       => $img_base . 'showcase-1-thumb.webp',
		),
		array(
			'brand'       => 'KARL LAGERFELD PARIS',
			'title'       => 'Noir Logo-Tape Sweater',
			'color'       => 'Jet Black',
			'status'      => 'Readystock',
			'price'       => 'Rp 2.450.000',
			'description' => __( 'Sleek jet-black ribbed knit quarter-zip pullover trimmed with shimmering silver Karl Lagerfeld Paris woven logo stripes down the zip placket and sleeves. Tailored slim silhouette, sourced authentic from New York.', 'wbrandedusa' ),
			'image'       => $img_base . 'showcase-2.webp',
			'thumb'       => $img_base . 'showcase-2-thumb.webp',
		),
		array(
			'brand'       => 'KARL LAGERFELD PARIS',
			'title'       => 'Monogram Knit Cardigan',
			'color'       => 'Black / Silver',
			'status'      => 'PO 3-4 Weeks',
			'price'       => 'Rp 2.890.000',
			'description' => __( 'Cropped crew-neck jacquard cardigan woven with all-over shimmering Karl Lagerfeld Paris metallic typography, finished with tonal embossed buttons and structured faux front pockets.', 'wbrandedusa' ),
			'image'       => $img_base . 'showcase-3.webp',
			'thumb'       => $img_base . 'showcase-3-thumb.webp',
		),
		array(
			'brand'       => 'KARL LAGERFELD PARIS',
			'title'       => 'Choupette Stud Sweatshirt',
			'color'       => 'Black / Crystal',
			'status'      => 'PO 3-4 Weeks',
			'price'       => 'Rp 2.250.000',
			'description' => __( 'Relaxed cotton-blend crewneck sweatshirt accented with an iconic crystal-embellished Choupette motif and signature Karl Lagerfeld Paris lettering. Effortless New York off-duty luxury.', 'wbrandedusa' ),
			'image'       => $img_base . 'showcase-4.webp',
			'thumb'       => $img_base . 'showcase-4-thumb.webp',
		),
	);
}

/**
 * Return default option values for WBrandedUSA.
 *
 * @return array<string, mixed>
 */
function wbrandedusa_get_default_options() {
	$presets = wbrandedusa_get_presets();
	$def     = $presets['liquid-glass'];

	return array(
		'preset'               => 'liquid-glass',
		'sidebar_position'     => 'right',
		'borderless'           => $def['borderless'],
		'ambient_glow'         => $def['ambient_glow'],
		'box_radius'           => $def['box_radius'],
		'glass_opacity'        => $def['glass_opacity'],
		'glass_blur'           => $def['glass_blur'],
		'color_canvas'         => $def['color_canvas'],
		'color_surface'        => $def['color_surface'],
		'color_accent'         => $def['color_accent'],
		'color_accent_hover'   => $def['color_accent_hover'],
		'color_heading'        => $def['color_heading'],
		'color_body'           => $def['color_body'],
		'color_muted'          => $def['color_muted'],
		'hero_eyebrow'         => 'NEW YORK AUTHENTIC · READYSTOCK & PO',
		'hero_autoplay'        => 1,
		'show_editorial_posts' => 1,
		'about_title'          => 'About Us',
		'about_established'    => 'Established in New York, USA 🇺🇸 since 2024',
		'about_shipping'       => 'Readystock & PO eta 3-4 Weeks',
		'about_by_label'       => 'By :',
		'about_handle'         => '@windawinston',
		'about_handle_url'     => 'https://www.threads.com/@windawinston',
		'about_wa_display'     => 'WA 081298599997',
		'about_wa_digits'      => '628129859997',
		'about_location'       => '📍 Jakarta, ID',
		'footer_copyright'     => 'Copyright @ Komara 2026',
		'footer_credit_label'  => 'Developed by Komara',
		'footer_credit_url'    => 'https://github.com/arramuse-lab',
		'custom_hero_image_1'  => '',
		'custom_hero_image_2'  => '',
		'custom_hero_image_3'  => '',
		'custom_hero_image_4'  => '',
		'showcase_title_1'     => '',
		'showcase_price_1'     => '',
		'showcase_title_2'     => '',
		'showcase_price_2'     => '',
		'showcase_title_3'     => '',
		'showcase_price_3'     => '',
		'showcase_title_4'     => '',
		'showcase_price_4'     => '',
	);
}

/**
 * Retrieve merged WBrandedUSA theme options.
 *
 * @return array<string, mixed>
 */
function wbrandedusa_get_options() {
	$defaults = wbrandedusa_get_default_options();
	$saved    = get_option( 'wbrandedusa_options', array() );

	if ( ! is_array( $saved ) ) {
		$saved = array();
	}

	return wp_parse_args( $saved, $defaults );
}

/**
 * Build final resolved showcase items incorporating any custom overrides.
 *
 * @return array<int, array<string, string>>
 */
function wbrandedusa_get_showcase_items() {
	$items = wbrandedusa_get_default_showcase_items();
	$opts  = wbrandedusa_get_options();

	foreach ( $items as $index => $item ) {
		$num = $index + 1;
		if ( ! empty( $opts[ 'showcase_title_' . $num ] ) ) {
			$items[ $index ]['title'] = $opts[ 'showcase_title_' . $num ];
		}
		if ( ! empty( $opts[ 'showcase_price_' . $num ] ) ) {
			$items[ $index ]['price'] = $opts[ 'showcase_price_' . $num ];
		}
		if ( ! empty( $opts[ 'custom_hero_image_' . $num ] ) ) {
			$items[ $index ]['image'] = $opts[ 'custom_hero_image_' . $num ];
			$items[ $index ]['thumb'] = $opts[ 'custom_hero_image_' . $num ];
		}
	}

	return apply_filters( 'wbrandedusa_showcase_items', $items );
}

/**
 * Sanitize WBrandedUSA theme options on save.
 *
 * @param mixed $input Raw submitted form input.
 * @return array<string, mixed>
 */
function wbrandedusa_sanitize_options( $input ) {
	$defaults = wbrandedusa_get_default_options();
	$presets  = wbrandedusa_get_presets();

	if ( ! is_array( $input ) ) {
		return $defaults;
	}

	$out = array();

	$preset        = isset( $input['preset'] ) ? sanitize_key( $input['preset'] ) : $defaults['preset'];
	$out['preset'] = array_key_exists( $preset, $presets ) ? $preset : $defaults['preset'];

	$sidebar                 = isset( $input['sidebar_position'] ) ? sanitize_key( $input['sidebar_position'] ) : $defaults['sidebar_position'];
	$out['sidebar_position'] = in_array( $sidebar, array( 'right', 'left', 'none' ), true ) ? $sidebar : $defaults['sidebar_position'];

	$out['borderless']           = ! empty( $input['borderless'] ) ? 1 : 0;
	$out['ambient_glow']         = ! empty( $input['ambient_glow'] ) ? 1 : 0;
	$out['hero_autoplay']        = ! empty( $input['hero_autoplay'] ) ? 1 : 0;
	$out['show_editorial_posts'] = ! empty( $input['show_editorial_posts'] ) ? 1 : 0;

	$out['box_radius']    = isset( $input['box_radius'] ) ? max( 0, min( 24, (int) $input['box_radius'] ) ) : $defaults['box_radius'];
	$out['glass_opacity'] = isset( $input['glass_opacity'] ) ? max( 5, min( 100, (int) $input['glass_opacity'] ) ) : $defaults['glass_opacity'];
	$out['glass_blur']    = isset( $input['glass_blur'] ) ? max( 0, min( 32, (int) $input['glass_blur'] ) ) : $defaults['glass_blur'];

	$color_keys = array(
		'color_canvas',
		'color_surface',
		'color_accent',
		'color_accent_hover',
		'color_heading',
		'color_body',
		'color_muted',
	);
	foreach ( $color_keys as $ckey ) {
		$raw          = isset( $input[ $ckey ] ) ? sanitize_hex_color( $input[ $ckey ] ) : '';
		$out[ $ckey ] = $raw ? $raw : $defaults[ $ckey ];
	}

	$text_keys = array(
		'hero_eyebrow',
		'about_title',
		'about_established',
		'about_shipping',
		'about_by_label',
		'about_handle',
		'about_wa_display',
		'about_location',
		'footer_copyright',
		'footer_credit_label',
		'showcase_title_1',
		'showcase_price_1',
		'showcase_title_2',
		'showcase_price_2',
		'showcase_title_3',
		'showcase_price_3',
		'showcase_title_4',
		'showcase_price_4',
	);
	foreach ( $text_keys as $tkey ) {
		$out[ $tkey ] = isset( $input[ $tkey ] ) ? sanitize_text_field( $input[ $tkey ] ) : $defaults[ $tkey ];
	}

	$out['about_handle_url']  = isset( $input['about_handle_url'] ) ? esc_url_raw( $input['about_handle_url'] ) : $defaults['about_handle_url'];
	$out['footer_credit_url'] = isset( $input['footer_credit_url'] ) ? esc_url_raw( $input['footer_credit_url'] ) : $defaults['footer_credit_url'];

	$wa_digits              = isset( $input['about_wa_digits'] ) ? preg_replace( '/[^0-9]/', '', (string) $input['about_wa_digits'] ) : $defaults['about_wa_digits'];
	$out['about_wa_digits'] = $wa_digits ? $wa_digits : $defaults['about_wa_digits'];

	for ( $i = 1; $i <= 4; $i++ ) {
		$img_key         = 'custom_hero_image_' . $i;
		$out[ $img_key ] = isset( $input[ $img_key ] ) ? esc_url_raw( $input[ $img_key ] ) : '';
	}

	return $out;
}

/**
 * Convert a 6-digit hex color into an "R, G, B" tuple string.
 *
 * @param string $hex Hex color string.
 * @return string
 */
function wbrandedusa_hex_to_rgb_tuple( $hex ) {
	$clean = ltrim( (string) $hex, '#' );
	if ( 3 === strlen( $clean ) ) {
		$clean = $clean[0] . $clean[0] . $clean[1] . $clean[1] . $clean[2] . $clean[2];
	}
	if ( 6 !== strlen( $clean ) || ! ctype_xdigit( $clean ) ) {
		return '255, 255, 255';
	}
	$r = hexdec( substr( $clean, 0, 2 ) );
	$g = hexdec( substr( $clean, 2, 2 ) );
	$b = hexdec( substr( $clean, 4, 2 ) );

	return $r . ', ' . $g . ', ' . $b;
}

/**
 * Determine relative luminance (0.0 to 1.0) of a hex color for WCAG contrast checks.
 *
 * @param string $hex Hex color string.
 * @return float
 */
function wbrandedusa_hex_luminance( $hex ) {
	$clean = ltrim( (string) $hex, '#' );
	if ( 6 !== strlen( $clean ) || ! ctype_xdigit( $clean ) ) {
		return 0.5;
	}
	$channels = array(
		hexdec( substr( $clean, 0, 2 ) ) / 255,
		hexdec( substr( $clean, 2, 2 ) ) / 255,
		hexdec( substr( $clean, 4, 2 ) ) / 255,
	);
	foreach ( $channels as $i => $c ) {
		$channels[ $i ] = ( $c <= 0.03928 ) ? ( $c / 12.92 ) : pow( ( $c + 0.055 ) / 1.055, 2.4 );
	}

	return 0.2126 * $channels[0] + 0.7152 * $channels[1] + 0.0722 * $channels[2];
}

/**
 * Build dynamic inline CSS containing self-hosted @font-face declarations and :root tokens.
 *
 * @return string
 */
function wbrandedusa_build_dynamic_css() {
	$opts      = wbrandedusa_get_options();
	$font_base = esc_url_raw( get_template_directory_uri() . '/assets/fonts/' );

	$canvas_lum   = wbrandedusa_hex_luminance( $opts['color_canvas'] );
	$accent_lum   = wbrandedusa_hex_luminance( $opts['color_accent'] );
	$is_dark      = ( $canvas_lum < 0.24 );
	$accent_ink   = ( $accent_lum > 0.34 ) ? '#090a0d' : '#ffffff';
	$surface_rgb  = wbrandedusa_hex_to_rgb_tuple( $opts['color_surface'] );
	$heading_rgb  = wbrandedusa_hex_to_rgb_tuple( $opts['color_heading'] );
	$accent_rgb   = wbrandedusa_hex_to_rgb_tuple( $opts['color_accent'] );
	$alpha        = round( max( 5, min( 100, (int) $opts['glass_opacity'] ) ) / 100, 2 );
	$nav_alpha    = round( min( 0.96, max( $alpha + 0.28, $is_dark ? 0.68 : 0.76 ) ), 2 );
	$pill_alpha   = round( min( 0.98, max( $alpha + 0.24, $is_dark ? 0.62 : 0.72 ) ), 2 );
	$modal_alpha  = round( min( 0.98, max( $alpha + 0.50, $is_dark ? 0.94 : 0.95 ) ), 2 );
	$blur_px      = (int) $opts['glass_blur'];
	$radius_px    = (int) $opts['box_radius'];
	$pill_radius  = min( 16, max( $radius_px, 0 === $radius_px ? 0 : 12 ) );
	$btn_radius   = ( 'studio-lookbook' === $opts['preset'] || 'flat-box' === $opts['preset'] ) ? 0 : min( 999, max( 4, $radius_px ) );
	$border_color = $is_dark ? 'rgba(255, 255, 255, 0.14)' : 'rgba(' . $heading_rgb . ', 0.12)';
	$glass_spec   = $is_dark ? 'rgba(255, 255, 255, 0.16)' : 'rgba(255, 255, 255, 0.72)';
	$shadow_soft  = $is_dark
		? '0 18px 48px rgba(0, 0, 0, 0.48), inset 0 1px 0 rgba(255, 255, 255, 0.08)'
		: '0 14px 36px rgba(17, 24, 33, 0.09), inset 0 1px 0 rgba(255, 255, 255, 0.65)';
	$glow_1       = $is_dark ? 'rgba(201, 179, 140, 0.18)' : 'rgba(255, 255, 255, 0.85)';
	$glow_2       = $is_dark ? 'rgba(130, 148, 178, 0.14)' : 'rgba(201, 179, 140, 0.20)';
	$glow_3       = $is_dark ? 'rgba(168, 140, 96, 0.10)' : 'rgba(176, 198, 218, 0.34)';

	$css  = "@font-face{font-family:'Inter';src:url('{$font_base}inter-variable-latin.woff2') format('woff2');font-weight:100 900;font-style:normal;font-display:swap;}";
	$css .= "@font-face{font-family:'Archivo';src:url('{$font_base}archivo-display-latin.woff2') format('woff2');font-weight:700 900;font-stretch:100% 125%;font-style:normal;font-display:swap;}";
	$css .= ':root{';
	$css .= '--wbu-canvas:' . esc_attr( $opts['color_canvas'] ) . ';';
	$css .= '--wbu-surface:' . esc_attr( $opts['color_surface'] ) . ';';
	$css .= '--wbu-surface-rgb:' . esc_attr( $surface_rgb ) . ';';
	$css .= '--wbu-glass-alpha:' . esc_attr( (string) $alpha ) . ';';
	$css .= '--wbu-glass-bg:rgba(' . esc_attr( $surface_rgb ) . ',' . esc_attr( (string) $alpha ) . ');';
	$css .= '--wbu-nav-bg:rgba(' . esc_attr( $surface_rgb ) . ',' . esc_attr( (string) $nav_alpha ) . ');';
	$css .= '--wbu-pill-bg:rgba(' . esc_attr( $surface_rgb ) . ',' . esc_attr( (string) $pill_alpha ) . ');';
	$css .= '--wbu-modal-bg:rgba(' . esc_attr( $surface_rgb ) . ',' . esc_attr( (string) $modal_alpha ) . ');';
	$css .= '--wbu-glass-blur:' . $blur_px . 'px;';
	$css .= '--wbu-radius:' . $radius_px . 'px;';
	$css .= '--wbu-pill-radius:' . $pill_radius . 'px;';
	$css .= '--wbu-btn-radius:' . $btn_radius . 'px;';
	$css .= '--wbu-accent:' . esc_attr( $opts['color_accent'] ) . ';';
	$css .= '--wbu-accent-rgb:' . esc_attr( $accent_rgb ) . ';';
	$css .= '--wbu-accent-hover:' . esc_attr( $opts['color_accent_hover'] ) . ';';
	$css .= '--wbu-accent-contrast:' . esc_attr( $accent_ink ) . ';';
	$css .= '--wbu-heading:' . esc_attr( $opts['color_heading'] ) . ';';
	$css .= '--wbu-heading-rgb:' . esc_attr( $heading_rgb ) . ';';
	$css .= '--wbu-body:' . esc_attr( $opts['color_body'] ) . ';';
	$css .= '--wbu-muted:' . esc_attr( $opts['color_muted'] ) . ';';
	$css .= '--wbu-border:' . $border_color . ';';
	$css .= '--wbu-glass-spec:' . $glass_spec . ';';
	$css .= '--wbu-shadow:' . $shadow_soft . ';';
	$css .= '--wbu-glow-1:' . $glow_1 . ';';
	$css .= '--wbu-glow-2:' . $glow_2 . ';';
	$css .= '--wbu-glow-3:' . $glow_3 . ';';
	$css .= '}';

	return $css;
}

/**
 * Register the WBrandedUSA settings option with the WordPress Settings API.
 *
 * @return void
 */
function wbrandedusa_register_settings() {
	register_setting(
		'wbrandedusa_settings_group',
		'wbrandedusa_options',
		array(
			'type'              => 'array',
			'sanitize_callback' => 'wbrandedusa_sanitize_options',
			'default'           => wbrandedusa_get_default_options(),
		)
	);
}
add_action( 'admin_init', 'wbrandedusa_register_settings' );

/**
 * Add WBrandedUSA Settings submenu under Appearance.
 *
 * @return void
 */
function wbrandedusa_add_settings_page() {
	add_theme_page(
		__( 'WBrandedUSA Settings', 'wbrandedusa' ),
		__( 'WBrandedUSA Settings', 'wbrandedusa' ),
		'edit_theme_options',
		'wbrandedusa-settings',
		'wbrandedusa_render_settings_page'
	);
}
add_action( 'admin_menu', 'wbrandedusa_add_settings_page' );

/**
 * Enqueue scoped admin assets exclusively on the WBrandedUSA Settings screen.
 *
 * @param string $hook_suffix Current admin screen hook suffix.
 * @return void
 */
function wbrandedusa_enqueue_admin_assets( $hook_suffix ) {
	if ( 'appearance_page_wbrandedusa-settings' !== $hook_suffix ) {
		return;
	}

	wp_enqueue_style( 'wp-color-picker' );
	wp_enqueue_media();

	wp_enqueue_style(
		'wbrandedusa-admin',
		get_template_directory_uri() . '/assets/css/admin.css',
		array( 'wp-color-picker' ),
		WBRANDEDUSA_VERSION
	);

	wp_enqueue_script(
		'wbrandedusa-admin',
		get_template_directory_uri() . '/assets/js/admin.js',
		array( 'jquery', 'wp-color-picker' ),
		WBRANDEDUSA_VERSION,
		true
	);

	wp_localize_script(
		'wbrandedusa-admin',
		'wbrandedusaAdminData',
		array(
			'presets'      => wbrandedusa_get_presets(),
			'mediaTitle'   => __( 'Select Showcase Image', 'wbrandedusa' ),
			'mediaButton'  => __( 'Use Image', 'wbrandedusa' ),
			'clearLabel'   => __( 'Reset to bundled default', 'wbrandedusa' ),
		)
	);
}
add_action( 'admin_enqueue_scripts', 'wbrandedusa_enqueue_admin_assets' );

/**
 * Render the Appearance -> WBrandedUSA Settings page.
 *
 * @return void
 */
function wbrandedusa_render_settings_page() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}

	$opts           = wbrandedusa_get_options();
	$presets        = wbrandedusa_get_presets();
	$showcase_defs  = wbrandedusa_get_default_showcase_items();
	$seo_status     = function_exists( 'wbrandedusa_get_seo_companion_status' ) ? wbrandedusa_get_seo_companion_status() : array();
	$compat_plugins = function_exists( 'wbrandedusa_get_compatible_seo_plugins' ) ? wbrandedusa_get_compatible_seo_plugins() : array();
	?>
	<div class="wrap wbu-admin-wrap">
		<div class="wbu-admin-header">
			<div class="wbu-admin-brand">
				<img
					src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/wbrandedusa-crest.webp' ); ?>"
					alt="<?php esc_attr_e( 'WBrandedUSA Emblem', 'wbrandedusa' ); ?>"
					width="52"
					height="52"
					class="wbu-admin-crest"
				>
				<div>
					<h1><?php esc_html_e( 'WBrandedUSA Theme Settings', 'wbrandedusa' ); ?></h1>
					<p class="wbu-admin-subtitle">
						<?php esc_html_e( 'Switch effortlessly between Liquid Glass, Studio Lookbook, Editorial Flat Box, and Midnight Gold Glass presets, customize lookbook pieces, and edit your About Us footer.', 'wbrandedusa' ); ?>
					</p>
				</div>
			</div>
			<span class="wbu-admin-version">
				<?php
				/* translators: %s: Theme version number. */
				echo esc_html( sprintf( __( 'Version %s', 'wbrandedusa' ), WBRANDEDUSA_VERSION ) );
				?>
			</span>
		</div>

		<?php settings_errors( 'wbrandedusa_options' ); ?>

		<form method="post" action="options.php" class="wbu-admin-form">
			<?php settings_fields( 'wbrandedusa_settings_group' ); ?>

			<!-- 1. One-Click Visual Presets -->
			<section class="wbu-admin-card" aria-labelledby="wbu-presets-heading">
				<h2 id="wbu-presets-heading"><?php esc_html_e( '1-Click Visual Presets', 'wbrandedusa' ); ?></h2>
				<p class="description">
					<?php esc_html_e( 'Selecting a preset populates all surface, glass, blur, radius, and WCAG AA color controls below. Fine-tune any individual token before saving.', 'wbrandedusa' ); ?>
				</p>
				<div class="wbu-preset-grid" role="radiogroup" aria-labelledby="wbu-presets-heading">
					<?php foreach ( $presets as $slug => $preset ) : ?>
						<?php $is_checked = ( $opts['preset'] === $slug ); ?>
						<label class="wbu-preset-tile <?php echo $is_checked ? 'is-selected' : ''; ?>" data-preset="<?php echo esc_attr( $slug ); ?>">
							<input
								type="radio"
								name="wbrandedusa_options[preset]"
								value="<?php echo esc_attr( $slug ); ?>"
								class="wbu-preset-radio"
								<?php checked( $opts['preset'], $slug ); ?>
							>
							<span class="wbu-preset-swatch" style="background: <?php echo esc_attr( $preset['color_canvas'] ); ?>;">
								<span
									class="wbu-preset-swatch-card"
									style="background: <?php echo esc_attr( $preset['color_surface'] ); ?>; border-radius: <?php echo (int) min( 8, $preset['box_radius'] ); ?>px; opacity: <?php echo esc_attr( (string) max( 0.35, $preset['glass_opacity'] / 100 ) ); ?>;"
								></span>
								<span class="wbu-preset-swatch-dot" style="background: <?php echo esc_attr( $preset['color_accent'] ); ?>;"></span>
							</span>
							<span class="wbu-preset-title"><?php echo esc_html( $preset['label'] ); ?></span>
							<span class="wbu-preset-desc"><?php echo esc_html( $preset['description'] ); ?></span>
						</label>
					<?php endforeach; ?>
				</div>
			</section>

			<!-- 2. Layout, Glass & Surface Controls -->
			<section class="wbu-admin-card" aria-labelledby="wbu-surface-heading">
				<h2 id="wbu-surface-heading"><?php esc_html_e( 'Liquid Glass, Surface & Layout Controls', 'wbrandedusa' ); ?></h2>
				<table class="form-table" role="presentation">
					<tbody>
						<tr>
							<th scope="row">
								<label for="wbu-sidebar-position"><?php esc_html_e( 'Blog & Archive Sidebar', 'wbrandedusa' ); ?></label>
							</th>
							<td>
								<select id="wbu-sidebar-position" name="wbrandedusa_options[sidebar_position]">
									<option value="right" <?php selected( $opts['sidebar_position'], 'right' ); ?>><?php esc_html_e( 'Right Sidebar', 'wbrandedusa' ); ?></option>
									<option value="left" <?php selected( $opts['sidebar_position'], 'left' ); ?>><?php esc_html_e( 'Left Sidebar', 'wbrandedusa' ); ?></option>
									<option value="none" <?php selected( $opts['sidebar_position'], 'none' ); ?>><?php esc_html_e( 'No Sidebar (Full Width)', 'wbrandedusa' ); ?></option>
								</select>
							</td>
						</tr>
						<tr>
							<th scope="row"><?php esc_html_e( 'Surface Presentation', 'wbrandedusa' ); ?></th>
							<td>
								<fieldset class="wbu-checkbox-stack">
									<label>
										<input type="checkbox" id="wbu-borderless" name="wbrandedusa_options[borderless]" value="1" <?php checked( $opts['borderless'], 1 ); ?>>
										<?php esc_html_e( 'Non-Border Mode (seamless borderless cards while keeping accessible form input contrast)', 'wbrandedusa' ); ?>
									</label>
									<label>
										<input type="checkbox" id="wbu-ambient-glow" name="wbrandedusa_options[ambient_glow]" value="1" <?php checked( $opts['ambient_glow'], 1 ); ?>>
										<?php esc_html_e( 'Smooth Radial Ambient Lighting behind Liquid Glass surfaces', 'wbrandedusa' ); ?>
									</label>
									<label>
										<input type="checkbox" id="wbu-hero-autoplay" name="wbrandedusa_options[hero_autoplay]" value="1" <?php checked( $opts['hero_autoplay'], 1 ); ?>>
										<?php esc_html_e( 'Auto-rotate Lookbook Showcase hero (honors prefers-reduced-motion)', 'wbrandedusa' ); ?>
									</label>
									<label>
										<input type="checkbox" id="wbu-show-editorial" name="wbrandedusa_options[show_editorial_posts]" value="1" <?php checked( $opts['show_editorial_posts'], 1 ); ?>>
										<?php esc_html_e( 'Display Latest Lookbook Journal / WordPress Posts below the front-page showcase', 'wbrandedusa' ); ?>
									</label>
								</fieldset>
							</td>
						</tr>
						<tr>
							<th scope="row">
								<label for="wbu-box-radius"><?php esc_html_e( 'Corner Radius (0–24px)', 'wbrandedusa' ); ?></label>
							</th>
							<td>
								<div class="wbu-range-wrap">
									<input type="range" id="wbu-box-radius" name="wbrandedusa_options[box_radius]" min="0" max="24" step="1" value="<?php echo (int) $opts['box_radius']; ?>" data-unit="px">
									<output for="wbu-box-radius"><?php echo (int) $opts['box_radius']; ?>px</output>
								</div>
							</td>
						</tr>
						<tr>
							<th scope="row">
								<label for="wbu-glass-opacity"><?php esc_html_e( 'Glass Surface Opacity (5–100%)', 'wbrandedusa' ); ?></label>
							</th>
							<td>
								<div class="wbu-range-wrap">
									<input type="range" id="wbu-glass-opacity" name="wbrandedusa_options[glass_opacity]" min="5" max="100" step="1" value="<?php echo (int) $opts['glass_opacity']; ?>" data-unit="%">
									<output for="wbu-glass-opacity"><?php echo (int) $opts['glass_opacity']; ?>%</output>
								</div>
							</td>
						</tr>
						<tr>
							<th scope="row">
								<label for="wbu-glass-blur"><?php esc_html_e( 'Liquid Glass Backdrop Blur (0–32px)', 'wbrandedusa' ); ?></label>
							</th>
							<td>
								<div class="wbu-range-wrap">
									<input type="range" id="wbu-glass-blur" name="wbrandedusa_options[glass_blur]" min="0" max="32" step="1" value="<?php echo (int) $opts['glass_blur']; ?>" data-unit="px">
									<output for="wbu-glass-blur"><?php echo (int) $opts['glass_blur']; ?>px</output>
								</div>
							</td>
						</tr>
					</tbody>
				</table>

				<h3><?php esc_html_e( 'Palette Tokens (WCAG AA Contrast)', 'wbrandedusa' ); ?></h3>
				<div class="wbu-color-grid">
					<?php
					$color_fields = array(
						'color_canvas'       => __( 'Canvas Background', 'wbrandedusa' ),
						'color_surface'      => __( 'Glass / Card Tint', 'wbrandedusa' ),
						'color_accent'       => __( 'Primary Accent', 'wbrandedusa' ),
						'color_accent_hover' => __( 'Accent Hover', 'wbrandedusa' ),
						'color_heading'      => __( 'Heading Ink', 'wbrandedusa' ),
						'color_body'         => __( 'Body Text', 'wbrandedusa' ),
						'color_muted'        => __( 'Muted Caption', 'wbrandedusa' ),
					);
					foreach ( $color_fields as $ckey => $clabel ) :
						?>
						<div class="wbu-color-item">
							<label for="wbu-<?php echo esc_attr( $ckey ); ?>"><?php echo esc_html( $clabel ); ?></label>
							<input
								type="text"
								id="wbu-<?php echo esc_attr( $ckey ); ?>"
								name="wbrandedusa_options[<?php echo esc_attr( $ckey ); ?>]"
								value="<?php echo esc_attr( $opts[ $ckey ] ); ?>"
								class="wbu-color-picker"
								data-color-key="<?php echo esc_attr( $ckey ); ?>"
							>
						</div>
					<?php endforeach; ?>
				</div>
			</section>

			<!-- 3. About Us Footer (Left Column) -->
			<section class="wbu-admin-card" aria-labelledby="wbu-about-heading">
				<h2 id="wbu-about-heading"><?php esc_html_e( 'About Us Footer (Left Column)', 'wbrandedusa' ); ?></h2>
				<p class="description">
					<?php esc_html_e( 'Controls the About Us block rendered in the left column of the site footer, including provenance, Readystock & PO ETA, Threads handle, WhatsApp concierge link, and Jakarta location.', 'wbrandedusa' ); ?>
				</p>
				<table class="form-table" role="presentation">
					<tbody>
						<tr>
							<th scope="row"><label for="wbu-about-title"><?php esc_html_e( 'Column Title', 'wbrandedusa' ); ?></label></th>
							<td><input type="text" id="wbu-about-title" name="wbrandedusa_options[about_title]" value="<?php echo esc_attr( $opts['about_title'] ); ?>" class="regular-text"></td>
						</tr>
						<tr>
							<th scope="row"><label for="wbu-about-est"><?php esc_html_e( 'Established Line', 'wbrandedusa' ); ?></label></th>
							<td><input type="text" id="wbu-about-est" name="wbrandedusa_options[about_established]" value="<?php echo esc_attr( $opts['about_established'] ); ?>" class="large-text"></td>
						</tr>
						<tr>
							<th scope="row"><label for="wbu-about-ship"><?php esc_html_e( 'Stock & Pre-Order Line', 'wbrandedusa' ); ?></label></th>
							<td><input type="text" id="wbu-about-ship" name="wbrandedusa_options[about_shipping]" value="<?php echo esc_attr( $opts['about_shipping'] ); ?>" class="large-text"></td>
						</tr>
						<tr>
							<th scope="row"><label for="wbu-about-handle"><?php esc_html_e( 'Curator Handle & Threads URL', 'wbrandedusa' ); ?></label></th>
							<td class="wbu-inline-inputs">
								<input type="text" id="wbu-about-bylabel" name="wbrandedusa_options[about_by_label]" value="<?php echo esc_attr( $opts['about_by_label'] ); ?>" class="small-text" aria-label="<?php esc_attr_e( 'By label', 'wbrandedusa' ); ?>">
								<input type="text" id="wbu-about-handle" name="wbrandedusa_options[about_handle]" value="<?php echo esc_attr( $opts['about_handle'] ); ?>" class="regular-text" placeholder="@windawinston">
								<input type="url" id="wbu-about-handle-url" name="wbrandedusa_options[about_handle_url]" value="<?php echo esc_url( $opts['about_handle_url'] ); ?>" class="regular-text" placeholder="https://www.threads.com/@windawinston">
							</td>
						</tr>
						<tr>
							<th scope="row"><label for="wbu-about-wa"><?php esc_html_e( 'WhatsApp Display & International Digits', 'wbrandedusa' ); ?></label></th>
							<td class="wbu-inline-inputs">
								<input type="text" id="wbu-about-wa" name="wbrandedusa_options[about_wa_display]" value="<?php echo esc_attr( $opts['about_wa_display'] ); ?>" class="regular-text" placeholder="WA 081298599997">
								<input type="text" id="wbu-about-wa-digits" name="wbrandedusa_options[about_wa_digits]" value="<?php echo esc_attr( $opts['about_wa_digits'] ); ?>" class="regular-text" placeholder="628129859997">
							</td>
						</tr>
						<tr>
							<th scope="row"><label for="wbu-about-loc"><?php esc_html_e( 'Location Label', 'wbrandedusa' ); ?></label></th>
							<td><input type="text" id="wbu-about-loc" name="wbrandedusa_options[about_location]" value="<?php echo esc_attr( $opts['about_location'] ); ?>" class="regular-text"></td>
						</tr>
						<tr>
							<th scope="row"><label for="wbu-footer-copy"><?php esc_html_e( 'Footer Copyright Text', 'wbrandedusa' ); ?></label></th>
							<td><input type="text" id="wbu-footer-copy" name="wbrandedusa_options[footer_copyright]" value="<?php echo esc_attr( $opts['footer_copyright'] ); ?>" class="regular-text" placeholder="Copyright @ Komara 2026"></td>
						</tr>
						<tr>
							<th scope="row"><label for="wbu-footer-credit"><?php esc_html_e( 'Footer Credit & GitHub Link', 'wbrandedusa' ); ?></label></th>
							<td class="wbu-inline-inputs">
								<input type="text" id="wbu-footer-credit" name="wbrandedusa_options[footer_credit_label]" value="<?php echo esc_attr( $opts['footer_credit_label'] ); ?>" class="regular-text" placeholder="Developed by Komara">
								<input type="url" id="wbu-footer-credit-url" name="wbrandedusa_options[footer_credit_url]" value="<?php echo esc_url( $opts['footer_credit_url'] ); ?>" class="regular-text" placeholder="https://github.com/arramuse-lab">
							</td>
						</tr>
					</tbody>
				</table>
			</section>

			<!-- 4. Lookbook Hero & Product Showcase Customization -->
			<section class="wbu-admin-card" aria-labelledby="wbu-showcase-heading">
				<h2 id="wbu-showcase-heading"><?php esc_html_e( 'Interactive Lookbook Showcase', 'wbrandedusa' ); ?></h2>
				<p class="description">
					<?php esc_html_e( 'Leave any field blank to use the bundled WBrandedUSA showcase defaults. Custom images uploaded via the Media Library replace the bundled lookbook plates.', 'wbrandedusa' ); ?>
				</p>
				<table class="form-table" role="presentation">
					<tbody>
						<tr>
							<th scope="row"><label for="wbu-hero-eyebrow"><?php esc_html_e( 'Hero Eyebrow Tagline', 'wbrandedusa' ); ?></label></th>
							<td><input type="text" id="wbu-hero-eyebrow" name="wbrandedusa_options[hero_eyebrow]" value="<?php echo esc_attr( $opts['hero_eyebrow'] ); ?>" class="large-text"></td>
						</tr>
						<?php for ( $i = 1; $i <= 4; $i++ ) : ?>
							<?php $def_item = $showcase_defs[ $i - 1 ]; ?>
							<tr>
								<th scope="row">
									<?php
									/* translators: %d: Showcase look number (1-4). */
									echo esc_html( sprintf( __( 'Look #%d Override', 'wbrandedusa' ), $i ) );
									?>
								</th>
								<td>
									<div class="wbu-showcase-override-row">
										<input
											type="text"
											name="wbrandedusa_options[showcase_title_<?php echo (int) $i; ?>]"
											value="<?php echo esc_attr( $opts[ 'showcase_title_' . $i ] ); ?>"
											placeholder="<?php echo esc_attr( $def_item['title'] ); ?>"
											class="regular-text"
											aria-label="<?php echo esc_attr( sprintf( /* translators: %d: Look number */ __( 'Look %d Title', 'wbrandedusa' ), $i ) ); ?>"
										>
										<input
											type="text"
											name="wbrandedusa_options[showcase_price_<?php echo (int) $i; ?>]"
											value="<?php echo esc_attr( $opts[ 'showcase_price_' . $i ] ); ?>"
											placeholder="<?php echo esc_attr( $def_item['price'] ); ?>"
											class="small-text"
											aria-label="<?php echo esc_attr( sprintf( /* translators: %d: Look number */ __( 'Look %d Price', 'wbrandedusa' ), $i ) ); ?>"
										>
										<div class="wbu-media-field">
											<input
												type="url"
												id="wbu-custom-img-<?php echo (int) $i; ?>"
												name="wbrandedusa_options[custom_hero_image_<?php echo (int) $i; ?>]"
												value="<?php echo esc_url( $opts[ 'custom_hero_image_' . $i ] ); ?>"
												placeholder="<?php esc_attr_e( 'Bundled studio cutout active', 'wbrandedusa' ); ?>"
												class="regular-text"
											>
											<button type="button" class="button wbu-media-upload" data-target="#wbu-custom-img-<?php echo (int) $i; ?>">
												<?php esc_html_e( 'Select Image', 'wbrandedusa' ); ?>
											</button>
											<button type="button" class="button wbu-media-clear" data-target="#wbu-custom-img-<?php echo (int) $i; ?>">
												<?php esc_html_e( 'Reset', 'wbrandedusa' ); ?>
											</button>
										</div>
									</div>
								</td>
							</tr>
						<?php endfor; ?>
					</tbody>
				</table>
			</section>

			<!-- 5. SEO & Companion Plugin Status (WordPress.org Section 6 Compliant) -->
			<?php if ( ! empty( $seo_status ) ) : ?>
				<section class="wbu-admin-card" aria-labelledby="wbu-seo-heading">
					<h2 id="wbu-seo-heading"><?php esc_html_e( 'Technical SEO & Plugin Compatibility', 'wbrandedusa' ); ?></h2>
					<p class="description">
						<?php esc_html_e( 'WBrandedUSA keeps SEO, Schema.org JSON-LD, and /llms.txt cleanly separated in plugin territory so your site stays portable and 100% WordPress.org compliant.', 'wbrandedusa' ); ?>
					</p>
					<div class="wbu-seo-status-bar">
						<?php if ( ! empty( $seo_status['companion_active'] ) ) : ?>
							<span class="wbu-status-badge wbu-status-badge--ok"><?php esc_html_e( 'WBrandedUSA Companion Active', 'wbrandedusa' ); ?></span>
						<?php elseif ( ! empty( $seo_status['seo_plugin_name'] ) ) : ?>
							<span class="wbu-status-badge wbu-status-badge--ok">
								<?php
								/* translators: %s: Active SEO plugin name. */
								echo esc_html( sprintf( __( 'SEO Plugin Active: %s', 'wbrandedusa' ), $seo_status['seo_plugin_name'] ) );
								?>
							</span>
						<?php elseif ( ! empty( $seo_status['companion_installed'] ) && ! empty( $seo_status['companion_file'] ) && current_user_can( 'activate_plugins' ) ) : ?>
							<?php
							$activate_url = wp_nonce_url(
								admin_url( 'plugins.php?action=activate&plugin=' . rawurlencode( $seo_status['companion_file'] ) ),
								'activate-plugin_' . $seo_status['companion_file']
							);
							?>
							<span class="wbu-status-badge"><?php esc_html_e( 'Companion Installed (Inactive)', 'wbrandedusa' ); ?></span>
							<a href="<?php echo esc_url( $activate_url ); ?>" class="button button-secondary"><?php esc_html_e( 'Activate WBrandedUSA Companion', 'wbrandedusa' ); ?></a>
						<?php else : ?>
							<span class="wbu-status-badge"><?php esc_html_e( 'Ready for any WordPress.org SEO plugin', 'wbrandedusa' ); ?></span>
							<?php if ( current_user_can( 'install_plugins' ) && ! empty( $compat_plugins ) ) : ?>
								<span class="wbu-seo-links">
									<?php foreach ( $compat_plugins as $pslug => $pname ) : ?>
										<a
											href="<?php echo esc_url( admin_url( 'plugin-install.php?s=' . rawurlencode( $pslug ) . '&tab=search&type=term' ) ); ?>"
											class="button button-small"
										>
											<?php echo esc_html( $pname ); ?>
										</a>
									<?php endforeach; ?>
								</span>
							<?php endif; ?>
						<?php endif; ?>
					</div>
				</section>
			<?php endif; ?>

			<?php submit_button( __( 'Save WBrandedUSA Settings', 'wbrandedusa' ) ); ?>
		</form>
	</div>
	<?php
}
