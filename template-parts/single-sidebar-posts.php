<?php
/**
 * Four related posts in the single post sidebar column.
 *
 * @package FixGeekGuide
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$title = get_theme_mod( 'kdence_sidebar_posts_title', __( 'You may also like', 'kdencetheme' ) );
$items = get_posts( array(
	'post_type'           => 'post',
	'post_status'         => 'publish',
	'posts_per_page'      => 4,
	'exclude'             => array( get_the_ID() ),
	'ignore_sticky_posts' => true,
	'suppress_filters'    => false,
) );

if ( empty( $items ) ) {
	return;
}
?>
<section class="wr-sidebar-posts" aria-label="<?php echo esc_attr( $title ); ?>">
	<h2 class="wr-sidebar-posts__title"><?php echo esc_html( $title ); ?></h2>
	<div class="wr-sidebar-posts__list">
		<?php foreach ( $items as $item ) : ?>
			<?php
			$image_url = has_post_thumbnail( $item->ID )
				? get_the_post_thumbnail_url( $item->ID, 'medium' )
				: ( function_exists( 'kdence_hero_image_url' ) ? kdence_hero_image_url( $item->ID ) : '' );
			$categories = get_the_category( $item->ID );
			$cat_name   = ! empty( $categories ) ? $categories[0]->name : '';
			?>
			<a class="wr-sidebar-post" href="<?php echo esc_url( get_permalink( $item ) ); ?>">
				<?php if ( $image_url ) : ?>
					<span class="wr-sidebar-post__media">
						<img src="<?php echo esc_url( $image_url ); ?>" alt="" loading="lazy" width="96" height="96">
					</span>
				<?php endif; ?>
				<span class="wr-sidebar-post__body">
					<?php if ( $cat_name ) : ?>
						<span class="wr-sidebar-post__category"><?php echo esc_html( $cat_name ); ?></span>
					<?php endif; ?>
					<span class="wr-sidebar-post__title"><?php echo esc_html( get_the_title( $item ) ); ?></span>
					<span class="wr-sidebar-post__more"><?php esc_html_e( 'Read more', 'kdencetheme' ); ?></span>
				</span>
			</a>
		<?php endforeach; ?>
	</div>
</section>
