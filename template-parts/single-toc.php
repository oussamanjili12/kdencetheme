<?php
/**
 * Mobile collapsible "In this article" table of contents.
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
<details class="toc-mobile" aria-label="<?php esc_attr_e( 'In this article', 'kdencetheme' ); ?>">
	<summary><?php esc_html_e( 'In this article', 'kdencetheme' ); ?></summary>
	<ol>
		<?php foreach ( $items as $item ) : ?>
			<li class="toc__item--h<?php echo esc_attr( (string) $item['level'] ); ?>">
				<a href="#<?php echo esc_attr( $item['id'] ); ?>"><?php echo esc_html( $item['label'] ); ?></a>
			</li>
		<?php endforeach; ?>
	</ol>
</details>
