<?php
/**
 * Template helpers and demo fallback data.
 *
 * @package FixGeekGuide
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

if ( ! function_exists( 'kdence_site_name' ) ) {
	/**
	 * Site name from WordPress Site Identity, with a brand fallback.
	 *
	 * @return string
	 */
	function kdence_site_name() {
		$name = get_bloginfo( 'name' );
		return $name ? $name : 'FixGeekGuide';
	}
}

if ( ! function_exists( 'kdence_logo' ) ) {
	/**
	 * Render the site branding from Site Identity (custom logo or site title).
	 *
	 * @param bool $footer Whether this is the footer (light-on-dark) variant.
	 */
	function kdence_logo( $footer = false ) {
		if ( has_custom_logo() ) {
			$logo_id = get_theme_mod( 'custom_logo' );
			$logo    = wp_get_attachment_image( $logo_id, 'full', false, array(
				'class'    => 'wr-logo-img' . ( $footer ? ' wr-logo-img--footer' : '' ),
				'alt'      => kdence_site_name(),
				'decoding' => 'async',
			) );
			if ( $logo ) {
				echo $logo; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				return;
			}
		}

		$name = kdence_site_name();
		if ( 0 === stripos( $name, 'fixgeekguide' ) ) {
			printf(
				'<span class="wr-wordmark%s"><span class="wr-wordmark__lead">Fix</span><span class="wr-wordmark__accent">Geek</span><span class="wr-wordmark__tail">Guide</span></span>',
				$footer ? ' wr-wordmark--footer' : ''
			);
			return;
		}

		printf(
			'<span class="wr-wordmark%s">%s</span>',
			$footer ? ' wr-wordmark--footer' : '',
			esc_html( $name )
		);
	}
}

if ( ! function_exists( 'kdence_social_meta' ) ) {
	/**
	 * Output brand-aware Open Graph tags and a default favicon.
	 */
	function kdence_social_meta() {
		if ( ! has_site_icon() ) {
			echo '<link rel="icon" href="' . esc_url( kdence_asset( 'images/favicon.png' ) ) . '" sizes="32x32">';
		}

		$site        = kdence_site_name();
		$description = get_bloginfo( 'description' );
		$image       = kdence_asset( 'images/social-share.png' );
		$url         = home_url( '/' );
		$title       = $site . ( $description ? ' – ' . $description : '' );

		if ( is_singular() ) {
			$title = get_the_title();
			$url   = get_permalink();
			if ( has_post_thumbnail() ) {
				$src = wp_get_attachment_image_src( get_post_thumbnail_id(), 'kdence-discover' );
				if ( $src ) {
					$image = $src[0];
				}
			}
		}

		echo '<meta property="og:site_name" content="' . esc_attr( $site ) . '">' . "\n";
		echo '<meta property="og:type" content="' . ( is_singular() ? 'article' : 'website' ) . '">' . "\n";
		echo '<meta property="og:title" content="' . esc_attr( $title ) . '">' . "\n";
		echo '<meta property="og:description" content="' . esc_attr( $description ? $description : $site ) . '">' . "\n";
		echo '<meta property="og:image" content="' . esc_url( $image ) . '">' . "\n";
		echo '<meta property="og:url" content="' . esc_url( $url ) . '">' . "\n";
	}
}
add_action( 'wp_head', 'kdence_social_meta' );

if ( ! function_exists( 'kdence_hero_excluded_ids' ) ) {
	/**
	 * IDs used by the hero so the article feed never duplicates them in the first view.
	 *
	 * @return int[]
	 */
	function kdence_hero_excluded_ids() {
		if ( ! wp_count_posts( 'post' )->publish ) {
			return array();
		}
		$args = array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'posts_per_page'      => 5,
			'ignore_sticky_posts' => true,
			'fields'              => 'ids',
		);
		$ids = get_posts( array_merge( $args, array(
			'meta_key' => '_kdence_featured_slot', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			'orderby'  => 'meta_value',
			'order'    => 'ASC',
		) ) );
		if ( count( $ids ) < 5 ) {
			$ids = get_posts( $args );
		}
		return array_map( 'absint', $ids );
	}
}

if ( ! function_exists( 'kdence_content_enhancements' ) ) {
	/**
	 * Add heading IDs and an automatic table of contents to longer single articles.
	 *
	 * @param string $content Post content.
	 * @return string
	 */
	function kdence_content_enhancements( $content ) {
		if ( ! is_singular( 'post' ) || is_admin() || ! has_shortcode( $content, 'toc' ) && false === strpos( $content, '<h2' ) ) {
			return $content;
		}

		$headings = array();
		$content  = preg_replace_callback( '/<h([23])([^>]*)>(.*?)<\/h\1>/is', function ( $match ) use ( &$headings ) {
			$text = trim( wp_strip_all_tags( $match[3] ) );
			$slug = sanitize_title( $text );
			if ( ! $slug ) {
				return $match[0];
			}
			$id         = 'section-' . $slug;
			$headings[] = array( 'level' => (int) $match[1], 'title' => $text, 'id' => $id );
			return '<h' . $match[1] . $match[2] . ' id="' . esc_attr( $id ) . '">' . $match[3] . '</h' . $match[1] . '>';
		}, $content );

		if ( count( $headings ) < 2 ) {
			return $content;
		}

		$toc = '<nav class="wr-toc" aria-label="' . esc_attr__( 'Table of contents', 'kdencetheme' ) . '"><h2 class="wr-toc__title">' . esc_html__( 'In this article', 'kdencetheme' ) . '</h2><ol class="wr-toc__list">';
		foreach ( $headings as $heading ) {
			$toc .= '<li class="wr-toc__item wr-toc__item--h' . $heading['level'] . '"><a href="#' . esc_attr( $heading['id'] ) . '">' . esc_html( $heading['title'] ) . '</a></li>';
		}
		$toc .= '</ol></nav>';

		return $toc . $content;
	}
}
// Editorial single posts keep the body clean without an injected table of contents.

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

if ( ! function_exists( 'kdence_hero_image_url' ) ) {
	/**
	 * Resolve the best 16:9 hero image for a post: featured image, first content
	 * image, or the bundled high-resolution fallback photograph.
	 *
	 * @param int $post_id Post ID.
	 * @return string
	 */
	function kdence_hero_image_url( $post_id ) {
		if ( has_post_thumbnail( $post_id ) ) {
			$url = wp_get_attachment_image_url( get_post_thumbnail_id( $post_id ), 'kdence-hero' );
			if ( $url ) {
				return $url;
			}
		}

		$content = (string) get_post_field( 'post_content', $post_id );
		if ( preg_match( '/<img[^>]+src=["\']([^"\']+)["\']/i', $content, $match ) ) {
			return esc_url_raw( $match[1] );
		}

		return kdence_fallback_image( 'hero-featured' );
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
					__( 'About FixGeekGuide', 'kdencetheme' ) => home_url( '/about/' ),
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
			'facebook' => kdence_option( 'kdence_facebook_url', 'https://www.facebook.com/FixGeekGuide' ),
			'x'        => kdence_option( 'kdence_x_url', 'https://x.com/FixGeekGuide' ),
			'youtube'  => kdence_option( 'kdence_youtube_url', 'https://www.youtube.com/@FixGeekGuide' ),
			'linkedin' => kdence_option( 'kdence_linkedin_url', 'https://www.linkedin.com/company/fixgeekguide/' ),
		);
	}
}

if ( ! function_exists( 'kdence_footer_links' ) ) {
	/**
	 * Single link column in the footer.
	 *
	 * @return array
	 */
	function kdence_footer_links() {
		return array(
			__( 'About Us', 'kdencetheme' )       => home_url( '/about/' ),
			__( 'Contact Us', 'kdencetheme' )     => home_url( '/contact/' ),
			__( 'Join Our Team', 'kdencetheme' )  => home_url( '/join-our-team/' ),
			__( 'Advertising', 'kdencetheme' )    => home_url( '/advertising/' ),
			__( 'Privacy Policy', 'kdencetheme' ) => kdence_option( 'kdence_privacy_url', home_url( '/privacy-policy/' ) ),
			__( 'Terms of Use', 'kdencetheme' )   => home_url( '/terms-of-use/' ),
		);
	}
}

if ( ! function_exists( 'kdence_follow_links' ) ) {
	/**
	 * Centralized follow / social links used by the hero, newsletter and follow box.
	 *
	 * @return array
	 */
	function kdence_follow_links() {
		return array(
			'google_news' => kdence_option( 'kdence_google_news_url', 'https://news.google.com/publications/CAAqBwgKMIiak-wswAqEAw' ),
			'youtube'     => kdence_option( 'kdence_youtube_url', 'https://www.youtube.com/@FixGeekGuide' ),
			'x'           => kdence_option( 'kdence_x_url', 'https://x.com/FixGeekGuide' ),
			'facebook'    => kdence_option( 'kdence_facebook_url', 'https://www.facebook.com/FixGeekGuide' ),
			'telegram'    => kdence_option( 'kdence_telegram_url', 'https://t.me/FixGeekGuide' ),
			'instagram'   => kdence_option( 'kdence_instagram_url', 'https://www.instagram.com/fixgeekguide/' ),
			'tiktok'      => kdence_option( 'kdence_tiktok_url', 'https://www.tiktok.com/@fixgeekguide' ),
		);
	}
}

if ( ! function_exists( 'kdence_mega_columns' ) ) {
	/**
	 * Four link columns for the desktop topic directory below the header.
	 * Override with the `kdence_mega_columns` filter.
	 *
	 * @return array
	 */
	function kdence_mega_columns() {
		$columns = array(
			array(
				'Windows'  => home_url( '/category/windows/' ),
				'Mac'      => home_url( '/category/mac/' ),
				'iPhone'   => home_url( '/category/iphone/' ),
				'Android'  => home_url( '/category/android/' ),
			),
			array(
				'Smart Home' => home_url( '/category/smart-home/' ),
				'Office'     => home_url( '/category/office/' ),
				'Security'   => home_url( '/category/security/' ),
				'Linux'      => home_url( '/category/linux/' ),
			),
			array(
				'News'     => home_url( '/category/news/' ),
				'Features' => home_url( '/category/features/' ),
				'Reviews'  => home_url( '/category/reviews/' ),
				'Guides'   => home_url( '/category/how-to/' ),
			),
			array(
				__( 'About Us', 'kdencetheme' )        => home_url( '/about/' ),
				__( 'Contact Us', 'kdencetheme' )      => home_url( '/contact/' ),
				__( 'Tech Help Forum', 'kdencetheme' ) => home_url( '/forum/' ),
				__( 'Privacy Policy', 'kdencetheme' )  => kdence_option( 'kdence_privacy_url', home_url( '/privacy-policy/' ) ),
			),
		);

		return apply_filters( 'kdence_mega_columns', $columns );
	}
}

if ( ! function_exists( 'kdence_header_nav_items' ) ) {
	/**
	 * Curated links for the new dark header bar. The legacy WordPress `primary`
	 * menu is intentionally not used so old demo items cannot reappear.
	 * Override with the `kdence_header_nav_items` filter.
	 *
	 * @return array
	 */
	function kdence_header_nav_items() {
		$items = array(
			__( 'News', 'kdencetheme' )       => home_url( '/category/news/' ),
			__( 'Features', 'kdencetheme' )   => home_url( '/category/features/' ),
			__( 'Windows', 'kdencetheme' )    => home_url( '/category/windows/' ),
			__( 'Smart Home', 'kdencetheme' ) => home_url( '/category/smart-home/' ),
		);

		return apply_filters( 'kdence_header_nav_items', $items );
	}
}

if ( ! function_exists( 'kdence_tags_trending_items' ) ) {
	/**
	 * Tag links shown in the trending bar below the header ad.
	 * Override with the `kdence_tags_trending_items` filter.
	 *
	 * @return array
	 */
	function kdence_tags_trending_items() {
		$labels = array(
			__( 'Creativity by Adobe', 'kdencetheme' ),
			__( 'Security by Avast', 'kdencetheme' ),
			__( 'Streaming', 'kdencetheme' ),
			__( 'Games', 'kdencetheme' ),
			__( 'AI', 'kdencetheme' ),
			__( 'GTA 6 Community', 'kdencetheme' ),
		);

		$items = array();
		foreach ( $labels as $label ) {
			$items[ $label ] = home_url( '/?s=' . rawurlencode( $label ) );
		}

		return apply_filters( 'kdence_tags_trending_items', $items );
	}
}

if ( ! function_exists( 'kdence_breadcrumbs' ) ) {
	/**
	 * Category breadcrumbs for single posts.
	 */
	function kdence_breadcrumbs() {
		$categories = get_the_category();
		if ( empty( $categories ) ) {
			return;
		}

		$category = $categories[0];
		$ancestors = array_reverse( get_ancestors( $category->term_id, 'category' ) );
		echo '<nav class="wr-crumb-nav" aria-label="' . esc_attr__( 'Breadcrumb', 'kdencetheme' ) . '">';
		echo '<a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'kdencetheme' ) . '</a>';
		echo '<span class="wr-crumb-nav__sep" aria-hidden="true">&rsaquo;</span>';
		foreach ( $ancestors as $ancestor_id ) {
			$ancestor = get_term( $ancestor_id, 'category' );
			if ( $ancestor && ! is_wp_error( $ancestor ) ) {
				echo '<a href="' . esc_url( get_category_link( $ancestor->term_id ) ) . '">' . esc_html( $ancestor->name ) . '</a>';
				echo '<span class="wr-crumb-nav__sep" aria-hidden="true">&rsaquo;</span>';
			}
		}
		echo '<a href="' . esc_url( get_category_link( $category->term_id ) ) . '">' . esc_html( $category->name ) . '</a>';
		echo '</nav>';
	}
}

if ( ! function_exists( 'fgg_ad_slot' ) ) {
	/**
	 * Output one consistent, centered ad slot wrapper.
	 *
	 * @param string        $slot_id HTML id for the frame (e.g. 'ad-top').
	 * @param string        $variant Slot variant ('leaderboard', 'mpu', ...).
	 * @param callable|null $render  Optional callback that outputs ad markup inside the frame.
	 */
	function fgg_ad_slot( $slot_id, $variant = 'leaderboard', $render = null ) {
		printf(
			'<div class="ad-slot ad-slot--%1$s"><span class="ad-slot__label">%3$s</span><div class="ad-slot__frame" id="%2$s">',
			esc_attr( $variant ),
			esc_attr( $slot_id ),
			esc_html__( 'Advertisement', 'kdencetheme' )
		);

		$content = apply_filters( 'fgg_ad_slot_content', '', $slot_id, $variant );
		if ( is_string( $content ) && '' !== $content ) {
			echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		if ( is_callable( $render ) ) {
			call_user_func( $render );
		}

		echo '</div></div>';
	}
}

if ( ! function_exists( 'kdence_header_ad_creative' ) ) {
	/**
	 * Default leaderboard creative shown inside fgg_ad_slot() above the trending bar.
	 */
	function kdence_header_ad_creative() {
		?>
		<a class="wr-header-ad__creative" href="<?php echo esc_url( kdence_option( 'kdence_header_ad_url', 'https://www.namecheap.com/domains/' ) ); ?>" target="_blank" rel="noopener noreferrer sponsored">
			<span class="wr-header-ad__icons" aria-hidden="true"><i class="bi bi-info-circle"></i><i class="bi bi-info-circle"></i></span>
			<span class="wr-header-ad__card">
				<svg class="wr-header-ad__logo" width="48" height="28" viewBox="0 0 64 36" role="img" aria-label="Domain offer">
					<path d="M6 30 L20 6 L34 30 L48 6" fill="none" stroke="#ff5c16" stroke-width="8" stroke-linecap="round" stroke-linejoin="round" />
				</svg>
				<span class="wr-header-ad__text">
					<strong class="wr-header-ad__headline"><?php esc_html_e( '.COM domain for only for $6.49', 'kdencetheme' ); ?></strong>
					<span class="wr-header-ad__copy"><?php esc_html_e( 'Affordable Domains &amp; Easy Registration.', 'kdencetheme' ); ?></span>
				</span>
				<span class="wr-header-ad__button btn-secondary"><?php esc_html_e( 'Open', 'kdencetheme' ); ?></span>
			</span>
		</a>
		<?php
	}
}
