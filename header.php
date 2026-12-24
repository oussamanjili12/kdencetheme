<?php
/**
 * Site header.
 *
 * @package WindowsReport
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'kdencetheme' ); ?></a>

<header id="masthead" class="site-header">
	<div class="wr-container">
		<div class="wr-header-inner">
			<div class="wr-header-left">
				<button class="wr-menu-toggle" type="button" data-bs-toggle="offcanvas" data-bs-target="#wrOffcanvas" aria-controls="wrOffcanvas" aria-label="<?php esc_attr_e( 'Open menu', 'kdencetheme' ); ?>">
					<svg viewBox="0 0 22 16" aria-hidden="true" focusable="false"><path d="M0 1h22v2.5H0zM0 6.75h22v2.5H0zM0 12.5h22V15H0z" fill="currentColor"/></svg>
				</button>
				<a class="wr-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
					<?php kdence_logo(); ?>
				</a>
			</div>

			<div class="wr-header-actions">
				<button class="wr-icon-btn wr-search-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#wrSearchPanel" aria-expanded="false" aria-controls="wrSearchPanel" aria-label="<?php esc_attr_e( 'Search', 'kdencetheme' ); ?>">
					<svg viewBox="0 0 18 18" aria-hidden="true" focusable="false"><circle cx="7.6" cy="7.6" r="5.6" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="m11.8 11.8 4.4 4.4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
				</button>
				<button class="wr-icon-btn wr-theme-toggle" type="button" aria-label="<?php esc_attr_e( 'Toggle dark mode', 'kdencetheme' ); ?>" aria-pressed="false">
					<svg viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path fill="currentColor" d="m10 0 1.9 2.6 3.2-.8.6 3.2 3 1.3-1.5 2.9 1.5 2.9-3 1.3-.6 3.2-3.2-.8L10 20l-1.9-2.6-3.2.8-.6-3.2-3-1.3 1.5-2.9L1.3 8l3-1.3.6-3.2 3.2.8z"/><path fill="#fff" d="M10 5.3a4.7 4.7 0 1 0 0 9.4 4.7 4.7 0 0 1 0-9.4z"/></svg>
				</button>
			</div>
		</div>
	</div>

	<div id="wrSearchPanel" class="collapse wr-search-panel">
		<div class="wr-container">
			<?php get_search_form(); ?>
		</div>
	</div>
</header>

<div class="offcanvas offcanvas-start wr-offcanvas" tabindex="-1" id="wrOffcanvas" aria-labelledby="wrOffcanvasLabel">
	<div class="offcanvas-header">
		<span class="offcanvas-title" id="wrOffcanvasLabel"><?php esc_html_e( 'Menu', 'kdencetheme' ); ?></span>
		<button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="<?php esc_attr_e( 'Close', 'kdencetheme' ); ?>"></button>
	</div>
	<div class="offcanvas-body">
		<nav class="wr-offcanvas-nav" aria-label="<?php esc_attr_e( 'Primary navigation', 'kdencetheme' ); ?>">
			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu( array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'wr-offcanvas-menu list-unstyled mb-0',
					'depth'          => 2,
				) );
			} else {
				wp_list_categories( array(
					'title_li' => '',
					'number'   => 12,
				) );
			}
			?>
		</nav>
	</div>
</div>

<main id="primary" class="site-main">
