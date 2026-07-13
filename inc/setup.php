<?php
/**
 * Core theme setup: supports, menus, image sizes, content width.
 *
 * @package Nakambe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function nakambe_setup() {
	load_theme_textdomain( 'nakambe-hotel', NAKAMBE_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo', array(
		'height'      => 80,
		'width'       => 240,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'html5', array(
		'search-form',
		'comment-form',
		'comment-list',
		'gallery',
		'caption',
		'style',
		'script',
		'navigation-widgets',
	) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'customize-selective-refresh-widgets' );

	// Editorial imagery is the backbone of the design — no default WP image filters.
	add_theme_support( 'disable-custom-colors' );

	register_nav_menus( array(
		'primary' => __( 'Primary Menu', 'nakambe-hotel' ),
		'footer'  => __( 'Footer Menu', 'nakambe-hotel' ),
	) );

	// Room & event gallery image sizes, cropped for consistent editorial grids.
	add_image_size( 'nakambe-card', 800, 1000, true );
	add_image_size( 'nakambe-hero', 1920, 1080, true );
	add_image_size( 'nakambe-wide', 1600, 900, true );
}
add_action( 'after_setup_theme', 'nakambe_setup' );

function nakambe_content_width() {
	$GLOBALS['content_width'] = 1344;
}
add_action( 'after_setup_theme', 'nakambe_content_width', 0 );

/**
 * Trim default admin bloat that adds unused CSS/JS on the front end.
 */
function nakambe_dequeue_defaults() {
	remove_action( 'wp_head', 'wp_generator' );
	remove_action( 'wp_head', 'wlwmanifest_link' );
	remove_action( 'wp_head', 'rsd_link' );
}
add_action( 'init', 'nakambe_dequeue_defaults' );
