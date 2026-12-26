<?php
/**
 * Single post template — FixGeekGuide clean reading layout with widgetized sidebar.
 *
 * @package FixGeekGuide
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<section id="page" class="wr-page-content fgg-single">
	<div class="wr-container">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<div class="wr-single-layout">
				<div class="wr-single-main fgg-article">
					<?php
					get_template_part( 'template-parts/single-header' );
					get_template_part( 'template-parts/content-single' );
					?>
				</div>
				<div class="wr-single-sidebar-col">
					<?php get_sidebar( 'single' ); ?>
				</div>
			</div>
			<?php
		endwhile;
		?>
	</div>

	<div class="wr-container">
		<?php
		get_template_part( 'template-parts/single-related' );
		if ( comments_open() || get_comments_number() ) {
			comments_template();
		}
		?>
	</div>
</section>

<?php get_footer(); ?>
