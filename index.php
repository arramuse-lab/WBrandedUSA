<?php
/**
 * Main Index / Blog Listing Template for WBrandedUSA.
 *
 * @package WBrandedUSA
 */

defined( 'ABSPATH' ) || exit;

get_header();

$wbrandedusa_has_sidebar = wbrandedusa_has_sidebar();
$wbrandedusa_blog_id     = (int) get_option( 'page_for_posts' );
$wbrandedusa_heading     = ( is_home() && ! is_front_page() && $wbrandedusa_blog_id )
	? wbrandedusa_get_post_title( $wbrandedusa_blog_id )
	: get_bloginfo( 'name' );
?>

<main id="wbu-main" class="wbu-main" role="main" tabindex="-1">
	<div class="wbu-container wbu-page-shell">
		<?php get_template_part( 'template-parts/breadcrumbs' ); ?>

		<header class="wbu-archive-header">
			<p class="wbu-section-eyebrow"><?php esc_html_e( 'EDITORIAL JOURNAL', 'wbrandedusa' ); ?></p>
			<h1 class="wbu-archive-title"><?php echo esc_html( $wbrandedusa_heading ); ?></h1>
			<?php if ( get_bloginfo( 'description' ) ) : ?>
				<p class="wbu-archive-desc"><?php bloginfo( 'description' ); ?></p>
			<?php endif; ?>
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
						<h2><?php esc_html_e( 'No entries published yet', 'wbrandedusa' ); ?></h2>
						<p><?php esc_html_e( 'Try searching for a piece, brand, or style note below.', 'wbrandedusa' ); ?></p>
						<?php get_search_form(); ?>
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
