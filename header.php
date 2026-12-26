<?php
/**
 * Site header: dark bar, topic directory, search panel and offcanvas menu.
 *
 * @package FixGeekGuide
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
	<?php get_template_part( 'template-parts/header-bar' ); ?>

	<?php get_template_part( 'template-parts/header-mega' ); ?>

	<div id="wrSearchPanel" class="collapse wr-search-panel">
		<div class="wr-container">
			<?php get_search_form(); ?>
		</div>
	</div>
</header>

<div class="offcanvas offcanvas-start wr-offcanvas" tabindex="-1" id="wrOffcanvas" aria-labelledby="wrOffcanvasLabel">
	<div class="offcanvas-header">
		<span class="offcanvas-title" id="wrOffcanvasLabel"><?php esc_html_e( 'Menu', 'kdencetheme' ); ?></span>
		<button type="button" class="wr-offcanvas-close" data-bs-dismiss="offcanvas" aria-label="<?php esc_attr_e( 'Close', 'kdencetheme' ); ?>">
			<i class="bi bi-x-lg" aria-hidden="true"></i>
		</button>
	</div>
	<div class="offcanvas-body">
		<nav class="wr-offcanvas-nav" aria-label="<?php esc_attr_e( 'Primary navigation', 'kdencetheme' ); ?>">
			<ul class="wr-offcanvas-menu list-unstyled mb-0">
				<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'kdencetheme' ); ?></a></li>
				<?php foreach ( kdence_header_nav_items() as $label => $url ) : ?>
					<li><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $label ); ?></a></li>
				<?php endforeach; ?>
				<?php foreach ( kdence_mega_columns() as $column ) : ?>
					<?php foreach ( $column as $label => $url ) : ?>
						<li><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $label ); ?></a></li>
					<?php endforeach; ?>
				<?php endforeach; ?>
			</ul>
		</nav>
	</div>
</div>

<main id="primary" class="site-main">
