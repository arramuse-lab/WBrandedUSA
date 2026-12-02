<?php
/**
 * Reusable LCP-Aware Post Card Template Part for WBrandedUSA.
 *
 * Supports untitled posts ((Untitled) fallback + clickable date link),
 * sticky posts (visible Featured badge), and responsive aspect-ratio cards.
 *
 * @package WBrandedUSA
 */

defined( 'ABSPATH' ) || exit;

$wbrandedusa_is_lcp  = ! empty( $args['is_lcp'] );
$wbrandedusa_variant = isset( $args['variant'] ) ? sanitize_html_class( $args['variant'] ) : 'list';
$wbrandedusa_cats    = get_the_category();
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'wbu-post-card wbu-post-card--' . $wbrandedusa_variant ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<a class="wbu-post-card-media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
			<?php
			the_post_thumbnail(
				'wbrandedusa-card',
				array(
					'class'         => 'wbu-post-card-img',
					'loading'       => $wbrandedusa_is_lcp ? 'eager' : 'lazy',
					'decoding'      => $wbrandedusa_is_lcp ? 'sync' : 'async',
					'fetchpriority' => $wbrandedusa_is_lcp ? 'high' : 'auto',
				)
			);
			?>
		</a>
	<?php endif; ?>

	<div class="wbu-post-card-body">
		<div class="wbu-post-card-meta">
			<?php if ( is_sticky() && is_home() && ! is_paged() ) : ?>
				<span class="wbu-sticky-badge"><?php esc_html_e( 'Featured', 'wbrandedusa' ); ?></span>
			<?php endif; ?>

			<?php if ( ! empty( $wbrandedusa_cats ) && ! is_wp_error( $wbrandedusa_cats ) ) : ?>
				<a class="wbu-cat-pill" href="<?php echo esc_url( get_category_link( $wbrandedusa_cats[0]->term_id ) ); ?>">
					<?php echo esc_html( $wbrandedusa_cats[0]->name ); ?>
				</a>
			<?php endif; ?>

			<a class="wbu-date-link" href="<?php the_permalink(); ?>">
				<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>">
					<?php echo esc_html( get_the_date( '' ) ); ?>
				</time>
			</a>
		</div>

		<h2 class="wbu-post-card-title">
			<a href="<?php the_permalink(); ?>"><?php echo esc_html( wbrandedusa_get_post_title() ); ?></a>
		</h2>

		<div class="wbu-post-card-excerpt">
			<?php the_excerpt(); ?>
		</div>

		<a class="wbu-read-more" href="<?php the_permalink(); ?>">
			<span><?php esc_html_e( 'Read Story', 'wbrandedusa' ); ?></span>
			<?php wbrandedusa_the_icon( 'arrow-right' ); ?>
		</a>
	</div>
</article>
