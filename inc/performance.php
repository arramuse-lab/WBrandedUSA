<?php
/**
 * Presentational resource preload hints for fastest LCP and zero font flicker.
 *
 * Strictly presentational (<link rel="preload">) — zero core hook removals
 * or block stylesheet dequeueing inside theme territory.
 *
 * @package WBrandedUSA
 */

defined( 'ABSPATH' ) || exit;

/**
 * Output local WOFF2 font preloads and above-the-fold LCP image preload at wp_head priority 1.
 *
 * @return void
 */
function wbrandedusa_preload_critical_assets() {
	$font_base = get_template_directory_uri() . '/assets/fonts/';

	echo '<link rel="preload" href="' . esc_url( $font_base . 'inter-variable-latin.woff2' ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
	echo '<link rel="preload" href="' . esc_url( $font_base . 'archivo-display-latin.woff2' ) . '" as="font" type="font/woff2" crossorigin>' . "\n";

	if ( is_404() ) {
		return;
	}

	if ( is_front_page() ) {
		$items = wbrandedusa_get_showcase_items();
		if ( ! empty( $items[0]['image'] ) ) {
			echo '<link rel="preload" as="image" href="' . esc_url( $items[0]['image'] ) . '" fetchpriority="high">' . "\n";
		}
		return;
	}

	$thumb_id = 0;
	$size     = 'large';

	if ( is_singular() && has_post_thumbnail() ) {
		$thumb_id = (int) get_post_thumbnail_id();
		$size     = 'large';
	} elseif ( is_home() || is_archive() || is_search() ) {
		global $wp_query;
		if ( ! empty( $wp_query->posts[0] ) && has_post_thumbnail( $wp_query->posts[0]->ID ) ) {
			$thumb_id = (int) get_post_thumbnail_id( $wp_query->posts[0]->ID );
			$size     = 'wbrandedusa-card';
		}
	}

	if ( $thumb_id > 0 ) {
		$src    = wp_get_attachment_image_url( $thumb_id, $size );
		$srcset = wp_get_attachment_image_srcset( $thumb_id, $size );
		$sizes  = wp_get_attachment_image_sizes( $thumb_id, $size );

		if ( $src ) {
			echo '<link rel="preload" as="image" href="' . esc_url( $src ) . '" fetchpriority="high"';
			if ( $srcset ) {
				echo ' imagesrcset="' . esc_attr( $srcset ) . '"';
			}
			if ( $sizes ) {
				echo ' imagesizes="' . esc_attr( $sizes ) . '"';
			}
			echo '>' . "\n";
		}
	}
}
add_action( 'wp_head', 'wbrandedusa_preload_critical_assets', 1 );
