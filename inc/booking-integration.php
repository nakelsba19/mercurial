<?php
/**
 * Booking integration abstraction layer.
 *
 * The theme never talks to a specific booking system directly. Every CTA
 * and widget in the templates calls through nakambe_get_booking_url() or
 * nakambe_render_booking_widget(), which resolve against whatever provider
 * is configured in Customizer > Hotel Settings > Booking Integration:
 *
 *   - "none"   → falls back to a call/WhatsApp/email "contact to book" CTA
 *   - "iframe" → embeds nakambe_booking_url as a responsive iframe widget
 *   - "link"   → CTAs become an outbound link to nakambe_booking_url
 *
 * To wire up a real engine (e.g. a channel manager or booking plugin),
 * either configure the URL in Customizer, or hook the filters below from
 * a plugin/child theme for anything more custom (per-room deep links,
 * a JS-driven widget, an API-backed availability check, etc.):
 *
 *   add_filter( 'nakambe_cta_url', function( $url, $context, $args ) { ... }, 10, 3 );
 *   add_filter( 'nakambe_booking_provider', function( $provider ) { ... } );
 *
 * @package Nakambe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function nakambe_booking_provider() {
	return apply_filters( 'nakambe_booking_provider', nakambe_get_option( 'nakambe_booking_provider', 'none' ) );
}

/**
 * Resolves the URL a booking CTA should point to for a given context
 * ('header', 'hero', 'room', 'events', ...) and optional args (e.g.
 * room_id). Always filterable so a real integration can build a deep link
 * (e.g. append dates/room id) without touching template markup.
 */
/**
 * Public entry point templates call to get a booking CTA's href. Runs the
 * 'nakambe_cta_url' filter starting from a '#booking' fallback, so both
 * our own resolver below and any third-party integration hooked at a
 * higher priority get a say.
 */
function nakambe_get_booking_url( $context = 'general', array $args = array() ) {
	return apply_filters( 'nakambe_cta_url', '#booking', $context, $args );
}

/**
 * Default resolver: turns the configured provider + URL into an actual
 * href. A real integration can override this outcome entirely by hooking
 * 'nakambe_cta_url' at a priority greater than 10.
 */
function nakambe_resolve_booking_url( $url, $context = 'general', $args = array() ) {
	$provider = nakambe_booking_provider();
	$base_url = nakambe_get_option( 'nakambe_booking_url', '' );

	if ( in_array( $provider, array( 'iframe', 'link' ), true ) && $base_url ) {
		return $base_url;
	}

	// No provider configured, or no URL set: send guests to the on-page
	// contact/booking section rather than a dead link.
	return $url;
}
add_filter( 'nakambe_cta_url', 'nakambe_resolve_booking_url', 10, 3 );

/**
 * Renders the booking widget/CTA block used in sidebars (single-room.php)
 * and anywhere else via the [nakambe_booking_widget] shortcode.
 *
 * @param array $args {
 *     @type string $context e.g. 'room', 'events', 'general'.
 *     @type int    $room_id Optional room post ID for deep-linking.
 * }
 */
function nakambe_render_booking_widget( array $args = array() ) {
	$args = wp_parse_args( $args, array(
		'context' => 'general',
		'room_id' => 0,
	) );

	do_action( 'nakambe_before_booking_widget', $args );

	$provider = nakambe_booking_provider();
	?>
	<div class="nakambe-booking-widget" id="booking">
		<?php if ( 'iframe' === $provider && nakambe_get_option( 'nakambe_booking_url', '' ) ) : ?>
			<div class="rounded-[var(--radius-lg)] overflow-hidden border border-black/10 aspect-[3/4]">
				<iframe
					src="<?php echo esc_url( nakambe_get_booking_url( $args['context'], $args ) ); ?>"
					title="<?php esc_attr_e( 'Book your stay', 'nakambe-hotel' ); ?>"
					class="w-full h-full"
					loading="lazy"
					referrerpolicy="no-referrer-when-downgrade"
				></iframe>
			</div>
		<?php elseif ( 'link' === $provider && nakambe_get_option( 'nakambe_booking_url', '' ) ) : ?>
			<a
				href="<?php echo esc_url( nakambe_get_booking_url( $args['context'], $args ) ); ?>"
				target="_blank"
				rel="noopener noreferrer"
				class="block w-full text-center rounded-full bg-[color:var(--color-ink)] text-[color:var(--color-cream)] px-6 py-3.5 text-sm font-semibold tracking-wide hover:bg-[color:var(--color-terracotta)] transition-colors"
			>
				<?php esc_html_e( 'Check Availability', 'nakambe-hotel' ); ?>
			</a>
		<?php else : ?>
			<div class="space-y-3">
				<a href="tel:<?php echo esc_attr( preg_replace( '/\s+/', '', nakambe_get_option( 'nakambe_phone' ) ) ); ?>" class="block w-full text-center rounded-full bg-[color:var(--color-ink)] text-[color:var(--color-cream)] px-6 py-3.5 text-sm font-semibold tracking-wide hover:bg-[color:var(--color-terracotta)] transition-colors">
					<?php esc_html_e( 'Call to Book', 'nakambe-hotel' ); ?> — <?php echo esc_html( nakambe_get_option( 'nakambe_phone' ) ); ?>
				</a>
				<?php if ( nakambe_get_option( 'nakambe_whatsapp' ) ) : ?>
					<a href="https://wa.me/<?php echo esc_attr( preg_replace( '/\D/', '', nakambe_get_option( 'nakambe_whatsapp' ) ) ); ?>" target="_blank" rel="noopener noreferrer" class="block w-full text-center rounded-full border border-[color:var(--color-ink)] px-6 py-3.5 text-sm font-semibold tracking-wide hover:bg-[color:var(--color-ink)] hover:text-[color:var(--color-cream)] transition-colors">
						<?php esc_html_e( 'WhatsApp Us', 'nakambe-hotel' ); ?>
					</a>
				<?php endif; ?>
				<a href="mailto:<?php echo esc_attr( nakambe_get_option( 'nakambe_email' ) ); ?>" class="block text-center text-xs text-black/50">
					<?php echo esc_html( nakambe_get_option( 'nakambe_email' ) ); ?>
				</a>
			</div>
		<?php endif; ?>
	</div>
	<?php

	do_action( 'nakambe_after_booking_widget', $args );
}

function nakambe_booking_widget_shortcode( $atts ) {
	$atts = shortcode_atts( array(
		'context' => 'general',
		'room_id' => 0,
	), $atts, 'nakambe_booking_widget' );

	ob_start();
	nakambe_render_booking_widget( $atts );
	return ob_get_clean();
}
add_shortcode( 'nakambe_booking_widget', 'nakambe_booking_widget_shortcode' );
