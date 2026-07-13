<?php
/**
 * Room & Suite custom post type.
 *
 * @package Nakambe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function nakambe_register_room_cpt() {
	register_post_type( 'room', array(
		'labels' => array(
			'name'               => __( 'Rooms & Suites', 'nakambe-hotel' ),
			'singular_name'      => __( 'Room', 'nakambe-hotel' ),
			'add_new_item'       => __( 'Add New Room', 'nakambe-hotel' ),
			'edit_item'          => __( 'Edit Room', 'nakambe-hotel' ),
			'all_items'          => __( 'All Rooms & Suites', 'nakambe-hotel' ),
			'archives'           => __( 'Room Archives', 'nakambe-hotel' ),
		),
		'public'        => true,
		'has_archive'   => true,
		'menu_icon'     => 'dashicons-bed',
		'menu_position' => 20,
		'rewrite'       => array( 'slug' => 'rooms', 'with_front' => false ),
		'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions', 'page-attributes' ),
		'show_in_rest'  => true,
		'template'      => array(),
	) );

	register_taxonomy( 'room_type', 'room', array(
		'labels' => array(
			'name'          => __( 'Room Types', 'nakambe-hotel' ),
			'singular_name' => __( 'Room Type', 'nakambe-hotel' ),
		),
		'hierarchical' => true,
		'public'       => true,
		'show_in_rest' => true,
		'rewrite'      => array( 'slug' => 'room-type' ),
	) );
}
add_action( 'init', 'nakambe_register_room_cpt' );

/**
 * Room meta: nightly rate, capacity, size, bed configuration, amenities.
 * Registered via register_post_meta so it's REST-readable (useful for a
 * future headless booking widget) and shows a simple classic meta box for
 * hotel staff editing content.
 */
function nakambe_register_room_meta() {
	$fields = array(
		'nakambe_room_price'      => 'number',
		'nakambe_room_capacity'   => 'integer',
		'nakambe_room_size_m2'    => 'number',
		'nakambe_room_bed_type'   => 'string',
		'nakambe_room_amenities'  => 'string',
	);

	foreach ( $fields as $key => $type ) {
		register_post_meta( 'room', $key, array(
			'type'          => $type,
			'single'        => true,
			'show_in_rest'  => true,
			'auth_callback' => function() {
				return current_user_can( 'edit_posts' );
			},
		) );
	}
}
add_action( 'init', 'nakambe_register_room_meta' );

function nakambe_add_room_meta_box() {
	add_meta_box(
		'nakambe_room_details',
		__( 'Room Details', 'nakambe-hotel' ),
		'nakambe_render_room_meta_box',
		'room',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'nakambe_add_room_meta_box' );

function nakambe_render_room_meta_box( $post ) {
	wp_nonce_field( 'nakambe_room_meta', 'nakambe_room_meta_nonce' );

	$price     = get_post_meta( $post->ID, 'nakambe_room_price', true );
	$capacity  = get_post_meta( $post->ID, 'nakambe_room_capacity', true );
	$size      = get_post_meta( $post->ID, 'nakambe_room_size_m2', true );
	$bed_type  = get_post_meta( $post->ID, 'nakambe_room_bed_type', true );
	$amenities = get_post_meta( $post->ID, 'nakambe_room_amenities', true );
	?>
	<p>
		<label for="nakambe_room_price"><strong><?php esc_html_e( 'Nightly Rate (XOF)', 'nakambe-hotel' ); ?></strong></label><br>
		<input type="number" step="1" min="0" id="nakambe_room_price" name="nakambe_room_price" value="<?php echo esc_attr( $price ); ?>" class="regular-text">
	</p>
	<p>
		<label for="nakambe_room_capacity"><strong><?php esc_html_e( 'Max Guests', 'nakambe-hotel' ); ?></strong></label><br>
		<input type="number" step="1" min="1" id="nakambe_room_capacity" name="nakambe_room_capacity" value="<?php echo esc_attr( $capacity ); ?>" class="regular-text">
	</p>
	<p>
		<label for="nakambe_room_size_m2"><strong><?php esc_html_e( 'Size (m²)', 'nakambe-hotel' ); ?></strong></label><br>
		<input type="number" step="1" min="0" id="nakambe_room_size_m2" name="nakambe_room_size_m2" value="<?php echo esc_attr( $size ); ?>" class="regular-text">
	</p>
	<p>
		<label for="nakambe_room_bed_type"><strong><?php esc_html_e( 'Bed Configuration', 'nakambe-hotel' ); ?></strong></label><br>
		<input type="text" id="nakambe_room_bed_type" name="nakambe_room_bed_type" value="<?php echo esc_attr( $bed_type ); ?>" class="regular-text" placeholder="<?php esc_attr_e( 'e.g. 1 King Bed', 'nakambe-hotel' ); ?>">
	</p>
	<p>
		<label for="nakambe_room_amenities"><strong><?php esc_html_e( 'Amenities (comma-separated)', 'nakambe-hotel' ); ?></strong></label><br>
		<input type="text" id="nakambe_room_amenities" name="nakambe_room_amenities" value="<?php echo esc_attr( $amenities ); ?>" class="large-text" placeholder="<?php esc_attr_e( 'Wi-Fi, Air Conditioning, Minibar, City View', 'nakambe-hotel' ); ?>">
	</p>
	<?php
}

function nakambe_save_room_meta( $post_id ) {
	if ( ! isset( $_POST['nakambe_room_meta_nonce'] ) || ! wp_verify_nonce( $_POST['nakambe_room_meta_nonce'], 'nakambe_room_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$map = array(
		'nakambe_room_price'     => 'floatval',
		'nakambe_room_capacity'  => 'absint',
		'nakambe_room_size_m2'   => 'floatval',
		'nakambe_room_bed_type'  => 'sanitize_text_field',
		'nakambe_room_amenities' => 'sanitize_text_field',
	);

	foreach ( $map as $key => $sanitizer ) {
		if ( isset( $_POST[ $key ] ) ) {
			update_post_meta( $post_id, $key, call_user_func( $sanitizer, wp_unslash( $_POST[ $key ] ) ) );
		}
	}
}
add_action( 'save_post_room', 'nakambe_save_room_meta' );

/**
 * Formatted price helper, e.g. "45 000 XOF / night".
 */
function nakambe_room_price_label( $post_id ) {
	$price = (float) get_post_meta( $post_id, 'nakambe_room_price', true );
	if ( ! $price ) {
		return __( 'Rate on request', 'nakambe-hotel' );
	}
	return sprintf(
		/* translators: %s: formatted price */
		__( '%s XOF / night', 'nakambe-hotel' ),
		number_format_i18n( $price, 0 )
	);
}
