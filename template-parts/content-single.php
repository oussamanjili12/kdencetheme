<?php
/**
 * Single post article body and inline components.
 *
 * @package FixGeekGuide
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$caption = get_the_post_thumbnail_caption();
$tags    = get_the_tags();
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'fgg-entry' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<figure class="fgg-hero">
			<?php the_post_thumbnail( 'kdence-hero', array( 'class' => 'fgg-hero__img', 'fetchpriority' => 'high', 'loading' => 'eager' ) ); ?>
			<?php if ( $caption ) : ?>
				<figcaption><?php echo esc_html( $caption ); ?></figcaption>
			<?php endif; ?>
		</figure>
	<?php endif; ?>

	<?php get_template_part( 'template-parts/single-tldr' ); ?>
	<?php get_template_part( 'template-parts/single-toc' ); ?>

	<div class="fgg-entry-content">
		<?php the_content(); ?>
	</div>

	<?php
	wp_link_pages( array(
		'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'kdencetheme' ),
		'after'  => '</div>',
	) );

	get_template_part( 'template-parts/single-inline-ad' );
	get_template_part( 'template-parts/single-inline-newsletter' );
	?>

	<?php if ( $tags ) : ?>
		<div class="fgg-tags" aria-label="<?php esc_attr_e( 'Post tags', 'kdencetheme' ); ?>">
			<?php foreach ( $tags as $tag ) : ?>
				<a href="<?php echo esc_url( get_tag_link( $tag->term_id ) ); ?>"><?php echo esc_html( $tag->name ); ?></a>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>

	<?php
	get_template_part( 'template-parts/single-author-box' );
	get_template_part( 'template-parts/single-post-nav' );
	?>
</article>
