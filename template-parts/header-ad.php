<?php
/**
 * Centered 728x90 leaderboard ad slot, shared by every template.
 *
 * @package FixGeekGuide
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<aside class="wr-header-ad" aria-label="<?php esc_attr_e( 'Advertisement', 'kdencetheme' ); ?>">
	<div class="wr-container">
		<?php fgg_ad_slot( 'ad-top', 'leaderboard', 'kdence_header_ad_creative' ); ?>
	</div>
</aside>
