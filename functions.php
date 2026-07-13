<?php
/**
 * Nakambé Boutique Hotel theme bootstrap.
 *
 * @package Nakambe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'NAKAMBE_VERSION', '0.1.0' );
define( 'NAKAMBE_DIR', get_template_directory() );
define( 'NAKAMBE_URI', get_template_directory_uri() );

/**
 * Include list is deliberately explicit (not a directory scan) so load
 * order is obvious and predictable.
 */
$nakambe_includes = array(
	'/inc/setup.php',
	'/inc/enqueue.php',
	'/inc/template-tags.php',
	'/inc/customizer.php',
	'/inc/cpt-rooms.php',
	'/inc/cpt-events.php',
	'/inc/booking-integration.php',
	'/inc/event-cost-simulator.php',
);

foreach ( $nakambe_includes as $nakambe_file ) {
	$path = NAKAMBE_DIR . $nakambe_file;
	if ( file_exists( $path ) ) {
		require_once $path;
	}
}
unset( $nakambe_includes, $nakambe_file, $path );
