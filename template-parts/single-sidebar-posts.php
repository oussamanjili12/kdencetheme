<?php
/**
 * Four latest posts in the single post sidebar column.
 *
 * @package FixGeekGuide
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$title = get_theme_mod( 'kdence_sidebar_posts_title', __( 'Latest News', 'kdencetheme' ) );
$posts = new WP_Query( array(
	'post_type'           => 'post',
	'post_status'         => 'publish',
	'posts_per_page'      => 4,
	'post__not_in'        => array( get_the_ID() ),
	'ignore_sticky_posts' => true,
) );

if ( ! $posts->have_posts() ) {
	return;
}
?>
<section class="wr-sidebar-posts" aria-label="<?php echo esc_attr( $title ); ?>">
	<h2 class="wr-sidebar-posts__title"><?php echo esc_html( $title ); ?></h2>
	<div class="wr-sidebar-posts__list">
		<?php
		while ( $posts->have_posts() ) :
			$posts->the_post();
			$image_url = has_post_thumbnail() ? get_the_post_thumbnail_url( get_the_ID(), 'medium' ) : kdence_hero_image_url( get_the_ID() );
			?>
			<a class="wr-sidebar-post" href="<?php the_permalink(); ?>">
				<?php if ( $image_url ) : ?>
					<span class="wr-sidebar-post__media">
						<img src="<?php echo esc_url( $image_url ); ?>" alt="" loading="lazy" width="300" height="165">
					</span>
				<?php endif; ?>
				<span class="wr-sidebar-post__title"><?php the_title(); ?></span>
			</a>
			<?php
		endwhile;
		wp_reset_postdata();
		?>
	</div>
</section>
