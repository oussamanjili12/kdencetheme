<?php
/**
 * Single post main column: featured image, TOC, article body, tags, author and related posts.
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
			<?php the_post_thumbnail( 'kdence-hero', array( 'class' => 'img-fluid', 'fetchpriority' => 'high', 'loading' => 'eager' ) ); ?>
			<?php if ( $caption ) : ?>
				<figcaption class="wr-single__caption"><?php echo esc_html( $caption ); ?></figcaption>
			<?php endif; ?>
		</figure>
	<?php endif; ?>

	<?php get_template_part( 'template-parts/single-toc' ); ?>

	<div class="wr-single__content">
		<?php the_content(); ?>
	</div>

	<?php wp_link_pages( array(
		'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'kdencetheme' ),
		'after'  => '</div>',
	) ); ?>

	<?php
	get_template_part( 'template-parts/single-tags-share' );
	get_template_part( 'template-parts/single-author-box' );
	get_template_part( 'template-parts/single-related' );
	?>
</article>
