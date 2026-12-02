<?php
/**
 * WBrandedUSA Site Footer & Interactive Lookbook Modals.
 *
 * Renders the requested left-column "About Us" block with WBrandedUSA brand emblem,
 * New York USA provenance, Readystock & PO eta 3-4 Weeks, @windawinston Threads link,
 * WA 081298599997 concierge link, and Jakarta, ID location.
 *
 * @package WBrandedUSA
 */

defined( 'ABSPATH' ) || exit;

$wbrandedusa_opts     = wbrandedusa_get_options();
$wbrandedusa_showcase = wbrandedusa_get_showcase_items();
$wbrandedusa_wa_url   = 'https://wa.me/' . rawurlencode( $wbrandedusa_opts['about_wa_digits'] );
?>

<footer class="wbu-footer" id="wbu-footer" role="contentinfo">
	<div class="wbu-container wbu-footer-grid">
		<!-- Left Column: About Us (WBrandedUSA Brand Story & Concierge Info) -->
		<section class="wbu-footer-col wbu-footer-about" id="wbu-about-us" aria-labelledby="wbu-about-title">
			<h2 class="wbu-footer-heading" id="wbu-about-title">
				<?php echo esc_html( $wbrandedusa_opts['about_title'] ); ?>
			</h2>

			<div class="wbu-footer-brand-row">
				<img
					src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/wbrandedusa-logo.webp' ); ?>"
					alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>"
					width="84"
					height="84"
					loading="lazy"
					decoding="async"
					class="wbu-footer-logo"
				>
				<div class="wbu-footer-about-copy">
					<p class="wbu-about-line">
						<?php echo esc_html( $wbrandedusa_opts['about_established'] ); ?>
						<?php echo esc_html( $wbrandedusa_opts['about_shipping'] ); ?>
						<?php echo esc_html( $wbrandedusa_opts['about_by_label'] ); ?>
						<a
							href="<?php echo esc_url( $wbrandedusa_opts['about_handle_url'] ); ?>"
							target="_blank"
							rel="noopener noreferrer"
							class="wbu-about-link"
						><?php echo esc_html( $wbrandedusa_opts['about_handle'] ); ?></a>
					</p>
					<p class="wbu-about-line wbu-about-meta">
						<a
							href="<?php echo esc_url( $wbrandedusa_wa_url ); ?>"
							target="_blank"
							rel="noopener noreferrer"
							class="wbu-about-wa"
						>
							<?php wbrandedusa_the_icon( 'whatsapp' ); ?>
							<span><?php echo esc_html( $wbrandedusa_opts['about_wa_display'] ); ?></span>
						</a>
						<span class="wbu-about-location"><?php echo esc_html( $wbrandedusa_opts['about_location'] ); ?></span>
					</p>
				</div>
			</div>
		</section>

		<!-- Middle Column: Boutique Navigation -->
		<nav class="wbu-footer-col wbu-footer-nav-col" aria-label="<?php esc_attr_e( 'Footer Navigation', 'wbrandedusa' ); ?>">
			<h2 class="wbu-footer-heading"><?php esc_html_e( 'Boutique', 'wbrandedusa' ); ?></h2>
			<?php
			if ( has_nav_menu( 'footer' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'container'      => false,
						'menu_class'     => 'wbu-footer-menu',
						'depth'          => 1,
					)
				);
			} else {
				?>
				<ul class="wbu-footer-menu">
					<li><a href="<?php echo esc_url( home_url( '/#wbu-hero' ) ); ?>"><?php esc_html_e( 'Lookbook Showcase', 'wbrandedusa' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/#wbu-collections' ) ); ?>"><?php esc_html_e( 'Curated Collections', 'wbrandedusa' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/#wbu-service-pillars' ) ); ?>"><?php esc_html_e( 'Readystock & PO Guide', 'wbrandedusa' ); ?></a></li>
					<?php if ( function_exists( 'wc_get_page_permalink' ) && wc_get_page_permalink( 'shop' ) ) : ?>
						<li><a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'Shop All Products', 'wbrandedusa' ); ?></a></li>
					<?php endif; ?>
				</ul>
				<?php
			}
			?>
		</nav>

		<!-- Right Column: Social Links & Direct Concierge -->
		<div class="wbu-footer-col wbu-footer-connect">
			<h2 class="wbu-footer-heading"><?php esc_html_e( 'Concierge & Social', 'wbrandedusa' ); ?></h2>
			<p class="wbu-footer-connect-text">
				<?php esc_html_e( 'Need sizing guidance, live store checks from New York, or PO reservation updates? Message our Jakarta concierge directly.', 'wbrandedusa' ); ?>
			</p>
			<div class="wbu-footer-cta-row">
				<a
					href="<?php echo esc_url( $wbrandedusa_wa_url ); ?>"
					target="_blank"
					rel="noopener noreferrer"
					class="wbu-btn wbu-btn--solid wbu-btn--sm"
				>
					<?php wbrandedusa_the_icon( 'whatsapp' ); ?>
					<span><?php esc_html_e( 'Chat via WhatsApp', 'wbrandedusa' ); ?></span>
				</a>
				<a
					href="<?php echo esc_url( $wbrandedusa_opts['about_handle_url'] ); ?>"
					target="_blank"
					rel="noopener noreferrer"
					class="wbu-btn wbu-btn--outline wbu-btn--sm"
				>
					<?php wbrandedusa_the_icon( 'threads' ); ?>
					<span><?php echo esc_html( $wbrandedusa_opts['about_handle'] ); ?></span>
				</a>
			</div>
			<?php wbrandedusa_render_social_menu( 'orb' ); ?>
			<?php if ( is_active_sidebar( 'wbrandedusa-footer-1' ) ) : ?>
				<div class="wbu-footer-widgets">
					<?php dynamic_sidebar( 'wbrandedusa-footer-1' ); ?>
				</div>
			<?php endif; ?>
		</div>
	</div>

	<div class="wbu-footer-bottom">
		<div class="wbu-container wbu-footer-bottom-inner">
			<p class="wbu-copyright">
				<?php
				$wbrandedusa_copyright = ! empty( $wbrandedusa_opts['footer_copyright'] )
					? $wbrandedusa_opts['footer_copyright']
					: __( 'Copyright @ Komara 2026', 'wbrandedusa' );
				echo esc_html( $wbrandedusa_copyright );
				?>
			</p>
			<p class="wbu-footer-tagline">
				<span><?php esc_html_e( '100% Authentic New York Sourced · Jakarta, Indonesia', 'wbrandedusa' ); ?></span>
				<?php if ( ! empty( $wbrandedusa_opts['footer_credit_label'] ) ) : ?>
					<span class="wbu-footer-sep" aria-hidden="true">·</span>
					<?php if ( ! empty( $wbrandedusa_opts['footer_credit_url'] ) ) : ?>
						<a
							href="<?php echo esc_url( $wbrandedusa_opts['footer_credit_url'] ); ?>"
							target="_blank"
							rel="noopener noreferrer"
							class="wbu-footer-credit-link"
						><?php echo esc_html( $wbrandedusa_opts['footer_credit_label'] ); ?></a>
					<?php else : ?>
						<span class="wbu-footer-credit-link"><?php echo esc_html( $wbrandedusa_opts['footer_credit_label'] ); ?></span>
					<?php endif; ?>
				<?php endif; ?>
			</p>
		</div>
	</div>
</footer>

<!-- Collections Modal -->
<div class="wbu-modal-backdrop" id="wbu-collections-backdrop" hidden>
	<div
		class="wbu-modal wbu-modal--collections"
		id="wbu-collections-modal"
		role="dialog"
		aria-modal="true"
		aria-labelledby="wbu-collections-modal-title"
	>
		<div class="wbu-modal-header">
			<div>
				<p class="wbu-modal-eyebrow"><?php esc_html_e( 'NEW YORK AUTHENTIC · CURATED LOOKS', 'wbrandedusa' ); ?></p>
				<h2 class="wbu-modal-title" id="wbu-collections-modal-title"><?php esc_html_e( 'Collections', 'wbrandedusa' ); ?></h2>
			</div>
			<button type="button" class="wbu-modal-close" data-wbu-close-modal="collections" aria-label="<?php esc_attr_e( 'Close Collections dialog', 'wbrandedusa' ); ?>">
				<?php wbrandedusa_the_icon( 'close' ); ?>
			</button>
		</div>
		<div class="wbu-modal-body">
			<div class="wbu-collections-modal-grid">
				<?php foreach ( $wbrandedusa_showcase as $wbrandedusa_sidx => $wbrandedusa_item ) : ?>
					<button
						type="button"
						class="wbu-collection-pick <?php echo 0 === $wbrandedusa_sidx ? 'is-active' : ''; ?>"
						data-wbu-select-look="<?php echo (int) $wbrandedusa_sidx; ?>"
					>
						<span class="wbu-collection-pick-thumb">
							<img
								src="<?php echo esc_url( $wbrandedusa_item['thumb'] ); ?>"
								alt="<?php echo esc_attr( $wbrandedusa_item['title'] ); ?>"
								width="72"
								height="84"
								loading="lazy"
								decoding="async"
							>
						</span>
						<span class="wbu-collection-pick-info">
							<span class="wbu-collection-pick-badge"><?php echo esc_html( $wbrandedusa_item['status'] ); ?></span>
							<span class="wbu-collection-pick-title"><?php echo esc_html( $wbrandedusa_item['title'] ); ?></span>
							<span class="wbu-collection-pick-meta"><?php echo esc_html( $wbrandedusa_item['brand'] . ' · ' . $wbrandedusa_item['color'] ); ?></span>
							<span class="wbu-collection-pick-price"><?php echo esc_html( $wbrandedusa_item['price'] ); ?></span>
						</span>
					</button>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</div>

<!-- Product Details Modal -->
<div class="wbu-modal-backdrop" id="wbu-details-backdrop" hidden>
	<div
		class="wbu-modal wbu-modal--details"
		id="wbu-details-modal"
		role="dialog"
		aria-modal="true"
		aria-labelledby="wbu-details-modal-title"
	>
		<div class="wbu-modal-header">
			<div>
				<p class="wbu-modal-eyebrow" id="wbu-details-brand"><?php echo esc_html( $wbrandedusa_showcase[0]['brand'] ); ?></p>
				<h2 class="wbu-modal-title" id="wbu-details-modal-title"><?php echo esc_html( $wbrandedusa_showcase[0]['title'] ); ?></h2>
			</div>
			<button type="button" class="wbu-modal-close" data-wbu-close-modal="details" aria-label="<?php esc_attr_e( 'Close Product Details dialog', 'wbrandedusa' ); ?>">
				<?php wbrandedusa_the_icon( 'close' ); ?>
			</button>
		</div>
		<div class="wbu-modal-body wbu-details-layout">
			<div class="wbu-details-visual">
				<img
					id="wbu-details-img"
					src="<?php echo esc_url( $wbrandedusa_showcase[0]['image'] ); ?>"
					alt="<?php echo esc_attr( $wbrandedusa_showcase[0]['title'] ); ?>"
					width="440"
					height="512"
					loading="lazy"
					decoding="async"
				>
			</div>
			<div class="wbu-details-info">
				<div class="wbu-details-price-row">
					<span class="wbu-details-price" id="wbu-details-price"><?php echo esc_html( $wbrandedusa_showcase[0]['price'] ); ?></span>
					<span class="wbu-details-status" id="wbu-details-status"><?php echo esc_html( $wbrandedusa_showcase[0]['color'] . ' · ' . $wbrandedusa_showcase[0]['status'] ); ?></span>
				</div>
				<p class="wbu-details-desc" id="wbu-details-desc"><?php echo esc_html( $wbrandedusa_showcase[0]['description'] ); ?></p>

				<div class="wbu-size-block">
					<div class="wbu-size-header">
						<span id="wbu-size-label" class="wbu-size-label"><?php esc_html_e( 'Select Size', 'wbrandedusa' ); ?></span>
						<span class="wbu-size-selected" id="wbu-size-selected"><?php esc_html_e( 'Size: S', 'wbrandedusa' ); ?></span>
					</div>
					<div class="wbu-size-grid" id="wbu-size-grid" role="radiogroup" aria-labelledby="wbu-size-label">
						<button type="button" class="wbu-size-btn" data-wbu-size="XS" role="radio" aria-checked="false">XS</button>
						<button type="button" class="wbu-size-btn is-selected" data-wbu-size="S" role="radio" aria-checked="true">S</button>
						<button type="button" class="wbu-size-btn" data-wbu-size="M" role="radio" aria-checked="false">M</button>
						<button type="button" class="wbu-size-btn" data-wbu-size="L" role="radio" aria-checked="false">L</button>
						<button type="button" class="wbu-size-btn" data-wbu-size="XL" role="radio" aria-checked="false">XL</button>
					</div>
				</div>

				<div class="wbu-details-actions">
					<button type="button" class="wbu-btn wbu-btn--solid wbu-btn--full" id="wbu-details-add-btn">
						<?php wbrandedusa_the_icon( 'bag' ); ?>
						<span><?php esc_html_e( 'Add to Bag', 'wbrandedusa' ); ?></span>
					</button>
					<a
						href="<?php echo esc_url( $wbrandedusa_wa_url ); ?>"
						target="_blank"
						rel="noopener noreferrer"
						class="wbu-btn wbu-btn--outline wbu-btn--full"
						id="wbu-details-wa-btn"
					>
						<?php wbrandedusa_the_icon( 'whatsapp' ); ?>
						<span><?php esc_html_e( 'Order via WhatsApp', 'wbrandedusa' ); ?></span>
					</a>
				</div>
				<p class="wbu-modal-note">
					<?php esc_html_e( 'Authentic USA sourcing · Readystock ships from Jakarta, PO arrives in 3–4 weeks.', 'wbrandedusa' ); ?>
				</p>
			</div>
		</div>
	</div>
</div>

<!-- Shopping Bag Modal (Non-WooCommerce Showcase Concierge Bag) -->
<div class="wbu-modal-backdrop" id="wbu-bag-backdrop" hidden>
	<div
		class="wbu-modal wbu-modal--bag"
		id="wbu-bag-modal"
		role="dialog"
		aria-modal="true"
		aria-labelledby="wbu-bag-modal-title"
	>
		<div class="wbu-modal-header">
			<div>
				<p class="wbu-modal-eyebrow"><?php esc_html_e( 'WBRANDEDUSA CONCIERGE BAG', 'wbrandedusa' ); ?></p>
				<h2 class="wbu-modal-title" id="wbu-bag-modal-title"><?php esc_html_e( 'Shopping Bag', 'wbrandedusa' ); ?></h2>
			</div>
			<button type="button" class="wbu-modal-close" data-wbu-close-modal="bag" aria-label="<?php esc_attr_e( 'Close Shopping Bag dialog', 'wbrandedusa' ); ?>">
				<?php wbrandedusa_the_icon( 'close' ); ?>
			</button>
		</div>
		<div class="wbu-modal-body" id="wbu-bag-body"></div>
		<div class="wbu-bag-footer" id="wbu-bag-footer">
			<div class="wbu-bag-actions">
				<a
					href="<?php echo esc_url( $wbrandedusa_wa_url ); ?>"
					target="_blank"
					rel="noopener noreferrer"
					class="wbu-btn wbu-btn--solid wbu-btn--full"
					id="wbu-bag-wa-checkout"
				>
					<?php wbrandedusa_the_icon( 'whatsapp' ); ?>
					<span><?php esc_html_e( 'Send Order via WhatsApp', 'wbrandedusa' ); ?></span>
				</a>
				<button type="button" class="wbu-btn wbu-btn--ghost wbu-btn--sm" id="wbu-bag-clear-btn" hidden>
					<?php esc_html_e( 'Clear bag', 'wbrandedusa' ); ?>
				</button>
			</div>
		</div>
	</div>
</div>

<?php wp_footer(); ?>
</body>
</html>
