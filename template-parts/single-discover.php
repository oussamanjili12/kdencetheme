<?php
/**
 * "Discover more" 4-card recommendation strip shown after the comments section.
 *
 * @package WindowsReport
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$current_id = get_queried_object_id();
$discover   = new WP_Query( array(
	'post_type'           => 'post',
	'post_status'         => 'publish',
	'posts_per_page'      => 4,
	'post__not_in'        => array( $current_id ),
	'ignore_sticky_posts' => true,
	'orderby'             => 'date',
) );

$demo = kdence_demo_data();
$demo_discover = isset( $demo['discover'] ) ? $demo['discover'] : array();
?>
<section class="wr-discover" aria-labelledby="wr-discover-title">
	<h2 class="wr-discover__title" id="wr-discover-title"><span><?php esc_html_e( 'Discover more', 'kdencetheme' ); ?></span></h2>

	<?php if ( $discover->have_posts() ) : ?>
		<div class="wr-discover__grid">
			<?php
			while ( $discover->have_posts() ) :
				$discover->the_post();
				?>
				<a class="wr-discover__card" href="<?php the_permalink(); ?>">
					<span class="wr-discover__image">
						<?php if ( has_post_thumbnail() ) : ?>
							<?php the_post_thumbnail( 'kdence-discover', array( 'loading' => 'lazy' ) ); ?>
						<?php else : ?>
							<img src="<?php echo esc_url( kdence_asset( 'images/demo/discover-1.jpg' ) ); ?>" alt="">
						<?php endif; ?>
					</span>
					<span class="wr-discover__headline"><?php the_title(); ?></span>
				</a>
				<?php
			endwhile;
			wp_reset_postdata();
			?>
		</div>
	<?php elseif ( $demo_discover ) : ?>
		<div class="wr-discover__grid">
			<?php foreach ( $demo_discover as $item ) : ?>
				<a class="wr-discover__card" href="<?php echo esc_url( $item['url'] ); ?>">
					<span class="wr-discover__image"><img src="<?php echo esc_url( kdence_asset( 'images/demo/' . $item['image'] . '.jpg' ) ); ?>" alt=""></span>
					<span class="wr-discover__headline"><?php echo esc_html( $item['title'] ); ?></span>
				</a>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
</section>
