#!/usr/bin/env sh
# Prueba el veredicto de Plugin Check sin arrancar wp-env: se le dan a
# scripts/check-plugin-report.sh un estado de salida y un informe falsos y se
# comprueba qué decide. Cubre lo que el recuento solo no veía: que un fallo del
# entorno no se lea como «sin errores ni avisos».
set -u

raiz=$(CDPATH= cd -- "$(dirname "$0")/../.." && pwd)
guion="$raiz/scripts/check-plugin-report.sh"
temporal=$(mktemp -d)
trap 'rm -rf "$temporal"' EXIT
fallos=0

# caso <nombre> <salida esperada> <estado del comando> <informe>
caso() {
	nombre=$1
	esperado=$2
	estado=$3
	informe=$4
	printf '%s\n' "$informe" > "$temporal/informe"
	sh "$guion" "$estado" "$temporal/informe" > "$temporal/salida" 2>&1
	real=$?
	if [ "$real" -ne "$esperado" ]; then
		echo "FALLO: $nombre: se esperaba $esperado y salió $real"
		sed 's/^/    /' "$temporal/salida"
		fallos=$((fallos + 1))
	else
		echo "ok: $nombre"
	fi
}

caso "sin errores ni avisos" 0 0 "Success: No errors found."
caso "un aviso" 1 0 "WARNING | Algo que revisar"
caso "un error" 1 0 "ERROR | Algo prohibido"
caso "aviso con color" 1 0 "$(printf '\033[33mWARNING\033[0m | Algo que revisar')"
caso "wp-env no arranca" 1 1 "Error: Docker no está en marcha."
caso "fallo sin informe" 1 2 ""

# El mensaje de avisos cuenta los encontrados, no solo dice que hay.
printf 'WARNING | uno\nERROR | otro\n' > "$temporal/informe"
sh "$guion" 0 "$temporal/informe" > "$temporal/salida" 2>&1
if grep -q '2 aviso' "$temporal/salida"; then
	echo "ok: cuenta dos avisos"
else
	echo "FALLO: el mensaje no cuenta los dos avisos"
	sed 's/^/    /' "$temporal/salida"
	fallos=$((fallos + 1))
fi

[ "$fallos" -eq 0 ] || { echo "$fallos caso(s) fallido(s)."; exit 1; }
echo "El veredicto de Plugin Check se comporta como se espera."
