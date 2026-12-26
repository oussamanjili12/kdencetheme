<?php
/**
 * Black inline newsletter box inside the article.
 *
 * @package FixGeekGuide
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<aside class="fgg-inline-newsletter" aria-labelledby="fgg-inline-newsletter-title">
	<h2 class="fgg-inline-newsletter__title" id="fgg-inline-newsletter-title"><?php esc_html_e( 'Get the latest tech guides in your inbox', 'kdencetheme' ); ?></h2>
	<p class="fgg-inline-newsletter__copy"><?php esc_html_e( 'Practical fixes, honest reviews and how-tos from FixGeekGuide.', 'kdencetheme' ); ?></p>
	<form class="fgg-inline-newsletter__form" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
		<input type="hidden" name="action" value="kdence_footer_subscribe">
		<input type="hidden" name="kdence_newsletter_nonce" value="<?php echo esc_attr( wp_create_nonce( 'kdence_footer_subscribe' ) ); ?>">
		<input type="hidden" name="kdence_newsletter_redirect" value="<?php echo esc_attr( home_url( add_query_arg( array(), $GLOBALS['wp']->request ) ) ); ?>">
		<label class="screen-reader-text" for="fgg-inline-email"><?php esc_html_e( 'Email address', 'kdencetheme' ); ?></label>
		<input class="fgg-inline-newsletter__input" id="fgg-inline-email" type="email" name="kdence_newsletter_email" placeholder="<?php esc_attr_e( 'Enter Your Email', 'kdencetheme' ); ?>" required>
		<button class="fgg-inline-newsletter__submit" type="submit"><?php esc_html_e( 'Sign Up', 'kdencetheme' ); ?></button>
	</form>
</aside>
