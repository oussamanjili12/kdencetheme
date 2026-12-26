<?php
/**
 * Site header: dark bar with centered navigation, subscribe block, social links
 * and a desktop topic directory below.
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
	<div class="wr-header-bar">
		<div class="wr-container wr-header-inner">
			<div class="wr-header-left">
				<button class="wr-menu-toggle" type="button" data-bs-toggle="offcanvas" data-bs-target="#wrOffcanvas" aria-controls="wrOffcanvas" aria-label="<?php esc_attr_e( 'Open menu', 'kdencetheme' ); ?>">
					<i class="bi bi-list" aria-hidden="true"></i>
				</button>
				<a class="wr-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" aria-label="<?php echo esc_attr( kdence_site_name() ); ?>">
					<?php kdence_logo(); ?>
				</a>
			</div>

			<nav class="wr-primary-nav" aria-label="<?php esc_attr_e( 'Primary navigation', 'kdencetheme' ); ?>">
				<?php
				if ( has_nav_menu( 'primary' ) ) {
					wp_nav_menu( array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'menu list-unstyled mb-0',
						'depth'          => 3,
					) );
				} else {
					echo '<ul class="wr-primary-nav__list list-unstyled mb-0">';
					wp_list_categories( array(
						'title_li' => '',
						'number'   => 5,
					) );
					echo '</ul>';
				}
				?>
			</nav>

			<div class="wr-header-actions">
				<a class="wr-header-subscribe" href="#wr-subscribe"><?php esc_html_e( 'Subscribe', 'kdencetheme' ); ?></a>

				<div class="wr-header-socials">
					<?php
					$follow = kdence_follow_links();
					$social = array(
						'facebook' => array( 'bi-facebook', $follow['facebook'], __( 'Facebook', 'kdencetheme' ) ),
						'x'        => array( 'bi-twitter-x', $follow['x'], __( 'X', 'kdencetheme' ) ),
						'linkedin' => array( 'bi-linkedin', kdence_option( 'kdence_linkedin_url', 'https://www.linkedin.com/company/fixgeekguide' ), __( 'LinkedIn', 'kdencetheme' ) ),
						'rss'      => array( 'bi-rss', get_bloginfo( 'rss2_url' ), __( 'RSS Feed', 'kdencetheme' ) ),
						'mail'     => array( 'bi-envelope', '#wr-subscribe', __( 'Newsletter', 'kdencetheme' ) ),
					);
					foreach ( $social as $item ) {
						printf(
							'<a class="wr-header-social" href="%s" target="_blank" rel="noopener noreferrer" aria-label="%s"><i class="bi %s" aria-hidden="true"></i></a>',
							esc_url( $item[1] ),
							esc_attr( $item[2] ),
							esc_attr( $item[0] )
						);
					}
					?>
				</div>

				<button class="wr-icon-btn wr-search-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#wrSearchPanel" aria-expanded="false" aria-controls="wrSearchPanel" aria-label="<?php esc_attr_e( 'Search', 'kdencetheme' ); ?>">
					<i class="bi bi-search" aria-hidden="true"></i>
				</button>
				<button class="wr-icon-btn wr-theme-toggle" type="button" aria-label="<?php esc_attr_e( 'Toggle dark mode', 'kdencetheme' ); ?>" aria-pressed="false">
					<i class="bi bi-circle-half" aria-hidden="true"></i>
				</button>
			</div>
		</div>
	</div>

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
			<?php
			if ( has_nav_menu( 'secondary' ) ) {
				wp_nav_menu( array(
					'theme_location' => 'secondary',
					'container'      => false,
					'menu_class'     => 'wr-offcanvas-menu list-unstyled mb-0',
					'depth'          => 2,
				) );
			} else {
				?>
				<ul class="wr-offcanvas-menu list-unstyled mb-0">
					<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'kdencetheme' ); ?></a></li>
				</ul>
				<?php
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
