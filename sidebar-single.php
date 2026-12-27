<?php
/**
 * Single post secondary sidebar — controlled entirely from Appearance → Widgets.
 *
 * @package FixGeekGuide
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sidebar_widgets = wp_get_sidebars_widgets();
$widget_count    = isset( $sidebar_widgets['single-sidebar'] ) ? count( $sidebar_widgets['single-sidebar'] ) : 0;
?>
<aside class="ed-sidebar<?php echo $widget_count > 1 ? ' ed-sidebar--sticky' : ''; ?>" aria-label="<?php esc_attr_e( 'Article sidebar', 'kdencetheme' ); ?>">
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
