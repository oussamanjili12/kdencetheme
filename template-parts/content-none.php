<?php
/**
 * No content fallback.
 *
 * @package WindowsReport
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="wr-empty">
	<h2><?php esc_html_e( 'Nothing found', 'kdencetheme' ); ?></h2>
	<p><?php esc_html_e( 'Try a different search or browse the latest articles.', 'kdencetheme' ); ?></p>
	<?php get_search_form(); ?>
</div>
