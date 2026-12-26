<?php
/**
 * Site header: dark bar, downward dropdown topic directory and search panel.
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
	<link rel="preload" href="<?php echo esc_url( kdence_asset( 'fonts/roboto-400.woff2' ) ); ?>" as="font" type="font/woff2" crossorigin>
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
<?php
// Articles stay visually dominant: just the black nav and the white reading area.
if ( ! is_singular( 'post' ) ) {
	get_template_part( 'template-parts/header-ad' );
	get_template_part( 'template-parts/tags-trending' );
}
?>

<main id="primary" class="site-main">
