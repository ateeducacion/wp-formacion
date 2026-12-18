# Skills de agentes

Las copias canónicas de las skills viven aquí, y `.claude/skills/` lleva una
**copia** de cada una, no un enlace.

Copia y no enlace por una razón concreta: **en Windows los enlaces simbólicos no
funcionan** salvo que se habiliten a mano —modo desarrollador o privilegio de
creación—, y parte del equipo trabaja ahí. `gh skill` tampoco enlaza: copia. Así
el árbol es el mismo en macOS, Linux y Windows, y quien clone el repositorio ve
las skills sin configurar nada.

El precio es que cada skill está dos veces y las dos hay que mantenerlas a la
vez. De eso se encarga `make skills-sync` (la CLI del kit): copia las skills
del kit en las dos carpetas e iguala la copia `.claude` de las propias con las
canónicas de `.agents`, sin borrar nada. `make check-skills` comprueba que las
copias coinciden, y `make check` lo incluye, así que una copia desincronizada
no llega a `main`.

La regla al elegirlas: **una skill copiada y no usada envejece en silencio y
acaba dando instrucciones falsas**, así que aquí solo están las que este
repositorio va a abrir de verdad. Las de fuera van **verbatim**: las hechas a
medida de otro aplicativo no valen —traen su dominio dentro— y publicarlas
sería publicar el suyo
([ADR-0002](../../docs/adr/ADR-0002-se-hereda-la-plataforma-del-aplicativo-de-eventos.md)).

## Las tres clases de skill

- **Del kit**: llegan con `vendor/bin/snippet-app skills:sync`, llevan su
  `LICENSE` y se actualizan al actualizar el kit con Composer. **No** se
  actualizan aquí con `gh skill update`.
- **De terceros, propias del aplicativo**: se instalan **solo** para Copilot y
  se copian después, y cada una se actualiza por separado desde su origen. Así
  la procedencia queda en el frontmatter del `SKILL.md`
  (`metadata.github-repo`, `github-path`, `github-tree-sha`).

  ```bash
  gh skill add <repo> <skill> --agent github-copilot
  gh skill update <skill>
  make skills-sync
  ```

  No instales `--agent claude-code` ni `--agent grok`: escribiría en
  `.claude/skills/` por su cuenta y la canónica dejaría de ser la de
  `.agents/skills/`.
- **Propias del aplicativo** (`changelog`): se mantienen a mano en
  `.agents/skills/<nombre>/` y se copian con `make skills-sync`.

No reformatees las de terceros: divergir de upstream complica su actualización.

Las nueve que trae el kit (`blueprint`, `github-actions-hardening`,
`playwright-cli`, `wp-code-snippets`, `wp-performance`, `wp-playground`,
`wp-plugin-development`, `wp-plugin-security` y `wp-wpcli-and-ops`) llegan con
`vendor/bin/snippet-app skills:sync`, llevan su `LICENSE` y se actualizan al
actualizar el kit. Las que el kit no trae se gestionan aquí con `gh skill`; una
que el kit deje de traer no se borra sola.

## Las que hay

### Seguridad

| Skill | Léela antes de | Origen |
|---|---|---|
| `wp-plugin-security` | Entrada, salida, nonces, capacidades, formularios, ficheros | [`fernandotellado/ai-skills`](https://github.com/fernandotellado/ai-skills) |
| `github-actions-hardening` | Tocar `.github/workflows/*.yml`: permisos del `GITHUB_TOKEN`, acciones sin fijar, inyección por `pull_request_target` | [`github/awesome-copilot`](https://github.com/github/awesome-copilot) |

Las de seguridad se leen juntas con la política de permisos de la casa: toda
decisión de «puede o no puede» pasa por las capacidades de WordPress
(`map_meta_cap`, `auth_callback`), y esconder algo con `pre_get_posts`
**no es protegerlo**.

### WordPress

| Skill | Léela antes de | Origen |
|---|---|---|
| `wp-plugin-development` | Hooks, CPT, admin, shortcodes, capacidades, enqueue — **no** empaquetado | [`WordPress/agent-skills`](https://github.com/WordPress/agent-skills) |
| `wp-performance` | Perfilar consultas, listados y frontal | ídem |
| `wp-wpcli-and-ops` | Escribir o tocar algo de `scripts/`, que corre con `wp eval-file` | ídem |
| `blueprint` / `wp-playground` | Editar `blueprint*.json` o usar `make playground` | ídem |

### Pruebas

| Skill | Léela antes de | Origen |
|---|---|---|
| `playwright-cli` | Automatizar el navegador, como en `make capturas` | [`microsoft/playwright-cli`](https://github.com/microsoft/playwright-cli) |

### Despliegue

| Skill | Léela antes de | Origen |
|---|---|---|
| `wp-code-snippets` | Leer, comparar o llevar un snippet al sitio de destino con `npm run snippets` | [`erseco/code-snippets-client`](https://github.com/erseco/code-snippets-client) |

### Propias

| Skill | Léela antes de |
|---|---|
| `changelog` | Abrir un bloque de versión en `CHANGELOG.md` y publicar con `make release` |

Esta sí es de la casa, así que se mantiene aquí y no se actualiza desde ningún
upstream. Está adaptada de otro aplicativo del equipo: se conserva el método
—dónde está el corte, cómo se clasifica un PR, qué no entra— y se cambia todo
lo que era suyo.

Recuerda [ADR-0001](../../docs/adr/ADR-0001-el-repositorio-es-un-entorno-de-desarrollo-no-un-plugin.md):
la arquitectura de este repositorio prevalece sobre lo que recomiende una skill
genérica de WordPress. Aquí no se crea un fichero bootstrap de plugin, ni
cabeceras de plugin, ni `readme.txt`, ni hooks de activación, ni se asume que en
producción existan rutas relativas a un plugin.
