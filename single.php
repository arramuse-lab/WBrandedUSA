<?php
/**
 * Single Post Template for WBrandedUSA.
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
					$wbrandedusa_cats = get_the_category();
					?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'wbu-article-card' ); ?>>
						<header class="wbu-article-header">
							<?php if ( ! empty( $wbrandedusa_cats ) && ! is_wp_error( $wbrandedusa_cats ) ) : ?>
								<div class="wbu-article-cats">
									<?php foreach ( $wbrandedusa_cats as $wbrandedusa_cat ) : ?>
										<a class="wbu-cat-pill" href="<?php echo esc_url( get_category_link( $wbrandedusa_cat->term_id ) ); ?>">
											<?php echo esc_html( $wbrandedusa_cat->name ); ?>
										</a>
									<?php endforeach; ?>
								</div>
							<?php endif; ?>

							<h1 class="wbu-article-title"><?php echo esc_html( wbrandedusa_get_post_title() ); ?></h1>

							<div class="wbu-article-meta">
								<span class="wbu-meta-author">
									<?php
									echo get_avatar(
										get_the_author_meta( 'ID' ),
										32,
										'',
										get_the_author(),
										array(
											'class'   => 'wbu-meta-avatar',
											'loading' => 'lazy',
										)
									);
									?>
									<a href="<?php echo esc_url( get_author_posts_url( (int) get_the_author_meta( 'ID' ) ) ); ?>">
										<?php echo esc_html( get_the_author() ); ?>
									</a>
								</span>
								<span class="wbu-meta-sep" aria-hidden="true">·</span>
								<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>">
									<?php echo esc_html( get_the_date( '' ) ); ?>
								</time>
							</div>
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
								<?php if ( get_the_post_thumbnail_caption() ) : ?>
									<figcaption class="wbu-article-caption"><?php echo wp_kses_post( get_the_post_thumbnail_caption() ); ?></figcaption>
								<?php endif; ?>
							</figure>
						<?php endif; ?>

						<div class="entry-content wbu-entry-content">
							<?php
							the_content();

							wp_link_pages(
								array(
									'before' => '<nav class="wbu-page-links" aria-label="' . esc_attr__( 'Post pages', 'wbrandedusa' ) . '"><span class="wbu-page-links-label">' . esc_html__( 'Pages:', 'wbrandedusa' ) . '</span>',
									'after'  => '</nav>',
								)
							);
							?>
						</div>

						<?php $wbrandedusa_tags = get_the_tags(); ?>
						<?php if ( ! empty( $wbrandedusa_tags ) && ! is_wp_error( $wbrandedusa_tags ) ) : ?>
							<footer class="wbu-article-footer">
								<div class="wbu-tag-list">
									<?php foreach ( $wbrandedusa_tags as $wbrandedusa_tag ) : ?>
										<a class="wbu-tag-chip" href="<?php echo esc_url( get_tag_link( $wbrandedusa_tag->term_id ) ); ?>">
											#<?php echo esc_html( $wbrandedusa_tag->name ); ?>
										</a>
									<?php endforeach; ?>
								</div>
							</footer>
						<?php endif; ?>
					</article>

					<?php
					the_post_navigation(
						array(
							'prev_text' => '<span class="wbu-post-nav-label">' . esc_html__( 'Previous Story', 'wbrandedusa' ) . '</span><span class="wbu-post-nav-title">%title</span>',
							'next_text' => '<span class="wbu-post-nav-label">' . esc_html__( 'Next Story', 'wbrandedusa' ) . '</span><span class="wbu-post-nav-title">%title</span>',
						)
					);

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

		<?php get_template_part( 'template-parts/more-stories' ); ?>
	</div>
</main>

<?php
get_footer();
