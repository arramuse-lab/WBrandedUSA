<?php
/**
 * Standard Page Template for WBrandedUSA.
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

		<div class="wbu-content-grid <?php echo $wbrandedusa_has_sidebar ? 'has-sidebar' : 'no-sidebar'; ?>">
			<div class="wbu-content-primary">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'wbu-article-card' ); ?>>
						<header class="wbu-article-header">
							<h1 class="wbu-article-title"><?php echo esc_html( wbrandedusa_get_post_title() ); ?></h1>
						</header>

						<?php if ( has_post_thumbnail() ) : ?>
							<figure class="wbu-article-hero">
								<?php
								the_post_thumbnail(
									'large',
									array(
										'class'         => 'wbu-article-hero-img',
										'loading'       => 'eager',
										'decoding'      => 'sync',
										'fetchpriority' => 'high',
									)
								);
								?>
							</figure>
						<?php endif; ?>

						<div class="entry-content wbu-entry-content">
							<?php
							the_content();

							wp_link_pages(
								array(
									'before' => '<nav class="wbu-page-links" aria-label="' . esc_attr__( 'Page navigation', 'wbrandedusa' ) . '"><span class="wbu-page-links-label">' . esc_html__( 'Pages:', 'wbrandedusa' ) . '</span>',
									'after'  => '</nav>',
								)
							);
							?>
						</div>
					</article>

					<?php
					if ( comments_open() || get_comments_number() ) {
						comments_template();
					}
				endwhile;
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
