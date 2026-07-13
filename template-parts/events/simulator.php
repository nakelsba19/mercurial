<?php
/**
 * Event Cost Simulator markup. All pricing logic lives in
 * inc/event-cost-simulator.php and assets/src/js/event-simulator.js — this
 * template only renders the config into inputs.
 *
 * @package Nakambe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$config = nakambe_get_event_pricing_config();
?>
<div id="nakambe-event-simulator" class="nakambe-simulator grid gap-10 lg:grid-cols-5 lg:gap-14" data-min-guests="<?php echo esc_attr( $config['minGuests'] ); ?>" data-max-guests="<?php echo esc_attr( $config['maxGuests'] ); ?>">
	<form id="event-simulator-form" class="lg:col-span-3 space-y-10" novalidate>

		<fieldset>
			<legend class="uppercase text-xs tracking-[0.2em] text-[color:var(--color-terracotta)] mb-4"><?php esc_html_e( '1. Event Type', 'nakambe-hotel' ); ?></legend>
			<div class="grid grid-cols-3 gap-3">
				<?php foreach ( $config['eventTypes'] as $i => $type ) : ?>
					<label class="simulator-option">
						<input type="radio" name="event_type" value="<?php echo esc_attr( $type['slug'] ); ?>" <?php checked( 0 === $i ); ?> class="sr-only peer">
						<span class="block rounded-[var(--radius-lg)] border border-black/10 px-4 py-4 text-center text-sm font-medium peer-checked:border-[color:var(--color-terracotta)] peer-checked:bg-[color:var(--color-sand)] cursor-pointer transition-colors">
							<?php echo esc_html( $type['label'] ); ?>
						</span>
					</label>
				<?php endforeach; ?>
			</div>
		</fieldset>

		<fieldset>
			<legend class="uppercase text-xs tracking-[0.2em] text-[color:var(--color-terracotta)] mb-4"><?php esc_html_e( '2. Number of Guests', 'nakambe-hotel' ); ?></legend>
			<div class="flex items-center gap-4">
				<input type="range" id="guest_count" name="guest_count" min="<?php echo esc_attr( $config['minGuests'] ); ?>" max="<?php echo esc_attr( $config['maxGuests'] ); ?>" step="5" value="<?php echo esc_attr( $config['minGuests'] ); ?>" class="flex-1">
				<output for="guest_count" id="guest_count_output" class="font-display text-2xl w-16 text-right"><?php echo esc_html( $config['minGuests'] ); ?></output>
			</div>
		</fieldset>

		<fieldset>
			<legend class="uppercase text-xs tracking-[0.2em] text-[color:var(--color-terracotta)] mb-4"><?php esc_html_e( '3. Catering', 'nakambe-hotel' ); ?></legend>
			<div class="grid sm:grid-cols-2 gap-3">
				<?php foreach ( $config['catering'] as $i => $tier ) : ?>
					<label class="simulator-option">
						<input type="radio" name="catering" value="<?php echo esc_attr( $tier['slug'] ); ?>" <?php checked( 0 === $i ); ?> class="sr-only peer">
						<span class="block rounded-[var(--radius-lg)] border border-black/10 px-4 py-3 text-sm peer-checked:border-[color:var(--color-terracotta)] peer-checked:bg-[color:var(--color-sand)] cursor-pointer transition-colors">
							<?php echo esc_html( $tier['label'] ); ?>
						</span>
					</label>
				<?php endforeach; ?>
			</div>
		</fieldset>

		<fieldset>
			<legend class="uppercase text-xs tracking-[0.2em] text-[color:var(--color-terracotta)] mb-4"><?php esc_html_e( '4. Audio / Visual Add-ons', 'nakambe-hotel' ); ?></legend>
			<div class="grid sm:grid-cols-2 gap-3">
				<?php foreach ( $config['avAddons'] as $addon ) : ?>
					<label class="simulator-option">
						<input type="checkbox" name="addons" value="<?php echo esc_attr( $addon['slug'] ); ?>" class="sr-only peer">
						<span class="block rounded-[var(--radius-lg)] border border-black/10 px-4 py-3 text-sm peer-checked:border-[color:var(--color-terracotta)] peer-checked:bg-[color:var(--color-sand)] cursor-pointer transition-colors">
							<?php echo esc_html( $addon['label'] ); ?>
						</span>
					</label>
				<?php endforeach; ?>
			</div>
		</fieldset>
	</form>

	<aside class="lg:col-span-2">
		<div id="event-simulator-breakdown" class="rounded-[var(--radius-lg)] bg-[color:var(--color-ink)] text-[color:var(--color-cream)] p-8 sticky top-28">
			<p class="uppercase text-xs tracking-[0.2em] text-[color:var(--color-gold)] mb-6"><?php esc_html_e( 'Estimated Breakdown', 'nakambe-hotel' ); ?></p>

			<dl class="space-y-3 text-sm mb-6" id="breakdown-lines"></dl>

			<div class="flex items-baseline justify-between border-t border-white/15 pt-4 mb-8">
				<span class="text-sm"><?php esc_html_e( 'Estimated Total', 'nakambe-hotel' ); ?></span>
				<span class="font-display text-3xl" id="breakdown-total">—</span>
			</div>

			<button type="button" id="hold-date-trigger" class="w-full rounded-full bg-[color:var(--color-gold)] text-[color:var(--color-ink)] px-6 py-3 text-sm font-semibold tracking-wide hover:opacity-90 transition-opacity">
				<?php esc_html_e( 'Hold This Date', 'nakambe-hotel' ); ?>
			</button>
			<p class="text-xs text-white/60 mt-3"><?php esc_html_e( 'This is an estimate. Our events team will confirm final pricing and availability.', 'nakambe-hotel' ); ?></p>
		</div>

		<div id="hold-date-dialog" class="hidden fixed inset-0 z-50 items-center justify-center bg-black/50 p-4">
			<div class="bg-white text-[color:var(--color-ink)] rounded-[var(--radius-lg)] p-8 max-w-md w-full relative">
				<button type="button" id="hold-date-close" class="absolute top-4 right-4 text-sm" aria-label="<?php esc_attr_e( 'Close', 'nakambe-hotel' ); ?>">&times;</button>
				<h3 class="font-display text-2xl mb-6"><?php esc_html_e( 'Hold Your Date', 'nakambe-hotel' ); ?></h3>
				<form id="hold-date-form" class="space-y-4">
					<input type="text" name="name" required placeholder="<?php esc_attr_e( 'Full name', 'nakambe-hotel' ); ?>" class="w-full border rounded-lg px-4 py-2.5 text-sm">
					<input type="email" name="email" required placeholder="<?php esc_attr_e( 'Email', 'nakambe-hotel' ); ?>" class="w-full border rounded-lg px-4 py-2.5 text-sm">
					<input type="tel" name="phone" placeholder="<?php esc_attr_e( 'Phone / WhatsApp', 'nakambe-hotel' ); ?>" class="w-full border rounded-lg px-4 py-2.5 text-sm">
					<input type="date" name="preferred_date" class="w-full border rounded-lg px-4 py-2.5 text-sm">
					<button type="submit" class="w-full rounded-full bg-[color:var(--color-ink)] text-[color:var(--color-cream)] px-6 py-3 text-sm font-semibold">
						<?php esc_html_e( 'Submit Request', 'nakambe-hotel' ); ?>
					</button>
					<p id="hold-date-status" class="text-sm" role="status"></p>
				</form>
			</div>
		</div>
	</aside>
</div>
