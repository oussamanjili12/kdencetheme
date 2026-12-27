<?php
/**
 * Script and stylesheet enqueuing (Bootstrap 5.3.3 from twbs/bootstrap).
 *
 * @package FixGeekGuide
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'kdence_file_version' ) ) {
	/**
	 * Cache-busting version string based on the file's modification time.
	 *
	 * @param string $relative Path relative to the theme root.
	 * @return string
	 */
	function kdence_file_version( $relative ) {
		$file = get_template_directory() . '/' . ltrim( $relative, '/' );
		return file_exists( $file ) ? KDENCE_VERSION . '.' . filemtime( $file ) : KDENCE_VERSION;
	}
}

if ( ! function_exists( 'kdence_enqueue_assets' ) ) {
	/**
	 * Enqueue front-end styles and scripts.
	 */
	function kdence_enqueue_assets() {
		$uri = get_template_directory_uri();

		wp_enqueue_style(
			'kdence-style',
			get_stylesheet_uri(),
			array(),
			KDENCE_VERSION
		);

		wp_enqueue_style(
			'bootstrap-grid',
			$uri . '/assets/vendor/bootstrap/bootstrap-grid.min.css',
			array(),
			'5.0.2'
		);

		wp_enqueue_style(
			'bootstrap',
			$uri . '/assets/vendor/bootstrap/bootstrap.min.css',
			array( 'bootstrap-grid' ),
			KDENCE_BOOTSTRAP_VERSION
		);

		wp_enqueue_style(
			'bootstrap-icons',
			$uri . '/assets/vendor/bootstrap-icons/bootstrap-icons.min.css',
			array(),
			kdence_file_version( 'assets/vendor/bootstrap-icons/bootstrap-icons.min.css' )
		);

		wp_enqueue_style(
			'kdence-theme',
			$uri . '/assets/css/theme.css',
			array( 'bootstrap', 'bootstrap-icons', 'kdence-style' ),
			kdence_file_version( 'assets/css/theme.css' )
		);

		wp_enqueue_script(
			'bootstrap-bundle',
			$uri . '/assets/vendor/bootstrap/bootstrap.bundle.min.js',
			array(),
			KDENCE_BOOTSTRAP_VERSION,
			true
		);

		wp_enqueue_script(
			'kdence-header',
			$uri . '/assets/js/header.js',
			array(),
			kdence_file_version( 'assets/js/header.js' ),
			true
		);

		wp_enqueue_script(
			'kdence-theme',
			$uri . '/assets/js/theme.js',
			array( 'bootstrap-bundle' ),
			kdence_file_version( 'assets/js/theme.js' ),
			true
		);

		wp_localize_script( 'kdence-theme', 'kdenceTheme', array(
			'ajaxUrl'        => admin_url( 'admin-ajax.php' ),
			'nonce'          => wp_create_nonce( 'kdence_load_more' ),
			'postsPerPage'   => absint( get_theme_mod( 'kdence_posts_per_page', 6 ) ),
			'loadMoreLabel'  => __( 'Load more', 'kdencetheme' ),
			'loadingLabel'   => __( 'Loading&hellip;', 'kdencetheme' ),
		) );

		if ( is_singular( 'post' ) ) {
			wp_enqueue_script(
				'kdence-next-article',
				$uri . '/assets/js/next-article.js',
				array(),
				kdence_file_version( 'assets/js/next-article.js' ),
				array(
					'in_footer' => true,
					'strategy'  => 'defer',
				)
			);
		}
	}
}
add_action( 'wp_enqueue_scripts', 'kdence_enqueue_assets' );

if ( ! function_exists( 'kdence_defer_next_article_script' ) ) {
	/**
	 * Guarantee defer on the next-article script for older WordPress versions.
	 *
	 * @param string $tag    Script HTML tag.
	 * @param string $handle Script handle.
	 * @return string
	 */
	function kdence_defer_next_article_script( $tag, $handle ) {
		if ( 'kdence-next-article' === $handle && false === strpos( $tag, 'defer' ) ) {
			$tag = str_replace( ' src=', ' defer src=', $tag );
		}
		return $tag;
	}
}
add_filter( 'script_loader_tag', 'kdence_defer_next_article_script', 10, 2 );

if ( ! function_exists( 'kdence_enqueue_editor_style' ) ) {
	/**
	 * Make the editor match the front-end typography.
	 */
	function kdence_enqueue_editor_style() {
		add_editor_style( 'assets/css/theme.css' );
	}
}
add_action( 'after_setup_theme', 'kdence_enqueue_editor_style' );
