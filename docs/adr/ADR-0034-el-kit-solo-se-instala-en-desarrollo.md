---
id: ADR-0034
title: "El kit solo se instala en desarrollo"
status: Propuesta
date: 2026-12-18
related:
  issues: [135]
  prs: [136]
  sdds: []
  adrs: [ADR-0002, ADR-0025, ADR-0026]
supersedes: []
superseded_by: []
ai_assistance:
  tool: "Codex"
  model: "GPT-6"
---

# ADR-0034. El kit solo se instala en desarrollo

## Estado

Propuesta en el [PR 136](https://github.com/ateeducacion/wp-formacion/pull/136).

## Contexto

La ADR-0002 explica por qué se copió la infraestructura de Eventos.
En `2f1e950` se mantienen aquí el empaquetador de `build/`, la sincronización de
`scripts/` y las recetas de `Makefile`. La primera migración (`f10c12f`) usa la
versión 1.0.0 del kit y todavía mantiene aquí el veredicto de Plugin Check
y `build/pack-app.php` para preparar las capturas.

## Problema

Un fallo al interpretar el informe del analizador obliga a corregir y probar
cada copia. A la vez, pasar todas las recetas al kit perdería decisiones del
aplicativo que comprueba `scripts/check-provision.mjs` y protege la ADR-0025.

## Factores de decisión

- El sitio recibe `snippets/fmc-formacion-app.bundle.php`, la ayuda de la ADR-0026 y
  `snippets/roles-and-profiles.php`. Debe seguir funcionando sin Composer.
- La ayuda necesita las imágenes que se toman con el aplicativo ya cargado.
  Los documentos privados se preparan antes de iniciar el entorno de pruebas.
- En `2f1e950:.github/workflows/phpmd.yml` la comparación de informes con la
  rama principal y el análisis semanal complementan la ejecución de PHPMD.

## Alternativas consideradas

Conservar las copias evita coordinar actualizaciones pero mantiene varios
analizadores y sincronizadores. Cargar una biblioteca desde el snippet
obligaría a distribuir ficheros adicionales a cada sitio.

## Decisión

Usar `ateeducacion/wp-snippet-app-kit` en `require-dev`. Declarar las salidas,
los registros de WordPress y la provisión en `snippet-app.json`. Mantener
aquí el almacén privado, el vocabulario, las capturas y sus comprobaciones.
En ambos blueprints, `Sync::run` y `Check::run` van en peticiones consecutivas
para que Code Snippets cargue lo guardado antes de comprobarlo.

El job `summary` de `.github/workflows/ci.yml` exige el éxito del workflow
común, los controles del aplicativo y el informe SARIF. La generación de
cobertura y los artefactos son obligatorios. La entrega a Codecov y a Code
Scanning es informativa. El envío del SARIF corre en GitHub sin descargar
el código del PR. El enlace de Playground fija los directorios y el
manifiesto al mismo commit.

## Consecuencias

### Positivas

- El mismo proceso de instalación sirve en local y en el CI. El comando
  `make check-provision` simula un fallo en cada paso, incluido el control
  posterior a la sincronización. Solo puede fallar la instalación del idioma.
- `cmp` entre los dos `snippets/fmc-help.bundle.php` de `2f1e950` y `f10c12f`
  confirma que los 718 863 bytes de la ayuda son idénticos.

### Negativas

- Se coordinan la dependencia, el lock, el workflow y el ZIP del blueprint.
  Un PR que use funciones posteriores a la última versión publicada debe
  probar las tres descargas con el mismo commit integrado antes de adoptarlo
  temporalmente, según [R-10.4 del kit](https://github.com/ateeducacion/wp-snippet-app-kit/blob/5bbc9d61d7a3da99d76ba7b36a1da5de1c6a2015f5cb1e3c6e70211d3746d0de/REQUIREMENTS.md).
- Con puertos compartidos se serializa wp-env y una ejecución pendiente
  sustituida por otra puede requerir un nuevo lanzamiento.

### Neutras

- `git diff 2f1e950 f10c12f -- snippets` muestra el ajuste de la descripción y
  los espacios del bundle del aplicativo. Se revisan también el nombre, el
  ámbito, la prioridad y la activación en Code Snippets. El fichero de
  perfiles se conserva íntegro.
