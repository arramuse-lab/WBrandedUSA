<?php
/**
 * More Stories Showcase Band above Footer on Single Posts.
 *
 * @package WBrandedUSA
 */

defined( 'ABSPATH' ) || exit;

$wbrandedusa_current_id = get_the_ID();
$wbrandedusa_related    = new WP_Query(
	array(
		'post_type'           => 'post',
		'posts_per_page'      => 3,
		'post__not_in'        => $wbrandedusa_current_id ? array( $wbrandedusa_current_id ) : array(),
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);

if ( ! $wbrandedusa_related->have_posts() ) {
	return;
}
?>

<section class="wbu-more-stories" aria-labelledby="wbu-more-stories-title">
	<h2 class="wbu-section-title wbu-more-stories-heading" id="wbu-more-stories-title">
		<?php esc_html_e( 'More from the Journal', 'wbrandedusa' ); ?>
	</h2>
	<div class="wbu-journal-grid">
		<?php
		while ( $wbrandedusa_related->have_posts() ) :
			$wbrandedusa_related->the_post();
			get_template_part(
				'template-parts/post-card',
				null,
				array(
					'is_lcp'  => false,
					'variant' => 'grid',
				)
			);
		endwhile;
		wp_reset_postdata();
		?>
	</div>
</section>
