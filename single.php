<?php
/**
 * Single post template: full-width header + featured image/content + sidebar.
 *
 * @package FixGeekGuide
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<section id="page" class="wr-page-content">
	<div class="wr-container">
		<?php
		while ( have_posts() ) :
			the_post();
			get_template_part( 'template-parts/single-header' );
			?>
			<div class="row wr-single-layout">
				<div class="col-lg-8 wr-single-main">
					<?php
					get_template_part( 'template-parts/content', 'single' );

					get_template_part( 'template-parts/single-author-box' );
					get_template_part( 'template-parts/single-keep-up' );

					if ( comments_open() || get_comments_number() ) {
						comments_template();
					}
					?>
				</div>
				<div class="col-lg-4 wr-single-sidebar-col">
					<?php get_sidebar( 'single' ); ?>
					<?php get_template_part( 'template-parts/single-sidebar-posts' ); ?>
				</div>
			</div>
			<?php
		endwhile;
		?>
	</div>

	<div class="wr-container wr-container--wide">
		<?php get_template_part( 'template-parts/single-discover' ); ?>
	</div>
</section>

<?php get_footer(); ?>
