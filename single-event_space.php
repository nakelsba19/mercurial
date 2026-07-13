<?php
/**
 * Single Event Space.
 *
 * @package Nakambe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	$capacity = (int) get_post_meta( get_the_ID(), 'nakambe_space_capacity', true );
	?>
	<article <?php post_class( 'max-w-[var(--container-max)] mx-auto px-5 md:px-8 py-12 md:py-20' ); ?>>
		<?php if ( has_post_thumbnail() ) : ?>
			<div class="rounded-[var(--radius-lg)] overflow-hidden aspect-[16/9] mb-8 bg-[color:var(--color-foliage)]">
				<?php the_post_thumbnail( 'nakambe-wide', array( 'class' => 'w-full h-full object-cover' ) ); ?>
			</div>
		<?php endif; ?>

		<h1 class="font-display text-3xl md:text-4xl mb-4"><?php the_title(); ?></h1>
		<?php if ( $capacity ) : ?>
			<p class="text-sm text-black/60 mb-6"><?php echo esc_html( sprintf( __( 'Up to %d guests', 'nakambe-hotel' ), $capacity ) ); ?></p>
		<?php endif; ?>

		<div class="prose max-w-2xl text-black/70 mb-10">
			<?php the_content(); ?>
		</div>

		<a href="<?php echo esc_url( home_url( '/events/' ) ); ?>" class="inline-flex items-center justify-center gap-2 rounded-full bg-[color:var(--color-ink)] text-[color:var(--color-cream)] px-7 py-3 text-sm font-semibold tracking-wide hover:bg-[color:var(--color-terracotta)] transition-colors duration-200">
			<?php esc_html_e( 'Estimate Your Event Cost', 'nakambe-hotel' ); ?>
		</a>
	</article>
	<?php
endwhile;

get_footer();
