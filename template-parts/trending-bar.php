<?php
/**
 * Trending topics strip directly below the header, aligned to the 1080px container.
 *
 * @package FixGeekGuide
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<aside class="wr-trending" aria-label="<?php esc_attr_e( 'Trending topics', 'kdencetheme' ); ?>">
	<div class="wr-trending__inner">
		<span class="wr-trending__label"><?php esc_html_e( 'Trending:', 'kdencetheme' ); ?></span>
		<div class="wr-trending__items">
			<?php foreach ( kdence_trending_items() as $label => $url ) : ?>
				<a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $label ); ?></a>
			<?php endforeach; ?>
			<span class="wr-trending__rule" aria-hidden="true"></span>
		</div>
	</div>
</aside>
