<?php
/**
 * Theme Customizer options.
 *
 * @package FixGeekGuide
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'kdence_customize_register' ) ) {
	/**
	 * Register FixGeekGuide theme options.
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer manager.
	 */
	function kdence_customize_register( $wp_customize ) {
		$wp_customize->add_section( 'kdence_theme_options', array(
			'title'       => __( 'FixGeekGuide Options', 'kdencetheme' ),
			'priority'    => 30,
			'description' => __( 'Control the newsletter bar, follow links, footer, and article feed. Site name, logo, favicon and tagline come from Site Identity.', 'kdencetheme' ),
		) );

		$fields = array(
			'kdence_feed_heading'    => array( 'Latest Tutorials', __( 'Article Feed Heading', 'kdencetheme' ), 'text' ),
			'kdence_footer_tagline'  => array( 'Practical fixes, tutorials, and tech guides.', __( 'Footer Tagline', 'kdencetheme' ), 'textarea' ),
			'kdence_newsletter_url'  => array( '', __( 'Newsletter Form Action URL', 'kdencetheme' ), 'url' ),
			'kdence_google_news_url' => array( 'https://news.google.com/publications/CAAqBwgKMIiak-wswAqEAw', __( 'Google News Publication URL', 'kdencetheme' ), 'url' ),
			'kdence_privacy_url'     => array( '', __( 'Privacy Policy URL', 'kdencetheme' ), 'url' ),
			'kdence_facebook_url'    => array( 'https://www.facebook.com/FixGeekGuide', __( 'Facebook URL', 'kdencetheme' ), 'url' ),
			'kdence_x_url'           => array( 'https://x.com/FixGeekGuide', __( 'X (Twitter) URL', 'kdencetheme' ), 'url' ),
			'kdence_youtube_url'     => array( 'https://www.youtube.com/@FixGeekGuide', __( 'YouTube URL', 'kdencetheme' ), 'url' ),
			'kdence_telegram_url'    => array( 'https://t.me/FixGeekGuide', __( 'Telegram URL', 'kdencetheme' ), 'url' ),
			'kdence_instagram_url'   => array( 'https://www.instagram.com/fixgeekguide/', __( 'Instagram URL', 'kdencetheme' ), 'url' ),
			'kdence_tiktok_url'      => array( 'https://www.tiktok.com/@fixgeekguide', __( 'TikTok URL', 'kdencetheme' ), 'url' ),
			'kdence_linkedin_url'    => array( 'https://www.linkedin.com/company/fixgeekguide', __( 'LinkedIn URL', 'kdencetheme' ), 'url' ),
			'kdence_copyright'       => array( 'FixGeekGuide. Independent tech guides.', __( 'Copyright Text', 'kdencetheme' ), 'text' ),
		);

		foreach ( $fields as $id => $field ) {
			list( $default, $label, $type ) = $field;
			$wp_customize->add_setting( $id, array(
				'default'           => $default,
				'sanitize_callback' => 'text' === $type || 'textarea' === $type ? 'sanitize_text_field' : 'esc_url_raw',
			) );
			$wp_customize->add_control( $id, array(
				'label'   => $label,
				'section' => 'kdence_theme_options',
				'type'    => $type,
			) );
		}

		$wp_customize->add_setting( 'kdence_posts_per_page', array(
			'default'           => 6,
			'sanitize_callback' => 'absint',
		) );
		$wp_customize->add_control( 'kdence_posts_per_page', array(
			'label'       => __( 'Initial Articles in Feed', 'kdencetheme' ),
			'description' => __( 'Number of tutorial cards loaded before "Load more" appears (multiples of 3 work best).', 'kdencetheme' ),
			'section'     => 'kdence_theme_options',
			'type'        => 'number',
			'input_attrs' => array( 'min' => 3, 'max' => 30 ),
		) );

		$wp_customize->add_setting( 'kdence_show_subscribe', array(
			'default'           => true,
			'sanitize_callback' => 'wp_validate_boolean',
		) );
		$wp_customize->add_control( 'kdence_show_subscribe', array(
			'label'   => __( 'Show Subscribe / Google News Bar', 'kdencetheme' ),
			'section' => 'kdence_theme_options',
			'type'    => 'checkbox',
		) );

		$wp_customize->add_setting( 'kdence_sidebar_ad_url', array(
			'default'           => 'https://www.opera.com/download',
			'sanitize_callback' => 'esc_url_raw',
		) );
		$wp_customize->add_control( 'kdence_sidebar_ad_url', array(
			'label'   => __( 'Single Post Sidebar Ad URL', 'kdencetheme' ),
			'section' => 'kdence_theme_options',
			'type'    => 'url',
		) );

		$wp_customize->add_setting( 'kdence_show_sidebar_ad', array(
			'default'           => true,
			'sanitize_callback' => 'wp_validate_boolean',
		) );
		$wp_customize->add_control( 'kdence_show_sidebar_ad', array(
			'label'   => __( 'Show Default Sidebar Ad on Single Posts', 'kdencetheme' ),
			'section' => 'kdence_theme_options',
			'type'    => 'checkbox',
		) );

		$wp_customize->add_setting( 'kdence_latest_news_ids', array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( 'kdence_latest_news_ids', array(
			'label'       => __( 'Latest News Post IDs (comma-separated)', 'kdencetheme' ),
			'description' => __( 'Leave blank to show the 4 most recent posts in the single post sidebar.', 'kdencetheme' ),
			'section'     => 'kdence_theme_options',
			'type'        => 'text',
		) );

		$wp_customize->add_section( 'kdence_byline_options', array(
			'title'       => __( 'Single Post Byline', 'kdencetheme' ),
			'priority'    => 32,
			'description' => __( 'Customize the author, category badge, reading time and date row on single posts.', 'kdencetheme' ),
		) );

		$wp_customize->add_setting( 'kdence_byline_author_role', array(
			'default'           => 'News Editor',
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( 'kdence_byline_author_role', array(
			'label'   => __( 'Author Role', 'kdencetheme' ),
			'section' => 'kdence_byline_options',
			'type'    => 'text',
		) );

		$wp_customize->add_setting( 'kdence_byline_badge_text', array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( 'kdence_byline_badge_text', array(
			'label'       => __( 'Badge Text (optional)', 'kdencetheme' ),
			'description' => __( 'Leave blank to use the post category name.', 'kdencetheme' ),
			'section'     => 'kdence_byline_options',
			'type'        => 'text',
		) );

		$wp_customize->add_setting( 'kdence_byline_reading_speed', array(
			'default'           => 200,
			'sanitize_callback' => 'absint',
		) );
		$wp_customize->add_control( 'kdence_byline_reading_speed', array(
			'label'       => __( 'Reading Speed (words per minute)', 'kdencetheme' ),
			'section'     => 'kdence_byline_options',
			'type'        => 'number',
			'input_attrs' => array( 'min' => 50, 'max' => 600 ),
		) );

		$byline_toggles = array(
			'kdence_byline_show_avatar'        => array( 'Show Author Avatar', true ),
			'kdence_byline_show_verified'      => array( 'Show Verified Badge', true ),
			'kdence_byline_show_badge'         => array( 'Show Category Badge', true ),
			'kdence_byline_show_reading_time'  => array( 'Show Reading Time', true ),
			'kdence_byline_show_published'     => array( 'Show Published Date', true ),
			'kdence_byline_show_updated'       => array( 'Show Updated Date', false ),
		);

		foreach ( $byline_toggles as $id => $toggle ) {
			list( $label, $default ) = $toggle;
			$wp_customize->add_setting( $id, array(
				'default'           => $default,
				'sanitize_callback' => 'wp_validate_boolean',
			) );
			$wp_customize->add_control( $id, array(
				'label'   => $label,
				'section' => 'kdence_byline_options',
				'type'    => 'checkbox',
			) );
		}
	}
}
add_action( 'customize_register', 'kdence_customize_register' );
