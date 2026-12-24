<?php
/**
 * 404 template.
 *
 * @package WindowsReport
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<section class="wr-page-content">
	<div class="wr-container wr-404">
		<span class="wr-badge">404</span>
		<h1 class="wr-archive-title"><?php esc_html_e( 'Page not found', 'kdencetheme' ); ?></h1>
		<p><?php esc_html_e( 'The page you are looking for does not exist or has been moved.', 'kdencetheme' ); ?></p>
		<?php get_search_form(); ?>
	</div>
</section>

<?php get_footer(); ?>
