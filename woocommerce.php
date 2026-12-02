<?php
/**
 * WooCommerce Wrapper Template for WBrandedUSA.
 *
 * @package WBrandedUSA
 */

defined( 'ABSPATH' ) || exit;

get_header();

$wbrandedusa_has_sidebar = wbrandedusa_has_sidebar() && ! is_product();
?>

<main id="wbu-main" class="wbu-main" role="main" tabindex="-1">
	<div class="wbu-container wbu-page-shell wbu-wc-shell">
		<?php get_template_part( 'template-parts/breadcrumbs' ); ?>

		<div class="wbu-content-grid <?php echo $wbrandedusa_has_sidebar ? 'has-sidebar' : 'no-sidebar'; ?>">
			<div class="wbu-content-primary wbu-wc-card">
				<?php
				if ( function_exists( 'woocommerce_content' ) ) {
					woocommerce_content();
				}
				?>
			</div>

			<?php if ( $wbrandedusa_has_sidebar ) : ?>
				<?php get_sidebar(); ?>
			<?php endif; ?>
		</div>
	</div>
</main>

<?php
get_footer();
