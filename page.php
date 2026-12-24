<?php
/**
 * Static page template.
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
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'wr-single' ); ?>>
				<header class="wr-single__header">
					<?php kdence_badge( get_the_ID() ); ?>
					<h1 class="wr-single__title"><?php the_title(); ?></h1>
				</header>
				<?php if ( has_post_thumbnail() ) : ?>
					<div class="wr-single__image"><?php the_post_thumbnail( 'kdence-hero', array( 'class' => 'img-fluid' ) ); ?></div>
				<?php endif; ?>
				<div class="wr-single__content"><?php the_content(); ?></div>
			</article>
			<?php
			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}
		endwhile;
		?>
	</div>
</section>

<?php get_footer(); ?>
