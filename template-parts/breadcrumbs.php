<?php
/**
 * Accessible Presentational Breadcrumb Navigation for WBrandedUSA.
 *
 * @package WBrandedUSA
 */

defined( 'ABSPATH' ) || exit;

$wbrandedusa_crumbs = wbrandedusa_get_breadcrumb_items();
if ( empty( $wbrandedusa_crumbs ) ) {
	return;
}
$wbrandedusa_last = count( $wbrandedusa_crumbs ) - 1;
?>

<nav class="wbu-breadcrumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'wbrandedusa' ); ?>">
	<ol class="wbu-breadcrumb-list">
		<?php foreach ( $wbrandedusa_crumbs as $wbrandedusa_cidx => $wbrandedusa_crumb ) : ?>
			<li class="wbu-breadcrumb-item">
				<?php if ( $wbrandedusa_cidx < $wbrandedusa_last && ! empty( $wbrandedusa_crumb['url'] ) ) : ?>
					<a href="<?php echo esc_url( $wbrandedusa_crumb['url'] ); ?>">
						<?php echo esc_html( $wbrandedusa_crumb['label'] ); ?>
					</a>
					<span class="wbu-breadcrumb-sep" aria-hidden="true">/</span>
				<?php else : ?>
					<span aria-current="page"><?php echo esc_html( $wbrandedusa_crumb['label'] ); ?></span>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ol>
</nav>
