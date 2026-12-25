<?php
/**
 * Single post main column: featured image and article body.
 *
 * @package FixGeekGuide
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'wr-single' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<?php $caption = get_the_post_thumbnail_caption(); ?>
		<figure class="wr-single__image">
			<?php the_post_thumbnail( 'kdence-hero', array( 'class' => 'img-fluid' ) ); ?>
			<?php if ( $caption ) : ?>
				<figcaption class="wr-single__caption"><?php echo esc_html( $caption ); ?></figcaption>
			<?php endif; ?>
		</figure>
	<?php endif; ?>

	<div class="wr-single__content">
		<?php the_content(); ?>
	</div>

	<?php wp_link_pages( array(
		'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'kdencetheme' ),
		'after'  => '</div>',
	) ); ?>

	<footer class="wr-single__footer">
		<?php the_tags( '<span class="wr-tags">', ' ', '</span>' ); ?>
	</footer>
</article>
