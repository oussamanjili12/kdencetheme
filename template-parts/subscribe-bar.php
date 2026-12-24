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
				<span class="wr-subscribe__icon" aria-hidden="true">
					<svg viewBox="0 0 24 24"><rect x="2.5" y="5" width="19" height="14" rx="2" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="m3 6.5 9 6.5 9-6.5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>
				</span>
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
						<button class="wr-subscribe__submit" type="submit"><?php esc_html_e( 'Subscribe', 'kdencetheme' ); ?></button>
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
						<svg class="wr-google-g" viewBox="0 0 24 24" aria-hidden="true"><path fill="#4285F4" d="M23.5 12.3c0-.8-.1-1.6-.2-2.3H12v4.5h6.4a5.5 5.5 0 0 1-2.4 3.6v3h3.9c2.3-2.1 3.6-5.2 3.6-8.8z"/><path fill="#34A853" d="M12 24c3.2 0 6-1.1 8-2.9l-3.9-3c-1.1.7-2.5 1.2-4.1 1.2-3.2 0-5.9-2.1-6.8-5H1.2v3.1A12 12 0 0 0 12 24z"/><path fill="#FBBC05" d="M5.2 14.3A7.2 7.2 0 0 1 4.9 12c0-.8.1-1.6.3-2.3V6.6H1.2A12 12 0 0 0 0 12c0 1.9.5 3.7 1.2 5.4z"/><path fill="#EA4335" d="M12 4.7c1.8 0 3.4.6 4.6 1.8l3.4-3.4A11.5 11.5 0 0 0 12 0 12 12 0 0 0 1.2 6.6l4 3.1C6.1 6.8 8.8 4.7 12 4.7z"/></svg>
						<span><?php esc_html_e( 'Add to favorites', 'kdencetheme' ); ?></span>
					</a>
					<a class="wr-google-btn wr-google-btn--follow" href="<?php echo esc_url( $google_news_url ); ?>" target="_blank" rel="noopener noreferrer">
						<svg class="wr-google-news-icon" viewBox="0 0 28 28" aria-hidden="true"><rect x="1" y="5" width="26" height="19" rx="3" fill="#4285F4"/><rect x="3" y="7" width="22" height="15" rx="1.5" fill="#fff"/><rect x="5" y="9" width="8" height="7" fill="#EA4335"/><rect x="15" y="9" width="8" height="3" fill="#34A853"/><rect x="15" y="14" width="8" height="2" fill="#FBBC05"/><rect x="15" y="18" width="8" height="2" fill="#4285F4"/><rect x="5" y="18" width="8" height="2" fill="#4285F4"/><circle cx="12" cy="13" r="2.2" fill="#fff"/><path d="M12 11c2.5-2.5 5-2.5 7 0" fill="none" stroke="#EA4335" stroke-width="1.3"/></svg>
						<span class="wr-google-btn__stack"><small><?php esc_html_e( 'Follow us on', 'kdencetheme' ); ?></small><strong><?php esc_html_e( 'Google News', 'kdencetheme' ); ?></strong></span>
					</a>
				</div>
			</div>
		</div>
	</div>
</section>
