<?php
/**
 * Event Space custom post type — the physical halls/venues the Event Cost
 * Simulator (inc/event-cost-simulator.php) prices out.
 *
 * @package Nakambe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function nakambe_register_event_space_cpt() {
	register_post_type( 'event_space', array(
		'labels' => array(
			'name'          => __( 'Event Spaces', 'nakambe-hotel' ),
			'singular_name' => __( 'Event Space', 'nakambe-hotel' ),
			'add_new_item'  => __( 'Add New Event Space', 'nakambe-hotel' ),
			'edit_item'     => __( 'Edit Event Space', 'nakambe-hotel' ),
			'all_items'     => __( 'All Event Spaces', 'nakambe-hotel' ),
		),
		'public'        => true,
		'has_archive'   => true,
		'menu_icon'     => 'dashicons-groups',
		'menu_position' => 21,
		'rewrite'       => array( 'slug' => 'event-spaces', 'with_front' => false ),
		'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ),
		'show_in_rest'  => true,
	) );

	register_taxonomy( 'event_type', 'event_space', array(
		'labels' => array(
			'name'          => __( 'Event Types', 'nakambe-hotel' ),
			'singular_name' => __( 'Event Type', 'nakambe-hotel' ),
		),
		'hierarchical' => true,
		'public'       => true,
		'show_in_rest' => true,
		'rewrite'      => array( 'slug' => 'event-type' ),
	) );
}
add_action( 'init', 'nakambe_register_event_space_cpt' );

/**
 * Seed the three event types the simulator ships with (Wedding, Corporate
 * Seminar, Gala). Runs once — safe to call repeatedly, it no-ops if the
 * terms already exist.
 */
function nakambe_seed_event_types() {
	if ( ! taxonomy_exists( 'event_type' ) ) {
		return;
	}
	$defaults = array( 'Wedding', 'Corporate Seminar', 'Gala' );
	foreach ( $defaults as $term ) {
		if ( ! term_exists( $term, 'event_type' ) ) {
			wp_insert_term( $term, 'event_type' );
		}
	}
}
add_action( 'init', 'nakambe_seed_event_types', 20 );

function nakambe_register_event_space_meta() {
	register_post_meta( 'event_space', 'nakambe_space_capacity', array(
		'type'          => 'integer',
		'single'        => true,
		'show_in_rest'  => true,
		'auth_callback' => function() {
			return current_user_can( 'edit_posts' );
		},
	) );
	register_post_meta( 'event_space', 'nakambe_space_base_rate', array(
		'type'          => 'number',
		'single'        => true,
		'show_in_rest'  => true,
		'auth_callback' => function() {
			return current_user_can( 'edit_posts' );
		},
	) );
}
add_action( 'init', 'nakambe_register_event_space_meta' );

function nakambe_add_event_space_meta_box() {
	add_meta_box(
		'nakambe_event_space_details',
		__( 'Event Space Details', 'nakambe-hotel' ),
		'nakambe_render_event_space_meta_box',
		'event_space',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'nakambe_add_event_space_meta_box' );

function nakambe_render_event_space_meta_box( $post ) {
	wp_nonce_field( 'nakambe_event_space_meta', 'nakambe_event_space_meta_nonce' );

	$capacity  = get_post_meta( $post->ID, 'nakambe_space_capacity', true );
	$base_rate = get_post_meta( $post->ID, 'nakambe_space_base_rate', true );
	?>
	<p>
		<label for="nakambe_space_capacity"><strong><?php esc_html_e( 'Max Guest Capacity', 'nakambe-hotel' ); ?></strong></label><br>
		<input type="number" min="1" id="nakambe_space_capacity" name="nakambe_space_capacity" value="<?php echo esc_attr( $capacity ); ?>" class="regular-text">
	</p>
	<p>
		<label for="nakambe_space_base_rate"><strong><?php esc_html_e( 'Base Hall Rental (XOF)', 'nakambe-hotel' ); ?></strong></label><br>
		<input type="number" min="0" id="nakambe_space_base_rate" name="nakambe_space_base_rate" value="<?php echo esc_attr( $base_rate ); ?>" class="regular-text">
	</p>
	<?php
}

function nakambe_save_event_space_meta( $post_id ) {
	if ( ! isset( $_POST['nakambe_event_space_meta_nonce'] ) || ! wp_verify_nonce( $_POST['nakambe_event_space_meta_nonce'], 'nakambe_event_space_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	if ( isset( $_POST['nakambe_space_capacity'] ) ) {
		update_post_meta( $post_id, 'nakambe_space_capacity', absint( $_POST['nakambe_space_capacity'] ) );
	}
	if ( isset( $_POST['nakambe_space_base_rate'] ) ) {
		update_post_meta( $post_id, 'nakambe_space_base_rate', floatval( $_POST['nakambe_space_base_rate'] ) );
	}
}
add_action( 'save_post_event_space', 'nakambe_save_event_space_meta' );
