#!/usr/bin/env sh
# Veredicto de Plugin Check: sale con 0 solo si el comando terminó bien y el
# informe se pudo leer y no trae ningún ERROR ni WARNING.
#
# Uso: check-plugin-report.sh <estado> <informe>
#
# `wp plugin check` sale con 0 aunque encuentre errores o avisos, por eso el
# informe manda; pero wp-env, Docker o WP-CLI sí fallan con otro estado, y ese
# estado manda sobre el informe. El informe se pide con `--format=ctrf` (JSON
# con resumen y un elemento por hallazgo): cuando hay hallazgos se leen de ahí,
# sin depender del texto ni del idioma. Cuando no los hay, WP-CLI imprime una
# línea de estado, y tampoco se le exige el texto.
set -u

estado=$1
informe=$2

case $estado in
	'' | *[!0-9]*)
		echo "Plugin Check: el estado del comando no es un número ($estado)."
		exit 1
		;;
esac

if [ "$estado" -ne 0 ]; then
	echo "Plugin Check: wp-env o WP-CLI fallaron (código $estado)."
	exit 1
fi

if [ ! -f "$informe" ] || [ ! -r "$informe" ]; then
	echo "Plugin Check: no se puede leer el informe ($informe)."
	exit 1
fi

# PHP ya es requisito del proyecto. Sale con 0 sin hallazgos, 1 con errores o
# avisos, y 2 si el informe no se entiende: vacío, binario, JSON roto o con una
# forma que no es la de CTRF.
INFORME="$informe" php <<'PHP'
<?php
$path = (string) getenv( 'INFORME' );
$text = is_readable( $path ) ? file_get_contents( $path ) : false;
if ( false === $text ) {
	exit( 2 );
}
// El color de WP-CLI no debería estar aquí, pero si se cuela no rompe nada.
$text = preg_replace( '/\x1b\[[0-9;]*[mK]/', '', $text );
// Un byte NUL no sale de WP-CLI: el informe no es texto.
if ( str_contains( $text, "\0" ) ) {
	exit( 2 );
}
if ( '' === trim( $text ) ) {
	exit( 2 );
}
$data = json_decode( $text, true );
if ( is_array( $data ) ) {
	$res = $data['results'] ?? null;
	if ( ! is_array( $res ) || ! is_array( $res['tests'] ?? null ) || ! is_array( $res['summary'] ?? null ) ) {
		exit( 2 );
	}
	if ( (int) ( $res['summary']['tests'] ?? -1 ) !== count( $res['tests'] ) ) {
		exit( 2 );
	}
	$errors   = 0;
	$warnings = 0;
	$other    = 0;
	foreach ( $res['tests'] as $test ) {
		$type    = is_array( $test ) ? (string) ( $test['rawStatus'] ?? '' ) : '';
		$file    = is_array( $test ) ? (string) ( $test['filePath'] ?? '?' ) : '?';
		$line    = is_array( $test ) ? (int) ( $test['line'] ?? 0 ) : 0;
		$message = is_array( $test ) ? (string) ( $test['message'] ?? '' ) : '';
		if ( 'ERROR' === $type ) {
			++$errors;
		} elseif ( 'WARNING' === $type ) {
			++$warnings;
		} else {
			++$other;
		}
		printf( "%s | %s:%d | %s\n", '' === $type ? '?' : $type, $file, $line, $message );
	}
	// Una severidad que no se conoce no es un «sin errores»: es un informe que no se entiende.
	if ( $other > 0 ) {
		exit( 2 );
	}
	if ( $errors + $warnings > 0 ) {
		printf( "Plugin Check: %d error(es) y %d aviso(s).\n", $errors, $warnings );
		exit( 1 );
	}
	exit( 0 );
}
// No es JSON. Algo que empieza como JSON y no lo es está roto; el resto es la
// línea de estado de WP-CLI, que se acepta sin mirar su texto.
if ( preg_match( '/^[\[\{]/', trim( $text ) ) ) {
	exit( 2 );
}
$avisos = preg_match_all( '/\b(ERROR|WARNING)\b/', $text );
if ( $avisos > 0 ) {
	echo $text;
	printf( "Plugin Check: %d aviso(s) o error(es).\n", $avisos );
	exit( 1 );
}
exit( 0 );
PHP

case $? in
	0) echo "Plugin Check: sin errores ni avisos." ;;
	1) exit 1 ;;
	*)
		echo "Plugin Check: no se pudo procesar el informe (vacío, binario, JSON roto o PHP no pudo leerlo)."
		exit 1
		;;
esac
