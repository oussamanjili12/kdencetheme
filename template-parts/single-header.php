<?php
/**
 * Single post header below the trending bar: breadcrumbs, title, byline and excerpt.
 *
 * @package FixGeekGuide
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$categories   = get_the_category();
$category     = ! empty( $categories ) ? $categories[0] : null;
$author_id    = (int) get_the_author_meta( 'ID' );
$contributor  = (string) get_post_meta( get_the_ID(), 'kdence_contributor', true );
$words        = str_word_count( wp_strip_all_tags( (string) get_post_field( 'post_content', get_the_ID() ) ) );
$speed        = max( 50, absint( get_theme_mod( 'kdence_byline_reading_speed', 200 ) ) );
$minutes      = max( 1, (int) ceil( $words / $speed ) );
$excerpt      = has_excerpt()
	? wp_strip_all_tags( get_the_excerpt() )
	: wp_trim_words( wp_strip_all_tags( strip_shortcodes( (string) get_post_field( 'post_content', get_the_ID() ) ) ), 24, '' );
?>
<header class="wr-post-header">
	<?php kdence_breadcrumbs(); ?>

	<h1 class="wr-post-header__title"><?php the_title(); ?></h1>

	<div class="wr-post-header__meta">
		<div class="article-editor">
			<a class="article-editor__avatar" href="<?php echo esc_url( get_author_posts_url( $author_id ) ); ?>" aria-label="<?php echo esc_attr( get_the_author() ); ?>">
				<?php echo get_avatar( $author_id, 40, '', get_the_author(), array( 'class' => 'article-editor__avatar-img' ) ); ?>
			</a>
		</div>
		<div class="wr-post-header__byline">
			<div class="wr-post-header__author-line">
				<?php
				printf(
					/* translators: %s: author name */
					esc_html__( 'By %s', 'kdencetheme' ),
					esc_html( get_the_author() )
				);
				?>
				<?php if ( $contributor ) : ?>
					<span class="wr-post-header__sep"> | </span>
					<?php
					printf(
						/* translators: %s: contributor name */
						esc_html__( 'Contributions by %s', 'kdencetheme' ),
						esc_html( $contributor )
					);
					?>
				<?php endif; ?>
			</div>
			<div class="wr-post-header__date-line">
				<?php
				printf(
					/* translators: %s: publication date */
					esc_html__( 'Published %s', 'kdencetheme' ),
					esc_html( get_the_date( 'F j, Y' ) )
				);
				?>
				<span class="wr-post-header__bullet" aria-hidden="true">&bull;</span>
				<?php echo esc_html( sprintf( _n( '%d min read', '%d min read', $minutes, 'kdencetheme' ), absint( $minutes ) ) ); ?>
			</div>
		</div>
	</div>

	<?php if ( $excerpt ) : ?>
		<p class="wr-post-header__excerpt"><?php echo esc_html( $excerpt ); ?></p>
	<?php endif; ?>
</header>
