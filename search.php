<?php
/**
 * Search results template.
 *
 * @package WindowsReport
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<section class="wr-page-content">
	<div class="wr-container">
		<header class="wr-archive-header">
			<h1 class="wr-archive-title">
				<?php
				printf(
					/* translators: %s: search query */
					esc_html__( 'Search results for: %s', 'kdencetheme' ),
					esc_html( get_search_query() )
				);
				?>
			</h1>
		</header>

		<?php if ( have_posts() ) : ?>
			<div id="wr-articles-feed">
				<?php
				$count = 0;
				while ( have_posts() ) :
					the_post();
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
				if ( 0 !== $count % 2 ) {
					echo '</div>';
				}
				?>
			</div>
			<?php the_posts_pagination( array( 'mid_size' => 2 ) ); ?>
		<?php else : ?>
			<?php get_template_part( 'template-parts/content', 'none' ); ?>
		<?php endif; ?>
	</div>
</section>

<?php get_footer(); ?>
