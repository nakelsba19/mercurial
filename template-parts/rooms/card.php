<?php
/**
 * Single room card, used in the homepage teaser and the archive grid.
 * Expects to run inside The Loop.
 *
 * @package Nakambe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$capacity  = (int) get_post_meta( get_the_ID(), 'nakambe_room_capacity', true );
$size      = get_post_meta( get_the_ID(), 'nakambe_room_size_m2', true );
$room_type = get_the_terms( get_the_ID(), 'room_type' );
$type_slug = ( $room_type && ! is_wp_error( $room_type ) ) ? $room_type[0]->slug : '';
?>
<article
	class="nakambe-room-card group"
	<?php if ( $type_slug ) : ?>data-room-type="<?php echo esc_attr( $type_slug ); ?>"<?php endif; ?>
	<?php if ( $capacity ) : ?>data-room-capacity="<?php echo esc_attr( $capacity ); ?>"<?php endif; ?>
>
	<a href="<?php the_permalink(); ?>" class="block">
		<div class="overflow-hidden rounded-[var(--radius-lg)] mb-4 aspect-[4/5] bg-[color:var(--color-sand)]">
			<?php if ( has_post_thumbnail() ) : ?>
				<?php the_post_thumbnail( 'nakambe-card', array(
					'class'   => 'w-full h-full object-cover group-hover:scale-105 transition-transform duration-500',
					'loading' => 'lazy',
				) ); ?>
			<?php endif; ?>
		</div>
		<div class="flex items-start justify-between gap-4">
			<div>
				<?php if ( $room_type && ! is_wp_error( $room_type ) ) : ?>
					<p class="text-xs uppercase tracking-[0.15em] text-[color:var(--color-terracotta)] mb-1">
						<?php echo esc_html( $room_type[0]->name ); ?>
					</p>
				<?php endif; ?>
				<h3 class="font-display text-xl mb-1"><?php the_title(); ?></h3>
				<p class="text-sm text-black/60">
					<?php echo esc_html( nakambe_room_price_label( get_the_ID() ) ); ?>
				</p>
			</div>
			<?php if ( $capacity ) : ?>
				<span class="text-xs text-black/50 whitespace-nowrap pt-1">
					<?php
					printf(
						/* translators: %d: number of guests */
						esc_html( _n( '%d guest', '%d guests', $capacity, 'nakambe-hotel' ) ),
						(int) $capacity
					);
					?>
				</span>
			<?php endif; ?>
		</div>
	</a>
</article>
