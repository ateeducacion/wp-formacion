---
id: ADR-0002
title: "Se hereda la plataforma del aplicativo de eventos"
status: Aceptada
date: 2026-09-30
related:
  issues: []
  prs: []
  sdds: []
  adrs: [ADR-0001]
supersedes: []
superseded_by: []
ai_assistance:
  tool: "Claude Code"
  model: "claude-opus-5-5"
---

# ADR-0002: Se hereda la plataforma del aplicativo de eventos

## Estado

Aceptada

## Contexto

El aplicativo de eventos (`wp-eventos`, público) ya sustituyó un sistema
hermano de este, hecho con la misma herramienta, y dejó resueltas las piezas que no son del dominio: entorno,
empaquetado, sincronización, CI, publicación y política de documentación. Quien
encarga este trabajo pide expresamente «el mismo sistema»: se instala como
snippet, está todo en Git y está preparado para cambiarse con ayuda de agentes.

## Problema

¿Se reescriben esas piezas, se comparten como dependencia o se copian?

## Factores de decisión

- Están probadas en producción.
- Los dos aplicativos se despliegan igual, en sitios distintos.
- Una dependencia compartida obliga a publicar versiones de algo que hoy no es
  una librería.

## Alternativas consideradas

### Opción 1: reescribir

Repetir decisiones ya tomadas, y probablemente sus errores.

### Opción 2: librería común

Correcto a largo plazo, prematuro con dos consumidores y ningún tercero a la
vista.

### Opción 3: copiar y adaptar

Copiar el andamiaje con el prefijo `fmc`, sin el dominio de eventos.

## Decisión

**Opción 3.** Se copia el andamiaje de eventos y se **heredan sus decisiones
transversales**, que aquí rigen igual sin reescribirlas. Son, con su número en
aquel repositorio:

| En eventos | Qué decide |
|---|---|
| ADR-0002, ADR-0035 | Los snippets se sincronizan por `wp eval-file` y se reconocen por su contenido |
| ADR-0009 | Los identificadores internos van en inglés; lo que lee una persona, en castellano |
| ADR-0011 | CI y política de pruebas, con suelo de cobertura |
| ADR-0015 | Las librerías de terceros, desde jsDelivr con SRI; en desarrollo, desde `node_modules` |
| ADR-0016 | Borrar es mandar a la papelera |
| ADR-0023 | El bloqueo de edición es el nativo de WordPress |
| ADR-0030 | **El repositorio se publica sin nada de nadie**: ni marca, ni infraestructura, ni el interior del sistema que se sustituye |
| ADR-0034 | `main` solo se mezcla por PR, con revisión y con CI en verde |
| ADR-0037 | El catálogo de centros es externo y se cachea |
| ADR-0038 | Los ámbitos organizativos son jerárquicos y acotan permisos |

Dos cosas cambian respecto a eventos: los puertos del entorno (`8858` /
`8859`, para tener los dos arrancados) y la lista de `make check-public`, que
añade los programas, servicios y herramientas de la organización que usa
formación.

## Consecuencias

### Positivas

- El repositorio nace con CI, cobertura, comprobación de publicación y skills.
- Quien conoce eventos conoce este.

### Negativas

- **Dos copias que pueden divergir.** Un arreglo en el empaquetador o en la
  sincronización hay que llevarlo a los dos a mano. Si aparece un tercer
  aplicativo, toca extraer la librería.

### Neutras

- Las pantallas, los guiones de navegador y las capturas de eventos no se
  copian: llegan con la primera pantalla propia.

## Adenda — 2026-10-28

**El rótulo de un rol también es configuración.** Los tres roles del aplicativo
se llamaban por su función tal como la nombra una organización concreta. Cómo
se llama un perfil en el organigrama de quien despliega es exactamente lo que
esta ADR saca del repositorio —igual que la marca, el pie o los nombres de
quien financia—, y además cambia sin que cambie el aplicativo: una
reorganización renombra el servicio y el código no tiene nada que ver con eso.

Así que `fmc_role_definitions()` (en `snippets/roles-and-profiles.php`) trae
rótulos genéricos —«Coordinación de formación», «Asesoría de formación»,
«Servicio de Perfeccionamiento»— y los pasa por el filtro **`fmc_role_labels`**,
un mapa `slug => rótulo` vacío por defecto, que el despliegue rellena fuera del
repositorio. El filtro cambia solo el rótulo: las capacidades se reparten en el
código (ADR-0006) y no se tocan desde fuera, y un rótulo en blanco deja el del
código. `fmc_register_roles()` ya escribía el nombre del rol cuando difería, así
que un sitio desplegado lo coge en la siguiente carga.

Los slugs no cambian: `fmc_curator`, `fmc_adviser` y `fmc_training_service`
siguen siendo los mismos, porque son identificadores y están escritos en las
capacidades y en los perfiles ya creados.

## Adenda propuesta el 2026-12-18 · Herramientas de desarrollo

```yaml
ai_assistance:
  tool: "Codex"
  model: "GPT-6"
```

El [PR 136](https://github.com/ateeducacion/wp-formacion/pull/136) cambia
cómo se comparten el empaquetador de `build/`, la sincronización de `scripts/`
y las recetas de `Makefile` de `2f1e950`. Las copias obligan a corregir por
separado cada analizador. Distribuir una biblioteca con los snippets obligaría
a instalarla también en los sitios de destino.

La propuesta es instalar el kit con Composer en `require-dev` y mantener aquí
el almacén privado (ADR-0025), el vocabulario, las capturas y sus comprobaciones.
El manifiesto declara las dos salidas y la provisión. Los blueprints sincronizan
y comprueban los registros en peticiones consecutivas antes de crear los roles,
el vocabulario y los datos de demostración. `make check-provision` simula un
fallo en cada paso. Solo puede fallar la instalación del idioma.

La primera migración (`f10c12f`) usó la versión 1.0.0 del kit. La ayuda de la
ADR-0026 (718 863 bytes) y el fichero de perfiles coinciden con `2f1e950`
al compararlos con `cmp`. En el PHP del aplicativo cambiaron la descripción
de la cabecera y espacios. Las capturas necesitan generar ese PHP antes que
la ayuda porque las imágenes nuevas todavía no existen.

El coste es mantener coordinados el lock, el workflow y el ZIP del blueprint.
Durante el borrador se puede ensayar el mismo commit integrado en los tres
sitios tras probar una instalación limpia y su CI, según
[R-10.4 del kit](https://github.com/ateeducacion/wp-snippet-app-kit/blob/5bbc9d61d7a3da99d76ba7b36a1da5de1c6a2015f5cb1e3c6e70211d3746d0de/REQUIREMENTS.md).
En un runner propio con puertos compartidos se serializa wp-env y una
ejecución pendiente sustituida por otra puede requerir un nuevo lanzamiento.

El `summary` de `.github/workflows/ci.yml` exige el workflow común, las
comprobaciones propias y el informe SARIF. Se conserva el análisis semanal
de `2f1e950:.github/workflows/phpmd.yml`. La cobertura y los artefactos son
obligatorios. La entrega a Codecov y a Code Scanning es informativa.

## Adenda — 2026-12-18 · Comprobaciones tras actualizar el kit

```yaml
ai_assistance:
  tool: "Codex"
  model: "GPT-6"
```

El borrador fija en Composer, el workflow y el ZIP el mismo
[commit integrado del kit](https://github.com/ateeducacion/wp-snippet-app-kit/commit/d31c1deb4ebed52a5e88c09f1b371421ce058470e798dbf37f274d201887682b).
La [prueba de instalación limpia](https://github.com/ateeducacion/wp-snippet-app-kit/actions/runs/50303134224)
comprueba las tres referencias. La excepción a las etiquetas acaba con el
borrador. `make check-kit` detecta discrepancias y archivos pendientes de
regenerar, pero no determina si se ha publicado una versión.

El envoltorio, la instalación y la lectura del informe de Plugin Check se
mantienen en el kit. Cambiar el veredicto exige actualizar el kit. Se
conservan las exclusiones `plugin_readme` y `offloading_files` por el formato
de snippet y el uso de jsDelivr con SRI, como documenta `2f1e950:Makefile`.
Cualquier error o aviso hace fallar el job. `make check-wp-env` usa el entorno
ya provisionado. Si falla, la cobertura no se ejecuta y `summary` falla.
La cobertura puede reconfigurar Xdebug.

En Formación, `make capturas` prepara el PHP con `bundle
--only=snippets/fmc-formacion-app.bundle.php` antes de abrir Playground.
Después de tomar las capturas se regeneran los dos bundles.

## Adenda — 2026-12-18 · Nombre del envoltorio de Plugin Check

```yaml
ai_assistance:
  tool: "Codex"
  model: "GPT-6"
```

El [PR 85 del kit](https://github.com/ateeducacion/wp-snippet-app-kit/pull/85)
corrige el nombre del envoltorio temporal cuando el identificador tiene pocas
letras. Se conservan el identificador y la política de avisos de este aplicativo.
Tras la [prueba de instalación](https://github.com/ateeducacion/wp-snippet-app-kit/actions/runs/50324613159),
el borrador actualiza Composer, el workflow y el ZIP al
[commit integrado](https://github.com/ateeducacion/wp-snippet-app-kit/commit/d0bbc6b0cb1f532fc01c765050e65ad9932d7e0e1d57664a3ac95cd19c4dc5ed).
