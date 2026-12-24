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
						'facebook' => '<i class="bi bi-facebook" aria-hidden="true"></i>',
						'x'        => '<i class="bi bi-twitter-x" aria-hidden="true"></i>',
						'youtube'  => '<i class="bi bi-youtube" aria-hidden="true"></i>',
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

</footer>

<?php wp_footer(); ?>
</body>
</html>
