<?php
/**
 * End of article: related links, author bio and comments.
 *
 * @package FixGeekGuide
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$related = get_posts( array(
	'post_type'           => 'post',
	'post_status'         => 'publish',
	'posts_per_page'      => 3,
	'exclude'             => array( get_the_ID() ),
	'ignore_sticky_posts' => true,
	'suppress_filters'    => false,
) );

$author_id   = (int) get_the_author_meta( 'ID' );
$author_name = get_the_author();
$author_bio  = get_the_author_meta( 'description' );
if ( ! $author_bio ) {
	$author_bio = __( 'Writes practical guides and tech coverage.', 'kdencetheme' );
}
?>
<div class="ed-end">
	<?php if ( ! empty( $related ) ) : ?>
		<section class="ed-related" aria-labelledby="ed-related-title">
			<h2 class="ed-end__title" id="ed-related-title"><?php esc_html_e( 'Related articles', 'kdencetheme' ); ?></h2>
			<ul class="ed-related__list">
				<?php foreach ( $related as $item ) : ?>
					<li>
						<a href="<?php echo esc_url( get_permalink( $item ) ); ?>"><?php echo esc_html( get_the_title( $item ) ); ?></a>
						<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C, $item ) ); ?>"><?php echo esc_html( get_the_date( 'M j, Y', $item ) ); ?></time>
					</li>
				<?php endforeach; ?>
			</ul>
		</section>
	<?php endif; ?>

	<section class="ed-author" aria-labelledby="ed-author-name">
		<h2 class="ed-end__title" id="ed-author-name"><?php esc_html_e( 'About the author', 'kdencetheme' ); ?></h2>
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

	<?php
	if ( comments_open() || get_comments_number() ) {
		comments_template();
	}
	?>
</div>
