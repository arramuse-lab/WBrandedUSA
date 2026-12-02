<?php
/**
 * Accessible & WebMCP-Annotated Search Form for WBrandedUSA.
 *
 * @package WBrandedUSA
 */

defined( 'ABSPATH' ) || exit;

$wbrandedusa_search_id = wp_unique_id( 'wbu-search-' );
?>
<form
	role="search"
	method="get"
	class="wbu-search-form"
	action="<?php echo esc_url( home_url( '/' ) ); ?>"
	toolname="search_wbrandedusa"
	tooldescription="<?php esc_attr_e( 'Search authentic designer pieces, lookbook stories, and style guides on WBrandedUSA.', 'wbrandedusa' ); ?>"
>
	<label class="screen-reader-text" for="<?php echo esc_attr( $wbrandedusa_search_id ); ?>">
		<?php esc_html_e( 'Search for:', 'wbrandedusa' ); ?>
	</label>
	<input
		type="search"
		id="<?php echo esc_attr( $wbrandedusa_search_id ); ?>"
		class="wbu-search-input"
		placeholder="<?php esc_attr_e( 'Search pieces, brands, or style notes…', 'wbrandedusa' ); ?>"
		value="<?php echo esc_attr( get_search_query() ); ?>"
		name="s"
		toolparamdescription="<?php esc_attr_e( 'Keyword to search products or posts.', 'wbrandedusa' ); ?>"
	>
	<button type="submit" class="wbu-search-submit">
		<?php wbrandedusa_the_icon( 'search' ); ?>
		<span><?php esc_html_e( 'Search', 'wbrandedusa' ); ?></span>
	</button>
</form>
