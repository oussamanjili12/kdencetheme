<?php
/**
 * Author biography box shown above the "Keep up with Softonic" box and comments.
 *
 * @package WindowsReport
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$author_id   = (int) get_the_author_meta( 'ID' );
$author_name = get_the_author();
$author_bio  = get_the_author_meta( 'description' );
$current_id  = get_queried_object_id();

if ( ! $author_bio ) {
	$author_bio = sprintf(
		/* translators: %s: author name */
		esc_html__( '%1$s covers technology, tutorials and software: releases, the updates that quietly turn a tool into something different, and an industry that rarely announces its moves in advance. %2$s writes for the person who is going to try it, not the person who is going to argue: what you can use today, on which platform, and whether it is worth the download. %2$s is part of the editorial team and works daily with AI tools in content production.', 'kdencetheme' ),
		esc_html( $author_name ),
		esc_html( $author_name )
	);
}

$author_posts = new WP_Query( array(
	'post_type'           => 'post',
	'post_status'         => 'publish',
	'author'              => $author_id,
	'posts_per_page'      => 4,
	'post__not_in'        => array( $current_id ),
	'ignore_sticky_posts' => true,
) );
?>
<section class="wr-author-box" aria-labelledby="wr-author-box-name">
	<div class="wr-author-box__avatar" aria-hidden="true">
		<?php echo get_avatar( $author_id, 84, '', $author_name, array( 'class' => 'wr-author-box__avatar-img' ) ); ?>
	</div>
	<div class="wr-author-box__content">
		<h2 class="wr-author-box__name" id="wr-author-box-name"><a href="<?php echo esc_url( get_author_posts_url( $author_id ) ); ?>"><?php echo esc_html( $author_name ); ?></a></h2>
		<p class="wr-author-box__bio"><?php echo esc_html( $author_bio ); ?></p>

		<h3 class="wr-author-box__latest"><?php
		printf(
			/* translators: %s: author name */
			esc_html__( 'Latest from %s', 'kdencetheme' ),
			esc_html( $author_name )
		);
		?></h3>

		<?php if ( $author_posts->have_posts() ) : ?>
			<ul class="wr-author-box__posts">
				<?php
				while ( $author_posts->have_posts() ) :
					$author_posts->the_post();
					?>
					<li><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></li>
					<?php
				endwhile;
				wp_reset_postdata();
				?>
			</ul>
		<?php endif; ?>

		<a class="wr-author-box__guidelines" href="<?php echo esc_url( home_url( '/editorial-guidelines/' ) ); ?>">
			<?php esc_html_e( 'Editorial Guidelines', 'kdencetheme' ); ?>
		</a>
	</div>
</section>
