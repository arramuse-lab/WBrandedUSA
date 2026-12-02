<?php
/**
 * 404 Not Found Template for WBrandedUSA.
 *
 * @package WBrandedUSA
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main id="wbu-main" class="wbu-main" role="main" tabindex="-1">
	<div class="wbu-container wbu-page-shell">
		<section class="wbu-404-card">
			<p class="wbu-section-eyebrow"><?php esc_html_e( 'ERROR 404', 'wbrandedusa' ); ?></p>
			<h1 class="wbu-404-title"><?php esc_html_e( 'Page Not Found', 'wbrandedusa' ); ?></h1>
			<p class="wbu-404-desc">
				<?php esc_html_e( 'The look or story you are looking for may have sold out or moved. Search below or return to our curated New York showcase.', 'wbrandedusa' ); ?>
			</p>
			<div class="wbu-404-search">
				<?php get_search_form(); ?>
			</div>
			<div class="wbu-404-actions">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="wbu-btn wbu-btn--solid">
					<?php esc_html_e( 'Back to Lookbook Home', 'wbrandedusa' ); ?>
				</a>
			</div>
		</section>
	</div>
</main>

<?php
get_footer();
