<?php
/**
 * Single post sidebar search box + "Latest News" list (displayed above the ad).
 *
 * @package FixGeekGuide
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$latest_ids = get_theme_mod( 'kdence_latest_news_ids', '' );
$latest_ids = is_string( $latest_ids ) ? array_filter( array_map( 'absint', explode( ',', $latest_ids ) ) ) : array();

$latest = new WP_Query( array(
	'post_type'           => 'post',
	'post_status'         => 'publish',
	'posts_per_page'      => 4,
	'ignore_sticky_posts' => true,
	'post__in'            => $latest_ids ? $latest_ids : null,
	'orderby'             => $latest_ids ? 'post__in' : 'date',
) );

$demo_news = kdence_demo_data();
$demo_news = isset( $demo_news['latest_news'] ) ? $demo_news['latest_news'] : array();
?>
<div class="wr-sidebar-search">
	<form role="search" method="get" class="wr-sidebar-search__form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
		<input type="search" class="wr-sidebar-search__input" placeholder="<?php esc_attr_e( 'Search the topic...', 'kdencetheme' ); ?>" aria-label="<?php esc_attr_e( 'Search the topic', 'kdencetheme' ); ?>" name="s" value="<?php echo esc_attr( get_search_query() ); ?>">
		<button type="submit" class="btn wr-sidebar-search__submit" aria-label="<?php esc_attr_e( 'Search', 'kdencetheme' ); ?>">
			<i class="bi bi-search" aria-hidden="true"></i>
		</button>
	</form>
</div>

<section class="wr-latest-news">
	<div class="wr-latest-news__header">
		<h2 class="wr-latest-news__title"><?php esc_html_e( 'LATEST NEWS', 'kdencetheme' ); ?></h2>
		<a class="btn wr-latest-news__google" href="<?php echo esc_url( kdence_option( 'kdence_google_news_url', 'https://news.google.com/publications/CAAqBwgKMIiak-wswAqEAw' ) ); ?>" target="_blank" rel="noopener noreferrer">
			<img src="<?php echo esc_url( kdence_asset( 'images/google-g.png' ) ); ?>" alt="" width="24" height="24">
			<span><?php esc_html_e( 'Add to favorites', 'kdencetheme' ); ?></span>
		</a>
	</div>

	<?php if ( $latest->have_posts() ) : ?>
		<div class="wr-latest-news__list">
			<?php
			while ( $latest->have_posts() ) :
				$latest->the_post();
				$categories = get_the_category();
				$label      = ! empty( $categories ) ? kdence_badge_label( $categories[0]->name ) : __( 'NEWS', 'kdencetheme' );
				?>
				<a class="wr-latest-news__item" href="<?php the_permalink(); ?>">
					<?php if ( has_post_thumbnail() ) : ?>
						<span class="wr-latest-news__thumb"><?php the_post_thumbnail( 'thumbnail', array( 'loading' => 'lazy' ) ); ?></span>
					<?php endif; ?>
					<span class="wr-latest-news__body">
						<span class="wr-latest-news__label"><?php echo esc_html( $label ); ?></span>
						<span class="wr-latest-news__headline"><?php the_title(); ?></span>
						<span class="wr-latest-news__more"><?php esc_html_e( 'Read more', 'kdencetheme' ); ?></span>
					</span>
				</a>
				<?php
			endwhile;
			wp_reset_postdata();
			?>
		</div>
	<?php elseif ( $demo_news ) : ?>
		<div class="wr-latest-news__list">
			<?php foreach ( $demo_news as $item ) : ?>
				<a class="wr-latest-news__item" href="<?php echo esc_url( $item['url'] ); ?>">
					<span class="wr-latest-news__thumb"><img src="<?php echo esc_url( kdence_asset( 'images/demo/' . $item['image'] . '.jpg' ) ); ?>" alt=""></span>
					<span class="wr-latest-news__body">
						<span class="wr-latest-news__label"><?php echo esc_html( isset( $item['badge'] ) ? $item['badge'] : 'NEWS' ); ?></span>
						<span class="wr-latest-news__headline"><?php echo esc_html( $item['title'] ); ?></span>
						<span class="wr-latest-news__more"><?php esc_html_e( 'Read more', 'kdencetheme' ); ?></span>
					</span>
				</a>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>

	<a class="btn wr-latest-news__more-stories" href="<?php echo esc_url( get_post_type_archive_link( 'post' ) ? get_post_type_archive_link( 'post' ) : home_url( '/' ) ); ?>">
		<?php esc_html_e( 'Read more stories', 'kdencetheme' ); ?>
	</a>
</section>
