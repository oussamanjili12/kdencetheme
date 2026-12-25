<?php
/**
 * Main blog / fallback template.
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
		<?php if ( is_home() && ! is_front_page() ) : ?>
			<header class="wr-archive-header">
				<h1 class="wr-archive-title"><?php single_post_title(); ?></h1>
			</header>
		<?php endif; ?>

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

			<?php the_posts_pagination( array(
				'mid_size'  => 2,
				'prev_text' => '&larr;',
				'next_text' => '&rarr;',
			) ); ?>
		<?php else : ?>
			<?php get_template_part( 'template-parts/content', 'none' ); ?>
		<?php endif; ?>
	</div>
</section>

<?php get_footer(); ?>
