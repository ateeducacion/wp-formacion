---
id: REGISTRO-ADR
title: "Índice de estados de las ADR"
status: Aceptada
date: 2026-09-30
related:
  issues: []
  prs: []
  adrs: [ADR-0001, ADR-0002, ADR-0003, ADR-0004, ADR-0005, ADR-0006, ADR-0007, ADR-0008, ADR-0009, ADR-0010, ADR-0011, ADR-0012, ADR-0013, ADR-0014, ADR-0015, ADR-0016, ADR-0017, ADR-0018, ADR-0019, ADR-0020]
  sdds: []
supersedes: []
superseded_by: []
ai_assistance:
  tool: "Claude Code"
  model: "claude-opus-5-5"
---

# Índice de ADR

La tabla es el registro único de estados; no se duplican listas por estado.
Ver la [guía](README.md) y la [plantilla](plantilla.md).

Las ocho primeras se redactaron el 2026-09-30, sobre la reunión de revisión y
la foto del sistema actual tomadas ese día, que son material de investigación y
viven en `.local/`. Las decisiones transversales que se heredan del aplicativo
de eventos no se copian aquí: las enumera la [ADR-0002](ADR-0002-se-hereda-la-plataforma-del-aplicativo-de-eventos.md).

De la ADR-0009 a la ADR-0014 salen de la primera revisión del aplicativo con
la coordinación, el 2026-10-21; su material también está en `.local/`.

La ADR-0016 y la ADR-0017 salen de la segunda revisión, el 2026-10-27, que
también deja adendas en la ADR-0004, la ADR-0012 y la ADR-0015. La ADR-0018
sale de la respuesta de la coordinación en la issue #27, la ADR-0019 y la
ADR-0021, de la de la issue #25, y la ADR-0020, de las de la #24 y la #23, el
mismo día.

Dos perfiles han cambiado de nombre, y las ADR con commit no se reescriben por
eso; esta nota lo traduce:

- lo que estas ADR llaman «curaduría» o «validación» es hoy la
  **coordinación**, que da los diseños por finalizados (rol `fmc_curator`);
- lo que llaman «servicio de formación» es hoy el **servicio de
  perfeccionamiento** (rol `fmc_training_service`).

Los rótulos que se versionan son genéricos —«Coordinación de formación»,
«Servicio de Perfeccionamiento»—, y cómo se llama cada perfil en el organigrama
de quien despliega lo pone el filtro `fmc_role_labels`
([ADR-0002](ADR-0002-se-hereda-la-plataforma-del-aplicativo-de-eventos.md),
adenda del 2026-10-28).

| ID | Título | Estado |
|----|--------|--------|
| [ADR-0001](ADR-0001-el-repositorio-es-un-entorno-de-desarrollo-no-un-plugin.md) | El repositorio es un entorno de desarrollo, no un plugin | Aceptada |
| [ADR-0002](ADR-0002-se-hereda-la-plataforma-del-aplicativo-de-eventos.md) | Se hereda la plataforma del aplicativo de eventos | Aceptada |
| [ADR-0003](ADR-0003-una-dimension-un-sitio.md) | Una dimensión, un sitio | Aceptada |
| [ADR-0004](ADR-0004-el-ciclo-del-diseno-son-los-estados-de-wordpress.md) | El ciclo del diseño son los estados de WordPress | Propuesta |
| [ADR-0005](ADR-0005-la-matricula-no-es-de-este-aplicativo.md) | La matrícula no es de este aplicativo | Aceptada |
| [ADR-0006](ADR-0006-los-permisos-se-deciden-en-el-servidor-campo-a-campo.md) | Los permisos se deciden en el servidor, campo a campo | Aceptada |
| [ADR-0007](ADR-0007-la-incidencia-cuelga-de-su-accion.md) | La incidencia cuelga de su acción | Aceptada |
| [ADR-0008](ADR-0008-la-migracion-va-a-un-sitio-limpio-y-el-actual-se-archiva.md) | La migración va a un sitio limpio y el actual se archiva | Propuesta |
| [ADR-0009](ADR-0009-la-accion-lleva-el-titulo-de-su-diseno.md) | La acción lleva el título de su diseño | Propuesta |
| [ADR-0010](ADR-0010-las-cifras-de-cierre-salen-de-la-ficha-de-la-accion.md) | Las cifras de cierre salen de la ficha de la acción | Propuesta |
| [ADR-0011](ADR-0011-los-ponentes-son-un-directorio-compartido-con-baja-motivada.md) | Los ponentes son un directorio compartido con baja motivada | Propuesta |
| [ADR-0012](ADR-0012-un-diseno-puede-sustituir-a-otro-y-los-ponentes-se-buscan-por-lo-impartido.md) | Un diseño puede sustituir a otro, y los ponentes se buscan por lo que han impartido | Propuesta |
| [ADR-0013](ADR-0013-el-catalogo-publico-es-una-pantalla-del-aplicativo.md) | El catálogo público es una pantalla del aplicativo y publica solo parte del diseño | Propuesta |
| [ADR-0014](ADR-0014-el-perfil-de-competencia-digital-se-elige-en-elidd-incrustada.md) | El perfil de competencia digital se elige en elidd, incrustada en la ficha | Propuesta |
| [ADR-0015](ADR-0015-la-isla-del-ponente-es-una-taxonomia-y-el-cargo-una-lista-cerrada.md) | La isla del ponente es una taxonomía y el cargo, una lista cerrada | Propuesta |
| [ADR-0016](ADR-0016-lo-que-ya-no-se-imparte-es-un-estado-del-diseno.md) | Lo que ya no se imparte es un estado del diseño: «Histórico» | Propuesta |
| [ADR-0017](ADR-0017-la-asesoria-consulta-los-disenos-finalizados-y-no-los-escribe.md) | La asesoría consulta los diseños finalizados y no los escribe | Propuesta |
| [ADR-0018](ADR-0018-el-servicio-imputa-la-accion-al-programa-activo-de-su-diseno.md) | Lo que asume el servicio de formación se imputa al programa activo del diseño | Propuesta |
| [ADR-0019](ADR-0019-la-asesoria-es-una-cuenta-del-sitio-con-su-tipo.md) | La asesoría es una cuenta del sitio, con su tipo en el perfil | Propuesta |
| [ADR-0020](ADR-0020-la-situacion-se-calcula-y-la-accion-se-entrega.md) | La situación de la acción se calcula, y la acción se entrega | Propuesta |
| [ADR-0021](ADR-0021-el-centro-donde-se-imparte-se-elige-del-catalogo-por-su-codigo.md) | El centro donde se imparte se elige del catálogo de centros, por su código | Propuesta |
| [ADR-0022](ADR-0022-la-asesoria-pertenece-a-un-centro-y-solo-ve-sus-incidencias.md) | La asesoría pertenece a un centro, y solo ve sus incidencias | Propuesta |
| [ADR-0023](ADR-0023-las-asesorias-se-dan-de-alta-pegando-la-lista-del-curso.md) | Las asesorías se dan de alta pegando la lista del curso | Propuesta |
| [ADR-0024](ADR-0024-quien-gestiono-la-accion-se-guarda-con-su-nombre.md) | Quién gestionó la acción se guarda con su nombre, y solo la asesoría la gestiona | Propuesta |
| [ADR-0025](ADR-0025-los-documentos-del-diseno-se-sirven-por-el-aplicativo.md) | Los documentos del diseño se guardan cerrados y se sirven por el aplicativo; la ficha técnica del catálogo, a cualquiera | Propuesta |
| [ADR-0026](ADR-0026-la-ayuda-es-una-pestana-con-capturas-en-su-propio-snippet.md) | La ayuda es una pestaña con guías y capturas, en su propio snippet, y las capturas las saca un guion | Propuesta |
| [ADR-0027](ADR-0027-las-sesiones-de-la-accion-son-una-lista-en-una-meta.md) | Las sesiones de una acción son una lista de día y horas en una meta, y el calendario pinta cada una | Propuesta |
| [ADR-0028](ADR-0028-el-catalogo-se-ofrece-como-datos-a-las-webs-que-lo-ensenan.md) | El catálogo se ofrece como datos a las webs que lo enseñan en sus páginas | Propuesta |
| [ADR-0029](ADR-0029-la-incidencia-deja-constancia-y-nadie-la-resuelve.md) | La incidencia deja constancia de un cambio, y nadie la resuelve | Propuesta |
| [ADR-0030](ADR-0030-el-expediente-interno-lo-pone-el-aplicativo-y-la-accion-se-completa.md) | El expediente interno lo pone el aplicativo, y la acción queda completada con el del servicio | Propuesta |
| [ADR-0031](ADR-0031-la-linea-estrategica-se-elige-de-una-lista-del-despliegue.md) | La línea estratégica se elige de una lista que da el despliegue | Propuesta |
| [ADR-0032](ADR-0032-todo-diseno-finalizado-esta-en-el-catalogo.md) | Todo diseño finalizado está en el catálogo público | Propuesta |
| [ADR-0033](ADR-0033-los-ponentes-se-ofrecen-por-isla-y-por-horas.md) | Los ponentes se ofrecen por recomendación, por isla y por horas | Propuesta |
