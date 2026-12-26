<?php
/**
 * Article heading: one H1, author/avatar and publication date.
 *
 * @package FixGeekGuide
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$author_id = (int) get_the_author_meta( 'ID' );
?>
<header class="ed-entry-header">
	<h1 class="ed-entry-title"><?php the_title(); ?></h1>
	<div class="ed-byline">
		<a class="ed-byline__avatar" href="<?php echo esc_url( get_author_posts_url( $author_id ) ); ?>" aria-label="<?php echo esc_attr( get_the_author() ); ?>">
			<?php echo get_avatar( $author_id, 40, '', get_the_author(), array( 'class' => 'ed-byline__avatar-img' ) ); ?>
		</a>
		<span class="ed-byline__text">
			<a class="ed-byline__author" href="<?php echo esc_url( get_author_posts_url( $author_id ) ); ?>"><?php the_author(); ?></a>
			<span class="ed-byline__sep" aria-hidden="true">&middot;</span>
			<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date( 'F j, Y' ) ); ?></time>
		</span>
	</div>
</header>
