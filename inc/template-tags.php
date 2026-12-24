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
		return ! empty( $categories ) ? mb_strtoupper( $categories[0]->name ) : 'NEWS';
	}
}
