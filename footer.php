<?php
/**
 * Site footer: brand with social buttons, newsletter signup and link list.
 *
 * @package FixGeekGuide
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
				<a class="wr-footer-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" aria-label="<?php echo esc_attr( kdence_site_name() ); ?>">
					<?php kdence_logo( true ); ?>
				</a>
				<div class="wr-footer-socials">
					<?php
					$socials = kdence_social_links();
					$buttons = array(
						'facebook' => array(
							'label' => __( 'Facebook', 'kdencetheme' ),
							'icon'  => 'bi-facebook',
							'class' => 'wr-footer-social--facebook',
						),
						'x'        => array(
							'label' => __( 'Twitter', 'kdencetheme' ),
							'icon'  => 'bi-twitter',
							'class' => 'wr-footer-social--twitter',
						),
						'linkedin' => array(
							'label' => __( 'LinkedIn', 'kdencetheme' ),
							'icon'  => 'bi-linkedin',
							'class' => 'wr-footer-social--linkedin',
						),
					);
					foreach ( $buttons as $key => $button ) {
						if ( empty( $socials[ $key ] ) ) {
							continue;
						}
						printf(
							'<a class="wr-footer-social %s" href="%s" target="_blank" rel="noopener noreferrer" aria-label="%s"><i class="bi %s" aria-hidden="true"></i><span>%s</span></a>',
							esc_attr( $button['class'] ),
							esc_url( $socials[ $key ] ),
							esc_attr( $button['label'] ),
							esc_attr( $button['icon'] ),
							esc_html( $button['label'] )
						);
					}
					?>
				</div>
			</div>

			<div class="wr-footer-newsletter" id="kdence-newsletter">
				<h2 class="wr-footer-newsletter__title"><?php echo esc_html( kdence_option( 'kdence_footer_newsletter_title', __( 'The Best Tech Newsletter Anywhere', 'kdencetheme' ) ) ); ?></h2>
				<form class="wr-footer-newsletter__form" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
					<input type="hidden" name="action" value="kdence_footer_subscribe">
					<input type="hidden" name="kdence_newsletter_nonce" value="<?php echo esc_attr( wp_create_nonce( 'kdence_footer_subscribe' ) ); ?>">
					<input type="hidden" name="kdence_newsletter_redirect" value="<?php echo esc_attr( home_url( add_query_arg( array(), $GLOBALS['wp']->request ) ) ); ?>">
					<label class="wr-footer-newsletter__label" for="kdence-footer-email"><?php esc_html_e( 'Email address', 'kdencetheme' ); ?></label>
					<input class="wr-footer-newsletter__input" id="kdence-footer-email" type="email" name="kdence_newsletter_email" placeholder="<?php esc_attr_e( 'Enter Your Email', 'kdencetheme' ); ?>" required>
					<button class="wr-footer-newsletter__submit" type="submit"><?php esc_html_e( 'Sign Up', 'kdencetheme' ); ?></button>
				</form>
				<?php if ( isset( $_GET['kdence_subscribe'] ) ) : ?>
					<?php $status = sanitize_key( wp_unslash( $_GET['kdence_subscribe'] ) ); ?>
					<?php if ( 'success' === $status ) : ?>
						<p class="wr-footer-newsletter__status"><?php esc_html_e( 'Thanks for subscribing!', 'kdencetheme' ); ?></p>
					<?php elseif ( 'error' === $status ) : ?>
						<p class="wr-footer-newsletter__status"><?php esc_html_e( 'Please enter a valid email address.', 'kdencetheme' ); ?></p>
					<?php endif; ?>
				<?php endif; ?>
			</div>

			<div class="wr-footer-links">
				<h2 class="wr-footer-heading"><?php esc_html_e( 'Site links', 'kdencetheme' ); ?></h2>
				<?php
				if ( has_nav_menu( 'footer-about' ) ) {
					wp_nav_menu( array(
						'theme_location' => 'footer-about',
						'container'      => false,
						'menu_class'     => 'wr-footer-menu list-unstyled mb-0',
						'depth'          => 1,
					) );
				} else {
					echo '<ul class="wr-footer-menu list-unstyled mb-0">';
					foreach ( kdence_footer_links() as $label => $url ) {
						echo '<li><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
					}
					echo '</ul>';
				}
				?>
			</div>
		</div>

		<div class="wr-footer-bottom">
			<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( kdence_option( 'kdence_copyright', 'FixGeekGuide. All Rights Reserved' ) ); ?></p>
		</div>
	</div>

</footer>

<button class="back-to-top" type="button" aria-label="<?php esc_attr_e( 'Back to top', 'kdencetheme' ); ?>" title="<?php esc_attr_e( 'Back to top', 'kdencetheme' ); ?>">
	<i class="bi bi-arrow-up" aria-hidden="true"></i>
</button>

<?php wp_footer(); ?>
</body>
</html>
