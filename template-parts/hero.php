<?php
/**
 * Featured hero: large 16:9 lead story + YouTube subscribe / related stories sidebar.
 *
 * @package WindowsReport
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$demo_mode = ! wp_count_posts( 'post' )->publish;
$youtube   = kdence_option( 'kdence_youtube_url', 'https://www.youtube.com/@WindowsReport' );

if ( $demo_mode ) {
	$demo        = kdence_demo_data();
	$main        = $demo['hero_main'];
	$sidebar     = $demo['hero_sidebar'];
	$main['image_url'] = kdence_fallback_image( $main['image'] );
} else {
	$featured = get_posts( array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => 5,
		'ignore_sticky_posts' => true,
		'meta_key'            => '_kdence_featured_slot', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
		'orderby'             => 'meta_value',
		'order'               => 'ASC',
	) );
	if ( count( $featured ) < 5 ) {
		$featured = get_posts( array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'posts_per_page'      => 5,
			'ignore_sticky_posts' => true,
		) );
	}

	$lead = array_shift( $featured );
	$main = array(
		'title'     => get_the_title( $lead ),
		'url'       => get_permalink( $lead ),
		'image_url' => has_post_thumbnail( $lead )
			? wp_get_attachment_image_url( get_post_thumbnail_id( $lead ), 'kdence-hero' )
			: kdence_fallback_image( 'hero-featured' ),
		'badge'     => kdence_badge_label( $lead->ID ),
		'date'      => get_the_date( 'F j, Y', $lead ),
	);

	$sidebar = array();
	foreach ( $featured as $post ) {
		$sidebar[] = array(
			'title' => get_the_title( $post ),
			'url'   => get_permalink( $post ),
			'badge' => kdence_badge_label( $post->ID ),
		);
	}
}
?>

<section class="wr-hero" aria-label="<?php esc_attr_e( 'Featured story', 'kdencetheme' ); ?>">
	<div class="wr-container">
		<div class="wr-hero-grid">
			<article class="wr-hero-feature">
				<img class="wr-hero-feature__image" src="<?php echo esc_url( $main['image_url'] ); ?>" alt="" loading="eager">
				<div class="wr-hero-feature__overlay">
					<span class="wr-hero-feature__badge"><?php echo esc_html( $main['badge'] ); ?></span>
					<h1 class="wr-hero-feature__title"><a href="<?php echo esc_url( $main['url'] ); ?>"><?php echo esc_html( $main['title'] ); ?></a></h1>
					<time class="wr-hero-feature__date"><?php echo esc_html( $main['date'] ); ?></time>
				</div>
				<a class="wr-stretched-link" href="<?php echo esc_url( $main['url'] ); ?>" tabindex="-1" aria-hidden="true"></a>
			</article>

			<aside class="wr-hero-sidebar">
				<a class="btn wr-yt-subscribe" href="<?php echo esc_url( $youtube ); ?>" target="_blank" rel="noopener noreferrer">
					<?php esc_html_e( 'Subscribe on YouTube', 'kdencetheme' ); ?>
				</a>
				<div class="wr-yt-badge" aria-label="<?php esc_attr_e( 'YouTube retired badge', 'kdencetheme' ); ?>">
					<span class="wr-yt-badge__brand"><i class="bi bi-youtube" aria-hidden="true"></i> <?php esc_html_e( 'YOUTUBE', 'kdencetheme' ); ?></span>
					<span class="wr-yt-badge__label"><?php esc_html_e( 'RETIRED BADGE', 'kdencetheme' ); ?></span>
				</div>

				<ul class="wr-hero-links list-unstyled mb-0">
					<?php foreach ( $sidebar as $item ) : ?>
						<li class="wr-hero-link">
							<span class="wr-hero-link__badge"><?php echo esc_html( $item['badge'] ); ?></span>
							<h2 class="wr-hero-link__title"><a href="<?php echo esc_url( $item['url'] ); ?>"><?php echo esc_html( $item['title'] ); ?></a></h2>
						</li>
					<?php endforeach; ?>
				</ul>
			</aside>
		</div>
	</div>
</section>
