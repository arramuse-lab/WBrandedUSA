<?php
/**
 * WBrandedUSA core theme setup, supports, menus, widgets, assets, and presentational helpers.
 *
 * @package WBrandedUSA
 */

defined( 'ABSPATH' ) || exit;

/**
 * Set content width in pixels early on after_setup_theme.
 *
 * @return void
 */
function wbrandedusa_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'wbrandedusa_content_width', 860 );
}
add_action( 'after_setup_theme', 'wbrandedusa_content_width', 0 );

/**
 * Register core WordPress theme supports, image sizes, and navigation menus.
 *
 * @return void
 */
function wbrandedusa_setup() {
	load_theme_textdomain( 'wbrandedusa', get_template_directory() . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'wp-block-styles' );

	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
			'navigation-widgets',
		)
	);

	add_theme_support(
		'custom-logo',
		array(
			'height'      => 80,
			'width'       => 240,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	add_theme_support(
		'custom-header',
		array(
			'width'       => 1440,
			'height'      => 340,
			'flex-width'  => true,
			'flex-height' => true,
			'header-text' => false,
		)
	);

	add_theme_support(
		'custom-background',
		array(
			'default-color' => 'e5ebf0',
		)
	);

	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

	add_editor_style( 'assets/css/editor-style.css' );

	set_post_thumbnail_size( 880, 660, true );
	add_image_size( 'wbrandedusa-card', 640, 480, true );
	add_image_size( 'wbrandedusa-portrait', 660, 768, true );
	add_image_size( 'wbrandedusa-thumb', 160, 160, true );

	register_nav_menus(
		array(
			'primary' => __( 'Primary Navigation', 'wbrandedusa' ),
			'social'  => __( 'Social Links Menu', 'wbrandedusa' ),
			'footer'  => __( 'Footer Menu', 'wbrandedusa' ),
		)
	);
}
add_action( 'after_setup_theme', 'wbrandedusa_setup' );

/**
 * Register sidebar and footer widget areas.
 *
 * @return void
 */
function wbrandedusa_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'Primary Sidebar', 'wbrandedusa' ),
			'id'            => 'wbrandedusa-sidebar-1',
			'description'   => __( 'Widgets displayed on blog listings, archives, and single posts.', 'wbrandedusa' ),
			'before_widget' => '<section id="%1$s" class="wbu-widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="wbu-widget-title">',
			'after_title'   => '</h2>',
		)
	);

	register_sidebar(
		array(
			'name'          => __( 'Footer Extras', 'wbrandedusa' ),
			'id'            => 'wbrandedusa-footer-1',
			'description'   => __( 'Optional widgets displayed in the right footer column alongside navigation.', 'wbrandedusa' ),
			'before_widget' => '<div id="%1$s" class="wbu-footer-widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h2 class="wbu-footer-heading">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'wbrandedusa_widgets_init' );

/**
 * Enqueue front-end stylesheet, dynamic CSS custom properties, and deferred vanilla JS.
 *
 * @return void
 */
function wbrandedusa_enqueue_assets() {
	$opts = wbrandedusa_get_options();

	wp_enqueue_style(
		'wbrandedusa-theme',
		get_template_directory_uri() . '/assets/css/theme.css',
		array(),
		WBRANDEDUSA_VERSION
	);

	wp_add_inline_style( 'wbrandedusa-theme', wbrandedusa_build_dynamic_css() );

	wp_enqueue_script(
		'wbrandedusa-main',
		get_template_directory_uri() . '/assets/js/main.js',
		array(),
		WBRANDEDUSA_VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	$showcase = wbrandedusa_get_showcase_items();
	wp_localize_script(
		'wbrandedusa-main',
		'wbrandedusaFront',
		array(
			'autoplay'    => ! empty( $opts['hero_autoplay'] ),
			'waDigits'    => $opts['about_wa_digits'],
			'siteName'    => get_bloginfo( 'name' ),
			'showcase'    => array_values( $showcase ),
			'i18n'        => array(
				'pauseLabel'  => __( 'Pause automatic rotation', 'wbrandedusa' ),
				'playLabel'   => __( 'Resume automatic rotation', 'wbrandedusa' ),
				'addedToBag'  => __( 'Added to bag', 'wbrandedusa' ),
				'addToBag'    => __( 'Add to bag', 'wbrandedusa' ),
				'emptyBag'    => __( 'Your showcase bag is currently empty.', 'wbrandedusa' ),
				'sizeLabel'   => __( 'Size', 'wbrandedusa' ),
				'removeItem'  => __( 'Remove item', 'wbrandedusa' ),
				'waOrderBtn'  => __( 'Order via WhatsApp', 'wbrandedusa' ),
				'waGreeting'  => __( 'Hello WBrandedUSA, I would like to inquire / order:', 'wbrandedusa' ),
				'lookAnnounce' => __( 'Showing look', 'wbrandedusa' ),
				'bagAriaOne'  => __( 'Shopping bag, 1 item', 'wbrandedusa' ),
				/* translators: %d: Number of items in shopping bag. */
				'bagAriaMany' => __( 'Shopping bag, %d items', 'wbrandedusa' ),
			),
		)
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'wbrandedusa_enqueue_assets' );

/**
 * Append theme preset, dark/light, borderless, ambient glow, and sidebar body classes.
 *
 * @param string[] $classes Existing body classes.
 * @return string[]
 */
function wbrandedusa_body_classes( $classes ) {
	$opts       = wbrandedusa_get_options();
	$canvas_lum = wbrandedusa_hex_luminance( $opts['color_canvas'] );

	$classes[] = 'wbu-preset-' . sanitize_html_class( $opts['preset'] );
	$classes[] = 'wbu-sidebar-' . sanitize_html_class( $opts['sidebar_position'] );
	$classes[] = ( $canvas_lum < 0.24 ) ? 'wbu-scheme-dark' : 'wbu-scheme-light';

	if ( ! empty( $opts['borderless'] ) ) {
		$classes[] = 'wbu-borderless';
	}

	if ( ! empty( $opts['ambient_glow'] ) ) {
		$classes[] = 'wbu-ambient-on';
	}

	if ( is_front_page() ) {
		$classes[] = 'wbu-is-storefront';
	}

	return $classes;
}
add_filter( 'body_class', 'wbrandedusa_body_classes' );

/**
 * Return a safe non-empty post title with an accessible (Untitled) fallback.
 *
 * @param int|WP_Post|null $post Optional post object or ID.
 * @return string
 */
function wbrandedusa_get_post_title( $post = null ) {
	$title = get_the_title( $post );
	$clean = trim( wp_strip_all_tags( (string) $title ) );

	if ( '' === $clean ) {
		return __( '(Untitled)', 'wbrandedusa' );
	}

	return $title;
}

/**
 * Return strict wp_kses allowlist for bundled inline SVG icons.
 *
 * @return array<string, array<string, bool>>
 */
function wbrandedusa_allowed_svg_tags() {
	return array(
		'svg'      => array(
			'class'           => true,
			'viewbox'         => true,
			'width'           => true,
			'height'          => true,
			'fill'            => true,
			'stroke'          => true,
			'stroke-width'    => true,
			'stroke-linecap'  => true,
			'stroke-linejoin' => true,
			'aria-hidden'     => true,
			'focusable'       => true,
		),
		'path'     => array(
			'd'               => true,
			'fill'            => true,
			'stroke'          => true,
			'stroke-width'    => true,
			'stroke-linecap'  => true,
			'stroke-linejoin' => true,
		),
		'circle'   => array(
			'cx'           => true,
			'cy'           => true,
			'r'            => true,
			'fill'         => true,
			'stroke'       => true,
			'stroke-width' => true,
		),
		'rect'     => array(
			'x'            => true,
			'y'            => true,
			'width'        => true,
			'height'       => true,
			'rx'           => true,
			'ry'           => true,
			'fill'         => true,
			'stroke'       => true,
			'stroke-width' => true,
		),
		'line'     => array(
			'x1'           => true,
			'y1'           => true,
			'x2'           => true,
			'y2'           => true,
			'stroke'       => true,
			'stroke-width' => true,
		),
		'polyline' => array(
			'points'       => true,
			'fill'         => true,
			'stroke'       => true,
			'stroke-width' => true,
		),
	);
}

/**
 * Return crisp inline SVG icon markup by name.
 *
 * @param string $name Icon identifier.
 * @return string
 */
function wbrandedusa_icon_svg( $name ) {
	$icons = array(
		'chevron-down'  => '<svg viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M2.5 4.25 L6 7.75 L9.5 4.25"/></svg>',
		'chevron-left'  => '<svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M10 3.5 L5.5 8 L10 12.5"/></svg>',
		'chevron-right' => '<svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M6 3.5 L10.5 8 L6 12.5"/></svg>',
		'arrow-right'   => '<svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M2.5 8 h11"/><path d="M9.5 4 l4 4 -4 4"/></svg>',
		'bag'           => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 8 h14 l-1 12.5 H6 z"/><path d="M8.5 10 V6.8 a3.5 3.5 0 0 1 7 0 V10"/></svg>',
		'search'        => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="11" cy="11" r="6.5"/><path d="M16 16 l4.5 4.5"/></svg>',
		'menu'          => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" aria-hidden="true" focusable="false"><path d="M4 7 h16"/><path d="M4 12 h16"/><path d="M4 17 h16"/></svg>',
		'close'         => '<svg width="18" height="18" viewBox="0 0 18 18" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" aria-hidden="true" focusable="false"><path d="M4.5 4.5 L13.5 13.5 M13.5 4.5 L4.5 13.5"/></svg>',
		'pause'         => '<svg class="wbu-icon-pause" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true" focusable="false"><rect x="4.5" y="3.5" width="2.2" height="9" rx="0.8"/><rect x="9.3" y="3.5" width="2.2" height="9" rx="0.8"/></svg>',
		'play'          => '<svg class="wbu-icon-play" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true" focusable="false"><path d="M5 3.3 L12.5 8 L5 12.7 Z"/></svg>',
		'shield'        => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M12 3 l7 3 v5.5 c0 4.6-3 8.5-7 9.5-4-1-7-4.9-7-9.5V6l7-3z"/><path d="M9 12.2 l2 2 4-4.2"/></svg>',
		'plane'         => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M21 16v-2l-8-5V3.5a1.5 1.5 0 0 0-3 0V9l-8 5v2l8-2.5V19l-2 1.5V22l3.5-1 3.5 1v-1.5L13 19v-5.5l8 2.5z"/></svg>',
		'whatsapp'      => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M20.5 11.8a8.5 8.5 0 0 1-12.5 7.5L3.5 20.5l1.3-4.3a8.5 8.5 0 1 1 15.7-4.4z"/><path d="M9.4 8.8c.2-.4.5-.4.7-.4h.5c.2 0 .4.1.5.4l.7 1.6c.1.2 0 .5-.1.6l-.5.6c-.1.1-.1.3 0 .5.4.8 1.3 1.7 2.2 2.1.2.1.4.1.5 0l.7-.6c.2-.2.4-.2.6-.1l1.5.7c.3.1.4.3.4.5v.5c0 .4-.4.9-.9 1.1-.8.3-2.2.2-4-.8-1.9-1-3.4-2.8-4.1-4.5-.5-1.2-.4-2.1 0-2.6z"/></svg>',
		'threads'       => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M19 12a7 7 0 1 0-2.2 5.1"/><path d="M15.4 11.5c-.2-2.2-1.4-3.5-3.4-3.5-1.5 0-2.7.8-3.1 2"/><path d="M15.4 11.5c.2 2.4-1 4.5-3.5 4.5-1.5 0-2.7-.8-2.7-2.1 0-1.4 1.3-2.3 3.2-2.3 1.1 0 2.1.2 3 .6 1.5.6 2.6 1.7 2.6 3.3 0 2.2-1.9 3.8-4.8 3.8-3.5 0-6.2-2.4-6.2-6.4"/></svg>',
		'instagram'     => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="3.5" y="3.5" width="17" height="17" rx="4.5"/><circle cx="12" cy="12" r="4"/><circle cx="17.2" cy="6.8" r="0.8" fill="currentColor" stroke="none"/></svg>',
		'facebook'      => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M14.5 20v-7.5h2.6l.4-3h-3V7.6c0-.9.3-1.6 1.6-1.6h1.5V3.3c-.3 0-1.2-.1-2.3-.1-2.3 0-3.8 1.4-3.8 4v2.3H9v3h2.5V20h3z"/></svg>',
		'x'             => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M4.5 4.5l15 15M19.5 4.5l-15 15"/></svg>',
		'youtube'       => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="3" y="6" width="18" height="12" rx="3"/><path d="M10.2 9.4 L15.2 12 L10.2 14.6 Z" fill="currentColor" stroke="none"/></svg>',
		'linkedin'      => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="3.5" y="3.5" width="17" height="17" rx="3"/><path d="M8 10.5v6"/><circle cx="8" cy="7.5" r="0.8" fill="currentColor" stroke="none"/><path d="M12 16.5v-3.5a2 2 0 0 1 4 0v3.5"/><path d="M12 10.5v6"/></svg>',
		'github'        => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M9 19c-4 1.2-4-2-5.5-2.5m11 4.5v-3.2a2.8 2.8 0 0 0-.8-2.2c2.6-.3 5.3-1.3 5.3-5.8a4.5 4.5 0 0 0-1.2-3.1 4.2 4.2 0 0 0-.1-3.1s-1-.3-3.2 1.2a11 11 0 0 0-5.8 0C6.5 3.3 5.5 3.6 5.5 3.6a4.2 4.2 0 0 0-.1 3.1 4.5 4.5 0 0 0-1.2 3.1c0 4.5 2.7 5.5 5.3 5.8a2.8 2.8 0 0 0-.8 2.2V21"/></svg>',
		'link'          => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M10 13.5a4.5 4.5 0 0 0 6.4 0l2.1-2.1a4.5 4.5 0 0 0-6.4-6.4L10.8 6.3"/><path d="M14 10.5a4.5 4.5 0 0 0-6.4 0l-2.1 2.1a4.5 4.5 0 0 0 6.4 6.4l1.3-1.3"/></svg>',
	);

	return isset( $icons[ $name ] ) ? $icons[ $name ] : $icons['link'];
}

/**
 * Echo a sanitized inline SVG icon.
 *
 * @param string $name Icon identifier.
 * @return void
 */
function wbrandedusa_the_icon( $name ) {
	echo wp_kses( wbrandedusa_icon_svg( $name ), wbrandedusa_allowed_svg_tags() );
}

/**
 * Detect icon identifier for a social link URL.
 *
 * @param string $url Social profile URL.
 * @return string
 */
function wbrandedusa_detect_social_icon( $url ) {
	$host = strtolower( (string) wp_parse_url( $url, PHP_URL_HOST ) );
	$map  = array(
		'threads.net'   => 'threads',
		'threads.com'   => 'threads',
		'instagram.com' => 'instagram',
		'wa.me'         => 'whatsapp',
		'whatsapp.com'  => 'whatsapp',
		'facebook.com'  => 'facebook',
		'fb.com'        => 'facebook',
		'twitter.com'   => 'x',
		'x.com'         => 'x',
		'youtube.com'   => 'youtube',
		'youtu.be'      => 'youtube',
		'linkedin.com'  => 'linkedin',
		'github.com'    => 'github',
	);

	foreach ( $map as $domain => $icon ) {
		if ( false !== strpos( $host, $domain ) ) {
			return $icon;
		}
	}

	return 'link';
}

/**
 * Render native WordPress Social Links Menu cleanly with automatic network icons.
 *
 * @param string $variant Visual style variant ('orb', 'outline', or 'pill').
 * @return void
 */
function wbrandedusa_render_social_menu( $variant = 'orb' ) {
	$locations = get_nav_menu_locations();
	if ( empty( $locations['social'] ) ) {
		return;
	}

	$items = wp_get_nav_menu_items( (int) $locations['social'] );
	if ( empty( $items ) || ! is_array( $items ) ) {
		return;
	}

	$variant_class = 'wbu-social--' . sanitize_html_class( $variant );
	echo '<nav class="wbu-social-links ' . esc_attr( $variant_class ) . '" aria-label="' . esc_attr__( 'Social Links', 'wbrandedusa' ) . '">';
	echo '<ul class="wbu-social-list">';
	foreach ( $items as $item ) {
		if ( empty( $item->url ) ) {
			continue;
		}
		$icon  = wbrandedusa_detect_social_icon( $item->url );
		$label = ! empty( $item->title ) ? $item->title : ucfirst( $icon );
		echo '<li>';
		echo '<a class="wbu-social-link" href="' . esc_url( $item->url ) . '" target="_blank" rel="noopener noreferrer" aria-label="' . esc_attr( $label ) . '">';
		echo wp_kses( wbrandedusa_icon_svg( $icon ), wbrandedusa_allowed_svg_tags() );
		if ( 'pill' === $variant ) {
			echo '<span>' . esc_html( $label ) . '</span>';
		}
		echo '</a>';
		echo '</li>';
	}
	echo '</ul>';
	echo '</nav>';
}

/**
 * Clean fallback primary navigation menu when no WordPress menu is assigned.
 *
 * @return void
 */
function wbrandedusa_fallback_nav() {
	echo '<ul class="wbu-nav-list">';
	echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Lookbook', 'wbrandedusa' ) . '</a></li>';

	if ( function_exists( 'wc_get_page_permalink' ) ) {
		$shop_url = wc_get_page_permalink( 'shop' );
		if ( $shop_url ) {
			echo '<li><a href="' . esc_url( $shop_url ) . '">' . esc_html__( 'Shop', 'wbrandedusa' ) . '</a></li>';
		}
	}

	$pages = get_pages(
		array(
			'number'      => 5,
			'sort_column' => 'menu_order,post_title',
			'post_status' => 'publish',
		)
	);

	if ( ! empty( $pages ) ) {
		foreach ( $pages as $page ) {
			if ( (int) get_option( 'page_on_front' ) === (int) $page->ID ) {
				continue;
			}
			echo '<li><a href="' . esc_url( get_permalink( $page->ID ) ) . '">' . esc_html( wbrandedusa_get_post_title( $page ) ) . '</a></li>';
		}
	}

	echo '<li><a href="#wbu-about-us">' . esc_html__( 'About Us', 'wbrandedusa' ) . '</a></li>';
	echo '</ul>';
}

/**
 * Check whether the current view should render a sidebar.
 *
 * @return bool
 */
function wbrandedusa_has_sidebar() {
	$opts = wbrandedusa_get_options();
	if ( 'none' === $opts['sidebar_position'] ) {
		return false;
	}
	if ( is_front_page() || is_404() ) {
		return false;
	}

	return is_active_sidebar( 'wbrandedusa-sidebar-1' );
}
