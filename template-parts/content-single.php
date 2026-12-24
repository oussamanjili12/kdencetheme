<?php
/**
 * Single post content.
 *
 * @package WindowsReport
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'wr-single' ); ?>>
	<header class="wr-single__header">
		<?php kdence_badge( get_the_ID() ); ?>
		<h1 class="wr-single__title"><?php the_title(); ?></h1>
		<?php kdence_post_meta( get_the_ID() ); ?>
	</header>

	<?php if ( has_post_thumbnail() ) : ?>
		<div class="wr-single__image"><?php the_post_thumbnail( 'kdence-hero', array( 'class' => 'img-fluid' ) ); ?></div>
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
