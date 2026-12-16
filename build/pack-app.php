<?php
/**
 * Pack only the application's source bundles, for `make capturas`.
 *
 * The help bundle is packed last, when its screenshots exist: a new one is
 * captured after Playground starts, and the full `snippet-app bundle` fails
 * before that if assets/help/ayuda.html already names an image that is not
 * there yet.
 *
 * v1.0.0 cannot pack one bundle, so this repeats the write of the CLI, with
 * the same pieces: the manifest is validated whole, and the lock, the unique
 * staging, the rollback and `php -l` are the kit's own (Lock, Disk, Place).
 * What is repeated is the orchestration, and it goes away when `bundle` can
 * select a bundle (ateeducacion/wp-snippet-app-kit#72).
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

$json     = (string) file_get_contents( $root . '/snippet-app.json' );
$problems = ( new ManifestValidator( Files::read( ManifestValidator::SCHEMA ) ) )->validate( 'snippet-app.json', $json );
if ( array() !== $problems ) {
	foreach ( $problems as $problem ) {
		fwrite( STDERR, $problem->format() . "\n" );
	}
	exit( 1 );
}

$manifest            = json_decode( $json, true );
$manifest['bundles'] = array_values(
	array_filter( (array) $manifest['bundles'], static fn ( array $bundle ): bool => 'src' === ( $bundle['type'] ?? '' ) )
);

[ $bundles, $problems ] = Packer::pack( $root, $manifest );
if ( array() !== $problems ) {
	foreach ( $problems as $problem ) {
		fwrite( STDERR, $problem->format() . "\n" );
	}
	exit( 1 );
}

$lock = Lock::acquire( $root );
try {
	foreach ( $bundles as $output => $code ) {
		$path = Files::confined( $root, $output );
		if ( '' === $path ) {
			fwrite( STDERR, "{$output}: sale del proyecto\n" );
			exit( 1 );
		}
		[ $temp, $problem ] = Disk::stage( $path, $code );
		if ( '' !== $problem ) {
			fwrite( STDERR, "{$output}: {$problem}\n" );
			exit( 1 );
		}
		$lint   = array();
		$status = 0;
		// phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.system_calls_exec -- Build script, host-only: php -l before replacing the bundle.
		exec( escapeshellarg( PHP_BINARY ) . ' -n -d log_errors=0 -l ' . escapeshellarg( $temp ), $lint, $status );
		if ( 0 !== $status ) {
			Disk::discard( array( $temp ) );
			fwrite( STDERR, implode( "\n", $lint ) . "\n{$output} no pasa php -l\n" );
			exit( 1 );
		}
		foreach ( Place::all( array( $path => $temp ) ) as [ $destination, $message ] ) {
			fwrite( STDERR, "{$output}: {$message} ({$destination})\n" );
			exit( 1 );
		}
		fwrite( STDOUT, "Bundle generado: {$output}\n" );
	}
} finally {
	Lock::release( $lock );
}
