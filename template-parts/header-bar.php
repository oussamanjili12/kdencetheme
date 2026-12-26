<?php
/**
 * Dark top bar: branding, centered primary nav, subscribe block and social icons.
 *
 * @package FixGeekGuide
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$follow = kdence_follow_links();
$social = array(
	'facebook' => array( 'bi-facebook', $follow['facebook'], __( 'Facebook', 'kdencetheme' ) ),
	'x'        => array( 'bi-twitter-x', $follow['x'], __( 'X', 'kdencetheme' ) ),
	'linkedin' => array( 'bi-linkedin', kdence_option( 'kdence_linkedin_url', 'https://www.linkedin.com/company/fixgeekguide' ), __( 'LinkedIn', 'kdencetheme' ) ),
	'rss'      => array( 'bi-rss', get_bloginfo( 'rss2_url' ), __( 'RSS Feed', 'kdencetheme' ) ),
	'mail'     => array( 'bi-envelope', '#wr-subscribe', __( 'Newsletter', 'kdencetheme' ) ),
);
?>
<div class="wr-header-bar">
	<div class="wr-container wr-header-inner">
		<div class="wr-header-left">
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
				<?php foreach ( $social as $item ) : ?>
					<a class="wr-header-social" href="<?php echo esc_url( $item[1] ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( $item[2] ); ?>">
						<i class="bi <?php echo esc_attr( $item[0] ); ?>" aria-hidden="true"></i>
					</a>
				<?php endforeach; ?>
			</div>

			<button class="wr-icon-btn wr-search-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#wrSearchPanel" aria-expanded="false" aria-controls="wrSearchPanel" aria-label="<?php esc_attr_e( 'Search', 'kdencetheme' ); ?>">
				<i class="bi bi-search" aria-hidden="true"></i>
			</button>
			<button class="wr-icon-btn wr-theme-toggle" type="button" aria-label="<?php esc_attr_e( 'Toggle dark mode', 'kdencetheme' ); ?>" aria-pressed="false">
				<i class="bi bi-circle-half" aria-hidden="true"></i>
			</button>
			<button class="wr-menu-toggle" type="button" data-bs-toggle="offcanvas" data-bs-target="#wrOffcanvas" aria-controls="wrMegaMenu wrOffcanvas" aria-expanded="false" aria-label="<?php esc_attr_e( 'Open menu', 'kdencetheme' ); ?>">
				<i class="bi bi-list" aria-hidden="true"></i>
			</button>
		</div>
	</div>
</div>
