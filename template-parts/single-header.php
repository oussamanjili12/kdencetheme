<?php
/**
 * Article header: breadcrumb, category badge, title, lead and meta bar.
 *
 * @package FixGeekGuide
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$categories = get_the_category();
$category   = ! empty( $categories ) ? $categories[0] : null;
$author_id  = (int) get_the_author_meta( 'ID' );
$words      = str_word_count( wp_strip_all_tags( (string) get_post_field( 'post_content', get_the_ID() ) ) );
$speed      = max( 50, absint( get_theme_mod( 'kdence_byline_reading_speed', 200 ) ) );
$minutes    = max( 1, (int) ceil( $words / $speed ) );
$lead       = has_excerpt()
	? wp_strip_all_tags( get_the_excerpt() )
	: wp_trim_words( wp_strip_all_tags( strip_shortcodes( (string) get_post_field( 'post_content', get_the_ID() ) ) ), 32, '' );
?>
<header class="fgg-entry-header">
	<?php kdence_breadcrumbs(); ?>

	<?php if ( $category ) : ?>
		<a class="fgg-category-badge" href="<?php echo esc_url( get_category_link( $category->term_id ) ); ?>"><?php echo esc_html( $category->name ); ?></a>
	<?php endif; ?>

	<h1 class="fgg-entry-title"><?php the_title(); ?></h1>

	<?php if ( $lead ) : ?>
		<p class="fgg-entry-lead"><?php echo esc_html( $lead ); ?></p>
	<?php endif; ?>

	<div class="fgg-meta-bar">
		<div class="fgg-meta-bar__author">
			<a class="fgg-meta-bar__avatar" href="<?php echo esc_url( get_author_posts_url( $author_id ) ); ?>" aria-label="<?php echo esc_attr( get_the_author() ); ?>">
				<?php echo get_avatar( $author_id, 44, '', get_the_author(), array( 'class' => 'fgg-meta-bar__avatar-img' ) ); ?>
			</a>
			<div class="fgg-meta-bar__text">
				<span class="fgg-meta-bar__byline">
					<?php esc_html_e( 'By', 'kdencetheme' ); ?>
					<a href="<?php echo esc_url( get_author_posts_url( $author_id ) ); ?>"><?php the_author(); ?></a>
				</span>
				<span class="fgg-meta-bar__sep" aria-hidden="true">|</span>
				<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date( 'M j, Y' ) ); ?></time>
				<span class="fgg-meta-bar__sep" aria-hidden="true">|</span>
				<span><?php echo esc_html( sprintf( _n( '%d min read', '%d min read', $minutes, 'kdencetheme' ), absint( $minutes ) ) ); ?></span>
			</div>
		</div>
		<div class="fgg-meta-bar__share" aria-label="<?php esc_attr_e( 'Share this article', 'kdencetheme' ); ?>">
			<a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo esc_url( get_permalink() ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Share on Facebook', 'kdencetheme' ); ?>"><i class="bi bi-facebook" aria-hidden="true"></i></a>
			<a href="https://twitter.com/intent/tweet?url=<?php echo esc_attr( rawurlencode( get_permalink() ) ); ?>&amp;text=<?php echo esc_attr( rawurlencode( get_the_title() ) ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Share on X', 'kdencetheme' ); ?>"><i class="bi bi-twitter-x" aria-hidden="true"></i></a>
			<a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo esc_attr( rawurlencode( get_permalink() ) ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Share on LinkedIn', 'kdencetheme' ); ?>"><i class="bi bi-linkedin" aria-hidden="true"></i></a>
			<button class="fgg-share-copy" type="button" aria-label="<?php esc_attr_e( 'Copy link', 'kdencetheme' ); ?>"><i class="bi bi-link-45deg" aria-hidden="true"></i></button>
		</div>
	</div>
</header>
