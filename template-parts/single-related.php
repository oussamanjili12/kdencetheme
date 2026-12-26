<?php
/**
 * Related posts inside the single post main column.
 *
 * @package FixGeekGuide
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$items = get_posts( array(
	'post_type'           => 'post',
	'post_status'         => 'publish',
	'posts_per_page'      => 4,
	'exclude'             => array( get_the_ID() ),
	'ignore_sticky_posts' => true,
	'suppress_filters'    => false,
) );

if ( empty( $items ) ) {
	return;
}
?>
<section class="wr-related" aria-labelledby="wr-related-title">
	<h2 class="wr-related__title" id="wr-related-title"><?php esc_html_e( 'Related posts', 'kdencetheme' ); ?></h2>
	<div class="wr-card-grid">
		<?php foreach ( $items as $item ) : ?>
			<?php
			$image_url  = has_post_thumbnail( $item->ID )
				? get_the_post_thumbnail_url( $item->ID, 'medium' )
				: ( function_exists( 'kdence_hero_image_url' ) ? kdence_hero_image_url( $item->ID ) : '' );
			$categories = get_the_category( $item->ID );
			$cat_name   = ! empty( $categories ) ? $categories[0]->name : '';
			?>
			<a class="wr-card wr-card--related" href="<?php echo esc_url( get_permalink( $item ) ); ?>">
				<?php if ( $image_url ) : ?>
					<span class="wr-card__media">
						<img src="<?php echo esc_url( $image_url ); ?>" alt="" loading="lazy" decoding="async" width="640" height="360">
					</span>
				<?php endif; ?>
				<span class="wr-card__body">
					<?php if ( $cat_name ) : ?>
						<span class="wr-card__category"><?php echo esc_html( $cat_name ); ?></span>
					<?php endif; ?>
					<span class="wr-card__title"><?php echo esc_html( get_the_title( $item ) ); ?></span>
				</span>
			</a>
		<?php endforeach; ?>
	</div>
</section>
