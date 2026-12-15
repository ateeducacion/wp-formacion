#!/usr/bin/env sh
# Veredicto de Plugin Check: sale con 0 solo si el comando terminó bien y el
# informe no trae ningún ERROR ni WARNING.
#
# Uso: check-plugin-report.sh <estado> <informe>
#
# `wp plugin check` sale con 0 aunque encuentre errores o avisos, por eso se
# cuentan; pero wp-env, Docker o WP-CLI sí fallan con otro estado, y ese estado
# manda sobre lo que diga el informe. Sin esto, un fallo al arrancar el entorno
# se leía como «sin errores ni avisos».
set -u

estado=$1
informe=$2

if [ "$estado" -ne 0 ]; then
	echo "Plugin Check: wp-env o WP-CLI fallaron (código $estado)."
	exit 1
fi

# El color de WP-CLI mete secuencias ANSI antes de la palabra: fuera antes de
# contar, para que el recuento sea el mismo con y sin color.
avisos=$(sed 's/\x1B\[[0-9;]*[mK]//g' "$informe" | grep -cE '\b(ERROR|WARNING)\b' || true)

if [ "$avisos" -gt 0 ]; then
	echo "Plugin Check: $avisos aviso(s) o error(es). El comando sale con 0 aunque los haya, así que lo que manda es este recuento."
	exit 1
fi

echo "Plugin Check: sin errores ni avisos."
