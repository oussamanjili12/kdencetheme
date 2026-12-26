<?php
/**
 * Related articles — three cards across the full container.
 *
 * @package FixGeekGuide
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$items = get_posts( array(
	'post_type'           => 'post',
	'post_status'         => 'publish',
	'posts_per_page'      => 3,
	'exclude'             => array( get_the_ID() ),
	'ignore_sticky_posts' => true,
	'suppress_filters'    => false,
) );

if ( empty( $items ) ) {
	return;
}
?>
<section class="fgg-related" aria-labelledby="fgg-related-title">
	<h2 class="fgg-related__title" id="fgg-related-title"><?php esc_html_e( 'Related Articles', 'kdencetheme' ); ?></h2>
	<div class="fgg-related__grid">
		<?php foreach ( $items as $item ) : ?>
			<?php
			$image_url  = has_post_thumbnail( $item->ID )
				? get_the_post_thumbnail_url( $item->ID, 'medium_large' )
				: ( function_exists( 'kdence_hero_image_url' ) ? kdence_hero_image_url( $item->ID ) : '' );
			$categories = get_the_category( $item->ID );
			$cat_name   = ! empty( $categories ) ? $categories[0]->name : '';
			?>
			<a class="fgg-related-card" href="<?php echo esc_url( get_permalink( $item ) ); ?>">
				<?php if ( $image_url ) : ?>
					<span class="fgg-related-card__media"><img src="<?php echo esc_url( $image_url ); ?>" alt="" loading="lazy" decoding="async" width="393" height="220"></span>
				<?php endif; ?>
				<span class="fgg-related-card__body">
					<?php if ( $cat_name ) : ?>
						<span class="fgg-related-card__category"><?php echo esc_html( $cat_name ); ?></span>
					<?php endif; ?>
					<span class="fgg-related-card__title"><?php echo esc_html( get_the_title( $item ) ); ?></span>
					<span class="fgg-related-card__meta"><?php echo esc_html( get_the_date( 'M j, Y', $item ) ); ?></span>
				</span>
			</a>
		<?php endforeach; ?>
	</div>
</section>
