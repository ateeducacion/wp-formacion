// @vitest-environment node
/**
 * Tests for scripts/backup.mjs with an injected client: no network, no .env.
 */
import { mkdtemp, readFile } from 'node:fs/promises';
import { tmpdir } from 'node:os';
import { join } from 'node:path';
import { describe, expect, it } from 'vitest';
import { ROUTE, run } from '../../scripts/backup.mjs';

const FIRST = {
	version: '1.0.8',
	generated: '2026-12-18T10:00:00+00:00',
	options: { fmc_x: 1 },
	terms: { fmc_zone: [ { slug: 'norte' } ] },
	user_meta: [],
};
const PAGES = {
	1: { ...FIRST, page: 1, pages: 2, total: 2, posts: [ { ID: 1, post_type: 'fmc_design' } ] },
	2: { version: '1.0.8', page: 2, pages: 2, total: 2, posts: [ { ID: 2, post_type: 'fmc_action' } ] },
};

describe( 'backup', () => {
	it( 'joins every page in one copy with the date in its name and prints the counts', async () => {
		const dir = await mkdtemp( join( tmpdir(), 'fmc-backup-' ) );
		const out = [];
		const asked = [];
		const client = {
			rest: async ( route, { query } ) => {
				asked.push( `${ route }?page=${ query.page }` );
				return structuredClone( PAGES[ query.page ] );
			},
		};

		const code = await run( [], { client, dir, now: new Date( 2026, 11, 18, 9, 5 ), write: ( s ) => out.push( s ) } );

		expect( code ).toBe( 0 );
		expect( asked ).toEqual( [ `${ ROUTE }?page=1`, `${ ROUTE }?page=2` ] );
		const path = join( dir, 'datos-20261218-0905.json' );
		expect( JSON.parse( await readFile( path, 'utf8' ) ) ).toEqual( { ...FIRST, posts: [ ...PAGES[ 1 ].posts, ...PAGES[ 2 ].posts ] } );
		expect( out.join( '' ) ).toContain( path );
		expect( out.join( '' ) ).toContain( 'entradas 2 (fmc_design 1, fmc_action 1)' );
	} );

	it( 'fails with a clear message when the site does not have the endpoint yet', async () => {
		const client = {
			rest: async () => {
				throw Object.assign( new Error( 'HTTP 404' ), { status: 404 } );
			},
		};
		await expect( run( [], { client, dir: tmpdir() } ) ).rejects.toThrow( /aún no lo trae/ );
	} );
} );
