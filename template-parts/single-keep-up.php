<?php
/**
 * "Keep up with FixGeekGuide" follow box shown above the comments section.
 *
 * @package FixGeekGuide
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$follow = kdence_follow_links();
?>
<section class="wr-keep-up" aria-labelledby="wr-keep-up-title">
	<h2 class="wr-keep-up__title" id="wr-keep-up-title">
		<?php
		printf(
			/* translators: %s: site name from Site Identity */
			esc_html__( 'Keep up with %s', 'kdencetheme' ),
			esc_html( kdence_site_name() )
		);
		?>
	</h2>
	<p class="wr-keep-up__subtitle"><?php esc_html_e( 'Get our latest tech news first, wherever you read.', 'kdencetheme' ); ?></p>

	<div class="wr-keep-up__pills">
		<a class="btn wr-keep-up__pill" href="<?php echo esc_url( $follow['google_news'] ); ?>" target="_blank" rel="noopener noreferrer">
			<img class="wr-keep-up__google" src="<?php echo esc_url( kdence_asset( 'images/google-g.png' ) ); ?>" alt="" width="28" height="28">
			<span><?php esc_html_e( 'Add us on Google', 'kdencetheme' ); ?></span>
		</a>
		<a class="btn wr-keep-up__pill" href="<?php echo esc_url( $follow['telegram'] ); ?>" target="_blank" rel="noopener noreferrer">
			<i class="bi bi-telegram wr-keep-up__telegram" aria-hidden="true"></i>
			<span><?php esc_html_e( 'Follow us on Telegram', 'kdencetheme' ); ?></span>
		</a>
	</div>

	<div class="wr-keep-up__socials">
		<a class="wr-keep-up__social" href="<?php echo esc_url( $follow['youtube'] ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'YouTube', 'kdencetheme' ); ?>"><i class="bi bi-youtube" aria-hidden="true"></i></a>
		<a class="wr-keep-up__social" href="<?php echo esc_url( $follow['x'] ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'X', 'kdencetheme' ); ?>"><i class="bi bi-twitter-x" aria-hidden="true"></i></a>
		<a class="wr-keep-up__social" href="<?php echo esc_url( $follow['instagram'] ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Instagram', 'kdencetheme' ); ?>"><i class="bi bi-instagram" aria-hidden="true"></i></a>
		<a class="wr-keep-up__social" href="<?php echo esc_url( $follow['tiktok'] ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'TikTok', 'kdencetheme' ); ?>"><i class="bi bi-tiktok" aria-hidden="true"></i></a>
	</div>
</section>
