<?php
/**
 * Search Results Template for WBrandedUSA.
 *
 * @package WBrandedUSA
 */

defined( 'ABSPATH' ) || exit;

get_header();

$wbrandedusa_has_sidebar = wbrandedusa_has_sidebar();
?>

<main id="wbu-main" class="wbu-main" role="main" tabindex="-1">
	<div class="wbu-container wbu-page-shell">
		<?php get_template_part( 'template-parts/breadcrumbs' ); ?>

		<header class="wbu-archive-header">
			<p class="wbu-section-eyebrow"><?php esc_html_e( 'SEARCH RESULTS', 'wbrandedusa' ); ?></p>
			<h1 class="wbu-archive-title">
				<?php
				/* translators: %s: Search query. */
				echo esc_html( sprintf( __( 'Results for “%s”', 'wbrandedusa' ), get_search_query() ) );
				?>
			</h1>
			<div class="wbu-search-page-form">
				<?php get_search_form(); ?>
			</div>
		</header>

		<div class="wbu-content-grid <?php echo $wbrandedusa_has_sidebar ? 'has-sidebar' : 'no-sidebar'; ?>">
			<div class="wbu-content-primary">
				<?php if ( have_posts() ) : ?>
					<div class="wbu-post-list">
						<?php
						$wbrandedusa_idx = 0;
						while ( have_posts() ) :
							the_post();
							get_template_part(
								'template-parts/post-card',
								null,
								array(
									'is_lcp'  => ( 0 === $wbrandedusa_idx ),
									'variant' => 'list',
								)
							);
							$wbrandedusa_idx++;
						endwhile;
						?>
					</div>

					<?php
					the_posts_pagination(
						array(
							'mid_size'  => 2,
							'prev_text' => __( 'Previous', 'wbrandedusa' ),
							'next_text' => __( 'Next', 'wbrandedusa' ),
						)
					);
					?>
				<?php else : ?>
					<section class="wbu-empty-state">
						<h2><?php esc_html_e( 'No matching items found', 'wbrandedusa' ); ?></h2>
						<p><?php esc_html_e( 'Try a different keyword or return to the WBrandedUSA lookbook showcase.', 'wbrandedusa' ); ?></p>
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="wbu-btn wbu-btn--solid">
							<?php esc_html_e( 'Return to Lookbook', 'wbrandedusa' ); ?>
						</a>
					</section>
				<?php endif; ?>
			</div>

			<?php if ( $wbrandedusa_has_sidebar ) : ?>
				<?php get_sidebar(); ?>
			<?php endif; ?>
		</div>
	</div>
</main>

<?php
get_footer();
