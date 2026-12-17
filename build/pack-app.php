<?php
/**
 * Pack only the application's source bundle, for `make capturas`.
 *
 * The help bundle is packed last, when its screenshots exist: a new one is
 * captured after Playground starts, and the full `snippet-app bundle` fails
 * before that if assets/help/ayuda.html already names an image that is not
 * there yet.
 *
 * v1.0.0 cannot pack one bundle, so this repeats the write of the CLI with the
 * same pieces: the project lock first (it covers reading and validating the
 * manifest, packing, staging, linting and placing), the whole manifest
 * validated, and the staging, rollback and `php -l` of the kit (Lock, Disk,
 * Place). It packs one source bundle and says so if there is not exactly one;
 * a generic transaction is not built for cases the app does not have. It goes
 * away when `bundle` can select a bundle
 * (ateeducacion/wp-snippet-app-kit#72).
 *
 * Usage (host):
 *   php build/pack-app.php
 *
 * @package Fmc
 */

use SnippetAppKit\Build\Files;
use SnippetAppKit\Build\Packer;
use SnippetAppKit\Cli\Disk;
use SnippetAppKit\Cli\Lock;
use SnippetAppKit\Cli\Place;
use SnippetAppKit\Manifest\ManifestValidator;

$root = dirname( __DIR__ );

require $root . '/vendor/autoload.php';

/**
 * Prints every diagnostic and exits.
 *
 * @param list<SnippetAppKit\Manifest\Diagnostic> $problems What went wrong.
 * @return never
 */
$stop = static function ( array $problems ): never {
	foreach ( $problems as $problem ) {
		fwrite( STDERR, $problem->format() . "\n" );
	}
	exit( 1 );
};

// The lock covers everything below: another command of the kit cannot write
// while this reads, packs and places.
$lock = Lock::acquire( $root );
try {
	$json     = (string) file_get_contents( $root . '/snippet-app.json' );
	$problems = ( new ManifestValidator( Files::read( ManifestValidator::SCHEMA ) ) )->validate( 'snippet-app.json', $json );
	if ( array() !== $problems ) {
		$stop( $problems );
	}

	$manifest = json_decode( $json, true );
	$sources  = array_values(
		array_filter( (array) $manifest['bundles'], static fn ( array $bundle ): bool => 'src' === ( $bundle['type'] ?? '' ) )
	);
	if ( 1 !== count( $sources ) ) {
		fwrite( STDERR, 'pack-app.php empaqueta un único bundle de código; hay ' . count( $sources ) . ".\n" );
		exit( 1 );
	}
	$manifest['bundles'] = $sources;

	[ $bundles, $problems ] = Packer::pack( $root, $manifest );
	if ( array() !== $problems ) {
		$stop( $problems );
	}

	$outputs = array_keys( $bundles );
	$paths   = array();
	foreach ( $outputs as $output ) {
		$path = Files::confined( $root, $output );
		if ( '' === $path ) {
			fwrite( STDERR, "{$output}: sale del proyecto\n" );
			exit( 1 );
		}
		$paths[ $output ] = $path;
	}

	$fresh    = Disk::missing( (string) realpath( $root ), array_map( dirname( ... ), $paths ) );
	$stages   = array_map( static fn ( string $path, string $code ): array => Disk::stage( $path, $code ), $paths, $bundles );
	$staged   = array_combine( $outputs, array_column( $stages, 0 ) );
	$failures = array_filter( array_combine( $outputs, array_column( $stages, 1 ) ) );

	// Nothing is replaced if any selected bundle cannot be staged or linted:
	// all of them are staged and checked first, and the set is placed at once.
	if ( array() !== $failures ) {
		Disk::discard( $staged );
		Disk::prune( $fresh );
		foreach ( $failures as $output => $failure ) {
			fwrite( STDERR, "{$output}: {$failure}\n" );
		}
		exit( 1 );
	}

	foreach ( $staged as $output => $temp ) {
		$lint   = array();
		$status = 0;
		// phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.system_calls_exec -- Build script, host-only: php -l before replacing the bundle.
		exec( escapeshellarg( PHP_BINARY ) . ' -n -d log_errors=0 -l ' . escapeshellarg( $temp ), $lint, $status );
		if ( 0 !== $status ) {
			Disk::discard( $staged );
			Disk::prune( $fresh );
			fwrite( STDERR, implode( "\n", $lint ) . "\n{$output} no pasa php -l\n" );
			exit( 1 );
		}
	}

	// One set: a failure puts back what was already placed, and the messages
	// include the rollback ones.
	$problems = Place::all( array_combine( $paths, $staged ) );
	if ( array() !== $problems ) {
		Disk::prune( $fresh );
		foreach ( $problems as [ $destination, $message ] ) {
			fwrite( STDERR, "{$destination}: {$message}\n" );
		}
		exit( 1 );
	}

	foreach ( $outputs as $output ) {
		fwrite( STDOUT, "Bundle generado: {$output}\n" );
	}
} finally {
	Lock::release( $lock );
}
