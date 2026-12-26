<?php
/**
 * Tags trending bar directly below the header ad.
 *
 * @package FixGeekGuide
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<?php if ( kdence_tags_trending_items() ) : ?>
	<aside class="wr-tags-trending" aria-label="<?php esc_attr_e( 'Trending tags', 'kdencetheme' ); ?>">
		<div class="wr-container">
			<div class="wr-tags-trending__inner">
				<span class="wr-tags-trending__label">
					<i class="bi bi-fire" aria-hidden="true"></i>
					<?php esc_html_e( 'Trending', 'kdencetheme' ); ?>
				</span>
				<div class="wr-tags-trending__list">
					<?php foreach ( kdence_tags_trending_items() as $label => $url ) : ?>
						<a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $label ); ?></a>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</aside>
<?php endif; ?>
