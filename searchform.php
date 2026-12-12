<?php
/**
 * Search form.
 *
 * @package USCS
 */

defined( 'ABSPATH' ) || exit;

$uscs_search_id = wp_unique_id( 'search-' );
?>
<form class="search-form" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="visually-hidden" for="<?php echo esc_attr( $uscs_search_id ); ?>"><?php esc_html_e( 'Search for:', 'uscs-site' ); ?></label>
	<div class="input-group">
		<input type="search" id="<?php echo esc_attr( $uscs_search_id ); ?>" name="s" class="form-control" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search', 'uscs-site' ); ?>" required>
		<button type="submit" class="btn btn-secondary"><?php esc_html_e( 'Search', 'uscs-site' ); ?></button>
	</div>
</form>
