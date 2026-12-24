<?php
/**
 * Site footer.
 *
 * @package WindowsReport
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
</main>

<footer id="colophon" class="site-footer">
	<div class="wr-container">
		<div class="wr-footer-top">
			<div class="wr-footer-brand">
				<a class="wr-footer-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
					<?php kdence_logo( true ); ?>
				</a>
				<p class="wr-footer-tagline"><?php echo esc_html( kdence_option( 'kdence_footer_tagline', 'Your go-to source for PC tutorials.' ) ); ?></p>
				<div class="wr-social-links">
					<?php
					$socials = kdence_social_links();
					$icons   = array(
						'facebook' => '<svg viewBox="0 0 16 16" aria-hidden="true"><path fill="currentColor" d="M9.5 16V8.7h2.4l.4-2.8H9.5V4.1c0-.8.2-1.4 1.4-1.4h1.5V.2c-.3 0-1.2-.1-2.3-.1-2.3 0-3.9 1.4-3.9 4v2.8H3.8v2.8h2.4V16z"/></svg>',
						'x'        => '<svg viewBox="0 0 16 16" aria-hidden="true"><path fill="currentColor" d="M12.6 0h2.3L9.7 6.1 16 15h-5.3L6.6 9.9 1.3 15H0l5.5-6.5L0 0h5.4l3.6 4.7zm-.8 13.5h1.3L4.3 1.4H2.9z"/></svg>',
						'youtube'  => '<svg viewBox="0 0 16 16" aria-hidden="true"><path fill="currentColor" d="M15.7 4.7a2 2 0 0 0-1.4-1.4C13.1 3 8 3 8 3s-5.1 0-6.3.3a2 2 0 0 0-1.4 1.4C0 5.9 0 8 0 8s0 2.1.3 3.3a2 2 0 0 0 1.4 1.4C2.9 13 8 13 8 13s5.1 0 6.3-.3a2 2 0 0 0 1.4-1.4C16 10.1 16 8 16 8s0-2.1-.3-3.3zM6.4 10.3V5.7l4 2.3z"/></svg>',
					);
					foreach ( $socials as $key => $url ) {
						printf(
							'<a class="wr-social-link" href="%s" target="_blank" rel="noopener noreferrer" aria-label="%s">%s</a>',
							esc_url( $url ),
							esc_attr( ucfirst( $key ) ),
							$icons[ $key ] // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
						);
					}
					?>
				</div>
			</div>

			<?php
			$columns = kdence_footer_columns();
			foreach ( $columns as $location => $column ) {
				echo '<div class="wr-footer-col">';
				echo '<h2 class="wr-footer-heading">' . esc_html( $column['title'] ) . '</h2>';
				if ( has_nav_menu( $location ) ) {
					wp_nav_menu( array(
						'theme_location' => $location,
						'container'      => false,
						'menu_class'     => 'wr-footer-menu list-unstyled mb-0',
						'depth'          => 1,
					) );
				} else {
					echo '<ul class="wr-footer-menu list-unstyled mb-0">';
					foreach ( $column['links'] as $label => $url ) {
						echo '<li><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
					}
					echo '</ul>';
				}
				echo '</div>';
			}
			?>
		</div>

		<div class="wr-footer-bottom">
			<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( kdence_option( 'kdence_copyright', 'Windows Report. Independent tech publication.' ) ); ?></p>
		</div>
	</div>

	<div class="wr-floating-actions" aria-label="<?php esc_attr_e( 'Quick actions', 'kdencetheme' ); ?>">
		<button class="wr-fab wr-fab--like" type="button" aria-label="<?php esc_attr_e( 'Like this site', 'kdencetheme' ); ?>">
			<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="none" stroke="currentColor" stroke-width="2" d="M12 21s-7.5-4.6-9.3-9A5.2 5.2 0 0 1 12 6.5 5.2 5.2 0 0 1 21.3 12c-1.8 4.4-9.3 9-9.3 9z"/></svg>
		</button>
		<span class="wr-fab-count">267</span>
		<button class="wr-fab wr-fab--share" type="button" aria-label="<?php esc_attr_e( 'Share', 'kdencetheme' ); ?>">
			<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="18" cy="5" r="2.5" fill="currentColor"/><circle cx="6" cy="12" r="2.5" fill="currentColor"/><circle cx="18" cy="19" r="2.5" fill="currentColor"/><path stroke="currentColor" stroke-width="2" fill="none" d="m8.2 10.9 7.6-4.4m-7.6 6.6 7.6 4.4"/></svg>
		</button>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
