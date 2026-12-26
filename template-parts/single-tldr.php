<?php
/**
 * TL;DR Key Takeaways box generated from the article's H2 headings.
 *
 * @package FixGeekGuide
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$items = kdence_post_toc_items( get_the_ID() );
$items = array_values( array_filter( $items, function ( $item ) {
	return 2 === $item['level'];
} ) );
$items = array_slice( $items, 0, 4 );
if ( empty( $items ) ) {
	$items = array( array( 'label' => wp_trim_words( wp_strip_all_tags( strip_shortcodes( (string) get_post_field( 'post_content', get_the_ID() ) ) ), 28, '' ) ) );
}
?>
<aside class="fgg-tldr" aria-label="<?php esc_attr_e( 'TL;DR Key Takeaways', 'kdencetheme' ); ?>">
	<h2 class="fgg-tldr__title"><span aria-hidden="true">⚡</span> <?php esc_html_e( 'TL;DR Key Takeaways', 'kdencetheme' ); ?></h2>
	<ul class="fgg-tldr__list">
		<?php foreach ( $items as $item ) : ?>
			<li><?php echo esc_html( $item['label'] ); ?></li>
		<?php endforeach; ?>
	</ul>
</aside>
