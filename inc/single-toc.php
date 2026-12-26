<?php
/**
 * In-article table of contents generated from H2/H3 headings.
 *
 * @package FixGeekGuide
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'kdence_strip_inline_toc' ) ) {
	/**
	 * Remove a duplicated "In this article" list at the start of post content.
	 *
	 * @param string $content Post content.
	 * @return string
	 */
	function kdence_strip_inline_toc( $content ) {
		$patterns = array(
			'/<h[1-6][^>]*>\s*(?:In this article|In This Article|Table of Contents)\s*<\/h[1-6]>\s*(?:<(?:p|div)[^>]*>\s*<\/(?:p|div)>\s*)*<(?:ol|ul)[^>]*>.*?<\/(?:ol|ul)>(?:\s*<\/div>)?/is',
			'/<h[1-6][^>]*>\s*(?:In this article|In This Article)\s*<\/h[1-6]>\s*/is',
		);
		foreach ( $patterns as $pattern ) {
			$content = preg_replace( $pattern, '', $content );
		}
		return $content;
	}
}

if ( ! function_exists( 'kdence_post_toc_items' ) ) {
	/**
	 * Collect H2/H3 headings from a post for the TOC box.
	 *
	 * @param int $post_id Post ID.
	 * @return array
	 */
	function kdence_post_toc_items( $post_id ) {
		$content = kdence_strip_inline_toc( (string) get_post_field( 'post_content', $post_id ) );
		$items   = array();
		$used    = array();

		if ( ! preg_match_all( '/<h([23])([^>]*)>(.*?)<\/h\1>/is', $content, $matches, PREG_SET_ORDER ) ) {
			return $items;
		}

		foreach ( $matches as $match ) {
			$label = trim( wp_strip_all_tags( $match[3] ) );
			if ( '' === $label ) {
				continue;
			}
			$slug = sanitize_title( $label );
			if ( '' === $slug ) {
				continue;
			}
			$base = $slug;
			$n    = 2;
			while ( isset( $used[ $slug ] ) ) {
				$slug = $base . '-' . $n;
				++$n;
			}
			$used[ $slug ] = true;
			$items[]       = array(
				'level' => (int) $match[1],
				'label' => $label,
				'id'    => $slug,
			);
		}

		return $items;
	}
}

if ( ! function_exists( 'kdence_content_heading_anchors' ) ) {
	/**
	 * Add anchor IDs to H2/H3 headings and remove a duplicated inline TOC.
	 *
	 * @param string $content Post content.
	 * @return string
	 */
	function kdence_content_heading_anchors( $content ) {
		if ( ! is_singular( 'post' ) || ! in_the_loop() ) {
			return $content;
		}

		$content = kdence_strip_inline_toc( $content );
		$items   = kdence_post_toc_items( get_the_ID() );
		$index   = 0;

		return preg_replace_callback(
			'/<h([23])([^>]*)>(.*?)<\/h\1>/is',
			function ( $match ) use ( &$index, $items ) {
				$label = trim( wp_strip_all_tags( $match[3] ) );
				if ( '' === $label || ! isset( $items[ $index ] ) ) {
					return $match[0];
				}
				$id = $items[ $index ]['id'];
				++$index;
				if ( preg_match( '/\bid\s*=/i', $match[2] ) ) {
					return $match[0];
				}
				return '<h' . $match[1] . $match[2] . ' id="' . esc_attr( $id ) . '">' . $match[3] . '</h' . $match[1] . '>';
			},
			$content
		);
	}
}
