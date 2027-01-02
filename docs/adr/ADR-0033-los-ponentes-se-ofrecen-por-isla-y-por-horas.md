---
id: ADR-0033
title: "Los ponentes se ofrecen por recomendación, por isla y por horas"
status: Propuesta
date: 2026-12-03
related:
  issues: []
  prs: []
  sdds: []
  adrs: [ADR-0002, ADR-0006, ADR-0012, ADR-0015, ADR-0021, ADR-0022]
supersedes: []
superseded_by: []
ai_assistance:
  tool: "Claude Code"
  model: "claude-opus-5-5"
---

# ADR-0033: Los ponentes se ofrecen por recomendación, por isla y por horas

## Estado

Propuesta

## Contexto

Para repartir las acciones de un programa entre su equipo de mentoría, hoy se
usa una hoja de cálculo fuera del aplicativo. Tiene una encuesta (quién puede
dar cada curso, en qué isla vive y si puede desplazarse), las horas que cada
cual lleva impartidas en el programa —sumadas de una exportación que se pega a
mano, más la teleformación, que se teclea— y un panel donde la asesoría elige
la isla y el curso y ve la lista ordenada: primero la gente de esa isla, después
la de las islas cercanas que puede desplazarse y, dentro de cada grupo, quien
menos horas lleva. Las islas pequeñas tienen su propio orden de cercanía y no
ven las demás. El material está medido y queda en `.local/`.

Mantenerla es copiar y pegar cada vez, y quien elige ponente trabaja en el
aplicativo, no en la hoja.

Casi todo lo que la hoja calcula ya está aquí: la isla del ponente es un término
de `fmc_zone` ([ADR-0015](ADR-0015-la-isla-del-ponente-es-una-taxonomia-y-el-cargo-una-lista-cerrada.md)),
«quién puede dar cada curso» es «Recomendado para los diseños», las horas
salen de las acciones ([ADR-0012](ADR-0012-un-diseno-puede-sustituir-a-otro-y-los-ponentes-se-buscan-por-lo-impartido.md))
y la isla de la acción, del catálogo de centros
([ADR-0021](ADR-0021-el-centro-donde-se-imparte-se-elige-del-catalogo-por-su-codigo.md)).

## Problema

¿Cómo ofrece el aplicativo los ponentes de una acción para repartir como la
hoja, sin la hoja?

## Factores de decisión

- Quien elige ponente lo hace al agendar la acción.
- Los nombres de las islas y su cercanía son de una instalación: no pueden ir en
  el código ([ADR-0002](ADR-0002-se-hereda-la-plataforma-del-aplicativo-de-eventos.md)).
- El orden ayuda; no prohíbe. Hay razones para elegir a alguien de más abajo.
- Las horas no se teclean: se suman de lo que se ha impartido.

## Alternativas consideradas

### Opción 1: una pantalla aparte, como el panel de la hoja

- A favor: es lo que la asesoría conoce.
- En contra: dos sitios para lo mismo; lo que se elige allí hay que llevarlo a
  mano a la acción.

### Opción 2: ordenar en el propio selector de ponentes de la acción

- A favor: el orden está donde se elige, y con lo que hay puesto en la ficha.
- En contra: el selector hace más cosas, y el orden depende de cuatro campos.

## Decisión

**Opción 2.** El selector de ponentes de la acción los ofrece en este orden:

1. Quien está **recomendado para el diseño**, con su «★», antes que nadie.
2. Por **cómo llega a la isla donde se imparte**: quien vive en ella; después,
   quien puede desplazarse, por el orden de las islas cercanas; detrás, quien no
   llega. Sin isla —por videoconferencia, o sin centro ni ámbito—, todos igual.
3. A igualdad, quien **menos horas lleva este curso escolar en los programas del
   diseño**. La teleformación cuenta como una acción más, con su fecha de inicio.
4. Por nombre. Quien **no está disponible** va al final de todo.

Nadie desaparece de la lista: el orden ayuda, y se puede elegir a cualquiera.

- **La isla de la acción** es la del centro donde se imparte, del catálogo; sin
  centro, la del centro del profesorado de su ámbito
  ([ADR-0022](ADR-0022-la-asesoria-pertenece-a-un-centro-y-solo-ve-sus-incidencias.md)).
  `Speakers::island_of()`.
- **La cercanía la da el despliegue** con el filtro `fmc_zone_near`: isla =>
  islas cercanas, por orden. Una isla sin lista llega a todas las demás; una
  con lista, solo a esas. De serie, ninguna lista. `Speakers::reach()`.
- **Las horas**, `Speakers::hours_in()`, de las mismas acciones que «Ha
  impartido»: las canceladas no cuentan.
- El ponente gana **«Puede desplazarse a otra isla»** (`fmc_travels`) y
  **«Mentoría»** (`fmc_mentor`). La mentoría solo la marca quien publica
  diseños, la coordinación, con el permiso por campo
  ([ADR-0006](ADR-0006-los-permisos-se-deciden-en-el-servidor-campo-a-campo.md)); se ve como
  etiqueta al elegir, y no cambia el orden.
- **El orden lo calcula el servidor.** Al cambiar en la ficha el diseño, el
  ámbito, el centro o la videoconferencia, el guion vuelve a pedir la lista con
  lo que hay puesto (`data-fmc-refreshes`, `data-fmc-arg`), como ya hacía el
  ámbito con los centros, y conserva lo elegido. El guion deja de reordenar por
  su cuenta.

Lo prueban `tests/unit/test-speaker-order.php` y `tests/js/fmc-app.test.js`.

## Consecuencias

### Positivas

- Desaparece la hoja: ni exportaciones pegadas, ni horas tecleadas.
- El mismo orden sirve para cualquier programa, no solo para el de la hoja.

### Negativas

- Cambiar el diseño, el centro o el ámbito hace una petición más.
- Sin centro en el catálogo ni ámbito con centro del profesorado, no hay isla
  y no se ordena por ella, y nada lo avisa.
- El curso escolar es el de hoy, no el de la acción: al agendar en junio el
  curso siguiente, cuentan las horas del que acaba.

### Neutras

- Hay que pasar la encuesta a las fichas: isla, «Puede desplazarse» y
  «Recomendado para». Va en otro cambio, sobre el material de `.local/`.
