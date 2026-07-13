import { build } from 'esbuild';
import { readdirSync } from 'node:fs';

const entryDir = './assets/src/js';
const entries = readdirSync( entryDir ).filter( ( f ) => f.endsWith( '.js' ) );

await Promise.all(
	entries.map( ( file ) =>
		build( {
			entryPoints: [ `${ entryDir }/${ file }` ],
			outfile: `./assets/dist/${ file }`,
			format: 'esm',
			target: 'es2019',
			minify: true,
			sourcemap: false,
		} )
	)
);

console.log( `Built ${ entries.length } script(s) to assets/dist/` );
