<?php
/**
 * Asset loading. Performance rules of thumb followed here:
 * - Fonts are self-hosted (woff2) and preloaded, no third-party font requests.
 * - CSS is a single compiled Tailwind file, no per-component stylesheets.
 * - JS is vanilla, loaded as native ES modules with `defer`, and only the
 *   scripts a given template actually needs are enqueued (no site-wide bundle).
 *
 * @package Nakambe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function nakambe_asset_uri( $relative_path ) {
	return NAKAMBE_URI . '/' . ltrim( $relative_path, '/' );
}

function nakambe_asset_version( $relative_path ) {
	$path = NAKAMBE_DIR . '/' . ltrim( $relative_path, '/' );
	return file_exists( $path ) ? filemtime( $path ) : NAKAMBE_VERSION;
}

function nakambe_enqueue_assets() {
	// Self-hosted display + body fonts. Drop the matching .woff2 files into
	// assets/fonts/ — see README for the exact filenames expected here.
	wp_enqueue_style(
		'nakambe-fonts',
		nakambe_asset_uri( 'assets/dist/fonts.css' ),
		array(),
		nakambe_asset_version( 'assets/dist/fonts.css' )
	);

	// Compiled Tailwind CSS (run `npm run build`, see package.json).
	wp_enqueue_style(
		'nakambe-app',
		nakambe_asset_uri( 'assets/dist/app.css' ),
		array( 'nakambe-fonts' ),
		nakambe_asset_version( 'assets/dist/app.css' )
	);

	// style.css itself: kept mostly empty (tokens + header), but WP expects
	// it to be reachable and it's useful as a final override point.
	wp_enqueue_style(
		'nakambe-style',
		get_stylesheet_uri(),
		array( 'nakambe-app' ),
		NAKAMBE_VERSION
	);

	wp_enqueue_script(
		'nakambe-main',
		nakambe_asset_uri( 'assets/dist/main.js' ),
		array(),
		nakambe_asset_version( 'assets/dist/main.js' ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
	wp_script_add_data( 'nakambe-main', 'type', 'module' );

	// Room grid filtering — only on the room archive / rooms page template.
	if ( is_post_type_archive( 'room' ) || is_page_template( 'page-templates/template-rooms.php' ) ) {
		wp_enqueue_script(
			'nakambe-room-filter',
			nakambe_asset_uri( 'assets/dist/room-filter.js' ),
			array(),
			nakambe_asset_version( 'assets/dist/room-filter.js' ),
			array( 'in_footer' => true, 'strategy' => 'defer' )
		);
		wp_script_add_data( 'nakambe-room-filter', 'type', 'module' );
	}

	// Event Cost Simulator — only where the [nakambe_event_simulator] shortcode
	// or the Events page template is in play.
	if ( is_page_template( 'page-templates/template-events.php' ) || nakambe_page_has_shortcode( 'nakambe_event_simulator' ) ) {
		wp_enqueue_script(
			'nakambe-event-simulator',
			nakambe_asset_uri( 'assets/dist/event-simulator.js' ),
			array(),
			nakambe_asset_version( 'assets/dist/event-simulator.js' ),
			array( 'in_footer' => true, 'strategy' => 'defer' )
		);
		wp_script_add_data( 'nakambe-event-simulator', 'type', 'module' );

		wp_localize_script( 'nakambe-event-simulator', 'nakambeEventPricing', nakambe_get_event_pricing_config() );
	}
}
add_action( 'wp_enqueue_scripts', 'nakambe_enqueue_assets' );

/**
 * Cheap helper: is a given shortcode present on the currently queried
 * singular post's content? Avoids loading the simulator JS site-wide.
 */
function nakambe_page_has_shortcode( $tag ) {
	if ( ! is_singular() ) {
		return false;
	}
	$post = get_post();
	return $post && has_shortcode( $post->post_content, $tag );
}

/**
 * Preload the two font files so text doesn't wait on the CSS cascade —
 * meaningful on slower mobile connections.
 */
function nakambe_font_preloads() {
	$fonts = array(
		'assets/fonts/fraunces-variable.woff2',
		'assets/fonts/inter-variable.woff2',
	);
	foreach ( $fonts as $font ) {
		$path = NAKAMBE_DIR . '/' . $font;
		if ( file_exists( $path ) ) {
			printf(
				'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
				esc_url( nakambe_asset_uri( $font ) )
			);
		}
	}
}
add_action( 'wp_head', 'nakambe_font_preloads', 1 );
