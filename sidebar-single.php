<?php
/**
 * Single post sidebar: widget area + default Opera advertisement.
 *
 * @package WindowsReport
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<aside class="wr-single-sidebar" aria-label="<?php esc_attr_e( 'Article sidebar', 'kdencetheme' ); ?>">
	<?php if ( is_active_sidebar( 'single-sidebar' ) ) : ?>
		<?php dynamic_sidebar( 'single-sidebar' ); ?>
	<?php elseif ( get_theme_mod( 'kdence_show_sidebar_ad', true ) ) : ?>
		<div class="wr-ad">
			<div class="wr-ad__label">
				<span><?php esc_html_e( 'Advertisement', 'kdencetheme' ); ?></span>
				<span class="wr-ad__controls"><i class="bi bi-info-circle" aria-hidden="true"></i><i class="bi bi-three-dots-vertical" aria-hidden="true"></i></span>
			</div>
			<a class="wr-ad__card" href="<?php echo esc_url( kdence_option( 'kdence_sidebar_ad_url', 'https://www.opera.com/download' ) ); ?>" target="_blank" rel="noopener noreferrer sponsored">
				<img class="wr-ad__logo" src="<?php echo esc_url( kdence_asset( 'images/opera-ad.png' ) ); ?>" alt="Opera">
				<span class="wr-ad__button"><?php esc_html_e( 'DOWNLOAD', 'kdencetheme' ); ?></span>
				<span class="wr-ad__steps">
					<span>1. <?php esc_html_e( 'Click “Download”', 'kdencetheme' ); ?></span>
					<span>2. <?php esc_html_e( 'Install Opera browser', 'kdencetheme' ); ?></span>
					<span>3. <?php esc_html_e( 'Open &amp; enjoy', 'kdencetheme' ); ?></span>
				</span>
			</a>
			<div class="wr-ad__label wr-ad__label--bottom">
				<span><?php esc_html_e( 'Advertisement', 'kdencetheme' ); ?></span>
				<span class="wr-ad__controls"><i class="bi bi-info-circle" aria-hidden="true"></i><i class="bi bi-three-dots-vertical" aria-hidden="true"></i></span>
			</div>
		</div>
	<?php endif; ?>
</aside>
