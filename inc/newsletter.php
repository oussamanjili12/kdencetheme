<?php
/**
 * Footer newsletter signup handler.
 *
 * @package FixGeekGuide
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'kdence_footer_subscribe' ) ) {
	/**
	 * Validate and store a newsletter subscriber, then redirect back.
	 */
	function kdence_footer_subscribe() {
		$nonce    = isset( $_POST['kdence_newsletter_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['kdence_newsletter_nonce'] ) ) : '';
		$email    = isset( $_POST['kdence_newsletter_email'] ) ? sanitize_email( wp_unslash( $_POST['kdence_newsletter_email'] ) ) : '';
		$redirect = isset( $_POST['kdence_newsletter_redirect'] ) ? esc_url_raw( wp_unslash( $_POST['kdence_newsletter_redirect'] ) ) : home_url( '/' );

		$status = ( wp_verify_nonce( $nonce, 'kdence_footer_subscribe' ) && is_email( $email ) ) ? 'success' : 'error';

		if ( 'success' === $status ) {
			$subscribers = get_option( 'kdence_newsletter_subscribers', array() );
			if ( ! is_array( $subscribers ) ) {
				$subscribers = array();
			}
			if ( ! in_array( $email, $subscribers, true ) ) {
				$subscribers[] = $email;
				update_option( 'kdence_newsletter_subscribers', $subscribers, false );
			}
		}

		wp_safe_redirect( add_query_arg( 'kdence_subscribe', $status, $redirect ) );
		exit;
	}
}
add_action( 'admin_post_kdence_footer_subscribe', 'kdence_footer_subscribe' );
add_action( 'admin_post_nopriv_kdence_footer_subscribe', 'kdence_footer_subscribe' );
