<?php
/**
 * Trending tags strip below the navigation bar.
 *
 * @package FixGeekGuide
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$items = kdence_tags_trending_items();
if ( ! $items ) {
	return;
}
?>
<div class="trending" aria-label="<?php esc_attr_e( 'Trending topics', 'kdencetheme' ); ?>">
	<div class="container trending-inner">
		<span class="hash" aria-hidden="true">#</span>
		<?php foreach ( $items as $label => $url ) : ?>
			<a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $label ); ?></a>
		<?php endforeach; ?>
	</div>
</div>
