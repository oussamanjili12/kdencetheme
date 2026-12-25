<?php
/**
 * Homepage template: hero grid, subscribe bar, "Latest Tutorials" card feed.
 *
 * @package FixGeekGuide
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<?php
get_template_part( 'template-parts/hero' );
get_template_part( 'template-parts/subscribe-bar' );
?>

<section class="wr-articles" id="wr-articles" aria-label="<?php esc_attr_e( 'Latest tutorials', 'kdencetheme' ); ?>">
	<div class="wr-container">
		<h2 class="wr-articles__heading"><?php echo esc_html( kdence_option( 'kdence_feed_heading', 'Latest Tutorials' ) ); ?></h2>

		<div id="wr-articles-feed">
			<?php
			$demo_mode      = ! wp_count_posts( 'post' )->publish;
			$posts_per_page = max( 3, absint( get_theme_mod( 'kdence_posts_per_page', 6 ) ) );
			$posts_per_page = $posts_per_page - ( $posts_per_page % 3 );

			if ( $demo_mode ) :
				$demo     = kdence_demo_data();
				$articles = array_slice( $demo['articles'], 0, 6 );
				?>
				<div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4 wr-articles-row">
					<?php foreach ( $articles as $article ) : ?>
						<div class="col wr-articles-col">
							<article class="wr-article">
								<a class="wr-article__thumb" href="<?php echo esc_url( $article['url'] ); ?>" tabindex="-1" aria-hidden="true">
									<img src="<?php echo esc_url( kdence_fallback_image( $article['image'] ) ); ?>" alt="" loading="lazy">
								</a>
								<div class="wr-article__body">
									<h3 class="wr-article__title"><a href="<?php echo esc_url( $article['url'] ); ?>"><?php echo esc_html( $article['title'] ); ?></a></h3>
									<?php kdence_post_meta( null, '', $article['date'] ); ?>
								</div>
							</article>
						</div>
					<?php endforeach; ?>
				</div>
				<?php
				$has_more = false;
				$offset   = count( $articles );
			else :
				$excluded = kdence_hero_excluded_ids();
				$query = new WP_Query( array(
					'post_type'           => 'post',
					'post_status'         => 'publish',
					'posts_per_page'      => $posts_per_page,
					'post__not_in'        => $excluded,
					'ignore_sticky_posts' => true,
					'no_found_rows'       => true,
				) );

				$count = 0;
				if ( $query->have_posts() ) {
					echo '<div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4 wr-articles-row">';
					while ( $query->have_posts() ) {
						$query->the_post();
						echo '<div class="col wr-articles-col">';
						get_template_part( 'template-parts/content', 'grid' );
						echo '</div>';
						$count++;
					}
					echo '</div>';
				}
				wp_reset_postdata();

				$available = max( 0, wp_count_posts( 'post' )->publish - count( $excluded ) );
				$has_more  = ( $available > $query->post_count );
				$offset    = $query->post_count;
			endif;
			?>
		</div>

		<p id="wr-load-more-status" class="screen-reader-text" role="status" aria-live="polite"></p>

		<div class="wr-load-more<?php echo $has_more ? '' : ' wr-load-more--inactive'; ?>">
			<button id="wr-load-more-btn" class="btn wr-load-more__btn" type="button" data-offset="<?php echo esc_attr( $offset ); ?>">
				<span class="wr-load-more__label"><?php esc_html_e( 'Load more', 'kdencetheme' ); ?></span>
				<i class="bi bi-chevron-down" aria-hidden="true"></i>
			</button>
			<noscript>
				<p class="wr-load-more__fallback"><a class="btn wr-load-more__btn" href="<?php echo esc_url( get_post_type_archive_link( 'post' ) ? get_post_type_archive_link( 'post' ) : home_url( '/' ) ); ?>"><?php esc_html_e( 'View all articles', 'kdencetheme' ); ?></a></p>
			</noscript>
		</div>
	</div>
</section>

<?php get_footer(); ?>
