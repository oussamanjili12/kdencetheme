<?php
/**
 * Inline post tags and share buttons at the end of the article body.
 *
 * @package FixGeekGuide
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$tags = get_the_tags();
$url  = rawurlencode( get_permalink() );
$text = rawurlencode( get_the_title() );
?>
<div class="wr-post-tags-share">
	<?php if ( $tags ) : ?>
		<div class="wr-tags">
			<?php foreach ( $tags as $tag ) : ?>
				<a href="<?php echo esc_url( get_tag_link( $tag->term_id ) ); ?>"><?php echo esc_html( $tag->name ); ?></a>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>

	<div class="wr-share" aria-label="<?php esc_attr_e( 'Share this article', 'kdencetheme' ); ?>">
		<span class="wr-share__label"><?php esc_html_e( 'Share', 'kdencetheme' ); ?></span>
		<a class="wr-share__btn" href="https://www.facebook.com/sharer/sharer.php?u=<?php echo esc_url( get_permalink() ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Share on Facebook', 'kdencetheme' ); ?>"><i class="bi bi-facebook" aria-hidden="true"></i></a>
		<a class="wr-share__btn" href="https://twitter.com/intent/tweet?url=<?php echo esc_attr( $url ); ?>&amp;text=<?php echo esc_attr( $text ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Share on X', 'kdencetheme' ); ?>"><i class="bi bi-twitter-x" aria-hidden="true"></i></a>
		<a class="wr-share__btn" href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo esc_attr( $url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Share on LinkedIn', 'kdencetheme' ); ?>"><i class="bi bi-linkedin" aria-hidden="true"></i></a>
		<button class="wr-share__btn wr-share__copy" type="button" aria-label="<?php esc_attr_e( 'Copy link', 'kdencetheme' ); ?>"><i class="bi bi-link-45deg" aria-hidden="true"></i></button>
	</div>
</div>
