<?php
/**
 * End of article: related links, author bio and comments.
 *
 * @package FixGeekGuide
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$current_id    = get_the_ID();
$category_ids  = wp_get_post_categories( $current_id );
$related_args  = array(
	'post_type'           => 'post',
	'post_status'         => 'publish',
	'posts_per_page'      => 3,
	'exclude'             => array( $current_id ),
	'ignore_sticky_posts' => true,
	'suppress_filters'    => false,
);
if ( ! empty( $category_ids ) ) {
	$related_args['category__in'] = $category_ids;
}
$related = get_posts( $related_args );

// Keep end-of-article related posts distinct from the sidebar's trending/most-read list.
if ( count( $related ) < 3 ) {
	$exclude    = array_merge( array( $current_id ), wp_list_pluck( $related, 'ID' ) );
	$fill       = get_posts( array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => 3 - count( $related ),
		'exclude'             => $exclude,
		'ignore_sticky_posts' => true,
		'suppress_filters'    => false,
	) );
	$related    = array_merge( $related, $fill );
}

$author_id   = (int) get_the_author_meta( 'ID' );
$author_name = get_the_author();
$author_bio  = get_the_author_meta( 'description' );
if ( ! $author_bio ) {
	$author_bio = __( 'Writes practical guides and tech coverage.', 'kdencetheme' );
}

$disqus_active = function_exists( 'dsq_is_installed' )
	|| defined( 'DISQUS_VERSION' )
	|| get_option( 'disqus_shortname' )
	|| get_option( 'dsq_shortname' );
?>
<div class="ed-end">
	<?php if ( ! empty( $related ) ) : ?>
		<section class="ed-related" aria-labelledby="ed-related-title">
			<h2 class="section-title" id="ed-related-title"><?php esc_html_e( 'Related articles', 'kdencetheme' ); ?></h2>
			<ul class="ed-related__list related-list">
				<?php foreach ( $related as $item ) : ?>
					<li>
						<a href="<?php echo esc_url( get_permalink( $item ) ); ?>"><?php echo esc_html( get_the_title( $item ) ); ?></a>
						<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C, $item ) ); ?>"><?php echo esc_html( get_the_date( 'M j, Y', $item ) ); ?></time>
					</li>
				<?php endforeach; ?>
			</ul>
		</section>
	<?php endif; ?>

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

	<?php if ( $disqus_active ) : ?>
		<?php
		/*
		 * Disqus renders inside an iframe: theme CSS cannot style its typography.
		 * Configure font (Roboto), text (#333333), links (#075A98) and accent
		 * (#F2A000) in Disqus Admin → Appearance; CSS here styles container and spacing only.
		 */
		?>
		<section class="ed-disqus" id="comments" aria-labelledby="ed-comments-title">
			<h2 class="section-title" id="ed-comments-title"><?php esc_html_e( 'Comments', 'kdencetheme' ); ?></h2>
			<div id="disqus_thread" class="ed-disqus__thread"></div>
		</section>
	<?php elseif ( comments_open() || get_comments_number() ) : ?>
		<?php comments_template(); ?>
	<?php endif; ?>
</div>
