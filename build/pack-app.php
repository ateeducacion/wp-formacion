<?php
/**
 * Pack only the application's source bundles, for `make capturas`.
 *
 * The help bundle is packed last, when its screenshots exist: a new one is
 * captured after Playground starts, and the full `snippet-app bundle` fails
 * before that if assets/help/ayuda.html already names an image that is not
 * there yet. This is the kit's own packer, with its diagnostics, over a
 * manifest without the html bundles: nothing of the old packer is duplicated.
 *
 * Usage (host):
 *   php build/pack-app.php
 *
 * @package Fmc
 */

$root = dirname( __DIR__ );

require $root . '/vendor/autoload.php';

$manifest = json_decode( (string) file_get_contents( $root . '/snippet-app.json' ), true );
if ( ! is_array( $manifest ) || ! is_array( $manifest['bundles'] ?? null ) ) {
	fwrite( STDERR, "No se puede leer snippet-app.json\n" );
	exit( 1 );
}
$manifest['bundles'] = array_values(
	array_filter( $manifest['bundles'], static fn ( array $bundle ): bool => 'src' === ( $bundle['type'] ?? '' ) )
);

[ $bundles, $problems ] = SnippetAppKit\Build\Packer::pack( $root, $manifest );
foreach ( $problems as $problem ) {
	fwrite( STDERR, $problem->format() . "\n" );
}
if ( array() !== $problems ) {
	exit( 1 );
}

foreach ( $bundles as $output => $code ) {
	$path = $root . '/' . $output;
	$temp = $path . '.tmp';
	if ( false === file_put_contents( $temp, $code ) ) {
		fwrite( STDERR, "No se puede escribir {$output}\n" );
		exit( 1 );
	}
	$lint   = array();
	$status = 0;
	// phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.system_calls_exec -- Build script, host-only: php -l before replacing the bundle.
	exec( escapeshellarg( PHP_BINARY ) . ' -n -d log_errors=0 -l ' . escapeshellarg( $temp ), $lint, $status );
	if ( 0 !== $status ) {
		unlink( $temp );
		fwrite( STDERR, implode( "\n", $lint ) . "\n{$output} no pasa php -l\n" );
		exit( 1 );
	}
	rename( $temp, $path );
	fwrite( STDOUT, "Bundle generado: {$output}\n" );
}
