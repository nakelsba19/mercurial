<?php
/**
 * Small render helpers shared across templates.
 *
 * @package Nakambe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Wrapper around get_theme_mod() with our defaults centralised, so
 * templates never hardcode a fallback string.
 */
function nakambe_get_option( $key, $default = '' ) {
	$defaults = array(
		'nakambe_phone'           => '+226 00 00 00 00',
		'nakambe_email'           => 'reservations@example.com',
		'nakambe_address'         => 'Ouagadougou, Burkina Faso',
		'nakambe_whatsapp'        => '',
		'nakambe_booking_provider'=> '',
		'nakambe_booking_url'     => '',
	);

	return get_theme_mod( $key, $default ?: ( $defaults[ $key ] ?? '' ) );
}

/**
 * Renders an inline SVG icon from assets/images/icons/{name}.svg.
 * Inline (not <img>) so icons inherit currentColor without extra requests.
 */
function nakambe_icon( $name, $class = 'w-5 h-5' ) {
	$path = NAKAMBE_DIR . '/assets/images/icons/' . sanitize_file_name( $name ) . '.svg';
	if ( ! file_exists( $path ) ) {
		return;
	}
	$svg = file_get_contents( $path );
	$svg = str_replace( '<svg ', '<svg class="' . esc_attr( $class ) . '" aria-hidden="true" focusable="false" ', $svg );
	echo $svg; // phpcs:ignore WordPress.Security.EscapeOutput -- trusted local SVG source, not user input.
}

/**
 * Consistent editorial section heading used across the site.
 */
function nakambe_section_heading( $eyebrow, $title, $align = 'left' ) {
	$align_class = 'center' === $align ? 'text-center mx-auto' : 'text-left';
	?>
	<div class="max-w-2xl <?php echo esc_attr( $align_class ); ?> mb-10 md:mb-14">
		<?php if ( $eyebrow ) : ?>
			<p class="uppercase tracking-[0.2em] text-xs font-semibold text-[color:var(--color-terracotta)] mb-3">
				<?php echo esc_html( $eyebrow ); ?>
			</p>
		<?php endif; ?>
		<h2 class="font-display text-3xl md:text-4xl lg:text-5xl text-[color:var(--color-ink)]">
			<?php echo esc_html( $title ); ?>
		</h2>
	</div>
	<?php
}

/**
 * Renders the primary "book / hold date" CTA. Delegates to the booking
 * abstraction layer so this markup never needs to know which provider,
 * if any, is wired up — see inc/booking-integration.php.
 */
function nakambe_cta_button( $label, $context = 'general', $classes = '' ) {
	$url = nakambe_get_booking_url( $context );
	printf(
		'<a href="%1$s" class="inline-flex items-center justify-center gap-2 rounded-full bg-[color:var(--color-ink)] text-[color:var(--color-cream)] px-7 py-3 text-sm font-semibold tracking-wide hover:bg-[color:var(--color-terracotta)] transition-colors duration-200 %2$s">%3$s</a>',
		esc_url( $url ),
		esc_attr( $classes ),
		esc_html( $label )
	);
}
