<?php
/**
 * Custom Block Styles and Block Patterns for WBrandedUSA.
 *
 * Ensures seamless Block Editor integration and zero RECOMMENDED notices
 * in official WordPress/theme-check.
 *
 * @package WBrandedUSA
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register theme-specific block styles mirrored in theme.css and editor-style.css.
 *
 * @return void
 */
function wbrandedusa_register_block_styles() {
	if ( ! function_exists( 'register_block_style' ) ) {
		return;
	}

	register_block_style(
		'core/group',
		array(
			'name'  => 'wbrandedusa-liquid-glass',
			'label' => __( 'Liquid Glass Panel', 'wbrandedusa' ),
		)
	);

	register_block_style(
		'core/quote',
		array(
			'name'  => 'wbrandedusa-editorial-quote',
			'label' => __( 'Editorial Glass Quote', 'wbrandedusa' ),
		)
	);

	register_block_style(
		'core/button',
		array(
			'name'  => 'wbrandedusa-lookbook-outline',
			'label' => __( 'Lookbook Hairline Outline', 'wbrandedusa' ),
		)
	);

	register_block_style(
		'core/image',
		array(
			'name'  => 'wbrandedusa-studio-frame',
			'label' => __( 'Liquid Glass Studio Frame', 'wbrandedusa' ),
		)
	);
}
add_action( 'init', 'wbrandedusa_register_block_styles' );

/**
 * Register WBrandedUSA block pattern category and curated patterns.
 *
 * @return void
 */
function wbrandedusa_register_block_patterns() {
	if ( function_exists( 'register_block_pattern_category' ) ) {
		register_block_pattern_category(
			'wbrandedusa',
			array(
				'label' => __( 'WBrandedUSA Boutique', 'wbrandedusa' ),
			)
		);
	}

	if ( ! function_exists( 'register_block_pattern' ) ) {
		return;
	}

	$banner_content = '<!-- wp:group {"className":"is-style-wbrandedusa-liquid-glass","layout":{"type":"constrained"}} -->'
		. '<div class="wp-block-group is-style-wbrandedusa-liquid-glass">'
		. '<!-- wp:paragraph {"style":{"typography":{"letterSpacing":"0.18em","textTransform":"uppercase","fontSize":"0.75rem"}}} -->'
		. '<p style="font-size:0.75rem;letter-spacing:0.18em;text-transform:uppercase">' . esc_html__( 'NEW YORK AUTHENTIC · READYSTOCK & PO', 'wbrandedusa' ) . '</p>'
		. '<!-- /wp:paragraph -->'
		. '<!-- wp:heading {"level":2} -->'
		. '<h2>' . esc_html__( 'Curated Luxury Pieces Sourced Directly from New York', 'wbrandedusa' ) . '</h2>'
		. '<!-- /wp:heading -->'
		. '<!-- wp:paragraph -->'
		. '<p>' . esc_html__( 'Discover readystock essentials in Jakarta or reserve authentic US designer pieces with an estimated 3–4 week pre-order arrival.', 'wbrandedusa' ) . '</p>'
		. '<!-- /wp:paragraph -->'
		. '<!-- wp:buttons -->'
		. '<div class="wp-block-buttons">'
		. '<!-- wp:button {"className":"is-style-wbrandedusa-lookbook-outline"} -->'
		. '<div class="wp-block-button is-style-wbrandedusa-lookbook-outline"><a class="wp-block-button__link wp-element-button" href="#wbu-collections">' . esc_html__( 'Explore Collection', 'wbrandedusa' ) . '</a></div>'
		. '<!-- /wp:button -->'
		. '</div>'
		. '<!-- /wp:buttons -->'
		. '</div>'
		. '<!-- /wp:group -->';

	register_block_pattern(
		'wbrandedusa/liquid-glass-banner',
		array(
			'title'       => __( 'Liquid Glass Lookbook Banner', 'wbrandedusa' ),
			'description' => __( 'A frosted Liquid Glass callout banner for seasonal New York drops and pre-order announcements.', 'wbrandedusa' ),
			'categories'  => array( 'wbrandedusa', 'featured' ),
			'content'     => $banner_content,
		)
	);

	$pillars_content = '<!-- wp:columns -->'
		. '<div class="wp-block-columns">'
		. '<!-- wp:column -->'
		. '<div class="wp-block-column"><!-- wp:group {"className":"is-style-wbrandedusa-liquid-glass"} --><div class="wp-block-group is-style-wbrandedusa-liquid-glass"><!-- wp:heading {"level":3} --><h3>' . esc_html__( '100% Authentic USA', 'wbrandedusa' ) . '</h3><!-- /wp:heading --><!-- wp:paragraph --><p>' . esc_html__( 'Hand-picked directly from official boutiques and authorized department stores in New York since 2024.', 'wbrandedusa' ) . '</p><!-- /wp:paragraph --></div><!-- /wp:group --></div>'
		. '<!-- /wp:column -->'
		. '<!-- wp:column -->'
		. '<div class="wp-block-column"><!-- wp:group {"className":"is-style-wbrandedusa-liquid-glass"} --><div class="wp-block-group is-style-wbrandedusa-liquid-glass"><!-- wp:heading {"level":3} --><h3>' . esc_html__( 'Readystock & PO 3–4 Weeks', 'wbrandedusa' ) . '</h3><!-- /wp:heading --><!-- wp:paragraph --><p>' . esc_html__( 'Immediate Jakarta dispatch for readystock pieces and reliable air cargo pre-orders arriving in 3–4 weeks.', 'wbrandedusa' ) . '</p><!-- /wp:paragraph --></div><!-- /wp:group --></div>'
		. '<!-- /wp:column -->'
		. '<!-- wp:column -->'
		. '<div class="wp-block-column"><!-- wp:group {"className":"is-style-wbrandedusa-liquid-glass"} --><div class="wp-block-group is-style-wbrandedusa-liquid-glass"><!-- wp:heading {"level":3} --><h3>' . esc_html__( 'Personal Concierge', 'wbrandedusa' ) . '</h3><!-- /wp:heading --><!-- wp:paragraph --><p>' . esc_html__( 'Direct sizing advice and personal shopping assistance via WhatsApp and Threads from our Jakarta team.', 'wbrandedusa' ) . '</p><!-- /wp:paragraph --></div><!-- /wp:group --></div>'
		. '<!-- /wp:column -->'
		. '</div>'
		. '<!-- /wp:columns -->';

	register_block_pattern(
		'wbrandedusa/authenticity-pillars',
		array(
			'title'       => __( 'Boutique Authenticity Pillars', 'wbrandedusa' ),
			'description' => __( 'Three Liquid Glass feature cards highlighting New York authenticity, Readystock & PO ETA, and personal concierge service.', 'wbrandedusa' ),
			'categories'  => array( 'wbrandedusa', 'columns' ),
			'content'     => $pillars_content,
		)
	);
}
add_action( 'init', 'wbrandedusa_register_block_patterns' );
