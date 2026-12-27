<?php
/**
 * Trending topics bar with horizontal scroll and fade edge.
 *
 * @package FixGeekGuide
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<?php if ( kdence_tags_trending_items() ) : ?>
	<aside class="wr-tags-trending" aria-label="<?php esc_attr_e( 'Trending topics', 'kdencetheme' ); ?>">
		<div class="wr-container">
			<div class="wr-tags-trending__wrap">
				<nav class="wr-tags-trending__inner" aria-label="<?php esc_attr_e( 'Trending topics', 'kdencetheme' ); ?>">
					<span class="wr-tags-trending__label trending__label">
						<i class="bi bi-fire" aria-hidden="true"></i>
						<?php esc_html_e( 'Trending', 'kdencetheme' ); ?>
					</span>
					<div class="wr-tags-trending__list">
						<?php foreach ( kdence_tags_trending_items() as $label => $url ) : ?>
							<a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $label ); ?></a>
						<?php endforeach; ?>
					</div>
				</nav>
			</div>
		</div>
	</aside>
<?php endif; ?>
