<?php
/**
 * Single tutorial card in the "Latest Tutorials" three-column feed.
 *
 * @package WindowsReport
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$fallback = isset( $args['fallback_image'] ) ? $args['fallback_image'] : 'office';
$thumb_id = get_post_thumbnail_id();
$image    = $thumb_id ? wp_get_attachment_image_url( $thumb_id, 'kdence-tutorial' ) : kdence_fallback_image( $fallback );
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'wr-article' ); ?>>
	<a class="wr-article__thumb" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
		<img src="<?php echo esc_url( $image ); ?>" alt="" loading="lazy">
	</a>
	<div class="wr-article__body">
		<h3 class="wr-article__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<?php kdence_post_meta( get_the_ID() ); ?>
	</div>
</article>
