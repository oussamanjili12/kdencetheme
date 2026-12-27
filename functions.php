<?php
/**
 * Theme functions and definitions.
 *
 * @package FixGeekGuide
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'KDENCE_VERSION', '4.0.9' );
define( 'KDENCE_BOOTSTRAP_VERSION', '5.3.3' );
define( 'KDENCE_BOOTSTRAP_ICONS_VERSION', '1.13.2' );

require_once get_template_directory() . '/inc/setup.php';
require_once get_template_directory() . '/inc/enqueue.php';
require_once get_template_directory() . '/inc/customizer.php';
require_once get_template_directory() . '/inc/template-functions.php';
require_once get_template_directory() . '/inc/newsletter.php';
require_once get_template_directory() . '/inc/single-toc.php';
add_filter( 'the_content', 'kdence_content_heading_anchors', 20 );
require_once get_template_directory() . '/inc/template-tags.php';
require_once get_template_directory() . '/inc/ajax.php';
require_once get_template_directory() . '/inc/demo-content.php';
