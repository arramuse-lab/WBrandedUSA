<?php
/**
 * Dynamic /llms.txt Agentic Browsing Markdown endpoint.
 *
 * Yields automatically if a physical llms.txt file exists in ABSPATH.
 *
 * @package WBrandedUSA_Companion
 */

defined( 'ABSPATH' ) || exit;

/**
 * Serve dynamic /llms.txt response on parse_request priority 1.
 *
 * @return void
 */
function wbrandedusa_companion_serve_llms_txt() {
	$opts = wbrandedusa_companion_get_options();
	if ( empty( $opts['llms_enabled'] ) ) {
		return;
	}

	if ( file_exists( ABSPATH . 'llms.txt' ) ) {
		return;
	}

	$req_uri  = isset( $_SERVER['REQUEST_URI'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '';
	$req_path = (string) wp_parse_url( $req_uri, PHP_URL_PATH );
	$base     = trailingslashit( (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH ) );

	if ( $req_path !== $base . 'llms.txt' ) {
		return;
	}

	status_header( 200 );
	header( 'Content-Type: text/plain; charset=utf-8' );
	header( 'X-Robots-Tag: noindex' );
	header( 'Cache-Control: public, max-age=3600' );

	$lines   = array();
	$lines[] = '# ' . get_bloginfo( 'name' );
	$lines[] = '';
	$desc    = get_bloginfo( 'description' );
	if ( $desc ) {
		$lines[] = '> ' . $desc;
		$lines[] = '';
	}

	$pages = get_pages(
		array(
			'number'      => 10,
			'sort_column' => 'menu_order,post_title',
			'post_status' => 'publish',
		)
	);
	if ( ! empty( $pages ) ) {
		$lines[] = '## Core Pages';
		foreach ( $pages as $page ) {
			$lines[] = '- [' . wp_strip_all_tags( $page->post_title ) . '](' . get_permalink( $page->ID ) . ')';
		}
		$lines[] = '';
	}

	$cats = get_categories(
		array(
			'hide_empty' => true,
			'number'     => 10,
		)
	);
	if ( ! empty( $cats ) && ! is_wp_error( $cats ) ) {
		$lines[] = '## Categories';
		foreach ( $cats as $cat ) {
			$link = get_category_link( $cat->term_id );
			if ( ! is_wp_error( $link ) ) {
				$lines[] = '- [' . $cat->name . '](' . $link . ')';
			}
		}
		$lines[] = '';
	}

	$posts = get_posts(
		array(
			'numberposts' => 10,
			'post_status' => 'publish',
		)
	);
	if ( ! empty( $posts ) ) {
		$lines[] = '## Recent Articles';
		foreach ( $posts as $post ) {
			$summary = wbrandedusa_companion_trim_text( $post->post_excerpt ? $post->post_excerpt : $post->post_content, 120 );
			$lines[] = '- [' . wp_strip_all_tags( $post->post_title ) . '](' . get_permalink( $post->ID ) . ')' . ( $summary ? ': ' . $summary : '' );
		}
		$lines[] = '';
	}

	echo implode( "\n", $lines ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Plain text Markdown response.
	exit;
}
add_action( 'parse_request', 'wbrandedusa_companion_serve_llms_txt', 1 );
