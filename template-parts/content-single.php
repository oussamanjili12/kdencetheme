<?php
/**
 * Single post content.
 *
 * @package WindowsReport
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$categories = get_the_category();
$category   = ! empty( $categories ) ? $categories[0] : null;
$author_id  = get_the_author_meta( 'ID' );
$updated    = get_the_modified_date( 'U' );
$published  = get_the_date( 'U' );
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'wr-single' ); ?>>
	<header class="wr-single__header">
		<?php if ( $category ) : ?>
			<a class="wr-single__category" href="<?php echo esc_url( get_category_link( $category->term_id ) ); ?>">
				<i class="bi bi-arrow-left" aria-hidden="true"></i>
				<?php echo esc_html( $category->name ); ?>
			</a>
		<?php endif; ?>

		<h1 class="wr-single__title"><?php the_title(); ?></h1>

		<div class="wr-single__byline">
			<?php echo get_avatar( $author_id, 48, '', get_the_author(), array( 'class' => 'wr-single__avatar' ) ); ?>
			<div class="wr-single__byline-text">
				<a class="wr-single__author" href="<?php echo esc_url( get_author_posts_url( $author_id ) ); ?>"><?php the_author(); ?></a>
				<span class="wr-single__separator">|</span>
				<time class="wr-single__date" datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date( 'F j, Y' ) ); ?></time>
				<?php if ( $updated > $published + 60 ) : ?>
					<span class="wr-single__separator">|</span>
					<span class="wr-single__updated"><?php echo esc_html( get_the_modified_date( 'F j, Y \a\t g:i A' ) ); ?></span>
				<?php endif; ?>
			</div>
		</div>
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
