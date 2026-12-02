<?php
/**
 * Comments Template for WBrandedUSA.
 *
 * @package WBrandedUSA
 */

defined( 'ABSPATH' ) || exit;

if ( post_password_required() ) {
	return;
}
?>

<section id="comments" class="wbu-comments-area" aria-label="<?php esc_attr_e( 'Comments', 'wbrandedusa' ); ?>">
	<?php if ( have_comments() ) : ?>
		<h2 class="wbu-comments-title">
			<?php
			$wbrandedusa_comment_count = get_comments_number();
			echo esc_html(
				sprintf(
					/* translators: 1: Number of comments, 2: Post title. */
					_nx(
						'%1$s Comment on “%2$s”',
						'%1$s Comments on “%2$s”',
						$wbrandedusa_comment_count,
						'comments title',
						'wbrandedusa'
					),
					number_format_i18n( $wbrandedusa_comment_count ),
					wbrandedusa_get_post_title()
				)
			);
			?>
		</h2>

		<ol class="wbu-comment-list">
			<?php
			wp_list_comments(
				array(
					'style'       => 'ol',
					'short_ping'  => true,
					'avatar_size' => 44,
				)
			);
			?>
		</ol>

		<?php
		the_comments_pagination(
			array(
				'prev_text' => __( 'Older Comments', 'wbrandedusa' ),
				'next_text' => __( 'Newer Comments', 'wbrandedusa' ),
			)
		);
		?>
	<?php endif; ?>

	<?php if ( ! comments_open() && get_comments_number() && post_type_supports( get_post_type(), 'comments' ) ) : ?>
		<p class="wbu-no-comments"><?php esc_html_e( 'Comments are closed.', 'wbrandedusa' ); ?></p>
	<?php endif; ?>

	<?php comment_form(); ?>
</section>
