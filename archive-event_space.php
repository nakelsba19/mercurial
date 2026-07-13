<?php
/**
 * Event Space archive.
 *
 * @package Nakambe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<section class="max-w-[var(--container-max)] mx-auto px-5 md:px-8 py-16 md:py-24">
	<?php nakambe_section_heading( __( 'Event Spaces', 'nakambe-hotel' ), __( 'Weddings, Galas & Corporate Events', 'nakambe-hotel' ) ); ?>

	<div class="grid gap-8 md:grid-cols-3">
		<?php
		if ( have_posts() ) :
			while ( have_posts() ) :
				the_post();
				$capacity = (int) get_post_meta( get_the_ID(), 'nakambe_space_capacity', true );
				?>
				<article class="group">
					<a href="<?php the_permalink(); ?>" class="block">
						<div class="overflow-hidden rounded-[var(--radius-lg)] mb-4 aspect-[4/5] bg-[color:var(--color-foliage)]">
							<?php if ( has_post_thumbnail() ) : ?>
								<?php the_post_thumbnail( 'nakambe-card', array( 'class' => 'w-full h-full object-cover group-hover:scale-105 transition-transform duration-500', 'loading' => 'lazy' ) ); ?>
							<?php endif; ?>
						</div>
						<h3 class="font-display text-xl mb-1"><?php the_title(); ?></h3>
						<?php if ( $capacity ) : ?>
							<p class="text-sm text-black/60"><?php echo esc_html( sprintf( __( 'Up to %d guests', 'nakambe-hotel' ), $capacity ) ); ?></p>
						<?php endif; ?>
					</a>
				</article>
				<?php
			endwhile;
		else :
			?>
			<p class="text-sm text-black/60 col-span-3"><?php esc_html_e( 'Event spaces will appear here once added.', 'nakambe-hotel' ); ?></p>
			<?php
		endif;
		?>
	</div>

	<div class="mt-14 text-center">
		<a href="<?php echo esc_url( home_url( '/events/' ) ); ?>" class="inline-flex items-center justify-center gap-2 rounded-full bg-[color:var(--color-ink)] text-[color:var(--color-cream)] px-7 py-3 text-sm font-semibold tracking-wide hover:bg-[color:var(--color-terracotta)] transition-colors duration-200">
			<?php esc_html_e( 'Estimate Your Event Cost', 'nakambe-hotel' ); ?>
		</a>
	</div>
</section>

<?php
get_footer();
