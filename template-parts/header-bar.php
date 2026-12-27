<?php
/**
 * Header rows 1 and 2: logo row and dark navigation bar built on the Bootstrap grid.
 *
 * @package FixGeekGuide
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$nav_items  = kdence_header_nav_items();
$more_items = kdence_header_more_items();
$home_url   = home_url( '/' );
?>
<div class="header-top">
	<div class="container-fluid fgg-wrap">
		<div class="row align-items-center">
			<div class="col-auto">
				<a class="logo" href="<?php echo esc_url( $home_url ); ?>" rel="home" aria-label="<?php echo esc_attr( kdence_site_name() ); ?>">
					<?php if ( has_custom_logo() ) : ?>
						<?php kdence_logo(); ?>
					<?php else : ?>
						<?php
						$name = kdence_site_name();
						if ( 0 === stripos( $name, 'fixgeekguide' ) ) :
							?>
							<span class="logo-fix">Fix</span><span class="logo-geek">Geek</span><span class="logo-guide">Guide</span>
							<?php
						else :
							?>
							<span class="logo-fix"><?php echo esc_html( $name ); ?></span>
							<?php
						endif;
						?>
					<?php endif; ?>
				</a>
			</div>
		</div>
	</div>
</div>

<nav class="main-nav" aria-label="<?php esc_attr_e( 'Main navigation', 'kdencetheme' ); ?>">
	<div class="container-fluid fgg-wrap">
		<div class="row g-0 align-items-center nav-row">
			<div class="col-auto">
				<button class="menu-toggle" id="menuToggle" type="button" aria-label="<?php esc_attr_e( 'Open menu', 'kdencetheme' ); ?>" aria-expanded="false" aria-controls="navList">
					<span></span><span></span><span></span>
				</button>
			</div>

			<div class="col">
				<ul class="nav-list" id="navList">
					<?php
					$first = true;
					foreach ( $nav_items as $label => $url ) :
						$is_home = $first;
						$active  = $is_home ? ( is_front_page() || is_home() ) : false;
						?>
						<li<?php echo $is_home ? ' class="nav-home-item"' : ''; ?>>
							<a class="<?php echo $active ? 'is-active' : ''; ?>" href="<?php echo esc_url( $url ); ?>"<?php echo $active ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $label ); ?></a>
						</li>
						<?php
						if ( $is_home ) :
							?>
							<li class="brand-badge-item">
								<a class="brand-badge" href="<?php echo esc_url( $home_url ); ?>" aria-label="<?php esc_attr_e( 'FixGeekGuide home', 'kdencetheme' ); ?>">FG</a>
							</li>
							<?php
						endif;
						$first = false;
						?>
					<?php endforeach; ?>

					<?php if ( $more_items ) : ?>
						<li class="has-dropdown">
							<button type="button" aria-expanded="false" aria-haspopup="true">
								<?php esc_html_e( 'More', 'kdencetheme' ); ?> <span class="dots" aria-hidden="true">•••</span>
							</button>
							<ul class="dropdown">
								<?php foreach ( $more_items as $label => $url ) : ?>
									<li><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $label ); ?></a></li>
								<?php endforeach; ?>
							</ul>
						</li>
					<?php endif; ?>
				</ul>
			</div>

			<div class="col-auto nav-actions">
				<button class="icon-btn" id="searchToggle" type="button" aria-label="<?php esc_attr_e( 'Open search', 'kdencetheme' ); ?>" aria-expanded="false" aria-controls="searchPanel" title="<?php esc_attr_e( 'Search', 'kdencetheme' ); ?>">
					<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/></svg>
				</button>
			</div>
		</div>
	</div>
</nav>
