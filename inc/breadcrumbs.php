<?php
/**
 * Presentational breadcrumb trail builder for WBrandedUSA.
 *
 * Strictly presentational markup (no JSON-LD inside theme territory).
 *
 * @package WBrandedUSA
 */

defined( 'ABSPATH' ) || exit;

/**
 * Build an ordered array of breadcrumb items for the current view.
 *
 * @return array<int, array<string, string>>
 */
function wbrandedusa_get_breadcrumb_items() {
	if ( is_front_page() || is_404() ) {
		return array();
	}

	$items = array(
		array(
			'label' => __( 'Home', 'wbrandedusa' ),
			'url'   => home_url( '/' ),
		),
	);

	if ( is_home() ) {
		$blog_id = (int) get_option( 'page_for_posts' );
		$items[] = array(
			'label' => $blog_id ? wbrandedusa_get_post_title( $blog_id ) : __( 'Journal', 'wbrandedusa' ),
			'url'   => '',
		);
		return $items;
	}

	if ( is_singular( 'post' ) ) {
		$cats = get_the_category();
		if ( ! empty( $cats ) && ! is_wp_error( $cats ) ) {
			$primary   = $cats[0];
			$ancestors = array_reverse( get_ancestors( $primary->term_id, 'category' ) );
			foreach ( $ancestors as $ancestor_id ) {
				$ancestor = get_term( $ancestor_id, 'category' );
				if ( $ancestor && ! is_wp_error( $ancestor ) ) {
					$link = get_term_link( $ancestor );
					if ( ! is_wp_error( $link ) ) {
						$items[] = array(
							'label' => $ancestor->name,
							'url'   => $link,
						);
					}
				}
			}
			$cat_link = get_term_link( $primary );
			if ( ! is_wp_error( $cat_link ) ) {
				$items[] = array(
					'label' => $primary->name,
					'url'   => $cat_link,
				);
			}
		}
		$items[] = array(
			'label' => wbrandedusa_get_post_title(),
			'url'   => '',
		);
		return $items;
	}

	if ( is_page() ) {
		$ancestors = array_reverse( get_post_ancestors( get_the_ID() ) );
		foreach ( $ancestors as $ancestor_id ) {
			$items[] = array(
				'label' => wbrandedusa_get_post_title( $ancestor_id ),
				'url'   => get_permalink( $ancestor_id ),
			);
		}
		$items[] = array(
			'label' => wbrandedusa_get_post_title(),
			'url'   => '',
		);
		return $items;
	}

	if ( is_singular() ) {
		$ptype = get_post_type_object( get_post_type() );
		if ( $ptype && ! empty( $ptype->has_archive ) ) {
			$archive_link = get_post_type_archive_link( $ptype->name );
			if ( $archive_link ) {
				$items[] = array(
					'label' => $ptype->labels->name,
					'url'   => $archive_link,
				);
			}
		}
		$items[] = array(
			'label' => wbrandedusa_get_post_title(),
			'url'   => '',
		);
		return $items;
	}

	if ( is_category() || is_tag() || is_tax() ) {
		$term = get_queried_object();
		if ( $term instanceof WP_Term ) {
			if ( is_taxonomy_hierarchical( $term->taxonomy ) ) {
				$ancestors = array_reverse( get_ancestors( $term->term_id, $term->taxonomy ) );
				foreach ( $ancestors as $ancestor_id ) {
					$ancestor = get_term( $ancestor_id, $term->taxonomy );
					if ( $ancestor && ! is_wp_error( $ancestor ) ) {
						$link = get_term_link( $ancestor );
						if ( ! is_wp_error( $link ) ) {
							$items[] = array(
								'label' => $ancestor->name,
								'url'   => $link,
							);
						}
					}
				}
			}
			$items[] = array(
				'label' => $term->name,
				'url'   => '',
			);
		}
		return $items;
	}

	if ( is_post_type_archive() ) {
		$items[] = array(
			'label' => post_type_archive_title( '', false ),
			'url'   => '',
		);
		return $items;
	}

	if ( is_author() ) {
		$items[] = array(
			'label' => get_the_author(),
			'url'   => '',
		);
		return $items;
	}

	if ( is_search() ) {
		$items[] = array(
			/* translators: %s: Search query string. */
			'label' => sprintf( __( 'Search: %s', 'wbrandedusa' ), get_search_query() ),
			'url'   => '',
		);
		return $items;
	}

	if ( is_archive() ) {
		$items[] = array(
			'label' => wp_strip_all_tags( get_the_archive_title() ),
			'url'   => '',
		);
	}

	return $items;
}
