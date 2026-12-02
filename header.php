<?php
/**
 * WBrandedUSA Site Header.
 *
 * Implements a sticky Liquid Glass / Studio Lookbook navigation bar with
 * Collections drawer trigger, centered WBrandedUSA brand emblem + wordmark,
 * depth-3 keyboard-accessible menus, search popover, and shopping bag button.
 *
 * @package WBrandedUSA
 */

defined( 'ABSPATH' ) || exit;

$wbrandedusa_has_wc   = function_exists( 'WC' ) && WC()->cart;
$wbrandedusa_wc_count = $wbrandedusa_has_wc ? (int) WC()->cart->get_cart_contents_count() : 0;
$wbrandedusa_wc_url   = function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : '';
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div class="wbu-ambient" aria-hidden="true"></div>

<a class="wbu-skip-link screen-reader-text" href="#wbu-main">
	<?php esc_html_e( 'Skip to content', 'wbrandedusa' ); ?>
</a>

<header class="wbu-header" id="wbu-header" role="banner">
	<div class="wbu-header-inner">
		<div class="wbu-header-left">
			<button
				type="button"
				class="wbu-nav-collections"
				id="wbu-collections-btn"
				aria-haspopup="dialog"
				aria-controls="wbu-collections-modal"
			>
				<span><?php esc_html_e( 'Collections', 'wbrandedusa' ); ?></span>
				<?php wbrandedusa_the_icon( 'chevron-down' ); ?>
			</button>

			<nav class="wbu-primary-nav" id="wbu-primary-nav" aria-label="<?php esc_attr_e( 'Primary Navigation', 'wbrandedusa' ); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'wbu-nav-list',
						'depth'          => 3,
						'fallback_cb'    => 'wbrandedusa_fallback_nav',
					)
				);
				?>
			</nav>
		</div>

		<div class="wbu-brand">
			<?php if ( has_custom_logo() ) : ?>
				<div class="wbu-custom-logo-wrap"><?php the_custom_logo(); ?></div>
			<?php else : ?>
				<p class="wbu-site-title">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="wbu-brand-link" rel="home">
						<img
							src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/wbrandedusa-crest.webp' ); ?>"
							alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>"
							width="30"
							height="30"
							class="wbu-brand-crest"
							decoding="async"
						>
						<span class="wbu-brand-wordmark"><?php bloginfo( 'name' ); ?></span>
					</a>
				</p>
			<?php endif; ?>
		</div>

		<div class="wbu-header-actions">
			<button
				type="button"
				class="wbu-icon-btn"
				id="wbu-search-toggle"
				aria-label="<?php esc_attr_e( 'Toggle search', 'wbrandedusa' ); ?>"
				aria-expanded="false"
				aria-controls="wbu-search-popover"
			>
				<?php wbrandedusa_the_icon( 'search' ); ?>
			</button>

			<?php if ( $wbrandedusa_has_wc && $wbrandedusa_wc_url ) : ?>
				<a
					href="<?php echo esc_url( $wbrandedusa_wc_url ); ?>"
					class="wbu-icon-btn wbu-bag-btn"
					aria-label="<?php echo esc_attr( sprintf( /* translators: %d: Cart count. */ _n( 'Shopping bag, %d item', 'Shopping bag, %d items', $wbrandedusa_wc_count, 'wbrandedusa' ), $wbrandedusa_wc_count ) ); ?>"
				>
					<?php wbrandedusa_the_icon( 'bag' ); ?>
					<span class="wbu-bag-badge" aria-hidden="true"><?php echo (int) $wbrandedusa_wc_count; ?></span>
				</a>
			<?php else : ?>
				<button
					type="button"
					class="wbu-icon-btn wbu-bag-btn"
					id="wbu-bag-btn"
					aria-label="<?php esc_attr_e( 'Shopping bag, 0 items', 'wbrandedusa' ); ?>"
					aria-haspopup="dialog"
					aria-controls="wbu-bag-modal"
				>
					<?php wbrandedusa_the_icon( 'bag' ); ?>
					<span class="wbu-bag-badge" id="wbu-bag-badge" aria-hidden="true">0</span>
				</button>
			<?php endif; ?>

			<button
				type="button"
				class="wbu-icon-btn wbu-menu-toggle"
				id="wbu-menu-toggle"
				aria-label="<?php esc_attr_e( 'Toggle navigation menu', 'wbrandedusa' ); ?>"
				aria-expanded="false"
				aria-controls="wbu-mobile-nav"
			>
				<?php wbrandedusa_the_icon( 'menu' ); ?>
			</button>
		</div>
	</div>

	<!-- Accessible Header Search Popover -->
	<div class="wbu-search-popover" id="wbu-search-popover" hidden>
		<div class="wbu-search-popover-inner">
			<?php get_search_form(); ?>
		</div>
	</div>

	<!-- Accessible Mobile Navigation Drawer -->
	<nav
		class="wbu-mobile-nav"
		id="wbu-mobile-nav"
		aria-label="<?php esc_attr_e( 'Mobile Navigation', 'wbrandedusa' ); ?>"
		hidden
	>
		<div class="wbu-mobile-nav-inner">
			<button type="button" class="wbu-mobile-collections-btn" id="wbu-mobile-collections-btn">
				<span><?php esc_html_e( 'Browse Lookbook Collections', 'wbrandedusa' ); ?></span>
				<?php wbrandedusa_the_icon( 'arrow-right' ); ?>
			</button>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'wbu-mobile-nav-list',
					'depth'          => 3,
					'fallback_cb'    => 'wbrandedusa_fallback_nav',
				)
			);
			?>
		</div>
	</nav>
</header>

<?php if ( has_header_image() && ! is_front_page() ) : ?>
	<div class="wbu-custom-header-banner">
		<?php the_header_image_tag( array( 'class' => 'wbu-custom-header-img' ) ); ?>
	</div>
<?php endif; ?>
