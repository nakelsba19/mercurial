<?php
/**
 * Filterable room grid: room-type + capacity filters, filtered client-side
 * by assets/src/js/room-filter.js against data-room-type / data-room-capacity
 * attributes on each card — no page reload, no extra request.
 *
 * @package Nakambe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$room_types = get_terms( array( 'taxonomy' => 'room_type', 'hide_empty' => false ) );
?>
<div id="room-grid" class="nakambe-room-grid">
	<?php if ( ! empty( $room_types ) && ! is_wp_error( $room_types ) ) : ?>
		<div class="flex flex-wrap items-center gap-3 mb-10" role="group" aria-label="<?php esc_attr_e( 'Filter rooms', 'nakambe-hotel' ); ?>">
			<button type="button" class="room-filter-btn is-active" data-filter-type="all">
				<?php esc_html_e( 'All', 'nakambe-hotel' ); ?>
			</button>
			<?php foreach ( $room_types as $type ) : ?>
				<button type="button" class="room-filter-btn" data-filter-type="<?php echo esc_attr( $type->slug ); ?>">
					<?php echo esc_html( $type->name ); ?>
				</button>
			<?php endforeach; ?>

			<label class="ml-auto flex items-center gap-2 text-sm">
				<?php esc_html_e( 'Min. guests', 'nakambe-hotel' ); ?>
				<select id="room-filter-capacity" class="border rounded-full px-3 py-1.5 text-sm">
					<option value="0"><?php esc_html_e( 'Any', 'nakambe-hotel' ); ?></option>
					<option value="1">1+</option>
					<option value="2">2+</option>
					<option value="3">3+</option>
					<option value="4">4+</option>
				</select>
			</label>
		</div>
	<?php endif; ?>

	<div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3" id="room-grid-items">
		<?php
		$rooms = new WP_Query( array(
			'post_type'      => 'room',
			'posts_per_page' => -1,
			'orderby'        => 'menu_order',
			'order'          => 'ASC',
		) );
		if ( $rooms->have_posts() ) :
			while ( $rooms->have_posts() ) :
				$rooms->the_post();
				get_template_part( 'template-parts/rooms/card' );
			endwhile;
			wp_reset_postdata();
		else :
			?>
			<p class="text-sm text-black/60 col-span-full"><?php esc_html_e( 'Rooms will appear here once added.', 'nakambe-hotel' ); ?></p>
			<?php
		endif;
		?>
	</div>

	<p id="room-grid-empty" class="hidden text-sm text-black/60 mt-8">
		<?php esc_html_e( 'No rooms match those filters.', 'nakambe-hotel' ); ?>
	</p>
</div>
