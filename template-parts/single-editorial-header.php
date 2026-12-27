<?php
/**
 * Article heading: wayfinding breadcrumb, one H1, author/avatar, date and read time.
 *
 * @package FixGeekGuide
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$author_id = (int) get_the_author_meta( 'ID' );
$words     = str_word_count( wp_strip_all_tags( (string) get_post_field( 'post_content', get_the_ID() ) ) );
$speed     = max( 50, absint( get_theme_mod( 'kdence_byline_reading_speed', 200 ) ) );
$minutes   = max( 1, (int) ceil( $words / $speed ) );
$category  = get_the_category();
$category  = ! empty( $category ) ? $category[0] : null;
?>
<header class="ed-entry-header">
	<?php if ( $category ) : ?>
		<nav class="ed-wayfinding" aria-label="<?php esc_attr_e( 'Breadcrumb', 'kdencetheme' ); ?>">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'kdencetheme' ); ?></a>
			<span class="ed-wayfinding__sep" aria-hidden="true">&rsaquo;</span>
			<a href="<?php echo esc_url( get_category_link( $category->term_id ) ); ?>"><?php echo esc_html( $category->name ); ?></a>
		</nav>
	<?php endif; ?>

	<h1 class="ed-entry-title"><?php the_title(); ?></h1>

	<?php if ( has_excerpt() ) : ?>
		<p class="ed-entry-dek entry-dek"><?php echo esc_html( wp_strip_all_tags( get_the_excerpt() ) ); ?></p>
	<?php endif; ?>

	<div class="ed-byline">
		<a class="ed-byline__avatar" href="<?php echo esc_url( get_author_posts_url( $author_id ) ); ?>" aria-label="<?php echo esc_attr( get_the_author() ); ?>">
			<?php echo get_avatar( $author_id, 40, '', get_the_author(), array( 'class' => 'ed-byline__avatar-img' ) ); ?>
		</a>
		<div class="ed-byline__text">
			<a class="ed-byline__author" href="<?php echo esc_url( get_author_posts_url( $author_id ) ); ?>"><?php the_author(); ?></a>
			<span class="ed-byline__sep" aria-hidden="true">|</span>
			<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date( 'F j, Y' ) ); ?></time>
			<span class="ed-byline__sep" aria-hidden="true">|</span>
			<span><?php echo esc_html( sprintf( _n( '%d min read', '%d min read', $minutes, 'kdencetheme' ), absint( $minutes ) ) ); ?></span>
		</div>
	</div>
	<p class="ed-disclosure">
		<?php
		printf(
			/* translators: %s: link to the affiliate disclosure page */
			esc_html__( 'We may earn an affiliate commission. %s', 'kdencetheme' ),
			'<a href="' . esc_url( get_theme_mod( 'kdence_disclosure_url', home_url( '/affiliate-disclosure' ) ) ) . '">' . esc_html__( 'Learn more', 'kdencetheme' ) . '</a>'
		);
		?>
	</p>

	<?php
	$toc_items = function_exists( 'kdence_post_toc_items' ) ? kdence_post_toc_items( get_the_ID() ) : array();
	if ( count( $toc_items ) >= 3 ) :
		?>
		<nav class="ed-toc" aria-label="<?php esc_attr_e( 'In this article', 'kdencetheme' ); ?>">
			<details open>
				<summary>
					<span class="ed-toc__title"><i class="bi bi-list-ul" aria-hidden="true"></i><?php esc_html_e( 'In this article', 'kdencetheme' ); ?></span>
					<span class="ed-toc__meta">
						<span class="ed-toc__count"><?php echo esc_html( sprintf( _n( '%d section', '%d sections', count( $toc_items ), 'kdencetheme' ), count( $toc_items ) ) ); ?></span>
						<span class="ed-toc__toggle" aria-hidden="true">
							<span class="ed-toc__action--closed"><?php esc_html_e( 'Show', 'kdencetheme' ); ?></span>
							<span class="ed-toc__action--open"><?php esc_html_e( 'Hide', 'kdencetheme' ); ?></span>
							<i class="bi bi-chevron-down"></i>
						</span>
					</span>
				</summary>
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
</header>
