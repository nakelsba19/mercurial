<?php
/**
 * Event Cost Simulator.
 *
 * Pricing config is defined once here (nakambe_get_event_pricing_config)
 * and consumed two ways:
 *   1. Localized into JS (inc/enqueue.php) for an instant client-side
 *      estimate as the guest edits the form — no network round trip.
 *   2. Used server-side by nakambe_compute_event_estimate() to produce the
 *      authoritative quote when a "Hold Date" request is actually
 *      submitted, so the stored/emailed total can't be spoofed from the
 *      browser.
 *
 * Submissions are stored as a lightweight `event_inquiry` CPT — enough to
 * review in wp-admin without standing up a full CRM integration.
 *
 * @package Nakambe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Single source of truth for simulator pricing. Adjust figures here (XOF)
 * as rate cards change — nothing else in the theme hardcodes a price.
 */
function nakambe_get_event_pricing_config() {
	$config = array(
		'currency'  => 'XOF',
		'minGuests' => 10,
		'maxGuests' => 500,
		'eventTypes' => array(
			array( 'slug' => 'wedding', 'label' => __( 'Wedding', 'nakambe-hotel' ), 'baseFee' => 500000, 'perGuest' => 2000 ),
			array( 'slug' => 'corporate-seminar', 'label' => __( 'Corporate Seminar', 'nakambe-hotel' ), 'baseFee' => 350000, 'perGuest' => 1500 ),
			array( 'slug' => 'gala', 'label' => __( 'Gala', 'nakambe-hotel' ), 'baseFee' => 750000, 'perGuest' => 3000 ),
		),
		'catering' => array(
			array( 'slug' => 'burkinabe-standard', 'label' => __( 'Burkinabè Buffet — Standard', 'nakambe-hotel' ), 'perGuest' => 7500 ),
			array( 'slug' => 'burkinabe-premium', 'label' => __( 'Burkinabè Buffet — Premium', 'nakambe-hotel' ), 'perGuest' => 12000 ),
			array( 'slug' => 'international-standard', 'label' => __( 'International Buffet — Standard', 'nakambe-hotel' ), 'perGuest' => 10000 ),
			array( 'slug' => 'international-premium', 'label' => __( 'International Buffet — Premium', 'nakambe-hotel' ), 'perGuest' => 16000 ),
		),
		'avAddons' => array(
			array( 'slug' => 'sound-system', 'label' => __( 'Sound System', 'nakambe-hotel' ), 'flatFee' => 75000 ),
			array( 'slug' => 'projector-screen', 'label' => __( 'Projector & Screen', 'nakambe-hotel' ), 'flatFee' => 50000 ),
			array( 'slug' => 'stage-lighting', 'label' => __( 'Stage & Mood Lighting', 'nakambe-hotel' ), 'flatFee' => 100000 ),
			array( 'slug' => 'live-band', 'label' => __( 'Live Band / DJ', 'nakambe-hotel' ), 'flatFee' => 250000 ),
		),
		'restQuoteUrl' => esc_url_raw( rest_url( 'nakambe/v1/event-quote' ) ),
		'restHoldUrl'  => esc_url_raw( rest_url( 'nakambe/v1/event-hold' ) ),
		'restNonce'    => wp_create_nonce( 'wp_rest' ),
		'i18n'         => array(
			'holdSuccess' => __( 'Thank you — our events team will confirm your hold shortly.', 'nakambe-hotel' ),
			'holdError'   => __( 'Something went wrong. Please try again.', 'nakambe-hotel' ),
		),
	);

	return apply_filters( 'nakambe_event_pricing_config', $config );
}

/**
 * Authoritative price calculation — the only place the math happens.
 * Both the REST quote endpoint and the hold-date endpoint call this so a
 * submitted total always matches server-side rules, even if the client
 * payload was tampered with.
 *
 * @param array $input Raw, unsanitized associative array (event_type,
 *                      guest_count, catering, addons[]).
 * @return array|WP_Error Breakdown array on success.
 */
function nakambe_compute_event_estimate( array $input ) {
	$config = nakambe_get_event_pricing_config();

	$event_type_slug = sanitize_key( $input['event_type'] ?? '' );
	$catering_slug    = sanitize_key( $input['catering'] ?? '' );
	$guest_count      = max( 0, absint( $input['guest_count'] ?? 0 ) );
	$addon_slugs      = array_map( 'sanitize_key', (array) ( $input['addons'] ?? array() ) );

	$event_type = wp_list_filter( $config['eventTypes'], array( 'slug' => $event_type_slug ) );
	$catering   = wp_list_filter( $config['catering'], array( 'slug' => $catering_slug ) );

	if ( empty( $event_type ) ) {
		return new WP_Error( 'nakambe_invalid_event_type', __( 'Please choose a valid event type.', 'nakambe-hotel' ), array( 'status' => 400 ) );
	}
	if ( empty( $catering ) ) {
		return new WP_Error( 'nakambe_invalid_catering', __( 'Please choose a catering tier.', 'nakambe-hotel' ), array( 'status' => 400 ) );
	}
	if ( $guest_count < $config['minGuests'] || $guest_count > $config['maxGuests'] ) {
		return new WP_Error(
			'nakambe_invalid_guest_count',
			sprintf(
				/* translators: 1: min guests, 2: max guests */
				__( 'Guest count must be between %1$d and %2$d.', 'nakambe-hotel' ),
				$config['minGuests'],
				$config['maxGuests']
			),
			array( 'status' => 400 )
		);
	}

	$event_type = reset( $event_type );
	$catering   = reset( $catering );

	$hall_fee     = (float) $event_type['baseFee'] + ( (float) $event_type['perGuest'] * $guest_count );
	$catering_fee = (float) $catering['perGuest'] * $guest_count;

	$addons_breakdown = array();
	$addons_fee       = 0.0;
	foreach ( $config['avAddons'] as $addon ) {
		if ( in_array( $addon['slug'], $addon_slugs, true ) ) {
			$addons_breakdown[] = array(
				'slug'  => $addon['slug'],
				'label' => $addon['label'],
				'fee'   => (float) $addon['flatFee'],
			);
			$addons_fee += (float) $addon['flatFee'];
		}
	}

	$total = $hall_fee + $catering_fee + $addons_fee;

	return array(
		'currency'   => $config['currency'],
		'eventType'  => array( 'slug' => $event_type['slug'], 'label' => $event_type['label'] ),
		'catering'   => array( 'slug' => $catering['slug'], 'label' => $catering['label'], 'fee' => $catering_fee ),
		'guestCount' => $guest_count,
		'hallFee'    => $hall_fee,
		'addons'     => $addons_breakdown,
		'addonsFee'  => $addons_fee,
		'total'      => $total,
	);
}

/**
 * REST API: live quote (no persistence — just the calculation).
 */
function nakambe_register_event_rest_routes() {
	register_rest_route( 'nakambe/v1', '/event-quote', array(
		'methods'             => 'POST',
		'callback'            => 'nakambe_rest_event_quote',
		'permission_callback' => '__return_true',
		'args'                => array(
			'event_type'  => array( 'required' => true ),
			'catering'    => array( 'required' => true ),
			'guest_count' => array( 'required' => true ),
			'addons'      => array( 'required' => false ),
		),
	) );

	register_rest_route( 'nakambe/v1', '/event-hold', array(
		'methods'             => 'POST',
		'callback'            => 'nakambe_rest_event_hold',
		'permission_callback' => '__return_true',
		'args'                => array(
			'event_type'   => array( 'required' => true ),
			'catering'     => array( 'required' => true ),
			'guest_count'  => array( 'required' => true ),
			'addons'       => array( 'required' => false ),
			'name'         => array( 'required' => true ),
			'email'        => array( 'required' => true ),
			'phone'        => array( 'required' => false ),
			'preferred_date' => array( 'required' => false ),
		),
	) );
}
add_action( 'rest_api_init', 'nakambe_register_event_rest_routes' );

function nakambe_rest_event_quote( WP_REST_Request $request ) {
	$estimate = nakambe_compute_event_estimate( $request->get_json_params() ?: $request->get_params() );
	if ( is_wp_error( $estimate ) ) {
		return $estimate;
	}
	return rest_ensure_response( $estimate );
}

function nakambe_rest_event_hold( WP_REST_Request $request ) {
	$params   = $request->get_json_params() ?: $request->get_params();
	$estimate = nakambe_compute_event_estimate( $params );
	if ( is_wp_error( $estimate ) ) {
		return $estimate;
	}

	$name  = sanitize_text_field( $params['name'] ?? '' );
	$email = sanitize_email( $params['email'] ?? '' );

	if ( ! $name || ! is_email( $email ) ) {
		return new WP_Error( 'nakambe_invalid_contact', __( 'Please provide a valid name and email.', 'nakambe-hotel' ), array( 'status' => 400 ) );
	}

	$phone          = sanitize_text_field( $params['phone'] ?? '' );
	$preferred_date = sanitize_text_field( $params['preferred_date'] ?? '' );

	$post_id = wp_insert_post( array(
		'post_type'   => 'event_inquiry',
		'post_status' => 'publish',
		'post_title'  => sprintf( '%s — %s (%d guests)', $name, $estimate['eventType']['label'], $estimate['guestCount'] ),
	), true );

	if ( is_wp_error( $post_id ) ) {
		return new WP_Error( 'nakambe_hold_failed', __( 'Could not save your request. Please try again.', 'nakambe-hotel' ), array( 'status' => 500 ) );
	}

	update_post_meta( $post_id, 'nakambe_inquiry_name', $name );
	update_post_meta( $post_id, 'nakambe_inquiry_email', $email );
	update_post_meta( $post_id, 'nakambe_inquiry_phone', $phone );
	update_post_meta( $post_id, 'nakambe_inquiry_preferred_date', $preferred_date );
	update_post_meta( $post_id, 'nakambe_inquiry_estimate', wp_json_encode( $estimate ) );
	update_post_meta( $post_id, 'nakambe_inquiry_total', $estimate['total'] );

	do_action( 'nakambe_event_hold_submitted', $post_id, $estimate, $params );

	return rest_ensure_response( array(
		'success'  => true,
		'estimate' => $estimate,
	) );
}

/**
 * Notify the events team by email on every hold request. Kept as a plain
 * wp_mail() call so it works with zero extra plugins; swap this for a CRM
 * webhook via the `nakambe_event_hold_submitted` action if needed.
 */
function nakambe_email_event_hold( $post_id, $estimate, $params ) {
	$to      = nakambe_get_option( 'nakambe_email' );
	$subject = sprintf( '[%s] New Event Hold Request — %s', get_bloginfo( 'name' ), $estimate['eventType']['label'] );
	$body    = sprintf(
		"New event hold request:\n\nName: %s\nEmail: %s\nPhone: %s\nPreferred date: %s\nEvent type: %s\nCatering: %s\nGuests: %d\nEstimated total: %s %s\n\nEdit: %s",
		sanitize_text_field( $params['name'] ?? '' ),
		sanitize_email( $params['email'] ?? '' ),
		sanitize_text_field( $params['phone'] ?? '' ),
		sanitize_text_field( $params['preferred_date'] ?? '' ),
		$estimate['eventType']['label'],
		$estimate['catering']['label'],
		$estimate['guestCount'],
		number_format_i18n( $estimate['total'], 0 ),
		$estimate['currency'],
		admin_url( 'post.php?post=' . $post_id . '&action=edit' )
	);
	wp_mail( $to, $subject, $body );
}
add_action( 'nakambe_event_hold_submitted', 'nakambe_email_event_hold', 10, 3 );

/**
 * Lightweight, non-public CPT to store hold-date submissions for review in
 * wp-admin. Not shown on the front end.
 */
function nakambe_register_event_inquiry_cpt() {
	register_post_type( 'event_inquiry', array(
		'labels' => array(
			'name'          => __( 'Event Hold Requests', 'nakambe-hotel' ),
			'singular_name' => __( 'Event Hold Request', 'nakambe-hotel' ),
		),
		'public'             => false,
		'show_ui'            => true,
		'show_in_menu'       => true,
		'menu_icon'          => 'dashicons-calendar-alt',
		'menu_position'      => 22,
		'supports'           => array( 'title' ),
		'capability_type'    => 'post',
		'map_meta_cap'       => true,
	) );
}
add_action( 'init', 'nakambe_register_event_inquiry_cpt' );

/**
 * Shortcode wrapper so the simulator can be dropped into any page, not
 * just the Events page template.
 */
function nakambe_event_simulator_shortcode() {
	ob_start();
	get_template_part( 'template-parts/events/simulator' );
	return ob_get_clean();
}
add_shortcode( 'nakambe_event_simulator', 'nakambe_event_simulator_shortcode' );
