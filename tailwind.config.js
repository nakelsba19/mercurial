/** @type {import('tailwindcss').Config} */
module.exports = {
	content: [
		'./**/*.php',
		'./assets/src/js/**/*.js',
	],
	theme: {
		extend: {
			colors: {
				ink: '#23201b',
				clay: '#a8582f',
				terracotta: '#b5651d',
				sand: '#e9dcc9',
				cream: '#faf6ef',
				bronze: '#8c6a45',
				foliage: '#4b5d3a',
				gold: '#c9a24b',
				'gold-soft': '#e3caa0',
			},
			fontFamily: {
				display: [ 'Fraunces', 'Georgia', 'serif' ],
				body: [ 'Inter', 'sans-serif' ],
			},
			maxWidth: {
				container: '84rem',
			},
		},
	},
	// Kept intentionally free of plugins — every utility we need ships in
	// Tailwind core, and each plugin is extra CSS weight on a mobile-first,
	// bandwidth-constrained audience.
	plugins: [],
};
