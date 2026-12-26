<?php
/**
 * Full-width single post header: category back-link, headline and byline.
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
$show_verified  = (bool) get_theme_mod( 'kdence_byline_show_verified', true );
$show_badge     = (bool) get_theme_mod( 'kdence_byline_show_badge', true );
$show_reading   = (bool) get_theme_mod( 'kdence_byline_show_reading_time', true );
$show_published = (bool) get_theme_mod( 'kdence_byline_show_published', true );
$show_updated   = (bool) get_theme_mod( 'kdence_byline_show_updated', false );
$role           = get_theme_mod( 'kdence_byline_author_role', 'News Editor' );
$badge_override = get_theme_mod( 'kdence_byline_badge_text', '' );
$speed          = max( 50, absint( get_theme_mod( 'kdence_byline_reading_speed', 200 ) ) );
$words          = str_word_count( wp_strip_all_tags( (string) get_post_field( 'post_content', get_the_ID() ) ) );
$minutes        = max( 1, (int) ceil( $words / $speed ) );
$badge_label    = $badge_override ? $badge_override : ( $category ? kdence_badge_label( $category->name ) : __( 'NEWS', 'kdencetheme' ) );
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

	<div class="wr-single__byline">
		<div class="wr-single__byline-author">
			<?php if ( $show_avatar ) : ?>
				<?php echo get_avatar( $author_id, 60, '', get_the_author(), array( 'class' => 'wr-single__avatar' ) ); ?>
			<?php endif; ?>
			<div class="wr-single__byline-identity">
				<div class="wr-single__byline-name-row">
					<a class="wr-single__author" href="<?php echo esc_url( get_author_posts_url( $author_id ) ); ?>"><?php the_author(); ?></a>
					<?php if ( $show_verified ) : ?>
						<i class="bi bi-patch-check-fill wr-single__verified" aria-label="<?php esc_attr_e( 'Verified author', 'kdencetheme' ); ?>"></i>
					<?php endif; ?>
				</div>
				<?php if ( $role ) : ?>
					<span class="wr-single__role"><?php echo esc_html( $role ); ?></span>
				<?php endif; ?>
			</div>
		</div>

		<?php if ( $show_badge && $badge_label ) : ?>
			<a class="wr-single__badge" href="<?php echo $category ? esc_url( get_category_link( $category->term_id ) ) : '#'; ?>"><?php echo esc_html( $badge_label ); ?></a>
		<?php endif; ?>

		<div class="wr-single__byline-meta">
			<?php if ( $show_reading ) : ?>
				<span class="wr-single__meta-row">
					<i class="bi bi-clock" aria-hidden="true"></i>
					<?php
					printf(
						/* translators: %d: estimated reading time in minutes */
						esc_html( _n( '%d min. read', '%d min. read', $minutes, 'kdencetheme' ) ),
						absint( $minutes )
					);
					?>
				</span>
			<?php endif; ?>

			<?php if ( $show_published ) : ?>
				<span class="wr-single__meta-row">
					<i class="bi bi-calendar3" aria-hidden="true"></i>
					<?php
					printf(
						/* translators: %s: publication date */
						esc_html__( 'Published on %s', 'kdencetheme' ),
						esc_html( get_the_date( 'F j, Y' ) )
					);
					?>
				</span>
			<?php endif; ?>

			<?php if ( $show_updated && $updated > $published + 60 ) : ?>
				<span class="wr-single__meta-row">
					<i class="bi bi-pencil-square" aria-hidden="true"></i>
					<?php
					printf(
						/* translators: %s: updated date */
						esc_html__( 'Updated on %s', 'kdencetheme' ),
						esc_html( get_the_modified_date( 'F j, Y' ) )
					);
					?>
				</span>
			<?php endif; ?>
		</div>
	</div>

	<div class="wr-single__share">
		<span class="wr-single__share-label"><?php esc_html_e( 'Share:', 'kdencetheme' ); ?></span>
		<a class="btn wr-single__share-btn" href="<?php echo esc_url( 'https://x.com/intent/tweet?url=' . rawurlencode( get_permalink() ) . '&text=' . rawurlencode( get_the_title() ) ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Share on X', 'kdencetheme' ); ?>"><i class="bi bi-twitter-x" aria-hidden="true"></i></a>
		<a class="btn wr-single__share-btn" href="<?php echo esc_url( 'https://www.facebook.com/sharer/sharer.php?u=' . rawurlencode( get_permalink() ) ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Share on Facebook', 'kdencetheme' ); ?>"><i class="bi bi-facebook" aria-hidden="true"></i></a>
		<button type="button" class="btn wr-single__share-btn wr-share-copy" data-copy-url="<?php echo esc_url( get_permalink() ); ?>" aria-label="<?php esc_attr_e( 'Copy article link', 'kdencetheme' ); ?>"><i class="bi bi-link-45deg" aria-hidden="true"></i></button>
		<span class="wr-single__share-status" role="status" aria-live="polite"></span>
	</div>
</header>
