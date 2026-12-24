<?php
/**
 * Single post template.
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
			get_template_part( 'template-parts/content', 'single' );

			the_post_navigation( array(
				'prev_text' => '<span class="nav-subtitle">&larr; ' . esc_html__( 'Previous article', 'kdencetheme' ) . '</span><span class="nav-title">%title</span>',
				'next_text' => '<span class="nav-subtitle">' . esc_html__( 'Next article', 'kdencetheme' ) . ' &rarr;</span><span class="nav-title">%title</span>',
			) );

			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}
		endwhile;
		?>
	</div>
</section>

<?php get_footer(); ?>
