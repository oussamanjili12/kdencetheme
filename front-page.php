<?php
/**
 * Homepage template: hero grid, subscribe bar, two-column article feed.
 *
 * @package WindowsReport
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

<section class="wr-articles" id="wr-articles" aria-label="<?php esc_attr_e( 'Latest articles', 'kdencetheme' ); ?>">
	<div class="wr-container">
		<div id="wr-articles-feed">
			<?php
			$demo_mode      = ! wp_count_posts( 'post' )->publish;
			$posts_per_page = max( 2, absint( get_theme_mod( 'kdence_posts_per_page', 10 ) ) );

			if ( $demo_mode ) :
				$demo     = kdence_demo_data();
				$articles = $demo['articles'];
				foreach ( array_chunk( $articles, 2 ) as $row ) :
					?>
					<div class="row wr-articles-row gx-0">
						<?php foreach ( $row as $article ) : ?>
							<div class="col-sm-6 wr-articles-col">
								<article class="wr-article">
									<a class="wr-article__thumb" href="<?php echo esc_url( $article['url'] ); ?>" tabindex="-1" aria-hidden="true">
										<img src="<?php echo esc_url( kdence_fallback_image( $article['image'] ) ); ?>" alt="" loading="lazy">
									</a>
									<div class="wr-article__body">
										<h3 class="wr-article__title"><a href="<?php echo esc_url( $article['url'] ); ?>"><?php echo esc_html( $article['title'] ); ?></a></h3>
										<p class="wr-article__excerpt"><?php echo esc_html( $article['excerpt'] ); ?></p>
										<?php kdence_post_meta( null, $article['author'], $article['date'] ); ?>
									</div>
								</article>
							</div>
						<?php endforeach; ?>
					</div>
					<?php
				endforeach;
				$has_more = false;
				$offset   = count( $articles );
			else :
				$query = new WP_Query( array(
					'post_type'           => 'post',
					'post_status'         => 'publish',
					'posts_per_page'      => $posts_per_page,
					'ignore_sticky_posts' => true,
					'no_found_rows'       => true,
				) );

				$count = 0;
				while ( $query->have_posts() ) :
					$query->the_post();
					if ( 0 === $count % 2 ) {
						echo '<div class="row wr-articles-row gx-0">';
					}
					echo '<div class="col-sm-6 wr-articles-col">';
					get_template_part( 'template-parts/content', 'grid' );
					echo '</div>';
					$count++;
					if ( 0 === $count % 2 ) {
						echo '</div>';
					}
				endwhile;
				wp_reset_postdata();
				if ( 0 !== $count % 2 ) {
					echo '</div>';
				}
				$has_more = ( wp_count_posts( 'post' )->publish > $query->post_count );
				$offset   = $query->post_count;
			endif;
			?>
		</div>

		<div class="wr-load-more<?php echo $has_more ? '' : ' wr-load-more--inactive'; ?>">
			<button id="wr-load-more-btn" class="wr-load-more__btn" type="button" data-offset="<?php echo esc_attr( $offset ); ?>">
				<span class="wr-load-more__label"><?php esc_html_e( 'Load more', 'kdencetheme' ); ?></span>
				<svg viewBox="0 0 12 12" aria-hidden="true"><path d="M2 4.5 6 8.5l4-4" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
			</button>
		</div>
	</div>
</section>

<?php get_footer(); ?>
