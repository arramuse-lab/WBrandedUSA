<?php
/**
 * Technical SEO, 5-Plugin Auto-Yield, Connected Schema.org @graph JSON-LD
 * (with BreadcrumbList, BlogPosting, Person, ImageObject, WebSite, Organization),
 * Open Graph / Twitter Cards, wp_robots, non-singular canonicals,
 * and WooCommerce MerchantReturnPolicy enrichment.
 *
 * @package WBrandedUSA_Companion
 */

defined( 'ABSPATH' ) || exit;

/**
 * Detect whether any of the 5 major WordPress SEO plugins is active.
 *
 * Supported Auto-Yield plugins:
 * - Yoast SEO
 * - Rank Math SEO
 * - All in One SEO (AIOSEO)
 * - SEOPress
 * - The SEO Framework (TSF)
 *
 * @return bool
 */
function wbrandedusa_companion_has_seo_plugin() {
	$detected = (
		defined( 'WPSEO_VERSION' ) || class_exists( 'WPSEO_Frontend', false ) ||
		defined( 'RANK_MATH_VERSION' ) || class_exists( 'RankMath', false ) ||
		defined( 'AIOSEO_VERSION' ) || function_exists( 'aioseo' ) ||
		defined( 'SEOPRESS_VERSION' ) || function_exists( 'seopress_init' ) ||
		defined( 'THE_SEO_FRAMEWORK_VERSION' ) || function_exists( 'the_seo_framework' )
	);
	return (bool) apply_filters( 'wbrandedusa_companion_has_seo_plugin', $detected );
}

/**
 * Check whether companion SEO features should run on this request.
 *
 * @return bool
 */
function wbrandedusa_companion_seo_is_enabled() {
	$opts    = wbrandedusa_companion_get_options();
	$enabled = ! empty( $opts['seo_enabled'] ) && ! wbrandedusa_companion_has_seo_plugin();
	return (bool) apply_filters( 'wbrandedusa_companion_enable_seo', $enabled );
}

/**
 * Cleanly trim text on word boundaries to ~160 characters.
 *
 * @param string $raw Raw input text.
 * @param int    $max Max length.
 * @return string
 */
function wbrandedusa_companion_trim_text( $raw, $max = 160 ) {
	$text = strip_shortcodes( (string) $raw );
	if ( function_exists( 'excerpt_remove_blocks' ) ) {
		$text = excerpt_remove_blocks( $text );
	}
	$text = wp_strip_all_tags( $text );
	$text = html_entity_decode( $text, ENT_QUOTES | ENT_HTML5, 'UTF-8' );
	$text = trim( preg_replace( '/\s+/u', ' ', $text ) );

	$len = function_exists( 'mb_strlen' ) ? mb_strlen( $text, 'UTF-8' ) : strlen( $text );
	if ( $len <= $max ) {
		return $text;
	}
	$cut = function_exists( 'mb_substr' ) ? mb_substr( $text, 0, $max, 'UTF-8' ) : substr( $text, 0, $max );
	$cut = preg_replace( '/\s+\S*$/u', '', $cut );
	return rtrim( $cut, " \t\n\r\0\x0B.,;:" ) . '…';
}

/**
 * Resolve current page meta description.
 *
 * @return string
 */
function wbrandedusa_companion_get_description() {
	if ( is_singular() ) {
		$post = get_queried_object();
		if ( $post instanceof WP_Post ) {
			if ( ! empty( $post->post_excerpt ) ) {
				return wbrandedusa_companion_trim_text( $post->post_excerpt );
			}
			if ( ! empty( $post->post_content ) ) {
				return wbrandedusa_companion_trim_text( $post->post_content );
			}
		}
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$desc = term_description();
		if ( $desc ) {
			return wbrandedusa_companion_trim_text( $desc );
		}
		$term = get_queried_object();
		if ( $term instanceof WP_Term ) {
			/* translators: 1: Term name, 2: Site name. */
			return wbrandedusa_companion_trim_text( sprintf( __( 'Browse %1$s curated on %2$s.', 'wbrandedusa-companion' ), $term->name, get_bloginfo( 'name' ) ) );
		}
	} elseif ( is_author() ) {
		$bio = get_the_author_meta( 'description' );
		if ( $bio ) {
			return wbrandedusa_companion_trim_text( $bio );
		}
	}

	return wbrandedusa_companion_trim_text( get_bloginfo( 'description' ) );
}

/**
 * Resolve current canonical URL for non-singular and graph entities.
 *
 * @return string
 */
function wbrandedusa_companion_current_url() {
	if ( is_front_page() ) {
		return home_url( '/' );
	}
	if ( is_singular() ) {
		return (string) get_permalink();
	}
	if ( is_category() || is_tag() || is_tax() ) {
		$link = get_term_link( get_queried_object() );
		return is_wp_error( $link ) ? home_url( '/' ) : (string) $link;
	}
	if ( is_author() ) {
		return (string) get_author_posts_url( (int) get_queried_object_id() );
	}
	if ( is_post_type_archive() ) {
		return (string) get_post_type_archive_link( get_query_var( 'post_type' ) );
	}
	global $wp;
	$req = isset( $wp->request ) ? $wp->request : '';
	return home_url( $req ? trailingslashit( $req ) : '/' );
}

/**
 * Build theme-agnostic breadcrumb trail for BreadcrumbList schema.
 *
 * @return array<int, array<string, string>>
 */
function wbrandedusa_companion_get_breadcrumbs() {
	if ( is_front_page() || is_404() ) {
		return array();
	}

	if ( function_exists( 'wbrandedusa_get_breadcrumb_items' ) ) {
		return wbrandedusa_get_breadcrumb_items();
	}

	$items = array(
		array(
			'label' => __( 'Home', 'wbrandedusa-companion' ),
			'url'   => home_url( '/' ),
		),
	);

	if ( is_singular( 'post' ) ) {
		$cats = get_the_category();
		if ( ! empty( $cats ) && ! is_wp_error( $cats ) ) {
			$link = get_term_link( $cats[0] );
			if ( ! is_wp_error( $link ) ) {
				$items[] = array(
					'label' => $cats[0]->name,
					'url'   => $link,
				);
			}
		}
		$items[] = array(
			'label' => wp_strip_all_tags( get_the_title() ),
			'url'   => (string) get_permalink(),
		);
	} elseif ( is_page() ) {
		foreach ( array_reverse( get_post_ancestors( get_the_ID() ) ) as $ancestor_id ) {
			$items[] = array(
				'label' => wp_strip_all_tags( get_the_title( $ancestor_id ) ),
				'url'   => (string) get_permalink( $ancestor_id ),
			);
		}
		$items[] = array(
			'label' => wp_strip_all_tags( get_the_title() ),
			'url'   => (string) get_permalink(),
		);
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$term = get_queried_object();
		if ( $term instanceof WP_Term ) {
			$items[] = array(
				'label' => $term->name,
				'url'   => wbrandedusa_companion_current_url(),
			);
		}
	} elseif ( is_search() ) {
		$items[] = array(
			/* translators: %s: Search query. */
			'label' => sprintf( __( 'Search: %s', 'wbrandedusa-companion' ), get_search_query() ),
			'url'   => '',
		);
	} elseif ( is_archive() ) {
		$items[] = array(
			'label' => wp_strip_all_tags( get_the_archive_title() ),
			'url'   => wbrandedusa_companion_current_url(),
		);
	}

	return $items;
}

/**
 * Mark search and 404 views noindex, follow via wp_robots.
 *
 * @param array<string, mixed> $robots Robots directives.
 * @return array<string, mixed>
 */
function wbrandedusa_companion_robots( $robots ) {
	if ( ! wbrandedusa_companion_seo_is_enabled() ) {
		return $robots;
	}
	if ( is_search() || is_404() ) {
		$robots['noindex'] = true;
		$robots['follow']  = true;
	}
	return $robots;
}
add_filter( 'wp_robots', 'wbrandedusa_companion_robots' );

/**
 * Output meta description, non-singular canonical, Open Graph, Twitter Card, and connected Schema @graph JSON-LD.
 *
 * @return void
 */
function wbrandedusa_companion_head_output() {
	if ( ! wbrandedusa_companion_seo_is_enabled() ) {
		return;
	}

	$site_name = get_bloginfo( 'name' );
	$title     = wp_get_document_title();
	$desc      = wbrandedusa_companion_get_description();
	$url       = wbrandedusa_companion_current_url();
	$is_index  = ! is_search() && ! is_404();

	if ( $desc ) {
		echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
	}
	if ( $is_index && ! is_singular() && $url ) {
		echo '<link rel="canonical" href="' . esc_url( $url ) . '">' . "\n";
	}

	$img_url = '';
	$img_w   = 0;
	$img_h   = 0;
	$img_alt = '';

	if ( is_singular() && has_post_thumbnail() ) {
		$tid  = (int) get_post_thumbnail_id();
		$meta = wp_get_attachment_image_src( $tid, 'large' );
		if ( $meta ) {
			$img_url = $meta[0];
			$img_w   = (int) $meta[1];
			$img_h   = (int) $meta[2];
			$img_alt = (string) get_post_meta( $tid, '_wp_attachment_image_alt', true );
		}
	} elseif ( has_custom_logo() ) {
		$meta = wp_get_attachment_image_src( (int) get_theme_mod( 'custom_logo' ), 'full' );
		if ( $meta ) {
			$img_url = $meta[0];
			$img_w   = (int) $meta[1];
			$img_h   = (int) $meta[2];
			$img_alt = $site_name;
		}
	} elseif ( file_exists( get_template_directory() . '/assets/images/wbrandedusa-logo.jpg' ) ) {
		$img_url = get_template_directory_uri() . '/assets/images/wbrandedusa-logo.jpg';
		$img_w   = 640;
		$img_h   = 640;
		$img_alt = $site_name;
	}

	// Open Graph tags
	echo '<meta property="og:locale" content="' . esc_attr( get_locale() ) . '">' . "\n";
	echo '<meta property="og:type" content="' . esc_attr( is_singular( 'post' ) ? 'article' : 'website' ) . '">' . "\n";
	echo '<meta property="og:site_name" content="' . esc_attr( $site_name ) . '">' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( $title ) . '">' . "\n";
	if ( $desc ) {
		echo '<meta property="og:description" content="' . esc_attr( $desc ) . '">' . "\n";
	}
	if ( $is_index && $url ) {
		echo '<meta property="og:url" content="' . esc_url( $url ) . '">' . "\n";
	}
	if ( $img_url ) {
		echo '<meta property="og:image" content="' . esc_url( $img_url ) . '">' . "\n";
		if ( $img_w && $img_h ) {
			echo '<meta property="og:image:width" content="' . (int) $img_w . '">' . "\n";
			echo '<meta property="og:image:height" content="' . (int) $img_h . '">' . "\n";
		}
		if ( $img_alt ) {
			echo '<meta property="og:image:alt" content="' . esc_attr( $img_alt ) . '">' . "\n";
		}
	}
	if ( is_singular( 'post' ) ) {
		echo '<meta property="article:published_time" content="' . esc_attr( get_the_date( DATE_W3C ) ) . '">' . "\n";
		echo '<meta property="article:modified_time" content="' . esc_attr( get_the_modified_date( DATE_W3C ) ) . '">' . "\n";
	}

	// Twitter Card tags
	echo '<meta name="twitter:card" content="' . esc_attr( $img_url ? 'summary_large_image' : 'summary' ) . '">' . "\n";
	echo '<meta name="twitter:title" content="' . esc_attr( $title ) . '">' . "\n";
	if ( $desc ) {
		echo '<meta name="twitter:description" content="' . esc_attr( $desc ) . '">' . "\n";
	}
	if ( $img_url ) {
		echo '<meta name="twitter:image" content="' . esc_url( $img_url ) . '">' . "\n";
	}

	// Single Connected Schema.org @graph JSON-LD
	$home = home_url( '/' );
	$org  = array(
		'@type' => 'Organization',
		'@id'   => $home . '#organization',
		'name'  => $site_name,
		'url'   => $home,
	);
	if ( has_custom_logo() ) {
		$logo_meta = wp_get_attachment_image_src( (int) get_theme_mod( 'custom_logo' ), 'full' );
		if ( $logo_meta ) {
			$org['logo'] = array(
				'@type'  => 'ImageObject',
				'@id'    => $home . '#logo',
				'url'    => $logo_meta[0],
				'width'  => (int) $logo_meta[1],
				'height' => (int) $logo_meta[2],
			);
		}
	} elseif ( file_exists( get_template_directory() . '/assets/images/wbrandedusa-logo.jpg' ) ) {
		$org['logo'] = array(
			'@type'  => 'ImageObject',
			'@id'    => $home . '#logo',
			'url'    => get_template_directory_uri() . '/assets/images/wbrandedusa-logo.jpg',
			'width'  => 640,
			'height' => 640,
		);
	}

	$website = array(
		'@type'           => 'WebSite',
		'@id'             => $home . '#website',
		'url'             => $home,
		'name'            => $site_name,
		'publisher'       => array( '@id' => $home . '#organization' ),
		'potentialAction' => array(
			'@type'       => 'SearchAction',
			'target'      => $home . '?s={search_term_string}',
			'query-input' => 'required name=search_term_string',
		),
	);

	$page_type = 'WebPage';
	if ( is_search() ) {
		$page_type = 'SearchResultsPage';
	} elseif ( is_author() ) {
		$page_type = 'ProfilePage';
	} elseif ( is_archive() || is_home() ) {
		$page_type = 'CollectionPage';
	}

	$webpage = array(
		'@type'      => $page_type,
		'@id'        => $url . '#webpage',
		'url'        => $url,
		'name'       => $title,
		'isPartOf'   => array( '@id' => $home . '#website' ),
		'inLanguage' => get_bloginfo( 'language' ),
	);
	if ( $desc ) {
		$webpage['description'] = $desc;
	}

	$graph = array( $org, $website );

	if ( $img_url ) {
		$graph[]                       = array(
			'@type'  => 'ImageObject',
			'@id'    => $url . '#primaryimage',
			'url'    => $img_url,
			'width'  => $img_w,
			'height' => $img_h,
		);
		$webpage['primaryImageOfPage'] = array( '@id' => $url . '#primaryimage' );
	}

	$crumbs = wbrandedusa_companion_get_breadcrumbs();
	if ( ! empty( $crumbs ) ) {
		$item_list = array();
		foreach ( $crumbs as $pos => $crumb ) {
			$entry = array(
				'@type'    => 'ListItem',
				'position' => $pos + 1,
				'name'     => $crumb['label'],
			);
			if ( ! empty( $crumb['url'] ) ) {
				$entry['item'] = $crumb['url'];
			}
			$item_list[] = $entry;
		}
		$graph[]               = array(
			'@type'           => 'BreadcrumbList',
			'@id'             => $url . '#breadcrumb',
			'itemListElement' => $item_list,
		);
		$webpage['breadcrumb'] = array( '@id' => $url . '#breadcrumb' );
	}

	if ( is_author() ) {
		$author_id  = (int) get_queried_object_id();
		$author_url = get_author_posts_url( $author_id );
		$graph[]    = array(
			'@type' => 'Person',
			'@id'   => $author_url . '#person',
			'name'  => get_the_author_meta( 'display_name', $author_id ),
			'url'   => $author_url,
		);
		$webpage['mainEntity'] = array( '@id' => $author_url . '#person' );
	}

	$graph[] = $webpage;

	if ( is_singular( 'post' ) ) {
		$post_id    = (int) get_the_ID();
		$author_id  = (int) get_post_field( 'post_author', $post_id );
		$author_url = get_author_posts_url( $author_id );
		$graph[]    = array(
			'@type' => 'Person',
			'@id'   => $author_url . '#person',
			'name'  => get_the_author_meta( 'display_name', $author_id ),
			'url'   => $author_url,
		);

		$article = array(
			'@type'            => 'BlogPosting',
			'@id'              => $url . '#article',
			'headline'         => wp_strip_all_tags( get_the_title( $post_id ) ),
			'datePublished'    => get_the_date( DATE_W3C, $post_id ),
			'dateModified'     => get_the_modified_date( DATE_W3C, $post_id ),
			'author'           => array( '@id' => $author_url . '#person' ),
			'publisher'        => array( '@id' => $home . '#organization' ),
			'mainEntityOfPage' => array( '@id' => $url . '#webpage' ),
			'wordCount'        => str_word_count( wp_strip_all_tags( get_post_field( 'post_content', $post_id ) ) ),
		);

		$cats = get_the_category( $post_id );
		if ( ! empty( $cats ) && ! is_wp_error( $cats ) ) {
			$article['articleSection'] = wp_list_pluck( $cats, 'name' );
		}

		$tags = get_the_tags( $post_id );
		if ( ! empty( $tags ) && ! is_wp_error( $tags ) ) {
			$article['keywords'] = implode( ', ', wp_list_pluck( $tags, 'name' ) );
		}

		if ( $img_url ) {
			$article['image'] = array( '@id' => $url . '#primaryimage' );
		}
		$graph[] = $article;
	}

	$payload = array(
		'@context' => 'https://schema.org',
		'@graph'   => $graph,
	);
	echo '<script type="application/ld+json">' . wp_json_encode( $payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}
add_action( 'wp_head', 'wbrandedusa_companion_head_output', 5 );

/**
 * Build configured MerchantReturnPolicy schema payload for WooCommerce offers.
 *
 * @return array<string, mixed>
 */
function wbrandedusa_companion_build_return_policy() {
	$opts = wbrandedusa_companion_get_options();

	$policy = array(
		'@type'                => 'MerchantReturnPolicy',
		'applicableCountry'    => $opts['return_country'],
		'returnPolicyCategory' => $opts['return_category'],
		'returnMethod'         => $opts['return_method'],
		'returnFees'           => $opts['return_fees'],
	);
	if ( 'https://schema.org/MerchantReturnFiniteReturnWindow' === $opts['return_category'] && (int) $opts['return_days'] > 0 ) {
		$policy['merchantReturnDays'] = (int) $opts['return_days'];
	}

	return apply_filters( 'wbrandedusa_companion_merchant_return_policy', $policy );
}

/**
 * Enrich WooCommerce Product Offer structured data with MerchantReturnPolicy.
 *
 * @param array<string, mixed> $markup Structured data array for an offer.
 * @return array<string, mixed>
 */
function wbrandedusa_companion_wc_return_policy( $markup ) {
	if ( ! wbrandedusa_companion_seo_is_enabled() ) {
		return $markup;
	}

	if ( empty( $markup['hasMerchantReturnPolicy'] ) ) {
		$markup['hasMerchantReturnPolicy'] = wbrandedusa_companion_build_return_policy();
	}

	return $markup;
}
add_filter( 'woocommerce_structured_data_product_offer', 'wbrandedusa_companion_wc_return_policy' );

/**
 * Ensure WooCommerce Product schema offers also include MerchantReturnPolicy when filtered at Product level.
 *
 * @param array<string, mixed> $markup Structured data array for a product.
 * @return array<string, mixed>
 */
function wbrandedusa_companion_wc_product_return_policy( $markup ) {
	if ( ! wbrandedusa_companion_seo_is_enabled() ) {
		return $markup;
	}

	if ( empty( $markup['offers'] ) || ! is_array( $markup['offers'] ) ) {
		return $markup;
	}

	$policy = wbrandedusa_companion_build_return_policy();
	if ( isset( $markup['offers']['@type'] ) ) {
		if ( empty( $markup['offers']['hasMerchantReturnPolicy'] ) ) {
			$markup['offers']['hasMerchantReturnPolicy'] = $policy;
		}
	} else {
		foreach ( $markup['offers'] as $idx => $offer ) {
			if ( is_array( $offer ) && empty( $offer['hasMerchantReturnPolicy'] ) ) {
				$markup['offers'][ $idx ]['hasMerchantReturnPolicy'] = $policy;
			}
		}
	}

	return $markup;
}
add_filter( 'woocommerce_structured_data_product', 'wbrandedusa_companion_wc_product_return_policy' );
