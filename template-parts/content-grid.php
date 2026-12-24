<?php
/**
 * Single two-column feed article card.
 *
 * @package WindowsReport
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$fallback = isset( $args['fallback_image'] ) ? $args['fallback_image'] : 'office';
$thumb_id = get_post_thumbnail_id();
$image    = $thumb_id ? wp_get_attachment_image_url( $thumb_id, 'kdence-card' ) : kdence_fallback_image( $fallback );
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'wr-article' ); ?>>
	<a class="wr-article__thumb" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
		<img src="<?php echo esc_url( $image ); ?>" alt="" loading="lazy">
	</a>
	<div class="wr-article__body">
		<h3 class="wr-article__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<p class="wr-article__excerpt"><?php echo esc_html( wp_trim_words( has_excerpt() ? get_the_excerpt() : wp_strip_all_tags( get_the_content() ), 18, '&hellip;' ) ); ?></p>
		<?php kdence_post_meta( get_the_ID() ); ?>
	</div>
</article>
