<?php
/**
 * Desktop sticky "In this article" table of contents in the sidebar.
 *
 * @package FixGeekGuide
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$items = kdence_post_toc_items( get_the_ID() );
if ( count( $items ) < 2 ) {
	return;
}
?>
<nav class="toc toc-desktop" aria-labelledby="toc-title">
	<p class="toc__title" id="toc-title"><?php esc_html_e( 'In this article', 'kdencetheme' ); ?></p>
	<ol>
		<?php foreach ( $items as $item ) : ?>
			<li class="toc__item--h<?php echo esc_attr( (string) $item['level'] ); ?>">
				<a href="#<?php echo esc_attr( $item['id'] ); ?>"><?php echo esc_html( $item['label'] ); ?></a>
			</li>
		<?php endforeach; ?>
	</ol>
</nav>
