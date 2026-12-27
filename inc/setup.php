<?php
/**
 * Theme setup: supports, image sizes and menus.
 *
 * @package FixGeekGuide
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'kdence_setup' ) ) {
	/**
	 * Sets up theme defaults and registers support for WordPress features.
	 */
	function kdence_setup() {
		load_theme_textdomain( 'kdencetheme', get_template_directory() . '/languages' );

		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'custom-logo', array(
			'height'      => 48,
			'width'       => 288,
			'flex-height' => true,
			'flex-width'  => true,
		) );
		add_theme_support( 'html5', array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		) );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'align-wide' );
		add_theme_support( 'editor-styles' );

		// Featured image sizes matching the reference design (2x assets).
		add_image_size( 'kdence-hero', 1100, 619, true );
		add_image_size( 'kdence-hero-side', 827, 288, true );
		add_image_size( 'kdence-card', 350, 250, true );
		add_image_size( 'kdence-tutorial', 440, 248, true );
		add_image_size( 'kdence-discover', 369, 207, true );

		register_nav_menus( array(
			'primary'      => __( 'Primary Menu (Desktop)', 'kdencetheme' ),
			'secondary'    => __( 'Secondary Menu (Offcanvas)', 'kdencetheme' ),
			'footer-about' => __( 'Footer: About', 'kdencetheme' ),
			'footer-editorial' => __( 'Footer: Editorial', 'kdencetheme' ),
			'footer-categories' => __( 'Footer: Popular Categories', 'kdencetheme' ),
			'footer-resources'  => __( 'Footer: Resources', 'kdencetheme' ),
		) );
	}
}
add_action( 'after_setup_theme', 'kdence_setup' );

if ( ! function_exists( 'kdence_widgets_init' ) ) {
	/**
	 * Register the single post sidebar widget area.
	 */
	function kdence_widgets_init() {
		register_sidebar( array(
			'name'          => __( 'Single Post Sidebar', 'kdencetheme' ),
			'id'            => 'single-sidebar',
			'description'   => __( 'Shown beside the featured image and article body on single posts. Use plural widget titles (e.g. Trending Posts) and keep these posts distinct from Related articles at the end of the article. Add more than one widget to make the sidebar sticky.', 'kdencetheme' ),
			'before_widget' => '<div id="%1$s" class="wr-widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h2 class="wr-widget__title">',
			'after_title'   => '</h2>',
		) );
	}
}
add_action( 'widgets_init', 'kdence_widgets_init' );

if ( ! function_exists( 'kdence_excerpt_length' ) ) {
	/**
	 * Short excerpt length for the two-column article feed.
	 *
	 * @param int $length Default length.
	 * @return int
	 */
	function kdence_excerpt_length( $length ) {
		return is_admin() ? $length : 18;
	}
}
add_filter( 'excerpt_length', 'kdence_excerpt_length' );

if ( ! function_exists( 'kdence_excerpt_more' ) ) {
	/**
	 * Use an ellipsis for truncated excerpts.
	 *
	 * @param string $more Default more string.
	 * @return string
	 */
	function kdence_excerpt_more( $more ) {
		return is_admin() ? $more : '&hellip;';
	}
}
add_filter( 'excerpt_more', 'kdence_excerpt_more' );
