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
				echo '<div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4 wr-articles-row">';
				while ( have_posts() ) :
					the_post();
					echo '<div class="col wr-articles-col">';
					get_template_part( 'template-parts/content', 'grid' );
					echo '</div>';
				endwhile;
				echo '</div>';
				?>
			</div>
			<?php the_posts_pagination( array( 'mid_size' => 2 ) ); ?>
		<?php else : ?>
			<?php get_template_part( 'template-parts/content', 'none' ); ?>
		<?php endif; ?>
	</div>
</section>

<?php get_footer(); ?>
