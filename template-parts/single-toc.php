<?php
/**
 * Collapsible "In this article" table of contents box.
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
<nav class="wr-article-toc" aria-label="<?php esc_attr_e( 'In this article', 'kdencetheme' ); ?>">
	<details class="wr-article-toc__details" open>
		<summary class="wr-article-toc__summary">
			<span><?php esc_html_e( 'In this article', 'kdencetheme' ); ?></span>
			<i class="bi bi-chevron-down" aria-hidden="true"></i>
		</summary>
		<ol class="wr-article-toc__list">
			<?php foreach ( $items as $item ) : ?>
				<li class="wr-article-toc__item wr-article-toc__item--h<?php echo esc_attr( (string) $item['level'] ); ?>">
					<a href="#<?php echo esc_attr( $item['id'] ); ?>"><?php echo esc_html( $item['label'] ); ?></a>
				</li>
			<?php endforeach; ?>
		</ol>
	</details>
</nav>
