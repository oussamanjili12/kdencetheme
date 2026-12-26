<?php
/**
 * Single post header below the trending bar: breadcrumbs, title and excerpt.
 *
 * @package FixGeekGuide
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$excerpt = has_excerpt()
	? wp_strip_all_tags( get_the_excerpt() )
	: wp_trim_words( wp_strip_all_tags( strip_shortcodes( (string) get_post_field( 'post_content', get_the_ID() ) ) ), 24, '' );
?>
<header class="wr-post-header">
	<?php kdence_breadcrumbs(); ?>

	<h1 class="wr-post-header__title"><?php the_title(); ?></h1>

	<?php if ( $excerpt ) : ?>
		<p class="wr-post-header__excerpt"><?php echo esc_html( $excerpt ); ?></p>
	<?php endif; ?>
</header>
