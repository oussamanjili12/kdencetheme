<?php
/**
 * Small template tags.
 *
 * @package WindowsReport
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'kdence_badge_label' ) ) {
	/**
	 * Return the uppercase category label for a post.
	 *
	 * @param int $post_id Post ID.
	 * @return string
	 */
	function kdence_badge_label( $post_id ) {
		$categories = get_the_category( $post_id );
		if ( ! empty( $categories ) ) {
			foreach ( $categories as $category ) {
				// WordPress assigns "Uncategorized" to posts with no category;
				// treat it as unclassified and use the NEWS badge instead.
				if ( 'Uncategorized' !== $category->name && 'uncategorized' !== $category->slug ) {
					return mb_strtoupper( $category->name );
				}
			}
		}
		return 'NEWS';
	}
}
