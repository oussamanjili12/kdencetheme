<?php
/**
 * Site header: logo row, dark navigation bar with More dropdown, search panel and trending strip.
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
	<link rel="preload" href="<?php echo esc_url( kdence_asset( 'fonts/inter-400.woff2' ) ); ?>" as="font" type="font/woff2" crossorigin>
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#primary"><?php esc_html_e( 'Skip to content', 'kdencetheme' ); ?></a>
<div class="reading-progress" aria-hidden="true"><span class="reading-progress__bar"></span></div>

<header class="site-header" id="siteHeader">
	<?php get_template_part( 'template-parts/header-bar' ); ?>

	<div class="search-panel" id="searchPanel" hidden>
		<div class="container-fluid fgg-wrap">
			<?php get_search_form(); ?>
		</div>
	</div>

	<?php get_template_part( 'template-parts/tags-trending' ); ?>
</header>

<main id="primary" class="site-main">
