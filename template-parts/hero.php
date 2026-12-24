<?php
/**
 * Featured hero grid: one large 1.2fr card + two stacked cards.
 *
 * @package WindowsReport
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$hero_items = array();
$demo_mode  = ! wp_count_posts( 'post' )->publish;

if ( $demo_mode ) {
	$demo        = kdence_demo_data();
	$hero_items  = $demo['hero'];
	foreach ( $hero_items as &$item ) {
		$item['image_url'] = kdence_fallback_image( $item['image'] );
	}
	unset( $item );
} else {
	$featured = get_posts( array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => 3,
		'ignore_sticky_posts' => true,
		'meta_key'            => '_kdence_featured_slot', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
		'orderby'             => 'meta_value',
		'order'               => 'ASC',
	) );

	if ( count( $featured ) < 3 ) {
		$featured = get_posts( array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'posts_per_page'      => 3,
			'ignore_sticky_posts' => true,
		) );
	}

	$slot = 0;
	foreach ( $featured as $post ) {
		setup_postdata( $post );
		$thumb_id  = get_post_thumbnail_id( $post );
		$image_url = $thumb_id
			? wp_get_attachment_image_url( $thumb_id, 'kdence-hero' )
			: kdence_fallback_image( 'office' );
		$hero_items[] = array(
			'title'     => get_the_title( $post ),
			'url'       => get_permalink( $post ),
			'image_url' => $image_url,
			'badge'     => kdence_badge_label( $post->ID ),
			'layout'    => 0 === $slot ? 'main' : 'side',
		);
		$slot++;
	}
	wp_reset_postdata();
}
?>

<section class="wr-hero" aria-label="<?php esc_attr_e( 'Featured stories', 'kdencetheme' ); ?>">
	<div class="wr-container">
		<div class="wr-hero-grid">
			<?php foreach ( $hero_items as $index => $item ) : ?>
				<?php if ( 0 === $index ) : ?>
					<article class="wr-hero-card wr-hero-card--main">
						<img class="wr-hero-card__image" src="<?php echo esc_url( $item['image_url'] ); ?>" alt="" loading="eager">
						<div class="wr-hero-card__overlay">
							<?php kdence_badge( null, isset( $item['badge'] ) ? $item['badge'] : 'NEWS' ); ?>
							<h2 class="wr-hero-card__title">
								<a href="<?php echo esc_url( isset( $item['url'] ) ? $item['url'] : '#' ); ?>"><?php echo esc_html( $item['title'] ); ?></a>
							</h2>
						</div>
						<a class="wr-stretched-link" href="<?php echo esc_url( isset( $item['url'] ) ? $item['url'] : '#' ); ?>" tabindex="-1" aria-hidden="true"></a>
					</article>
					<div class="wr-hero-side">
				<?php endif; ?>
				<?php if ( $index > 0 ) : ?>
					<article class="wr-hero-card wr-hero-card--side">
						<img class="wr-hero-card__image" src="<?php echo esc_url( $item['image_url'] ); ?>" alt="" loading="eager">
						<div class="wr-hero-card__overlay">
							<?php kdence_badge( null, isset( $item['badge'] ) ? $item['badge'] : 'NEWS' ); ?>
							<h2 class="wr-hero-card__title">
								<a href="<?php echo esc_url( isset( $item['url'] ) ? $item['url'] : '#' ); ?>"><?php echo esc_html( $item['title'] ); ?></a>
							</h2>
						</div>
						<a class="wr-stretched-link" href="<?php echo esc_url( isset( $item['url'] ) ? $item['url'] : '#' ); ?>" tabindex="-1" aria-hidden="true"></a>
					</article>
				<?php endif; ?>
			<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>
