<?php
/**
 * Post-footer block: promo box, tags, like, dividers, comments, related card and author bio.
 *
 * @package FixGeekGuide
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$current_id    = get_the_ID();
$category_ids  = wp_get_post_categories( $current_id );
$tags          = get_the_tags();
$comment_count = get_comments_number();

$related_args = array(
	'post_type'           => 'post',
	'post_status'         => 'publish',
	'posts_per_page'      => 1,
	'exclude'             => array( $current_id ),
	'ignore_sticky_posts' => true,
	'suppress_filters'    => false,
);
if ( ! empty( $category_ids ) ) {
	$related_args['category__in'] = $category_ids;
}
$also_from = get_posts( $related_args );
if ( empty( $also_from ) ) {
	$also_from = get_posts( array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => 1,
		'exclude'             => array( $current_id ),
		'ignore_sticky_posts' => true,
		'suppress_filters'    => false,
	) );
}
$also_from      = ! empty( $also_from ) ? $also_from[0] : null;
$also_from_img  = $also_from ? get_the_post_thumbnail_url( $also_from->ID, 'medium' ) : '';
if ( ! $also_from_img && $also_from && function_exists( 'kdence_hero_image_url' ) ) {
	$also_from_img = kdence_hero_image_url( $also_from->ID );
}

$disqus_shortname = get_option( 'disqus_shortname' ) ? get_option( 'disqus_shortname' ) : get_option( 'dsq_shortname' );
$disqus_active    = function_exists( 'dsq_is_installed' ) || defined( 'DISQUS_VERSION' ) || $disqus_shortname;
$disqus_plugin    = function_exists( 'dsq_is_installed' ) || defined( 'DISQUS_VERSION' );

$author_id   = (int) get_the_author_meta( 'ID' );
$author_name = get_the_author();
$author_bio  = get_the_author_meta( 'description' );
if ( ! $author_bio ) {
	$author_bio = __( 'Writes practical guides and tech coverage.', 'kdencetheme' );
}
?>
<div class="ed-end">
	<div class="post-footer">
		<aside class="promo-box" aria-label="<?php esc_attr_e( 'Follow us', 'kdencetheme' ); ?>">
			<p>
				<?php esc_html_e( 'Want More?', 'kdencetheme' ); ?>
				<a href="<?php echo esc_url( get_theme_mod( 'kdence_follow_url', home_url( '/follow' ) ) ); ?>"><?php esc_html_e( 'Follow Us', 'kdencetheme' ); ?></a>
				<?php esc_html_e( 'and', 'kdencetheme' ); ?>
				<a href="<?php echo esc_url( get_theme_mod( 'kdence_google_preferred_url', home_url( '/google-preferred' ) ) ); ?>"><?php esc_html_e( 'Add Us as a Preferred Source', 'kdencetheme' ); ?></a>
				<?php esc_html_e( 'on Google.', 'kdencetheme' ); ?>
			</p>
		</aside>

		<?php if ( $tags ) : ?>
			<section class="post-tags" aria-labelledby="tags-title">
				<h2 class="section-title" id="tags-title"><?php esc_html_e( 'Tags', 'kdencetheme' ); ?></h2>
				<ul class="post-tags__list">
					<?php foreach ( $tags as $tag ) : ?>
						<li><a href="<?php echo esc_url( get_tag_link( $tag->term_id ) ); ?>"><?php echo esc_html( $tag->name ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</section>
		<?php endif; ?>

		<button class="like-btn" type="button" aria-pressed="false" data-post-id="<?php echo esc_attr( (string) $current_id ); ?>">
			<svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
				<path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8l1 1.1L12 21l7.8-7.6 1-1.1a5.5 5.5 0 0 0 0-7.7z"/>
			</svg>
			<span><?php esc_html_e( 'Like', 'kdencetheme' ); ?></span>
		</button>

		<div class="divider-label" role="separator">
			<span><?php esc_html_e( 'Scroll Down For The Next Article', 'kdencetheme' ); ?></span>
		</div>

		<?php
		$comments_label = sprintf(
			/* translators: %s: number of comments */
			esc_attr__( '%s comments', 'kdencetheme' ),
			number_format_i18n( $comment_count )
		);
		?>
		<button class="comments-toggle" type="button" aria-expanded="false" aria-controls="comments-panel">
			<span class="comments-toggle__label"><?php esc_html_e( 'Show Comments', 'kdencetheme' ); ?></span>
			<span class="comments-toggle__count" aria-label="<?php echo esc_attr( $comments_label ); ?>"><?php echo esc_html( number_format_i18n( $comment_count ) ); ?></span>
			<svg class="comments-toggle__chev" aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
				<path d="M6 9l6 6 6-6"/>
			</svg>
		</button>

		<div id="comments-panel" class="comments-panel" hidden<?php echo ( $disqus_active && ! $disqus_plugin && $disqus_shortname ) ? ' data-disqus-shortname="' . esc_attr( $disqus_shortname ) . '"' : ''; ?>>
			<?php
			/*
			 * Disqus renders inside an iframe: set Roboto, #333333 text, #075A98
			 * links and #F2A000 accent in Disqus Admin → Appearance. Theme CSS
			 * here only controls the container and spacing.
			 */
			if ( $disqus_active ) {
				echo '<div id="disqus_thread" class="ed-disqus__thread"></div>';
			} elseif ( comments_open() || get_comments_number() ) {
				$GLOBALS['fgg_comments_in_panel'] = true;
				ob_start();
				comments_template();
				$comments_html = ob_get_clean();
				unset( $GLOBALS['fgg_comments_in_panel'] );
				echo $comments_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}
			?>
		</div>

		<?php if ( $also_from ) : ?>
			<section class="also-from" aria-labelledby="also-from-title">
				<div class="also-from__card">
					<h2 class="section-title also-from__title" id="also-from-title">
						<?php
						printf(
							/* translators: %s: site name */
							esc_html__( 'Also From %s', 'kdencetheme' ),
							esc_html( kdence_site_name() )
						);
						?>
					</h2>
					<a class="also-from__item<?php echo $also_from_img ? '' : ' also-from__item--no-image'; ?>" href="<?php echo esc_url( get_permalink( $also_from ) ); ?>">
						<?php if ( $also_from_img ) : ?>
							<div class="also-from__media">
								<img src="<?php echo esc_url( $also_from_img ); ?>" width="640" height="480" alt="" loading="lazy" decoding="async">
							</div>
						<?php endif; ?>
						<h3 class="also-from__headline"><?php echo esc_html( get_the_title( $also_from ) ); ?></h3>
					</a>
				</div>
			</section>
		<?php endif; ?>

		<div class="divider-label divider-label--dark" role="separator">
			<span><?php esc_html_e( 'Next Article', 'kdencetheme' ); ?></span>
		</div>
	</div>

	<section class="ed-author" aria-labelledby="ed-author-title">
		<h2 class="section-title" id="ed-author-title"><?php esc_html_e( 'About the author', 'kdencetheme' ); ?></h2>
		<div class="ed-author__inner">
			<a class="ed-author__avatar" href="<?php echo esc_url( get_author_posts_url( $author_id ) ); ?>" aria-hidden="true" tabindex="-1">
				<?php echo get_avatar( $author_id, 64, '', $author_name, array( 'class' => 'ed-author__avatar-img' ) ); ?>
			</a>
			<div>
				<p class="ed-author__name"><a href="<?php echo esc_url( get_author_posts_url( $author_id ) ); ?>"><?php echo esc_html( $author_name ); ?></a></p>
				<p class="ed-author__bio"><?php echo esc_html( $author_bio ); ?></p>
			</div>
		</div>
	</section>
</div>
