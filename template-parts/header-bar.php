<?php
/**
 * Dark top bar: branding, centered primary nav, search, theme toggle and menu button.
 *
 * @package FixGeekGuide
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="wr-header-bar">
	<div class="wr-container wr-header-inner">
		<div class="wr-header-left">
			<a class="wr-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" aria-label="<?php echo esc_attr( kdence_site_name() ); ?>">
				<?php kdence_logo(); ?>
			</a>
		</div>

		<nav class="wr-primary-nav" aria-label="<?php esc_attr_e( 'Primary navigation', 'kdencetheme' ); ?>">
			<ul class="wr-primary-nav__list list-unstyled mb-0">
				<?php foreach ( kdence_header_nav_items() as $label => $url ) : ?>
					<li class="cat-item"><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $label ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</nav>

		<div class="wr-header-actions">
			<a class="wr-subscribe-btn" href="#kdence-newsletter"><?php esc_html_e( 'Subscribe', 'kdencetheme' ); ?></a>
			<button class="wr-icon-btn wr-search-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#wrSearchPanel" aria-expanded="false" aria-controls="wrSearchPanel" aria-label="<?php esc_attr_e( 'Search', 'kdencetheme' ); ?>" title="<?php esc_attr_e( 'Search', 'kdencetheme' ); ?>">
				<i class="bi bi-search" aria-hidden="true"></i>
			</button>
			<button class="wr-icon-btn wr-theme-toggle" type="button" aria-label="<?php esc_attr_e( 'Switch to dark mode', 'kdencetheme' ); ?>" title="<?php esc_attr_e( 'Switch to dark mode', 'kdencetheme' ); ?>" aria-pressed="false">
				<i class="bi bi-moon-stars" aria-hidden="true"></i>
			</button>
			<button class="wr-menu-toggle" type="button" aria-controls="wrMegaMenu" aria-expanded="false" aria-label="<?php esc_attr_e( 'Open menu', 'kdencetheme' ); ?>">
				<i class="bi bi-list" aria-hidden="true"></i>
			</button>
		</div>
	</div>
</div>
