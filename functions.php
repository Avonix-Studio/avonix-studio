<?php
/**
 * Avonix Studio theme functions.
 *
 * @package Avonix_Studio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'AVONIX_VERSION', '1.0.0' );
define( 'AVONIX_DIR', get_template_directory() );
define( 'AVONIX_URI', get_template_directory_uri() );

/**
 * Theme setup.
 */
function avonix_setup() {
	load_theme_textdomain( 'avonix-studio', AVONIX_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support(
		'html5',
		array( 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' )
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 40,
			'width'       => 160,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);

	register_nav_menus(
		array(
			'primary' => __( 'Primary navigation', 'avonix-studio' ),
		)
	);
}
add_action( 'after_setup_theme', 'avonix_setup' );

/**
 * Enqueue styles and scripts.
 */
function avonix_assets() {
	// Fonts: Fontshare (Clash Display, Hanken Grotesk) + Google Fonts (Geist Mono).
	add_filter( 'wp_resource_hints', 'avonix_resource_hints', 10, 2 );
	wp_enqueue_style(
		'avonix-fontshare',
		'https://api.fontshare.com/v2/css?f[]=clash-display@500,600,700&f[]=hanken-grotesk@400,500,600&display=swap',
		array(),
		null
	);
	wp_enqueue_style(
		'avonix-geist-mono',
		'https://fonts.googleapis.com/css2?family=Geist+Mono:wght@400;500&display=swap',
		array(),
		null
	);

	// Theme stylesheet (the WP header lives in style.css; real styles here).
	wp_enqueue_style(
		'avonix-theme',
		AVONIX_URI . '/assets/css/theme.css',
		array(),
		AVONIX_VERSION
	);

	// Theme script, deferred.
	wp_enqueue_script(
		'avonix-main',
		AVONIX_URI . '/assets/js/main.js',
		array(),
		AVONIX_VERSION,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'avonix_assets' );

/**
 * Add preconnect hints for the font CDNs.
 *
 * @param array  $hints Existing hints.
 * @param string $relation_type Relation type.
 * @return array
 */
function avonix_resource_hints( $hints, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$hints[] = array(
			'href'        => 'https://api.fontshare.com',
			'crossorigin' => 'anonymous',
		);
		$hints[] = array(
			'href'        => 'https://fonts.gstatic.com',
			'crossorigin' => 'anonymous',
		);
	}
	return $hints;
}

require AVONIX_DIR . '/inc/data.php';
require AVONIX_DIR . '/inc/helpers.php';
require AVONIX_DIR . '/inc/contact-form.php';
