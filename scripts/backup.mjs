#!/usr/bin/env node
/**
 * Copia de los datos del aplicativo en el sitio de destino, antes de desplegar.
 *
 *   npm run backup [-- --env-file .env]
 *
 * Pide `fmc/v1/backup` con la sesión de `npm run snippets` y lo escribe en
 * `.local/backups/datos-AAAAMMDD-HHMM.json`. Sale con un código distinto de
 * cero si no hay copia: entonces no se despliega.
 */
import { mkdir, readFile, writeFile } from 'node:fs/promises';
import { join } from 'node:path';
import { pathToFileURL } from 'node:url';
import { parseArgs, parseEnv } from 'node:util';

export const ROUTE = '/fmc/v1/backup';

/**
 * File name for a moment, in local time.
 *
 * @param {Date} date Moment.
 * @return {string}
 */
export function fileName( date ) {
	const p = ( n ) => String( n ).padStart( 2, '0' );
	return `datos-${ date.getFullYear() }${ p( date.getMonth() + 1 ) }${ p( date.getDate() ) }-${ p( date.getHours() ) }${ p( date.getMinutes() ) }.json`;
}

/**
 * Take the backup.
 *
 * @param {string[]} argv Arguments.
 * @param {{client?: {rest: Function}, dir?: string, now?: Date, write?: (s: string) => void}} deps Injected for tests.
 * @return {Promise<number>} Exit code.
 */
export async function run( argv, deps = {} ) {
	const write = deps.write ?? ( ( s ) => process.stdout.write( s ) );
	const { values } = parseArgs( { args: argv, options: { 'env-file': { type: 'string', default: '.env' } } } );
	let client = deps.client;
	if ( ! client ) {
		// Lo mismo que hace `wp-code-snippets --env-file`: el proceso manda sobre el fichero.
		const { CodeSnippetsClient, clientOptions } = await import( '@erseco/code-snippets-client' );
		const env = { ...parseEnv( await readFile( values[ 'env-file' ], 'utf8' ) ), ...process.env };
		client = new CodeSnippetsClient( clientOptions( env ) );
	}
	// Las entradas llegan por páginas; la primera trae además todo lo demás.
	const get = async ( page ) => {
		try {
			return await client.rest( ROUTE, { method: 'GET', query: { page: String( page ) } } );
		} catch ( error ) {
			if ( 404 === error?.status ) {
				throw new Error( `El sitio no tiene ${ ROUTE }: la versión desplegada aún no lo trae. Respalda este despliegue con el pull del snippet.` );
			}
			throw error;
		}
	};
	const { page: _first, pages, total, ...data } = await get( 1 );
	if ( ! Array.isArray( data.posts ) || 'object' !== typeof data.options || ! Number.isInteger( pages ) ) {
		throw new Error( `${ ROUTE } no ha devuelto una copia de los datos.` );
	}
	for ( let n = 2; n <= pages; n++ ) {
		data.posts.push( ...( await get( n ) ).posts );
	}
	if ( data.posts.length !== total ) {
		throw new Error( `La copia tiene ${ data.posts.length } entradas y el sitio dice ${ total }: ¿ha cambiado algo mientras se copiaba? Repítela.` );
	}
	const dir = deps.dir ?? join( '.local', 'backups' );
	await mkdir( dir, { recursive: true } );
	const path = join( dir, fileName( deps.now ?? new Date() ) );
	const json = JSON.stringify( data, null, 1 );
	await writeFile( path, json + '\n' );
	const kb = ( Buffer.byteLength( json ) / 1024 ).toFixed( 1 );
	const types = Object.entries( Object.groupBy( data.posts, ( p ) => p.post_type ) ).map( ( [ t, l ] ) => `${ t } ${ l.length }` ).join( ', ' );
	const terms = Object.values( data.terms ?? {} ).reduce( ( n, l ) => n + l.length, 0 );
	write( `${ path } (${ kb } KB, versión ${ data.version || '?' })\n` );
	write( `opciones ${ Object.keys( data.options ).length }; entradas ${ data.posts.length }${ types ? ` (${ types })` : '' }; términos ${ terms }; meta de cuentas ${ ( data.user_meta ?? [] ).length }\n` );
	return 0;
}

if ( import.meta.url === pathToFileURL( process.argv[ 1 ] ?? '' ).href ) {
	run( process.argv.slice( 2 ) ).then(
		( code ) => process.exit( code ),
		( error ) => {
			const status = error?.status && ! String( error.message ).includes( `HTTP ${ error.status }` ) ? ` (HTTP ${ error.status })` : '';
			process.stderr.write( `Sin copia: ${ error?.message ?? error }${ status }\n` );
			process.exit( 1 );
		}
	);
}
