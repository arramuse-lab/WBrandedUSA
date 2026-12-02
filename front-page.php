<?php
/**
 * WBrandedUSA Storefront Front Page Template.
 *
 * Band 1: FashionLiveMockup-inspired full-bleed interactive studio lookbook hero
 *         (left editorial copy + center alpha-matted studio plates + right product rail
 *         + pagination dashes + bottom floating Liquid Glass Quick Bar + prev/next/pause controls).
 * Band 2: Curated Showcase Collection Grid (or WooCommerce featured catalog when active).
 * Band 3: New York Authentic Service Pillars (100% Authentic USA, Readystock & PO 3-4 Weeks, Concierge).
 * Band 4: Optional Latest Lookbook Journal / WordPress Posts.
 *
 * @package WBrandedUSA
 */

defined( 'ABSPATH' ) || exit;

get_header();

$wbrandedusa_opts     = wbrandedusa_get_options();
$wbrandedusa_showcase = wbrandedusa_get_showcase_items();
$wbrandedusa_first    = $wbrandedusa_showcase[0];
?>

<main id="wbu-main" class="wbu-main wbu-main--front" role="main" tabindex="-1">
	<!-- Band 1: Full-Viewport Interactive Lookbook Hero Stage -->
	<section
		class="wbu-hero"
		id="wbu-hero"
		aria-label="<?php esc_attr_e( 'WBrandedUSA Interactive Fashion Lookbook', 'wbrandedusa' ); ?>"
	>
		<div class="wbu-hero-stage" id="wbu-hero-stage">
			<!-- Left Copy Column -->
			<div class="wbu-hero-copy">
				<p class="wbu-hero-eyebrow" id="wbu-hero-eyebrow">
					<?php echo esc_html( $wbrandedusa_opts['hero_eyebrow'] ); ?>
				</p>
				<h1 class="wbu-title-mask" id="wbu-title-mask">
					<span class="wbu-title-text" id="wbu-hero-title"><?php echo esc_html( $wbrandedusa_first['title'] ); ?></span>
				</h1>
				<div class="wbu-price-mask" id="wbu-price-mask">
					<span class="wbu-price-text" id="wbu-hero-price"><?php echo esc_html( $wbrandedusa_first['price'] ); ?></span>
				</div>
				<div class="wbu-hero-meta-pill" id="wbu-hero-status-pill">
					<span class="wbu-status-dot" aria-hidden="true"></span>
					<span id="wbu-hero-status-text"><?php echo esc_html( $wbrandedusa_first['brand'] . ' · ' . $wbrandedusa_first['status'] ); ?></span>
				</div>
				<div class="wbu-hero-actions">
					<button
						type="button"
						class="wbu-shop-btn"
						id="wbu-shop-now-btn"
						aria-haspopup="dialog"
						aria-controls="wbu-details-modal"
					>
						<span><?php esc_html_e( 'Shop Now', 'wbrandedusa' ); ?></span>
						<?php wbrandedusa_the_icon( 'arrow-right' ); ?>
					</button>
					<a href="#wbu-collections" class="wbu-shop-btn wbu-shop-btn--ghost">
						<span><?php esc_html_e( 'Explore All', 'wbrandedusa' ); ?></span>
					</a>
				</div>
			</div>

			<!-- Center Crossfading Studio Model Plates -->
			<div class="wbu-hero-plates" id="wbu-hero-plates">
				<div class="wbu-hero-halo" aria-hidden="true"></div>
				<?php foreach ( $wbrandedusa_showcase as $wbrandedusa_idx => $wbrandedusa_piece ) : ?>
					<img
						class="wbu-hero-plate <?php echo 0 === $wbrandedusa_idx ? 'is-active' : ''; ?>"
						data-wbu-plate="<?php echo (int) $wbrandedusa_idx; ?>"
						src="<?php echo esc_url( $wbrandedusa_piece['image'] ); ?>"
						alt="<?php echo esc_attr( $wbrandedusa_piece['brand'] . ' — ' . $wbrandedusa_piece['title'] . ' (' . $wbrandedusa_piece['color'] . ')' ); ?>"
						width="880"
						height="1024"
						<?php echo 0 === $wbrandedusa_idx ? 'loading="eager" decoding="sync" fetchpriority="high"' : 'loading="lazy" decoding="async"'; ?>
						draggable="false"
					>
				<?php endforeach; ?>
			</div>

			<!-- Right Upcoming Product Rail + Pagination Dashes -->
			<div class="wbu-hero-rail-wrap">
				<div class="wbu-hero-rail" id="wbu-hero-rail" aria-label="<?php esc_attr_e( 'Lookbook pieces rail', 'wbrandedusa' ); ?>">
					<?php foreach ( $wbrandedusa_showcase as $wbrandedusa_ridx => $wbrandedusa_rpiece ) : ?>
						<button
							type="button"
							class="wbu-rail-card <?php echo 0 === $wbrandedusa_ridx ? 'is-active' : ''; ?>"
							data-wbu-rail-index="<?php echo (int) $wbrandedusa_ridx; ?>"
							aria-label="<?php echo esc_attr( $wbrandedusa_rpiece['title'] ); ?>"
							aria-pressed="<?php echo 0 === $wbrandedusa_ridx ? 'true' : 'false'; ?>"
						>
							<img
								src="<?php echo esc_url( $wbrandedusa_rpiece['thumb'] ); ?>"
								alt=""
								width="120"
								height="140"
								loading="lazy"
								decoding="async"
								aria-hidden="true"
							>
						</button>
					<?php endforeach; ?>
				</div>

				<div class="wbu-dots" id="wbu-dots" role="tablist" aria-label="<?php esc_attr_e( 'Select showcase piece', 'wbrandedusa' ); ?>">
					<?php foreach ( $wbrandedusa_showcase as $wbrandedusa_didx => $wbrandedusa_dpiece ) : ?>
						<button
							type="button"
							class="wbu-dot <?php echo 0 === $wbrandedusa_didx ? 'is-active' : ''; ?>"
							data-wbu-dot="<?php echo (int) $wbrandedusa_didx; ?>"
							role="tab"
							aria-selected="<?php echo 0 === $wbrandedusa_didx ? 'true' : 'false'; ?>"
							aria-label="<?php echo esc_attr( $wbrandedusa_dpiece['title'] ); ?>"
						></button>
					<?php endforeach; ?>
				</div>
			</div>

			<!-- Decorative Right-Edge Scroll Indicator -->
			<div class="wbu-edge-indicator" aria-hidden="true"></div>

			<!-- Bottom Floating Quick Product Pill (Liquid Glass / Studio Pill) -->
			<div class="wbu-cart-pill" id="wbu-cart-pill" role="region" aria-label="<?php esc_attr_e( 'Active product quick bar', 'wbrandedusa' ); ?>">
				<div class="wbu-pill-thumb">
					<img
						id="wbu-pill-thumb-img"
						src="<?php echo esc_url( $wbrandedusa_first['thumb'] ); ?>"
						alt=""
						width="44"
						height="51"
						aria-hidden="true"
					>
				</div>
				<div class="wbu-pill-meta">
					<div class="wbu-pill-name" id="wbu-pill-name"><?php echo esc_html( $wbrandedusa_first['title'] ); ?></div>
					<div class="wbu-pill-sub" id="wbu-pill-sub"><?php echo esc_html( $wbrandedusa_first['color'] . ' · ' . $wbrandedusa_first['status'] ); ?></div>
				</div>
				<div class="wbu-pill-price" id="wbu-pill-price"><?php echo esc_html( $wbrandedusa_first['price'] ); ?></div>
				<button
					type="button"
					class="wbu-pill-add-btn"
					id="wbu-pill-add-btn"
					aria-haspopup="dialog"
					aria-controls="wbu-details-modal"
				>
					<?php wbrandedusa_the_icon( 'bag' ); ?>
					<span><?php esc_html_e( 'Add to bag', 'wbrandedusa' ); ?></span>
				</button>
			</div>

			<!-- Bottom-Right Explicit Stage Controls -->
			<div class="wbu-stage-controls" role="group" aria-label="<?php esc_attr_e( 'Lookbook carousel controls', 'wbrandedusa' ); ?>">
				<button type="button" class="wbu-ctrl-btn" id="wbu-prev-btn" aria-label="<?php esc_attr_e( 'Previous look', 'wbrandedusa' ); ?>">
					<?php wbrandedusa_the_icon( 'chevron-left' ); ?>
				</button>
				<span class="wbu-drag-hint" aria-hidden="true">
					<span><?php esc_html_e( 'Swipe or click', 'wbrandedusa' ); ?></span>
					<?php wbrandedusa_the_icon( 'arrow-right' ); ?>
				</span>
				<button type="button" class="wbu-ctrl-btn" id="wbu-next-btn" aria-label="<?php esc_attr_e( 'Next look', 'wbrandedusa' ); ?>">
					<?php wbrandedusa_the_icon( 'chevron-right' ); ?>
				</button>
				<button
					type="button"
					class="wbu-ctrl-btn"
					id="wbu-pause-btn"
					aria-label="<?php esc_attr_e( 'Pause automatic rotation', 'wbrandedusa' ); ?>"
					aria-pressed="false"
				>
					<?php wbrandedusa_the_icon( 'pause' ); ?>
					<?php wbrandedusa_the_icon( 'play' ); ?>
				</button>
			</div>

			<div class="screen-reader-text" id="wbu-live-announcer" aria-live="polite" aria-atomic="true"></div>
		</div>
	</section>

	<!-- Band 2: Curated Collection Showcase Grid -->
	<section class="wbu-section wbu-collections-section" id="wbu-collections" aria-labelledby="wbu-collections-heading">
		<div class="wbu-container">
			<header class="wbu-section-header">
				<div>
					<p class="wbu-section-eyebrow"><?php esc_html_e( 'CURATED EDIT · NEW YORK TO JAKARTA', 'wbrandedusa' ); ?></p>
					<h2 class="wbu-section-title" id="wbu-collections-heading"><?php esc_html_e( 'Featured Showcase Collection', 'wbrandedusa' ); ?></h2>
				</div>
				<p class="wbu-section-lead">
					<?php esc_html_e( 'Every piece is sourced directly from authorized New York boutiques with guaranteed authenticity. Available in Jakarta Readystock and 3–4 week Pre-Order.', 'wbrandedusa' ); ?>
				</p>
			</header>

			<div class="wbu-product-grid">
				<?php foreach ( $wbrandedusa_showcase as $wbrandedusa_cidx => $wbrandedusa_card ) : ?>
					<article class="wbu-product-card">
						<button
							type="button"
							class="wbu-product-card-media"
							data-wbu-open-details="<?php echo (int) $wbrandedusa_cidx; ?>"
							aria-label="<?php echo esc_attr( sprintf( /* translators: %s: Product title. */ __( 'Inspect %s details', 'wbrandedusa' ), $wbrandedusa_card['title'] ) ); ?>"
						>
							<span class="wbu-product-badge"><?php echo esc_html( $wbrandedusa_card['status'] ); ?></span>
							<img
								src="<?php echo esc_url( $wbrandedusa_card['thumb'] ); ?>"
								alt="<?php echo esc_attr( $wbrandedusa_card['brand'] . ' ' . $wbrandedusa_card['title'] ); ?>"
								width="440"
								height="512"
								loading="lazy"
								decoding="async"
								class="wbu-product-card-img"
							>
						</button>
						<div class="wbu-product-card-body">
							<p class="wbu-product-brand"><?php echo esc_html( $wbrandedusa_card['brand'] ); ?></p>
							<h3 class="wbu-product-title">
								<button type="button" class="wbu-product-title-btn" data-wbu-open-details="<?php echo (int) $wbrandedusa_cidx; ?>">
									<?php echo esc_html( $wbrandedusa_card['title'] ); ?>
								</button>
							</h3>
							<p class="wbu-product-color"><?php echo esc_html( $wbrandedusa_card['color'] ); ?></p>
							<div class="wbu-product-card-foot">
								<span class="wbu-product-price"><?php echo esc_html( $wbrandedusa_card['price'] ); ?></span>
								<button
									type="button"
									class="wbu-card-action-btn"
									data-wbu-open-details="<?php echo (int) $wbrandedusa_cidx; ?>"
								>
									<?php esc_html_e( 'Quick View', 'wbrandedusa' ); ?>
								</button>
							</div>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<!-- Band 3: New York Authentic Brand Promise Pillars -->
	<section class="wbu-section wbu-pillars-section" id="wbu-service-pillars" aria-labelledby="wbu-pillars-heading">
		<div class="wbu-container">
			<h2 class="screen-reader-text" id="wbu-pillars-heading"><?php esc_html_e( 'Why Shop with WBrandedUSA', 'wbrandedusa' ); ?></h2>
			<div class="wbu-pillars-grid">
				<div class="wbu-pillar-card">
					<span class="wbu-pillar-icon" aria-hidden="true"><?php wbrandedusa_the_icon( 'shield' ); ?></span>
					<h3 class="wbu-pillar-title"><?php esc_html_e( '100% Authentic USA', 'wbrandedusa' ); ?></h3>
					<p class="wbu-pillar-text">
						<?php esc_html_e( 'Established in New York, USA since 2024. Every designer knit, handbag, and apparel drop is hand-selected directly from official US boutiques.', 'wbrandedusa' ); ?>
					</p>
				</div>

				<div class="wbu-pillar-card">
					<span class="wbu-pillar-icon" aria-hidden="true"><?php wbrandedusa_the_icon( 'plane' ); ?></span>
					<h3 class="wbu-pillar-title"><?php esc_html_e( 'Readystock & PO 3–4 Weeks', 'wbrandedusa' ); ?></h3>
					<p class="wbu-pillar-text">
						<?php esc_html_e( 'Shop curated readystock ready to dispatch from Jakarta, or reserve seasonal New York pieces via tracked pre-order with an ETA of 3–4 weeks.', 'wbrandedusa' ); ?>
					</p>
				</div>

				<div class="wbu-pillar-card">
					<span class="wbu-pillar-icon" aria-hidden="true"><?php wbrandedusa_the_icon( 'whatsapp' ); ?></span>
					<h3 class="wbu-pillar-title"><?php esc_html_e( 'Direct Personal Concierge', 'wbrandedusa' ); ?></h3>
					<p class="wbu-pillar-text">
						<?php esc_html_e( 'Curated personally by @windawinston. Reach us anytime on WhatsApp for live measurements, sizing recommendations, and special USA sourcing requests.', 'wbrandedusa' ); ?>
					</p>
				</div>
			</div>
		</div>
	</section>

	<?php if ( class_exists( 'WooCommerce' ) && function_exists( 'wc_get_products' ) ) : ?>
		<?php
		$wbrandedusa_wc_products = wc_get_products(
			array(
				'status' => 'publish',
				'limit'  => 4,
			)
		);
		if ( ! empty( $wbrandedusa_wc_products ) ) :
			?>
			<section class="wbu-section wbu-wc-showcase-section" aria-labelledby="wbu-wc-heading">
				<div class="wbu-container">
					<header class="wbu-section-header">
						<div>
							<p class="wbu-section-eyebrow"><?php esc_html_e( 'ONLINE BOUTIQUE', 'wbrandedusa' ); ?></p>
							<h2 class="wbu-section-title" id="wbu-wc-heading"><?php esc_html_e( 'Shop Live Catalog', 'wbrandedusa' ); ?></h2>
						</div>
						<a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="wbu-btn wbu-btn--outline wbu-btn--sm">
							<?php esc_html_e( 'View All Products', 'wbrandedusa' ); ?>
						</a>
					</header>
					<div class="wbu-product-grid">
						<?php foreach ( $wbrandedusa_wc_products as $wbrandedusa_wc_item ) : ?>
							<article class="wbu-product-card">
								<a href="<?php echo esc_url( $wbrandedusa_wc_item->get_permalink() ); ?>" class="wbu-product-card-media">
									<?php echo wp_kses_post( $wbrandedusa_wc_item->get_image( 'wbrandedusa-portrait', array( 'class' => 'wbu-product-card-img' ) ) ); ?>
								</a>
								<div class="wbu-product-card-body">
									<h3 class="wbu-product-title">
										<a href="<?php echo esc_url( $wbrandedusa_wc_item->get_permalink() ); ?>">
											<?php echo esc_html( $wbrandedusa_wc_item->get_name() ); ?>
										</a>
									</h3>
									<div class="wbu-product-card-foot">
										<span class="wbu-product-price"><?php echo wp_kses_post( $wbrandedusa_wc_item->get_price_html() ); ?></span>
										<a href="<?php echo esc_url( $wbrandedusa_wc_item->get_permalink() ); ?>" class="wbu-card-action-btn">
											<?php esc_html_e( 'View Piece', 'wbrandedusa' ); ?>
										</a>
									</div>
								</div>
							</article>
						<?php endforeach; ?>
					</div>
				</div>
			</section>
		<?php endif; ?>
	<?php endif; ?>

	<?php if ( ! empty( $wbrandedusa_opts['show_editorial_posts'] ) ) : ?>
		<?php
		$wbrandedusa_journal = new WP_Query(
			array(
				'post_type'           => 'post',
				'posts_per_page'      => 3,
				'ignore_sticky_posts' => false,
			)
		);
		if ( $wbrandedusa_journal->have_posts() ) :
			?>
			<section class="wbu-section wbu-journal-section" id="wbu-journal" aria-labelledby="wbu-journal-heading">
				<div class="wbu-container">
					<header class="wbu-section-header">
						<div>
							<p class="wbu-section-eyebrow"><?php esc_html_e( 'EDITORIAL JOURNAL', 'wbrandedusa' ); ?></p>
							<h2 class="wbu-section-title" id="wbu-journal-heading"><?php esc_html_e( 'Latest Style Notes & Drops', 'wbrandedusa' ); ?></h2>
						</div>
					</header>
					<div class="wbu-journal-grid">
						<?php
						$wbrandedusa_jidx = 0;
						while ( $wbrandedusa_journal->have_posts() ) :
							$wbrandedusa_journal->the_post();
							get_template_part(
								'template-parts/post-card',
								null,
								array(
									'is_lcp'  => false,
									'variant' => 'grid',
								)
							);
							$wbrandedusa_jidx++;
						endwhile;
						wp_reset_postdata();
						?>
					</div>
				</div>
			</section>
		<?php endif; ?>
	<?php endif; ?>
</main>

<?php
get_footer();
