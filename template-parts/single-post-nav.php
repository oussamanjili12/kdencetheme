<?php
/**
 * Previous / next post navigation.
 *
 * @package FixGeekGuide
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$prev = get_previous_post();
$next = get_next_post();
if ( ! $prev && ! $next ) {
	return;
}
?>
<nav class="fgg-post-nav" aria-label="<?php esc_attr_e( 'Post navigation', 'kdencetheme' ); ?>">
	<?php if ( $prev ) : ?>
		<a class="fgg-post-nav__link fgg-post-nav__link--prev" href="<?php echo esc_url( get_permalink( $prev ) ); ?>">
			<span class="fgg-post-nav__label">&larr; <?php esc_html_e( 'Previous article', 'kdencetheme' ); ?></span>
			<span class="fgg-post-nav__title"><?php echo esc_html( get_the_title( $prev ) ); ?></span>
		</a>
	<?php endif; ?>
	<?php if ( $next ) : ?>
		<a class="fgg-post-nav__link fgg-post-nav__link--next" href="<?php echo esc_url( get_permalink( $next ) ); ?>">
			<span class="fgg-post-nav__label"><?php esc_html_e( 'Next article', 'kdencetheme' ); ?> &rarr;</span>
			<span class="fgg-post-nav__title"><?php echo esc_html( get_the_title( $next ) ); ?></span>
		</a>
	<?php endif; ?>
</nav>
