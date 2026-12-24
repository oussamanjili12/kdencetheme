<?php
/**
 * Newsletter subscribe + Google News follow bar.
 *
 * @package WindowsReport
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! get_theme_mod( 'kdence_show_subscribe', true ) ) {
	return;
}

$privacy_url     = kdence_option( 'kdence_privacy_url', home_url( '/privacy-policy/' ) );
$google_news_url = kdence_option( 'kdence_google_news_url', 'https://news.google.com/publications/CAAqBwgKMK3BigsQ2L-oAg' );
$newsletter_url  = get_theme_mod( 'kdence_newsletter_url', '' );
$form_action     = $newsletter_url ? $newsletter_url : admin_url( 'admin-post.php' );
?>

<section class="wr-subscribe" aria-label="<?php esc_attr_e( 'Subscribe and follow', 'kdencetheme' ); ?>">
	<div class="wr-container">
		<div class="wr-subscribe__inner">
			<div class="wr-subscribe__left">
				<span class="wr-subscribe__icon" aria-hidden="true"><i class="bi bi-envelope"></i></span>
				<div class="wr-subscribe__intro">
					<h2 class="wr-subscribe__title"><?php esc_html_e( 'Subscribe to Updates', 'kdencetheme' ); ?></h2>
					<p class="wr-subscribe__desc"><?php esc_html_e( 'Get the latest tech news delivered to your inbox', 'kdencetheme' ); ?></p>
				</div>
				<form class="wr-subscribe__form" action="<?php echo esc_url( $form_action ); ?>" method="post">
					<?php if ( ! $newsletter_url ) : ?>
						<input type="hidden" name="action" value="kdence_newsletter">
					<?php endif; ?>
					<div class="wr-subscribe__fields">
						<label class="screen-reader-text" for="wr-subscribe-email"><?php esc_html_e( 'Email Address', 'kdencetheme' ); ?></label>
						<input id="wr-subscribe-email" class="wr-subscribe__input" type="email" name="email" placeholder="<?php esc_attr_e( 'Email Address', 'kdencetheme' ); ?>" required>
						<button class="btn wr-subscribe__submit" type="submit"><?php esc_html_e( 'Subscribe', 'kdencetheme' ); ?></button>
					</div>
					<div class="wr-subscribe__consent">
						<input id="wr-subscribe-consent" type="checkbox" name="consent" value="1" required>
						<label for="wr-subscribe-consent">
							<?php
							printf(
								/* translators: %s: Privacy Policy link */
								esc_html__( 'I agree with the %s', 'kdencetheme' ),
								'<a href="' . esc_url( $privacy_url ) . '">' . esc_html__( 'Privacy Policy', 'kdencetheme' ) . '</a>'
							);
							?>
						</label>
					</div>
				</form>
			</div>

			<div class="wr-subscribe__right">
				<h2 class="wr-subscribe__title"><?php esc_html_e( 'Follow on Google News', 'kdencetheme' ); ?></h2>
				<p class="wr-subscribe__desc"><?php esc_html_e( 'Add as a preferred news source', 'kdencetheme' ); ?></p>
				<div class="wr-google-buttons">
					<a class="wr-google-btn" href="<?php echo esc_url( $google_news_url ); ?>" target="_blank" rel="noopener noreferrer">
						<i class="bi bi-google wr-icon-google" aria-hidden="true"></i>
						<span><?php esc_html_e( 'Add to favorites', 'kdencetheme' ); ?></span>
					</a>
					<a class="wr-google-btn wr-google-btn--follow" href="<?php echo esc_url( $google_news_url ); ?>" target="_blank" rel="noopener noreferrer">
						<i class="bi bi-newspaper wr-icon-gnews" aria-hidden="true"></i>
						<span class="wr-google-btn__stack"><small><?php esc_html_e( 'Follow us on', 'kdencetheme' ); ?></small><strong><?php esc_html_e( 'Google News', 'kdencetheme' ); ?></strong></span>
					</a>
				</div>
			</div>
		</div>
	</div>
</section>
