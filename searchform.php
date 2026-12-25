<?php
/**
 * Search form.
 *
 * @package FixGeekGuide
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<form role="search" method="get" class="wr-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="wr-search-input"><?php esc_html_e( 'Search for:', 'kdencetheme' ); ?></label>
	<input type="search" id="wr-search-input" class="wr-search-form__input" value="<?php echo esc_attr( get_search_query() ); ?>" name="s" placeholder="<?php echo esc_attr( sprintf( __( 'Search %s…', 'kdencetheme' ), kdence_site_name() ) ); ?>">
	<button type="submit" class="btn wr-search-form__submit"><?php esc_html_e( 'Search', 'kdencetheme' ); ?></button>
</form>
