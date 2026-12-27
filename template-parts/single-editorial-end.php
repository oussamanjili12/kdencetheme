<?php
/**
 * Post-footer block: promo, tags, share, comments, discover/next articles, author.
 *
 * @package FixGeekGuide
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$current_id    = get_the_ID();
$permalink     = get_permalink();
$title         = get_the_title();
$tags          = (array) get_the_tags();
$categories    = (array) get_the_category();
$tag_ids       = wp_list_pluck( $tags, 'term_id' );
$cat_ids       = wp_list_pluck( $categories, 'term_id' );
$comment_count = get_comments_number();

// No-JS fallback: up to four newer posts in the same category, then recent posts.
$fallback_args = array(
	'post_type'           => 'post',
	'post_status'         => 'publish',
	'posts_per_page'      => 4,
	'exclude'             => array( $current_id ),
	'ignore_sticky_posts' => true,
	'suppress_filters'    => false,
);
if ( ! empty( $cat_ids ) ) {
	$fallback_args['category__in'] = $cat_ids;
}
$fallback_posts = get_posts( $fallback_args );
if ( count( $fallback_posts ) < 4 ) {
	$fallback_posts = array_merge( $fallback_posts, get_posts( array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => 4 - count( $fallback_posts ),
		'exclude'             => array_merge( array( $current_id ), wp_list_pluck( $fallback_posts, 'ID' ) ),
		'ignore_sticky_posts' => true,
		'suppress_filters'    => false,
	) ) );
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
				<h2 class="section-title" id="tags-title"><?php esc_html_e( 'Tagged in', 'kdencetheme' ); ?></h2>
				<ul class="post-tags__list">
					<?php foreach ( $tags as $tag ) : ?>
						<li><a href="<?php echo esc_url( get_tag_link( $tag->term_id ) ); ?>"><?php echo esc_html( $tag->name ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</section>
		<?php endif; ?>

		<div class="share" role="group" aria-label="<?php esc_attr_e( 'Share this article', 'kdencetheme' ); ?>">
			<a class="share__btn" href="https://www.facebook.com/sharer/sharer.php?u=<?php echo esc_url( $permalink ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Share on Facebook', 'kdencetheme' ); ?>" title="<?php esc_attr_e( 'Share on Facebook', 'kdencetheme' ); ?>"><i class="bi bi-facebook" aria-hidden="true"></i><span><?php esc_html_e( 'Facebook', 'kdencetheme' ); ?></span></a>
			<a class="share__btn" href="https://twitter.com/intent/tweet?url=<?php echo esc_attr( rawurlencode( $permalink ) ); ?>&amp;text=<?php echo esc_attr( rawurlencode( $title ) ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Share on X', 'kdencetheme' ); ?>" title="<?php esc_attr_e( 'Share on X', 'kdencetheme' ); ?>"><i class="bi bi-twitter-x" aria-hidden="true"></i><span><?php esc_html_e( 'X', 'kdencetheme' ); ?></span></a>
			<a class="share__btn" href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo esc_attr( rawurlencode( $permalink ) ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Share on LinkedIn', 'kdencetheme' ); ?>" title="<?php esc_attr_e( 'Share on LinkedIn', 'kdencetheme' ); ?>"><i class="bi bi-linkedin" aria-hidden="true"></i><span><?php esc_html_e( 'LinkedIn', 'kdencetheme' ); ?></span></a>
			<button class="share__btn fgg-share-copy" type="button" aria-label="<?php esc_attr_e( 'Copy article link', 'kdencetheme' ); ?>" title="<?php esc_attr_e( 'Copy article link', 'kdencetheme' ); ?>"><i class="bi bi-link-45deg" aria-hidden="true"></i><span><?php esc_html_e( 'Copy link', 'kdencetheme' ); ?></span></button>
		</div>

		<?php
		$comments_label = sprintf(
			/* translators: %s: number of comments */
			esc_attr__( '%s comments', 'kdencetheme' ),
			number_format_i18n( $comment_count )
		);
		?>
		<button class="comments-toggle" type="button" aria-expanded="false" aria-controls="comments-panel"
			data-show-label="<?php echo esc_attr( sprintf( _n( 'Show %s comment', 'Show %s comments', $comment_count, 'kdencetheme' ), number_format_i18n( $comment_count ) ) ); ?>"
			data-hide-label="<?php esc_attr_e( 'Hide comments', 'kdencetheme' ); ?>">
			<i class="bi bi-chat-dots comments-toggle__icon" aria-hidden="true"></i>
			<span class="comments-toggle__label"><?php echo esc_html( sprintf( _n( 'Show %s comment', 'Show %s comments', $comment_count, 'kdencetheme' ), number_format_i18n( $comment_count ) ) ); ?></span>
			<span class="comments-toggle__count" aria-label="<?php echo esc_attr( $comments_label ); ?>"><?php echo esc_html( number_format_i18n( $comment_count ) ); ?></span>
			<svg class="comments-toggle__chev" aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
				<path d="M6 9l6 6 6-6"/>
			</svg>
		</button>

		<div id="comments-panel" class="comments-panel" hidden<?php echo ( $disqus_active && ! $disqus_plugin && $disqus_shortname ) ? ' data-disqus-shortname="' . esc_attr( $disqus_shortname ) . '"' : ''; ?>>
			<?php
			/*
			 * Disqus renders inside an iframe: set Roboto, #020202 text, #027d03
			 * links and #fef617 accent in Disqus Admin → Appearance. Theme CSS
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

		<h2 class="section-title ed-next-title"><?php esc_html_e( 'Continue reading', 'kdencetheme' ); ?></h2>

		<div class="next-article"
			data-rest-url="<?php echo esc_url( rest_url( 'wp/v2/posts' ) ); ?>"
			data-post-id="<?php echo esc_attr( (string) $current_id ); ?>"
			data-post-date="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"
			data-tags="<?php echo esc_attr( implode( ',', $tag_ids ) ); ?>"
			data-categories="<?php echo esc_attr( implode( ',', $cat_ids ) ); ?>"
			data-fallback-img="<?php echo esc_url( kdence_asset( 'images/social-share.png' ) ); ?>">
			<?php if ( ! empty( $fallback_posts ) ) : ?>
				<div class="next-article__grid">
					<?php foreach ( $fallback_posts as $fallback ) : ?>
						<a class="next-article__fallback" href="<?php echo esc_url( get_permalink( $fallback ) ); ?>">
							<?php
							printf(
								/* translators: %s: next post title */
								esc_html__( 'Next: %s', 'kdencetheme' ),
								esc_html( get_the_title( $fallback ) )
							);
							?>
						</a>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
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
</div>
