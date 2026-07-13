// Event Cost Simulator. Pricing config is localized from PHP as
// `nakambeEventPricing` (see inc/enqueue.php + inc/event-cost-simulator.php)
// so the numbers here always match the server's authoritative calculation —
// this file only mirrors the formula for an instant, no-network estimate as
// the guest edits the form. The actual "Hold Date" submission is re-priced
// server-side, so a tampered client payload can't under-quote.

function formatCurrency( amount, currency ) {
	return `${ Math.round( amount ).toLocaleString( 'fr-FR' ) } ${ currency }`;
}

function computeEstimate( config, formData ) {
	const eventType = config.eventTypes.find( ( t ) => t.slug === formData.eventType );
	const catering = config.catering.find( ( c ) => c.slug === formData.catering );
	if ( ! eventType || ! catering ) {
		return null;
	}

	const guestCount = formData.guestCount;
	const hallFee = eventType.baseFee + eventType.perGuest * guestCount;
	const cateringFee = catering.perGuest * guestCount;

	const addons = config.avAddons.filter( ( a ) => formData.addons.includes( a.slug ) );
	const addonsFee = addons.reduce( ( sum, a ) => sum + a.flatFee, 0 );

	return {
		eventType,
		catering,
		guestCount,
		hallFee,
		cateringFee,
		addons,
		addonsFee,
		total: hallFee + cateringFee + addonsFee,
	};
}

function readForm( form, config ) {
	const data = new FormData( form );
	return {
		eventType: data.get( 'event_type' ) || '',
		catering: data.get( 'catering' ) || '',
		guestCount: Math.min( config.maxGuests, Math.max( config.minGuests, parseInt( data.get( 'guest_count' ), 10 ) || config.minGuests ) ),
		addons: data.getAll( 'addons' ),
	};
}

function renderBreakdown( estimate, config, linesEl, totalEl ) {
	if ( ! estimate ) {
		linesEl.innerHTML = '';
		totalEl.textContent = '—';
		return;
	}

	const rows = [
		[ `${ estimate.eventType.label } — ${ estimate.guestCount } guests`, estimate.hallFee ],
		[ estimate.catering.label, estimate.cateringFee ],
		...estimate.addons.map( ( a ) => [ a.label, a.fee ] ),
	];

	linesEl.innerHTML = rows
		.map(
			( [ label, fee ] ) => `
			<div class="flex items-center justify-between gap-4">
				<dt class="text-white/70">${ label }</dt>
				<dd class="tabular-nums">${ formatCurrency( fee, config.currency ) }</dd>
			</div>`
		)
		.join( '' );

	totalEl.textContent = formatCurrency( estimate.total, config.currency );
}

async function submitHold( config, payload ) {
	const response = await fetch( config.restHoldUrl, {
		method: 'POST',
		headers: {
			'Content-Type': 'application/json',
			'X-WP-Nonce': config.restNonce,
		},
		body: JSON.stringify( payload ),
	} );

	const body = await response.json();
	if ( ! response.ok ) {
		throw new Error( body.message || 'Request failed' );
	}
	return body;
}

function initEventSimulator() {
	const root = document.getElementById( 'nakambe-event-simulator' );
	const config = window.nakambeEventPricing;
	if ( ! root || ! config ) {
		return;
	}

	const form = document.getElementById( 'event-simulator-form' );
	const guestInput = document.getElementById( 'guest_count' );
	const guestOutput = document.getElementById( 'guest_count_output' );
	const linesEl = document.getElementById( 'breakdown-lines' );
	const totalEl = document.getElementById( 'breakdown-total' );

	let currentEstimate = null;

	function recalc() {
		const formData = readForm( form, config );
		guestOutput.textContent = formData.guestCount;
		currentEstimate = computeEstimate( config, formData );
		renderBreakdown( currentEstimate, config, linesEl, totalEl );
	}

	form.addEventListener( 'input', recalc );
	form.addEventListener( 'change', recalc );
	recalc();

	// Hold Date dialog
	const dialog = document.getElementById( 'hold-date-dialog' );
	const trigger = document.getElementById( 'hold-date-trigger' );
	const closeBtn = document.getElementById( 'hold-date-close' );
	const holdForm = document.getElementById( 'hold-date-form' );
	const statusEl = document.getElementById( 'hold-date-status' );

	function openDialog() {
		dialog.classList.remove( 'hidden' );
		dialog.classList.add( 'flex' );
	}
	function closeDialog() {
		dialog.classList.add( 'hidden' );
		dialog.classList.remove( 'flex' );
	}

	trigger?.addEventListener( 'click', openDialog );
	closeBtn?.addEventListener( 'click', closeDialog );
	dialog?.addEventListener( 'click', ( e ) => {
		if ( e.target === dialog ) {
			closeDialog();
		}
	} );

	holdForm?.addEventListener( 'submit', async ( e ) => {
		e.preventDefault();
		if ( ! currentEstimate ) {
			return;
		}

		const contact = new FormData( holdForm );
		const formData = readForm( form, config );
		statusEl.textContent = '';

		try {
			await submitHold( config, {
				event_type: formData.eventType,
				catering: formData.catering,
				guest_count: formData.guestCount,
				addons: formData.addons,
				name: contact.get( 'name' ),
				email: contact.get( 'email' ),
				phone: contact.get( 'phone' ),
				preferred_date: contact.get( 'preferred_date' ),
			} );
			statusEl.textContent = config.i18n?.holdSuccess || 'Thank you — our events team will confirm your hold shortly.';
			holdForm.reset();
		} catch ( err ) {
			statusEl.textContent = err.message || config.i18n?.holdError || 'Something went wrong. Please try again.';
		}
	} );
}

initEventSimulator();
