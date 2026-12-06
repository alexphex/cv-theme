import { readdir, mkdir } from 'node:fs/promises';
import { execFileSync } from 'node:child_process';
import { extname, basename, join } from 'node:path';

const SRC = 'assets-src/cases';
const OUT = 'assets/images/cases';
const SIZE = '1200x750'; // 16:10
const EXT = [ '.png', '.jpg', '.jpeg', '.webp' ];

await mkdir( SRC, { recursive: true } );
await mkdir( OUT, { recursive: true } );

const files = ( await readdir( SRC ) ).filter( ( f ) =>
	EXT.includes( extname( f ).toLowerCase() )
);

if ( ! files.length ) {
	console.log( `No images in ${ SRC }` );
}

for ( const file of files ) {
	const name = basename( file, extname( file ) )
		.toLowerCase()
		.replace( /[^a-z0-9]+/g, '-' );
	const target = join( OUT, `${ name }.webp` );

	execFileSync( 'convert', [
		join( SRC, file ),
		'-resize', `${ SIZE }^`,
		'-gravity', 'north',
		'-extent', SIZE,
		'-strip',
		'-quality', '80',
		target,
	] );

	console.log( `${ file } -> ${ target }` );
}