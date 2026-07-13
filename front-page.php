<?php
/**
 * Editorial homepage: hero, room teaser grid, events teaser, culture
 * strip, and a closing booking CTA.
 *
 * @package Nakambe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<!-- Hero -->
<section class="relative h-[92vh] min-h-[560px] flex items-end bg-[color:var(--color-ink)]">
	<div class="absolute inset-0">
		<?php
		$hero_id = get_theme_mod( 'nakambe_hero_image' );
		if ( $hero_id ) {
			echo wp_get_attachment_image( $hero_id, 'nakambe-hero', false, array(
				'class'   => 'w-full h-full object-cover',
				'loading' => 'eager',
				'fetchpriority' => 'high',
			) );
		}
		?>
		<div class="absolute inset-0 bg-gradient-to-t from-[color:var(--color-ink)]/80 via-[color:var(--color-ink)]/10 to-transparent"></div>
	</div>

	<div class="relative max-w-[var(--container-max)] mx-auto px-5 md:px-8 pb-16 md:pb-24 text-[color:var(--color-cream)]">
		<p class="uppercase tracking-[0.25em] text-xs md:text-sm text-[color:var(--color-gold)] mb-4">
			<?php esc_html_e( 'A Boutique Address in Ouagadougou', 'nakambe-hotel' ); ?>
		</p>
		<h1 class="font-display text-4xl md:text-6xl lg:text-7xl max-w-3xl mb-8">
			<?php bloginfo( 'name' ); ?>
		</h1>
		<div class="flex flex-wrap gap-4">
			<?php nakambe_cta_button( __( 'Check Availability', 'nakambe-hotel' ), 'hero' ); ?>
			<a href="#rooms" class="inline-flex items-center gap-2 text-sm font-medium border-b border-[color:var(--color-gold)] pb-1">
				<?php esc_html_e( 'Explore Suites', 'nakambe-hotel' ); ?>
			</a>
		</div>
	</div>
</section>

<!-- Rooms teaser -->
<section id="rooms" class="max-w-[var(--container-max)] mx-auto px-5 md:px-8 py-20 md:py-28">
	<?php nakambe_section_heading( __( 'Rooms & Suites', 'nakambe-hotel' ), __( 'Rest, restored', 'nakambe-hotel' ) ); ?>

	<div class="grid gap-8 md:grid-cols-3">
		<?php
		$rooms = new WP_Query( array(
			'post_type'      => 'room',
			'posts_per_page' => 3,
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
			<p class="text-sm text-black/60 col-span-3"><?php esc_html_e( 'Rooms will appear here once added.', 'nakambe-hotel' ); ?></p>
			<?php
		endif;
		?>
	</div>

	<div class="mt-12 text-center">
		<a href="<?php echo esc_url( get_post_type_archive_link( 'room' ) ); ?>" class="text-sm font-semibold border-b border-[color:var(--color-terracotta)] pb-1">
			<?php esc_html_e( 'View All Rooms & Suites', 'nakambe-hotel' ); ?>
		</a>
	</div>
</section>

<!-- Culture strip -->
<section class="bg-[color:var(--color-sand)]">
	<div class="max-w-[var(--container-max)] mx-auto px-5 md:px-8 py-20 md:py-28 grid gap-12 md:grid-cols-2 items-center">
		<div>
			<p class="uppercase tracking-[0.2em] text-xs font-semibold text-[color:var(--color-terracotta)] mb-3">
				<?php esc_html_e( 'Rooted in the Sahel', 'nakambe-hotel' ); ?>
			</p>
			<h2 class="font-display text-3xl md:text-4xl mb-6"><?php esc_html_e( 'Warm hospitality, Burkinabè craft', 'nakambe-hotel' ); ?></h2>
			<p class="text-black/70 max-w-lg mb-8">
				<?php esc_html_e( 'Every detail, from woven textiles to bronze fixtures, is sourced and crafted to reflect the artistry of Burkina Faso — a welcome designed for the international traveler and the local VIP guest alike.', 'nakambe-hotel' ); ?>
			</p>
			<?php nakambe_cta_button( __( 'Discover the Hotel', 'nakambe-hotel' ), 'culture', 'bg-[color:var(--color-terracotta)]' ); ?>
		</div>
		<div class="aspect-[4/3] rounded-[var(--radius-lg)] overflow-hidden bg-[color:var(--color-bronze)]"></div>
	</div>
</section>

<!-- Events teaser -->
<section id="events" class="max-w-[var(--container-max)] mx-auto px-5 md:px-8 py-20 md:py-28">
	<?php nakambe_section_heading( __( 'Weddings, Galas & Corporate Events', 'nakambe-hotel' ), __( 'Host it in style', 'nakambe-hotel' ) ); ?>

	<div class="grid gap-8 md:grid-cols-2 items-start">
		<div>
			<p class="text-black/70 max-w-md mb-6">
				<?php esc_html_e( 'Get an instant estimate for your wedding, seminar or gala — guest count, catering and AV, priced in real time.', 'nakambe-hotel' ); ?>
			</p>
			<a href="<?php echo esc_url( home_url( '/events/' ) ); ?>" class="inline-flex items-center justify-center gap-2 rounded-full border border-[color:var(--color-ink)] px-7 py-3 text-sm font-semibold tracking-wide hover:bg-[color:var(--color-ink)] hover:text-[color:var(--color-cream)] transition-colors duration-200">
				<?php esc_html_e( 'Estimate Your Event', 'nakambe-hotel' ); ?>
			</a>
		</div>
		<div class="grid grid-cols-3 gap-4">
			<?php
			$spaces = new WP_Query( array(
				'post_type'      => 'event_space',
				'posts_per_page' => 3,
			) );
			if ( $spaces->have_posts() ) :
				while ( $spaces->have_posts() ) :
					$spaces->the_post();
					?>
					<div class="aspect-square rounded-[var(--radius-lg)] overflow-hidden">
						<?php if ( has_post_thumbnail() ) : ?>
							<?php the_post_thumbnail( 'nakambe-card', array( 'class' => 'w-full h-full object-cover' ) ); ?>
						<?php else : ?>
							<div class="w-full h-full bg-[color:var(--color-foliage)]"></div>
						<?php endif; ?>
					</div>
					<?php
				endwhile;
				wp_reset_postdata();
			endif;
			?>
		</div>
	</div>
</section>

<!-- Booking -->
<section class="bg-[color:var(--color-sand)]">
	<div class="max-w-[var(--container-max)] mx-auto px-5 md:px-8 py-20 md:py-28 max-w-md">
		<?php nakambe_section_heading( __( 'Reserve', 'nakambe-hotel' ), __( 'Check Availability', 'nakambe-hotel' ) ); ?>
		<?php nakambe_render_booking_widget( array( 'context' => 'home' ) ); ?>
	</div>
</section>

<?php
get_footer();
