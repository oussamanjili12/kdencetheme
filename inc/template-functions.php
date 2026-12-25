<?php
/**
 * Template helpers and demo fallback data.
 *
 * @package WindowsReport
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'kdence_option' ) ) {
	/**
	 * Retrieve a theme mod with a default value.
	 *
	 * @param string $name    Setting name.
	 * @param string $default Fallback value.
	 * @return string
	 */
	function kdence_option( $name, $default = '' ) {
		$value = get_theme_mod( $name, $default );
		return '' === $value ? $default : $value;
	}
}

if ( ! function_exists( 'kdence_asset' ) ) {
	/**
	 * URL for a bundled theme asset.
	 *
	 * @param string $path Relative asset path.
	 * @return string
	 */
	function kdence_asset( $path ) {
		$relative = ltrim( $path, '/' );
		$url      = get_template_directory_uri() . '/assets/' . $relative;
		$file     = get_template_directory() . '/assets/' . $relative;
		return file_exists( $file ) ? add_query_arg( 'v', filemtime( $file ), $url ) : $url;
	}
}

if ( ! function_exists( 'kdence_logo' ) ) {
	/**
	 * Render the site logo (custom logo or bundled Windows Report wordmark).
	 *
	 * @param bool $footer Whether this is the footer (light-on-dark) variant.
	 */
	function kdence_logo( $footer = false ) {
		if ( has_custom_logo() && ! $footer ) {
			the_custom_logo();
			return;
		}
		$src  = kdence_asset( $footer ? 'images/logo-footer.png' : 'images/logo.png' );
		$alt  = get_bloginfo( 'name' );
		$size = $footer ? 'width="144" height="24"' : 'width="144" height="24"';
		printf(
			'<img class="wr-logo-img" src="%s" alt="%s" %s>',
			esc_url( $src ),
			esc_attr( $alt ),
			$size // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		);
	}
}

if ( ! function_exists( 'kdence_badge' ) ) {
	/**
	 * Render the small category badge on hero cards.
	 *
	 * @param int|null $post_id Post ID, or null for demo badge.
	 * @param string   $default Default badge label.
	 */
	function kdence_badge( $post_id = null, $default = 'NEWS' ) {
		$label = $default;
		if ( $post_id && function_exists( 'kdence_badge_label' ) ) {
			$label = kdence_badge_label( $post_id );
			if ( 'NEWS' === $label ) {
				$label = $default;
			}
		}
		echo '<span class="wr-badge">' . esc_html( mb_strtoupper( $label ) ) . '</span>';
	}
}

if ( ! function_exists( 'kdence_post_meta' ) ) {
	/**
	 * Render the author + date meta line of an article.
	 *
	 * @param int|null $post_id     Optional post ID.
	 * @param string   $author      Fallback author name (demo mode).
	 * @param string   $date        Fallback date (demo mode).
	 * @param bool     $show_author Whether to display the author name.
	 */
	function kdence_post_meta( $post_id = null, $author = '', $date = '', $show_author = false ) {
		if ( $post_id ) {
			$author = get_the_author_meta( 'display_name', get_post_field( 'post_author', $post_id ) );
			$date   = get_the_date( 'F j, Y', $post_id );
		}
		echo '<div class="wr-article__meta">';
		if ( $show_author && $author ) {
			echo '<span class="wr-article__author">' . esc_html( $author ) . '</span>';
		}
		if ( $date ) {
			echo '<time class="wr-article__date">' . esc_html( $date ) . '</time>';
		}
		echo '</div>';
	}
}

if ( ! function_exists( 'kdence_fallback_image' ) ) {
	/**
	 * Bundled demo image URL for a post without a featured image.
	 *
	 * @param string $name Demo image filename without extension.
	 * @return string
	 */
	function kdence_fallback_image( $name = 'office' ) {
		return kdence_asset( 'images/demo/' . $name . '.jpg' );
	}
}

if ( ! function_exists( 'kdence_demo_data' ) ) {
	/**
	 * Reference homepage content used when no posts exist yet.
	 *
	 * @return array{hero: array, articles: array}
	 */
	function kdence_demo_data() {
		$author = 'Rishaj Upadhyay';
		$date   = 'December 23, 2026';

		return array(
			'hero_main' => array(
				'title'  => 'Run Googlebook OS on an External SSD with Persistent Storage',
				'image'  => 'hero-featured',
				'badge'  => 'ANDROID',
				'date'   => 'DECEMBER 1, 2026',
				'author' => $author,
				'url'    => '#',
			),
			'hero_sidebar' => array(
				array( 'badge' => 'WINDOWS', 'title' => 'Customize Your Windows and Linux Boot Menu with rEFind GUI', 'url' => '#' ),
				array( 'badge' => 'ANDROID', 'title' => 'Install Googlebook OS (Android 17) on a PC with gbOS86', 'url' => '#' ),
				array( 'badge' => 'LINUX',   'title' => 'Install Winux 11 on Your PC: Windows-Style Linux', 'url' => '#' ),
				array( 'badge' => 'ANDROID', 'title' => 'Install PrimeOS on an Old PC and Run Android Apps', 'url' => '#' ),
			),
			'latest_news' => array(
				array(
					'title' => 'Sony warns PS5 players to check security of their PlayStation accounts as…',
					'image' => 'latest-1',
					'date'  => '1 day ago',
					'url'   => '#',
				),
				array(
					'title' => 'Microsoft Outlook is reportedly mislabelling important emails as…',
					'image' => 'latest-2',
					'date'  => '1 day ago',
					'url'   => '#',
				),
				array(
					'title' => '5 new games join Xbox just before Christmas (December 23-24)',
					'image' => 'latest-3',
					'date'  => '1 day ago',
					'url'   => '#',
				),
				array(
					'title' => 'NVIDIA CEO Jensen Huang ends 2026 with an apology to employees: “I let you…',
					'image' => 'latest-4',
					'date'  => '1 day ago',
					'url'   => '#',
				),
			),
			'discover' => array(
				array( 'title' => 'How Towboat Crews Spend Christmas On The Mississippi', 'image' => 'discover-1', 'url' => '#' ),
				array( 'title' => 'How The Great Lakes Compare To The Mediterranean', 'image' => 'discover-2', 'url' => '#' ),
				array( 'title' => 'Where Jellyfish Go In The Winter', 'image' => 'discover-3', 'url' => '#' ),
				array( 'title' => 'Why Lake Superior Has The Clearest Water Of The Great Lakes', 'image' => 'discover-4', 'url' => '#' ),
				array( 'title' => 'How Much Snowpack The Colorado River Needs To Break The Drought', 'image' => 'discover-5', 'url' => '#' ),
				array( 'title' => 'How Much Cargo The Mississippi Carries In A Year', 'image' => 'discover-6', 'url' => '#' ),
				array( 'title' => 'The Cable Ferries Still Pulled Across Rivers', 'image' => 'discover-7', 'url' => '#' ),
				array( 'title' => 'The River With The Most Alligators Per Mile', 'image' => 'discover-8', 'url' => '#' ),
			),
			'hero' => array(
				array(
					'title'   => 'Microsoft fixes annoying Office bug that kept asking users to sign-in',
					'image'   => 'hero-office',
					'badge'   => 'NEWS',
					'author'  => $author,
					'date'    => $date,
					'url'     => '#',
					'layout'  => 'main',
				),
				array(
					'title'   => 'Microsoft Outlook is reportedly mislabelling important emails as “Promotions,” but this workaround might come in handy',
					'image'   => 'hero-outlook',
					'badge'   => 'NEWS',
					'author'  => $author,
					'date'    => $date,
					'url'     => '#',
					'layout'  => 'side',
				),
				array(
					'title'   => "Windows 11 shows Copilot using almost 5GB, but that's not really the case",
					'image'   => 'hero-copilot',
					'badge'   => 'NEWS',
					'author'  => $author,
					'date'    => $date,
					'url'     => '#',
					'layout'  => 'side',
				),
			),
			'articles' => array(
				array(
					'title'   => 'Sony warns PS5 players to check security of their PlayStation accounts as hacking reports pile up',
					'excerpt' => 'Sony has reportedly started sending security emails and PlayStation App notifications encouraging users to enable…',
					'image'   => 'ps5',
					'author'  => $author,
					'date'    => $date,
					'url'     => '#',
				),
				array(
					'title'   => 'Microsoft fixes annoying Office bug that kept asking users to sign-in',
					'excerpt' => 'Having to sign in every time you restart Word, Excel, or Outlook is annoying enough. Unfortunately, some Microsoft…',
					'image'   => 'office',
					'author'  => $author,
					'date'    => $date,
					'url'     => '#',
				),
				array(
					'title'   => 'Microsoft Outlook is reportedly mislabelling important emails as “Promotions,” but this workaround might come in handy',
					'excerpt' => 'Outlook’s Promotions label is supposed to help users separate marketing emails from the messages they actually need. But…',
					'image'   => 'outlook',
					'author'  => $author,
					'date'    => $date,
					'url'     => '#',
				),
				array(
					'title'   => '5 new games join Xbox just before Christmas (December 23-24)',
					'excerpt' => 'Christmas is almost here, but Xbox still has a few new games lined up before the celebrations begin. This week’s releases…',
					'image'   => 'xbox',
					'author'  => $author,
					'date'    => $date,
					'url'     => '#',
				),
				array(
					'title'   => 'NVIDIA CEO Jensen Huang ends 2026 with an apology to employees: “I let you down”',
					'excerpt' => '2026 hasn’t exactly been a quiet year for NVIDIA CEO Jensen Huang. The company has continued expanding its AI business…',
					'image'   => 'nvidia',
					'author'  => $author,
					'date'    => $date,
					'url'     => '#',
				),
				array(
					'title'   => 'GTA 6 could get a story expansion, but Rockstar has some explaining to do',
					'excerpt' => 'It’s barely been a month since players got to explore Leonida in Grand Theft Auto VI, and we are already talking about what…',
					'image'   => 'gta6',
					'author'  => $author,
					'date'    => $date,
					'url'     => '#',
				),
				array(
					'title'   => "Windows 11 shows Copilot using almost 5GB, but that's not really the case",
					'excerpt' => 'If you open Settings in Windows 11 and check how much storage Copilot is using, you might get a surprise. As seen in…',
					'image'   => 'copilot',
					'author'  => $author,
					'date'    => $date,
					'url'     => '#',
				),
				array(
					'title'   => 'Microsoft SharePoint is getting AI-powered workflows in January 2027',
					'excerpt' => 'Going through documents, extracting information, and checking whether everything meets compliance requirements…',
					'image'   => 'sharepoint',
					'author'  => $author,
					'date'    => $date,
					'url'     => '#',
				),
				array(
					'title'   => 'Samsung teases its next-gen AI TV for CES 2027; here’s what to expect',
					'excerpt' => 'Samsung has been adding more AI features to its smart TVs, and it seems the company is now ready to take things one…',
					'image'   => 'samsung',
					'author'  => $author,
					'date'    => $date,
					'url'     => '#',
				),
				array(
					'title'   => 'Arc browser is officially dead on Windows and Mac, and Dia is taking over',
					'excerpt' => 'Arc was once considered one of the most interesting alternatives to Chrome and Microsoft Edge, thanks to its…',
					'image'   => 'arc',
					'author'  => $author,
					'date'    => $date,
					'url'     => '#',
				),
			),
		);
	}
}

if ( ! function_exists( 'kdence_footer_columns' ) ) {
	/**
	 * Default footer link columns (used when footer menus have no items).
	 *
	 * @return array
	 */
	function kdence_footer_columns() {
		return array(
			'footer-about'      => array(
				'title' => __( 'ABOUT', 'kdencetheme' ),
				'links' => array(
					__( 'About Windows Report', 'kdencetheme' ) => home_url( '/about/' ),
					__( 'Contact Us', 'kdencetheme' )           => home_url( '/contact/' ),
					__( 'Tip Us', 'kdencetheme' )               => home_url( '/tip-us/' ),
				),
			),
			'footer-editorial'  => array(
				'title' => __( 'EDITORIAL', 'kdencetheme' ),
				'links' => array(
					__( 'Editorial Guidelines', 'kdencetheme' ) => home_url( '/editorial-guidelines/' ),
					__( 'Editorial Disclosure', 'kdencetheme' ) => home_url( '/editorial-disclosure/' ),
					__( 'How We Test & Review', 'kdencetheme' ) => home_url( '/how-we-test/' ),
					__( 'How We Review Software', 'kdencetheme' ) => home_url( '/how-we-review-software/' ),
				),
			),
			'footer-categories' => array(
				'title' => __( 'POPULAR CATEGORIES', 'kdencetheme' ),
				'links' => array(
					__( 'News', 'kdencetheme' )    => home_url( '/category/news/' ),
					__( 'Fix', 'kdencetheme' )     => home_url( '/category/fix/' ),
					__( 'How to', 'kdencetheme' )  => home_url( '/category/how-to/' ),
					__( 'Gaming', 'kdencetheme' )  => home_url( '/category/gaming/' ),
					__( 'Windows', 'kdencetheme' ) => home_url( '/category/windows/' ),
				),
			),
			'footer-resources'  => array(
				'title' => __( 'RESOURCES', 'kdencetheme' ),
				'links' => array(
					__( 'RSS Feed', 'kdencetheme' )      => get_bloginfo( 'rss2_url' ),
					__( 'Sitemap', 'kdencetheme' )       => home_url( '/sitemap/' ),
					__( 'Privacy Policy', 'kdencetheme' ) => kdence_option( 'kdence_privacy_url', home_url( '/privacy-policy/' ) ),
				),
			),
		);
	}
}

if ( ! function_exists( 'kdence_social_links' ) ) {
	/**
	 * Social profile URLs for the footer.
	 *
	 * @return array
	 */
	function kdence_social_links() {
		return array(
			'facebook' => kdence_option( 'kdence_facebook_url', 'https://www.facebook.com/WindowsReport' ),
			'x'        => kdence_option( 'kdence_x_url', 'https://x.com/windowsreport' ),
			'youtube'  => kdence_option( 'kdence_youtube_url', 'https://www.youtube.com/@WindowsReport' ),
		);
	}
}
