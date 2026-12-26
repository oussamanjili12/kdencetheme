<?php
/**
 * Single post header: title, excerpt, author/date byline and follow pills.
 *
 * @package FixGeekGuide
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$categories = get_the_category();
$category   = ! empty( $categories ) ? $categories[0] : null;
$author_id  = (int) get_the_author_meta( 'ID' );
$updated    = get_the_modified_date( 'U' );
$published  = get_the_date( 'U' );

$show_avatar    = (bool) get_theme_mod( 'kdence_byline_show_avatar', true );
$show_updated   = (bool) get_theme_mod( 'kdence_byline_show_updated', true );
$show_reading   = (bool) get_theme_mod( 'kdence_byline_show_reading_time', false );
$speed          = max( 50, absint( get_theme_mod( 'kdence_byline_reading_speed', 200 ) ) );
$words          = str_word_count( wp_strip_all_tags( (string) get_post_field( 'post_content', get_the_ID() ) ) );
$minutes        = max( 1, (int) ceil( $words / $speed ) );

$excerpt = has_excerpt()
	? wp_strip_all_tags( get_the_excerpt() )
	: wp_trim_words( wp_strip_all_tags( strip_shortcodes( (string) get_post_field( 'post_content', get_the_ID() ) ) ), 24, '' );

$follow = kdence_follow_links();
?>
<header class="entry-header wr-single__header">
	<?php kdence_breadcrumbs(); ?>

	<?php if ( $category ) : ?>
		<a class="wr-single__category" href="<?php echo esc_url( get_category_link( $category->term_id ) ); ?>">
			<i class="bi bi-arrow-left" aria-hidden="true"></i>
			<?php echo esc_html( kdence_badge_label( $category->name ) ); ?>
		</a>
	<?php endif; ?>

	<h1 class="wr-single__title"><?php the_title(); ?></h1>

	<?php if ( $excerpt ) : ?>
		<p class="wr-single__excerpt"><?php echo esc_html( $excerpt ); ?></p>
	<?php endif; ?>

	<div class="wr-single__byline">
		<div class="wr-single__byline-author">
			<?php if ( $show_avatar ) : ?>
				<?php echo get_avatar( $author_id, 60, '', get_the_author(), array( 'class' => 'wr-single__avatar' ) ); ?>
			<?php endif; ?>
			<div class="wr-single__byline-identity">
				<a class="wr-single__author" href="<?php echo esc_url( get_author_posts_url( $author_id ) ); ?>"><?php the_author(); ?></a>
				<div class="wr-single__byline-meta">
					<time class="wr-single__meta-date" datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date( 'F j, Y' ) ); ?></time>
					<?php if ( $show_updated && $updated > $published ) : ?>
						<span class="wr-single__meta-sep" aria-hidden="true">|</span>
						<time class="wr-single__meta-date" datetime="<?php echo esc_attr( get_the_modified_date( DATE_W3C ) ); ?>">
							<?php
							printf(
								/* translators: %s: updated date and time */
								esc_html__( 'Updated: %s', 'kdencetheme' ),
								esc_html( get_the_modified_date( 'F j, Y \a\t g:i A' ) )
							);
							?>
						</time>
					<?php endif; ?>
					<?php if ( $show_reading ) : ?>
						<span class="wr-single__meta-sep" aria-hidden="true">|</span>
						<span class="wr-single__meta-date"><?php echo esc_html( sprintf( _n( '%d min. read', '%d min. read', $minutes, 'kdencetheme' ), absint( $minutes ) ) ); ?></span>
					<?php endif; ?>
				</div>
			</div>
		</div>

		<div class="wr-single__share">
			<a class="btn wr-single__share-btn" href="<?php echo esc_url( 'https://x.com/intent/tweet?url=' . rawurlencode( get_permalink() ) . '&text=' . rawurlencode( get_the_title() ) ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Share on X', 'kdencetheme' ); ?>"><i class="bi bi-twitter-x" aria-hidden="true"></i></a>
			<a class="btn wr-single__share-btn" href="<?php echo esc_url( 'https://www.facebook.com/sharer/sharer.php?u=' . rawurlencode( get_permalink() ) ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Share on Facebook', 'kdencetheme' ); ?>"><i class="bi bi-facebook" aria-hidden="true"></i></a>
			<button type="button" class="btn wr-single__share-btn wr-share-copy" data-copy-url="<?php echo esc_url( get_permalink() ); ?>" aria-label="<?php esc_attr_e( 'Copy article link', 'kdencetheme' ); ?>"><i class="bi bi-link-45deg" aria-hidden="true"></i></button>
			<span class="wr-single__share-status" role="status" aria-live="polite"></span>
		</div>
	</div>

	<div class="wr-single__follow">
		<a class="wr-follow-pill" href="<?php echo esc_url( $follow['google_news'] ); ?>" target="_blank" rel="noopener noreferrer">
			<i class="bi bi-google wr-follow-pill__google" aria-hidden="true"></i>
			<?php
			printf(
				/* translators: %s: site name */
				esc_html__( 'Add %s on Google', 'kdencetheme' ),
				esc_html( kdence_site_name() )
			);
			?>
		</a>
		<a class="wr-follow-pill" href="<?php echo esc_url( $follow['telegram'] ); ?>" target="_blank" rel="noopener noreferrer">
			<i class="bi bi-telegram wr-follow-pill__telegram" aria-hidden="true"></i>
			<?php
			printf(
				/* translators: %s: site name */
				esc_html__( 'Follow %s on Telegram', 'kdencetheme' ),
				esc_html( kdence_site_name() )
			);
			?>
		</a>
	</div>
</header>
