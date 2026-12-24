<?php
/**
 * AJAX "Load more" handler for the two-column article feed.
 *
 * @package WindowsReport
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'kdence_load_more_articles' ) ) {
	/**
	 * Return the next batch of article rows as HTML.
	 */
	function kdence_load_more_articles() {
		check_ajax_referer( 'kdence_load_more', 'nonce' );

		$offset        = isset( $_POST['offset'] ) ? absint( $_POST['offset'] ) : 0;
		$posts_per_page = max( 2, absint( get_theme_mod( 'kdence_posts_per_page', 10 ) ) );

		$query = new WP_Query( array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'posts_per_page'      => $posts_per_page,
			'offset'              => $offset,
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		) );

		ob_start();
		if ( $query->have_posts() ) {
			$count = 0;
			while ( $query->have_posts() ) {
				$query->the_post();
				if ( 0 === $count % 2 ) {
					echo '<div class="row wr-articles-row gx-0">';
				}
				echo '<div class="col-sm-6 wr-articles-col">';
				get_template_part( 'template-parts/content', 'grid' );
				echo '</div>';
				$count++;
				if ( 0 === $count % 2 ) {
					echo '</div>';
				}
			}
			if ( 0 !== $count % 2 ) {
				echo '</div>';
			}
		}
		wp_reset_postdata();
		$html = ob_get_clean();

		$total = wp_count_posts( 'post' )->publish;
		$next  = $offset + $query->post_count;

		wp_send_json_success( array(
			'html'     => $html,
			'hasMore'  => $next < $total,
			'nextOffset' => $next,
		) );
	}
}
add_action( 'wp_ajax_kdence_load_more', 'kdence_load_more_articles' );
add_action( 'wp_ajax_nopriv_kdence_load_more', 'kdence_load_more_articles' );

if ( ! function_exists( 'kdence_newsletter_subscribe' ) ) {
	/**
	 * Simple newsletter endpoint when no external provider URL is configured.
	 */
	function kdence_newsletter_subscribe() {
		$email = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
		if ( ! is_email( $email ) ) {
			wp_send_json_error( array( 'message' => __( 'Please enter a valid email address.', 'kdencetheme' ) ), 400 );
		}

		// Site owners should set "Newsletter Form Action URL" in the Customizer
		// to connect their preferred ESP (Mailchimp, Brevo, ConvertKit, ...).
		do_action( 'kdence_newsletter_submitted', $email, isset( $_POST['consent'] ) );

		if ( wp_doing_ajax() ) {
			wp_send_json_success( array( 'message' => __( 'Thanks for subscribing!', 'kdencetheme' ) ) );
		}
		wp_safe_redirect( add_query_arg( 'kdence_subscribed', '1', wp_get_referer() ? wp_get_referer() : home_url( '/' ) ) );
		exit;
	}
}
add_action( 'wp_ajax_kdence_newsletter', 'kdence_newsletter_subscribe' );
add_action( 'wp_ajax_nopriv_kdence_newsletter', 'kdence_newsletter_subscribe' );
add_action( 'admin_post_nopriv_kdence_newsletter', 'kdence_newsletter_subscribe' );
add_action( 'admin_post_kdence_newsletter', 'kdence_newsletter_subscribe' );
