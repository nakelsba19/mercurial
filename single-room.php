<?php
/**
 * Single Room / Suite.
 *
 * @package Nakambe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();

	$capacity  = get_post_meta( get_the_ID(), 'nakambe_room_capacity', true );
	$size      = get_post_meta( get_the_ID(), 'nakambe_room_size_m2', true );
	$bed_type  = get_post_meta( get_the_ID(), 'nakambe_room_bed_type', true );
	$amenities = get_post_meta( get_the_ID(), 'nakambe_room_amenities', true );
	$amenities = $amenities ? array_map( 'trim', explode( ',', $amenities ) ) : array();
	?>

	<article <?php post_class( 'max-w-[var(--container-max)] mx-auto px-5 md:px-8 py-12 md:py-20' ); ?>>
		<div class="grid gap-12 lg:grid-cols-3">
			<div class="lg:col-span-2">
				<?php if ( has_post_thumbnail() ) : ?>
					<div class="rounded-[var(--radius-lg)] overflow-hidden aspect-[16/10] mb-8 bg-[color:var(--color-sand)]">
						<?php the_post_thumbnail( 'nakambe-wide', array( 'class' => 'w-full h-full object-cover', 'loading' => 'eager' ) ); ?>
					</div>
				<?php endif; ?>

				<h1 class="font-display text-3xl md:text-4xl mb-4"><?php the_title(); ?></h1>
				<div class="prose max-w-none text-black/70">
					<?php the_content(); ?>
				</div>

				<?php if ( $amenities ) : ?>
					<div class="mt-10">
						<p class="uppercase text-xs tracking-[0.2em] text-[color:var(--color-terracotta)] mb-4"><?php esc_html_e( 'Amenities', 'nakambe-hotel' ); ?></p>
						<ul class="grid grid-cols-2 sm:grid-cols-3 gap-3 text-sm">
							<?php foreach ( $amenities as $amenity ) : ?>
								<li class="flex items-center gap-2">
									<span class="w-1.5 h-1.5 rounded-full bg-[color:var(--color-gold)]"></span>
									<?php echo esc_html( $amenity ); ?>
								</li>
							<?php endforeach; ?>
						</ul>
					</div>
				<?php endif; ?>
			</div>

			<aside class="lg:col-span-1">
				<div class="rounded-[var(--radius-lg)] border border-black/10 p-6 sticky top-28">
					<p class="font-display text-2xl mb-1"><?php echo esc_html( nakambe_room_price_label( get_the_ID() ) ); ?></p>
					<ul class="text-sm text-black/60 space-y-1 mb-6">
						<?php if ( $capacity ) : ?><li><?php echo esc_html( sprintf( _n( '%d guest max', '%d guests max', (int) $capacity, 'nakambe-hotel' ), (int) $capacity ) ); ?></li><?php endif; ?>
						<?php if ( $size ) : ?><li><?php echo esc_html( sprintf( __( '%s m² room size', 'nakambe-hotel' ), $size ) ); ?></li><?php endif; ?>
						<?php if ( $bed_type ) : ?><li><?php echo esc_html( $bed_type ); ?></li><?php endif; ?>
					</ul>

					<?php nakambe_render_booking_widget( array( 'context' => 'room', 'room_id' => get_the_ID() ) ); ?>
				</div>
			</aside>
		</div>
	</article>

	<?php
endwhile;

get_footer();
