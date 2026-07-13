<?php
/**
 * Thin template-part wrapper around nakambe_render_booking_widget() so the
 * widget can also be pulled in with get_template_part() from block areas
 * or a child theme, in addition to the [nakambe_booking_widget] shortcode.
 *
 * @package Nakambe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

nakambe_render_booking_widget( $args ?? array() );
