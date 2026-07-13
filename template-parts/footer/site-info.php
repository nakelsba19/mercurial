<?php
/**
 * Footer content: contact, nav, socials, credit line.
 *
 * @package Nakambe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="max-w-[var(--container-max)] mx-auto px-5 md:px-8 py-16 grid gap-12 md:grid-cols-4">
	<div class="md:col-span-2">
		<p class="font-display text-2xl mb-4"><?php bloginfo( 'name' ); ?></p>
		<p class="text-sm text-[color:var(--color-sand)] max-w-sm">
			<?php bloginfo( 'description' ); ?>
		</p>
	</div>

	<div>
		<p class="uppercase text-xs tracking-[0.2em] text-[color:var(--color-gold)] mb-4"><?php esc_html_e( 'Contact', 'nakambe-hotel' ); ?></p>
		<ul class="space-y-2 text-sm">
			<li><?php echo esc_html( nakambe_get_option( 'nakambe_address' ) ); ?></li>
			<li><a href="tel:<?php echo esc_attr( preg_replace( '/\s+/', '', nakambe_get_option( 'nakambe_phone' ) ) ); ?>"><?php echo esc_html( nakambe_get_option( 'nakambe_phone' ) ); ?></a></li>
			<li><a href="mailto:<?php echo esc_attr( nakambe_get_option( 'nakambe_email' ) ); ?>"><?php echo esc_html( nakambe_get_option( 'nakambe_email' ) ); ?></a></li>
		</ul>
	</div>

	<div>
		<p class="uppercase text-xs tracking-[0.2em] text-[color:var(--color-gold)] mb-4"><?php esc_html_e( 'Explore', 'nakambe-hotel' ); ?></p>
		<?php
		wp_nav_menu( array(
			'theme_location' => 'footer',
			'container'      => false,
			'items_wrap'     => '<ul class="space-y-2 text-sm">%3$s</ul>',
			'fallback_cb'    => false,
		) );
		?>
	</div>
</div>

<div class="border-t border-white/10">
	<div class="max-w-[var(--container-max)] mx-auto px-5 md:px-8 py-6 flex flex-col md:flex-row justify-between gap-2 text-xs text-[color:var(--color-sand)]">
		<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'All rights reserved.', 'nakambe-hotel' ); ?></p>
		<p><?php esc_html_e( 'Ouagadougou, Burkina Faso', 'nakambe-hotel' ); ?></p>
	</div>
</div>
