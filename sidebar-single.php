<?php
/**
 * Single post sidebar — controlled entirely from Appearance → Widgets → Single Post Sidebar.
 *
 * @package FixGeekGuide
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<aside class="wr-single-sidebar" aria-label="<?php esc_attr_e( 'Article sidebar', 'kdencetheme' ); ?>">
	<?php if ( is_active_sidebar( 'single-sidebar' ) ) : ?>
		<?php dynamic_sidebar( 'single-sidebar' ); ?>
	<?php elseif ( current_user_can( 'edit_theme_options' ) ) : ?>
		<div class="wr-widget wr-widget--empty">
			<h2 class="wr-widget__title"><?php esc_html_e( 'Single Post Sidebar', 'kdencetheme' ); ?></h2>
			<p>
				<?php
				printf(
					/* translators: %s: link to the WordPress widgets screen */
					esc_html__( 'Add widgets to control this sidebar from %s.', 'kdencetheme' ),
					'<a href="' . esc_url( admin_url( 'widgets.php' ) ) . '">' . esc_html__( 'Appearance → Widgets', 'kdencetheme' ) . '</a>'
				);
				?>
			</p>
		</div>
	<?php endif; ?>
</aside>
