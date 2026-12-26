<?php
/**
 * Desktop category / link columns below the main header bar.
 *
 * @package FixGeekGuide
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$columns = kdence_mega_columns();
?>
<nav id="wrMegaMenu" class="wr-header-mega collapse" aria-label="<?php esc_attr_e( 'Topic directory', 'kdencetheme' ); ?>">
	<div class="wr-container wr-header-mega__grid">
		<?php foreach ( $columns as $column ) : ?>
			<div class="wr-header-mega__col">
				<ul class="wr-header-mega__list list-unstyled mb-0">
					<?php foreach ( $column as $label => $url ) : ?>
						<li><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $label ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php endforeach; ?>
		<a class="wr-subscribe-btn wr-subscribe-btn--menu" href="#kdence-newsletter"><?php esc_html_e( 'Subscribe', 'kdencetheme' ); ?></a>
	</div>
</nav>
