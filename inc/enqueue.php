<?php
/**
 * Script and stylesheet enqueuing (Bootstrap 5.3.3 from twbs/bootstrap).
 *
 * @package WindowsReport
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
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
			'bootstrap',
			$uri . '/assets/vendor/bootstrap/bootstrap.min.css',
			array(),
			KDENCE_BOOTSTRAP_VERSION
		);

		wp_enqueue_style(
			'kdence-theme',
			$uri . '/assets/css/theme.css',
			array( 'bootstrap', 'kdence-style' ),
			KDENCE_VERSION
		);

		wp_enqueue_script(
			'bootstrap-bundle',
			$uri . '/assets/vendor/bootstrap/bootstrap.bundle.min.js',
			array(),
			KDENCE_BOOTSTRAP_VERSION,
			true
		);

		wp_enqueue_script(
			'kdence-theme',
			$uri . '/assets/js/theme.js',
			array( 'bootstrap-bundle' ),
			KDENCE_VERSION,
			true
		);

		wp_localize_script( 'kdence-theme', 'kdenceTheme', array(
			'ajaxUrl'        => admin_url( 'admin-ajax.php' ),
			'nonce'          => wp_create_nonce( 'kdence_load_more' ),
			'postsPerPage'   => absint( get_theme_mod( 'kdence_posts_per_page', 10 ) ),
			'loadMoreLabel'  => __( 'Load more', 'kdencetheme' ),
			'loadingLabel'   => __( 'Loading&hellip;', 'kdencetheme' ),
		) );
	}
}
add_action( 'wp_enqueue_scripts', 'kdence_enqueue_assets' );

if ( ! function_exists( 'kdence_enqueue_editor_style' ) ) {
	/**
	 * Make the editor match the front-end typography.
	 */
	function kdence_enqueue_editor_style() {
		add_editor_style( 'assets/css/theme.css' );
	}
}
add_action( 'after_setup_theme', 'kdence_enqueue_editor_style' );
