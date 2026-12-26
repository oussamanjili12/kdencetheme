<?php
/**
 * Single post — long-form editorial layout with widgetized secondary sidebar.
 *
 * @package FixGeekGuide
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<section id="page" class="ed-single">
	<div class="wr-container">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<div class="ed-layout">
				<div class="ed-article">
					<?php
					get_template_part( 'template-parts/single-editorial-header' );
					get_template_part( 'template-parts/content-single' );
					get_template_part( 'template-parts/single-editorial-end' );
					?>
				</div>
				<div class="ed-sidebar-col">
					<?php get_sidebar( 'single' ); ?>
				</div>
			</div>
			<?php
		endwhile;
		?>
	</div>
</section>

<?php get_footer(); ?>
