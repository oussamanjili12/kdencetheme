<?php
/**
 * Compact 728x90 leaderboard slot with a labelled reserved frame.
 *
 * @package FixGeekGuide
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<aside class="wr-header-ad" aria-label="<?php esc_attr_e( 'Advertisement', 'kdencetheme' ); ?>">
	<div class="wr-container wr-header-ad__inner">
		<span class="wr-header-ad__label"><?php esc_html_e( 'Advertisement', 'kdencetheme' ); ?></span>
		<div class="wr-header-ad__frame ad-slot__frame">
			<a class="wr-header-ad__creative" href="<?php echo esc_url( kdence_option( 'kdence_header_ad_url', 'https://www.namecheap.com/domains/' ) ); ?>" target="_blank" rel="noopener noreferrer sponsored">
				<span class="wr-header-ad__icons" aria-hidden="true"><i class="bi bi-info-circle"></i><i class="bi bi-info-circle"></i></span>
				<span class="wr-header-ad__card">
					<svg class="wr-header-ad__logo" width="48" height="28" viewBox="0 0 64 36" role="img" aria-label="Domain offer">
						<path d="M6 30 L20 6 L34 30 L48 6" fill="none" stroke="#ff5c16" stroke-width="8" stroke-linecap="round" stroke-linejoin="round" />
					</svg>
					<span class="wr-header-ad__text">
						<strong class="wr-header-ad__headline"><?php esc_html_e( '.COM domain for only for $6.49', 'kdencetheme' ); ?></strong>
						<span class="wr-header-ad__copy"><?php esc_html_e( 'Affordable Domains &amp; Easy Registration.', 'kdencetheme' ); ?></span>
					</span>
					<span class="wr-header-ad__button"><?php esc_html_e( 'Open', 'kdencetheme' ); ?></span>
				</span>
			</a>
		</div>
	</div>
</aside>
