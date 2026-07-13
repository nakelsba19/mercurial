// Site-wide behaviour: mobile nav toggle only. Kept deliberately tiny —
// everything else on the page is CSS-driven.

function initMobileNav() {
	const toggle = document.getElementById( 'nav-toggle' );
	const menu = document.getElementById( 'mobile-navigation' );
	if ( ! toggle || ! menu ) {
		return;
	}

	toggle.addEventListener( 'click', () => {
		const isOpen = menu.classList.toggle( 'hidden' ) === false;
		toggle.setAttribute( 'aria-expanded', String( isOpen ) );
	} );
}

initMobileNav();
