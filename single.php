<?php
/**
 * Single post template: full-width header + featured image/content + sidebar.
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
		<?php
		while ( have_posts() ) :
			the_post();
			get_template_part( 'template-parts/single-header' );
			?>
			<div class="row wr-single-layout">
				<div class="col-lg-8 wr-single-main">
					<?php
					get_template_part( 'template-parts/content', 'single' );

					the_post_navigation( array(
						'prev_text' => '<span class="nav-subtitle">&larr; ' . esc_html__( 'Previous article', 'kdencetheme' ) . '</span><span class="nav-title">%title</span>',
						'next_text' => '<span class="nav-subtitle">' . esc_html__( 'Next article', 'kdencetheme' ) . ' &rarr;</span><span class="nav-title">%title</span>',
					) );

					get_template_part( 'template-parts/single-author-box' );
					get_template_part( 'template-parts/single-keep-up' );

					if ( comments_open() || get_comments_number() ) {
						comments_template();
					}
					?>
				</div>
				<div class="col-lg-4 wr-single-sidebar-col">
					<?php get_template_part( 'template-parts/single-latest-news' ); ?>
					<?php get_sidebar( 'single' ); ?>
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
