<?php
/**
 * Fallback template.
 *
 * @package Nakambe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<div class="max-w-[var(--container-max)] mx-auto px-5 md:px-8 py-16">
	<?php if ( have_posts() ) : ?>
		<div class="grid gap-10 md:grid-cols-2 lg:grid-cols-3">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article <?php post_class( 'group' ); ?>>
					<a href="<?php the_permalink(); ?>" class="block">
						<?php if ( has_post_thumbnail() ) : ?>
							<div class="overflow-hidden rounded-[var(--radius-lg)] mb-4 aspect-[4/5]">
								<?php the_post_thumbnail( 'nakambe-card', array( 'class' => 'w-full h-full object-cover group-hover:scale-105 transition-transform duration-500' ) ); ?>
							</div>
						<?php endif; ?>
						<h2 class="font-display text-xl mb-2"><?php the_title(); ?></h2>
					</a>
					<div class="text-sm text-black/70"><?php the_excerpt(); ?></div>
				</article>
				<?php
			endwhile;
			?>
		</div>
		<div class="mt-12"><?php the_posts_pagination(); ?></div>
	<?php else : ?>
		<p><?php esc_html_e( 'Nothing found.', 'nakambe-hotel' ); ?></p>
	<?php endif; ?>
</div>

<?php
get_footer();
