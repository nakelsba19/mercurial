<?php
/**
 * Customizer: the handful of settings a hotel manager actually needs to
 * touch without a developer — contact details and the booking provider.
 *
 * @package Nakambe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function nakambe_customize_register( WP_Customize_Manager $wp_customize ) {
	$wp_customize->add_panel( 'nakambe_hotel_panel', array(
		'title'    => __( 'Hotel Settings', 'nakambe-hotel' ),
		'priority' => 30,
	) );

	// --- Contact ---
	$wp_customize->add_section( 'nakambe_contact', array(
		'title' => __( 'Contact Details', 'nakambe-hotel' ),
		'panel' => 'nakambe_hotel_panel',
	) );

	$contact_fields = array(
		'nakambe_phone'    => __( 'Phone', 'nakambe-hotel' ),
		'nakambe_whatsapp' => __( 'WhatsApp Number', 'nakambe-hotel' ),
		'nakambe_email'    => __( 'Reservations Email', 'nakambe-hotel' ),
		'nakambe_address'  => __( 'Address', 'nakambe-hotel' ),
	);
	foreach ( $contact_fields as $id => $label ) {
		$wp_customize->add_setting( $id, array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
		) );
		$wp_customize->add_control( $id, array(
			'label'   => $label,
			'section' => 'nakambe_contact',
			'type'    => 'text',
		) );
	}

	// --- Homepage hero ---
	$wp_customize->add_section( 'nakambe_homepage', array(
		'title' => __( 'Homepage Hero', 'nakambe-hotel' ),
		'panel' => 'nakambe_hotel_panel',
	) );

	$wp_customize->add_setting( 'nakambe_hero_image', array(
		'default'           => 0,
		'sanitize_callback' => 'absint',
	) );
	$wp_customize->add_control( new WP_Customize_Media_Control( $wp_customize, 'nakambe_hero_image', array(
		'label'    => __( 'Hero Image', 'nakambe-hotel' ),
		'section'  => 'nakambe_homepage',
		'mime_type' => 'image',
	) ) );

	// --- Booking provider (abstraction, see inc/booking-integration.php) ---
	$wp_customize->add_section( 'nakambe_booking', array(
		'title' => __( 'Booking Integration', 'nakambe-hotel' ),
		'panel' => 'nakambe_hotel_panel',
	) );

	$wp_customize->add_setting( 'nakambe_booking_provider', array(
		'default'           => 'none',
		'sanitize_callback' => 'sanitize_key',
	) );
	$wp_customize->add_control( 'nakambe_booking_provider', array(
		'label'   => __( 'Booking Provider', 'nakambe-hotel' ),
		'section' => 'nakambe_booking',
		'type'    => 'select',
		'choices' => array(
			'none'   => __( 'None — show "contact to book" CTA', 'nakambe-hotel' ),
			'iframe' => __( 'Embedded widget (iframe URL)', 'nakambe-hotel' ),
			'link'   => __( 'External booking link', 'nakambe-hotel' ),
		),
	) );

	$wp_customize->add_setting( 'nakambe_booking_url', array(
		'default'           => '',
		'sanitize_callback' => 'esc_url_raw',
	) );
	$wp_customize->add_control( 'nakambe_booking_url', array(
		'label'       => __( 'Booking Widget / Link URL', 'nakambe-hotel' ),
		'description' => __( 'Used when provider is "Embedded widget" or "External booking link".', 'nakambe-hotel' ),
		'section'     => 'nakambe_booking',
		'type'        => 'url',
	) );
}
add_action( 'customize_register', 'nakambe_customize_register' );
