<?php
/**
 * Article hero image and body copy.
 *
 * @package FixGeekGuide
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$thumb_id  = (int) get_post_thumbnail_id();
$alt       = $thumb_id ? get_post_meta( $thumb_id, '_wp_attachment_image_alt', true ) : '';
$caption   = get_the_post_thumbnail_caption();
$fallback  = get_the_title();
$hero_alt  = is_string( $alt ) && '' !== trim( $alt ) ? $alt : $fallback;
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'ed-entry' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<figure class="ed-hero">
			<?php
			the_post_thumbnail( 'kdence-hero', array(
				'class'         => 'ed-hero__img',
				'alt'           => $hero_alt,
				'loading'       => 'eager',
				'fetchpriority' => 'high',
				'decoding'      => 'async',
			) );
			?>
			<?php if ( $caption ) : ?>
				<figcaption><?php echo esc_html( $caption ); ?></figcaption>
			<?php endif; ?>
		</figure>
	<?php endif; ?>

	<?php
	$toc_items = function_exists( 'kdence_post_toc_items' ) ? kdence_post_toc_items( get_the_ID() ) : array();
	if ( count( $toc_items ) >= 3 ) :
		?>
		<nav class="ed-toc" aria-label="<?php esc_attr_e( 'In this article', 'kdencetheme' ); ?>">
			<details>
				<summary><?php esc_html_e( 'In this article', 'kdencetheme' ); ?><i class="bi bi-chevron-down" aria-hidden="true"></i></summary>
				<ol>
					<?php foreach ( $toc_items as $item ) : ?>
						<li class="ed-toc__item--h<?php echo esc_attr( (string) $item['level'] ); ?>">
							<a href="#<?php echo esc_attr( $item['id'] ); ?>"><?php echo esc_html( $item['label'] ); ?></a>
						</li>
					<?php endforeach; ?>
				</ol>
			</details>
		</nav>
	<?php endif; ?>

	<div class="ed-entry-content">
		<?php the_content(); ?>
	</div>

	<?php
	wp_link_pages( array(
		'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'kdencetheme' ),
		'after'  => '</div>',
	) );
	?>
</article>
