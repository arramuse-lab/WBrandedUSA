<?php
/**
 * Archive Template for WBrandedUSA.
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
			<p class="wbu-section-eyebrow"><?php esc_html_e( 'ARCHIVE', 'wbrandedusa' ); ?></p>
			<h1 class="wbu-archive-title"><?php echo wp_kses_post( get_the_archive_title() ); ?></h1>
			<?php if ( get_the_archive_description() ) : ?>
				<div class="wbu-archive-desc"><?php echo wp_kses_post( get_the_archive_description() ); ?></div>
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
						<h2><?php esc_html_e( 'Nothing found in this archive', 'wbrandedusa' ); ?></h2>
						<p><?php esc_html_e( 'Browse another collection or search below.', 'wbrandedusa' ); ?></p>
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
