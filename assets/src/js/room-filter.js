// Client-side room grid filtering. No fetch, no reload — the full room
// list is already in the DOM (small dataset for a boutique hotel), so we
// just toggle visibility against data attributes rendered server-side.

function initRoomFilter() {
	const grid = document.getElementById( 'room-grid' );
	if ( ! grid ) {
		return;
	}

	const typeButtons = grid.querySelectorAll( '.room-filter-btn' );
	const capacitySelect = document.getElementById( 'room-filter-capacity' );
	const cards = grid.querySelectorAll( '.nakambe-room-card' );
	const empty = document.getElementById( 'room-grid-empty' );

	let activeType = 'all';

	function applyFilters() {
		const minCapacity = capacitySelect ? parseInt( capacitySelect.value, 10 ) || 0 : 0;
		let visibleCount = 0;

		cards.forEach( ( card ) => {
			const matchesType = activeType === 'all' || card.dataset.roomType === activeType;
			const capacity = parseInt( card.dataset.roomCapacity || '0', 10 );
			const matchesCapacity = capacity >= minCapacity;
			const isVisible = matchesType && matchesCapacity;

			card.classList.toggle( 'hidden', ! isVisible );
			if ( isVisible ) {
				visibleCount += 1;
			}
		} );

		if ( empty ) {
			empty.classList.toggle( 'hidden', visibleCount !== 0 );
		}
	}

	typeButtons.forEach( ( button ) => {
		button.addEventListener( 'click', () => {
			activeType = button.dataset.filterType;
			typeButtons.forEach( ( b ) => b.classList.toggle( 'is-active', b === button ) );
			applyFilters();
		} );
	} );

	if ( capacitySelect ) {
		capacitySelect.addEventListener( 'change', applyFilters );
	}
}

initRoomFilter();
