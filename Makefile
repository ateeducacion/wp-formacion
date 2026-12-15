# Makefile del aplicativo. Los objetivos comunes vienen del kit, en
# vendor/ateeducacion/wp-snippet-app-kit/make/common.mk, y `make help` los
# lista. El montaje y los puertos de wp-env salen de snippet-app.json.
#
# Para redefinir un objetivo del kit, nómbrelo en SNIPPET_APP_OVERRIDES y
# escriba su receta después del include. SNIPPET_APP_CHECK son los objetivos
# propios que `make check` lanza antes de los tests.
#
# El destino puede ser un subsitio de un multisitio, y en una red wp-cli manda
# al sitio principal salvo que se le diga a cuál. El wp-env local es de un solo
# sitio, así que APP_URL va vacío y no se añade nada; contra una red se pasa la
# dirección del subsitio:
#
#   make provision APP_URL=http://localhost:8858/formacion

# La versión de wp-env es la de package.json: npx usa la instalada en
# node_modules, que es la que ya usaba el aplicativo. El kit trae otra fijada
# por defecto; aquí manda la del aplicativo.
WP_ENV = npx @wordpress/env

SNIPPET_APP_OVERRIDES = start-if-not-running
SNIPPET_APP_CHECK = check-public check-provision test-js test-plugin-check

include vendor/ateeducacion/wp-snippet-app-kit/make/common.mk

# Desde un clon limpio, sin vendor/, make instala las dependencias, rehace este
# include y vuelve a empezar.
vendor/ateeducacion/wp-snippet-app-kit/make/common.mk:
	composer install

# ─── Lo propio del aplicativo ────────────────────────────────────────────────

up-info::
	@echo "  Diseños:          http://localhost:$(APP_PORT)/wp-admin/edit.php?post_type=fmc_design"
	@echo "  Acciones:         http://localhost:$(APP_PORT)/wp-admin/edit.php?post_type=fmc_action"
	@echo "  Ponentes:         http://localhost:$(APP_PORT)/wp-admin/edit.php?post_type=fmc_speaker"
	@echo "  Incidencias:      http://localhost:$(APP_PORT)/wp-admin/edit.php?post_type=fmc_incident"
	@echo "  Demo:             validacion | asesoria | asesoria2 | servicio  (password)"

# Abre en el portátil el almacén de documentos del sitio local.
# Al arrancar, wp-env copia el WordPress de desarrollo —subidas incluidas— al de
# los tests, y no puede leer un documento cerrado en 0200 (ADR-0025). En local
# ese modo no protege nada (el montaje de Docker lo ignora): se abren, y el
# aplicativo los vuelve a cerrar en cuanto lee cada uno.
open-local-store:
	@DIR="$$($(WP_ENV) status 2>/dev/null | sed -n 's/.*install path: //p')/WordPress/wp-content/uploads/fmc-private"; \
	[ ! -d "$$DIR" ] || chmod -R u+r "$$DIR"

# El del kit no abre el almacén antes de arrancar; este sí, y por eso se
# redefine (ADR-0025).
start-if-not-running: check-docker open-local-store
	@if [ "$$(curl -s -o /dev/null -w '%{http_code}' http://127.0.0.1:$(APP_PORT))" = "000" ]; then \
		echo "El entorno no está en marcha. Arrancando wp-env..."; \
		$(WP_ENV) start --update; \
	else \
		echo "El entorno ya está en marcha en el puerto $(APP_PORT); no se arranca de nuevo."; \
	fi

# La copia de los tests no puede leer un documento cerrado en 0200 (ADR-0025).
test coverage: open-local-store

clean: check-docker ## Resetea los entornos (desarrollo y tests) y los vuelve a provisionar
	$(WP_ENV) reset development
	$(WP_ENV) reset tests
	@$(MAKE) provision

destroy: ## Destruye por completo los entornos de wp-env
	$(WP_ENV) destroy

logs: ## Muestra los logs del entorno
	$(WP_ENV) logs

shell: ## Abre una shell bash en el contenedor CLI
	$(WP_ENV) run cli bash

seed-demo: start-if-not-running ## Rehace los datos de demostración: usuarios, diseños y acciones
	@$(WP_ENV) run cli wp $(WP_URL) eval-file $(APP_MOUNT)/scripts/seed-demo.php

protect-documents: start-if-not-running ## Mueve los documentos de los diseños al almacén privado (ADR-0025; idempotente)
	@$(WP_ENV) run cli wp $(WP_URL) eval-file $(APP_MOUNT)/scripts/protect-documents.php

# Los guiones de assets/js con Vitest y jsdom: sin wp-env ni navegador, así que
# entra en `check`. La cobertura queda en artifacts/coverage-js/.
test-js: ## Ejecuta los tests unitarios de los guiones de assets/js (Vitest)
	npm run test:js

check-public: ## Comprueba que no se filtra nada que no pueda ir a un repositorio público
	node scripts/check-public.mjs

check-provision: ## Comprueba que la provisión propaga los fallos obligatorios
	node scripts/check-provision.mjs

test-plugin-check: ## Prueba el veredicto de Plugin Check sin arrancar wp-env
	sh tests/shell/test-check-plugin-report.sh

# ─── Plugin Check ─────────────────────────────────────────────────────────────
#
# Plugin Check son las comprobaciones con las que WordPress.org revisa un
# plugin: escapado tardío, saneado, consultas directas, i18n, encolados. Este
# repositorio **no es un plugin** (ADR-0001) y no va a serlo, pero el código sí
# es el mismo que corre dentro de WordPress, así que las comprobaciones valen.
#
# Para poder pasarlas se monta un envoltorio **desechable**: una carpeta de
# plugin con una cabecera de mentira y los snippets dentro, que se crea, se
# revisa y se borra. Nada de eso entra en el repositorio ni se despliega.
#
# Dos comprobaciones quedan fuera, y por escrito:
#
#   plugin_readme     No hay readme.txt ni lo va a haber: esto no se sube al
#                     directorio de WordPress.org. AGENTS.md lo prohíbe.
#   offloading_files  Las librerías se cargan desde jsDelivr con SRI, y es una
#                     decisión tomada (ADR-0002), no un descuido.
#
# **Los avisos también tumban.** No se pasa `--ignore-warnings`: con esas dos
# exclusiones el código sale a cero avisos, así que tragárselos solo serviría
# para que el primero que aparezca no lo vea nadie. Y por eso el recuento mira
# ERROR **y** WARNING: quitar la bandera sin contar los avisos habría sido no
# quitarla.

PLUGIN_CHECK_SLUG = fmc-formacion
PLUGIN_CHECK_DIR = .fmc-plugin-check

check-plugin: start-if-not-running bundle ## Pasa WordPress Plugin Check sobre el código de los snippets
	@$(WP_ENV) run cli wp plugin is-installed plugin-check || $(WP_ENV) run cli wp plugin install plugin-check --color
	@$(WP_ENV) run cli wp plugin is-active plugin-check || $(WP_ENV) run cli wp plugin activate plugin-check --color
	@rm -rf $(PLUGIN_CHECK_DIR)
	@mkdir -p $(PLUGIN_CHECK_DIR)/$(PLUGIN_CHECK_SLUG)
	@cp snippets/*.php $(PLUGIN_CHECK_DIR)/$(PLUGIN_CHECK_SLUG)/
	@php build/plugin-check-wrapper.php $(PLUGIN_CHECK_DIR)/$(PLUGIN_CHECK_SLUG)/$(PLUGIN_CHECK_SLUG).php
	@$(WP_ENV) run cli sh -c "rm -rf wp-content/plugins/$(PLUGIN_CHECK_SLUG) && cp -R $(APP_MOUNT)/$(PLUGIN_CHECK_DIR)/$(PLUGIN_CHECK_SLUG) wp-content/plugins/$(PLUGIN_CHECK_SLUG)" > /dev/null
	@echo "Pasando WordPress Plugin Check..."
	@INFORME=$$(mktemp); \
	$(WP_ENV) run cli wp plugin check $(PLUGIN_CHECK_SLUG) \
		--exclude-checks=plugin_readme,offloading_files \
		--color > "$$INFORME" 2>&1; \
	ESTADO=$$?; \
	cat "$$INFORME"; \
	sh scripts/check-plugin-report.sh "$$ESTADO" "$$INFORME"; \
	VEREDICTO=$$?; \
	rm -f "$$INFORME"; \
	$(WP_ENV) run cli rm -rf wp-content/plugins/$(PLUGIN_CHECK_SLUG) > /dev/null 2>&1 || true; \
	rm -rf $(PLUGIN_CHECK_DIR); \
	exit $$VEREDICTO

# ─── Publicación ─────────────────────────────────────────────────────────────

# Version comes from the CHANGELOG heading, never from the tag: the bundle is
# committed before tagging, so a tag-derived version could never match it.
# The '#' must be escaped: in a variable assignment make would treat it as a
# comment and swallow the rest of the $(shell ...) call.
FMC_VERSION = $(shell grep -m1 -o '^\#\# \[[0-9.]*\]' CHANGELOG.md | sed 's/[^0-9.]//g')

release: ## Etiqueta la versión del CHANGELOG y publica la release en GitHub
	@test -n "$(FMC_VERSION)" || { echo "Sin cabecera '## [X.Y.Z]' en CHANGELOG.md"; exit 1; }
	@git diff --quiet && git diff --cached --quiet || { echo "Árbol sucio: haz commit antes de publicar."; exit 1; }
	@$(MAKE) --no-print-directory bundle
	@git diff --quiet -- snippets/ || { echo "El bundle no estaba regenerado: haz commit de snippets/ y repite."; exit 1; }
	@grep -q "@version $(FMC_VERSION)" snippets/fmc-formacion-app.bundle.php \
		&& grep -q "@version $(FMC_VERSION)" snippets/fmc-help.bundle.php \
		|| { echo "Algún bundle no lleva la versión $(FMC_VERSION)."; exit 1; }
	@git rev-parse -q --verify "refs/tags/v$(FMC_VERSION)" >/dev/null \
		&& { echo "El tag v$(FMC_VERSION) ya existe: sube la versión en CHANGELOG.md."; exit 1; } || true
	@echo "Publicando v$(FMC_VERSION)..."
	@awk '/^## \[/{if (n++) exit} n' CHANGELOG.md | tail -n +2 > /tmp/fmc-release-notes.md
	git tag -a "v$(FMC_VERSION)" -m "v$(FMC_VERSION)"
	git push origin "v$(FMC_VERSION)"
	gh release create "v$(FMC_VERSION)" --title "v$(FMC_VERSION)" --notes-file /tmp/fmc-release-notes.md
	@echo "Publicada v$(FMC_VERSION). Los snippets se despliegan después en el sitio de destino."

# ─── Capturas de la ayuda ────────────────────────────────────────────────────

# Las capturas salen de Playground con los datos de demostración, nunca de un
# sitio con datos reales: se versionan en un repositorio público.
CAPTURAS_PORT ?= 9410
capturas: ## Rehace las capturas de la ayuda (assets/help/img) y regenera su snippet
	@# Primero el bundle del aplicativo, para que Playground enseñe lo de ahora.
	@# `bundle` empaqueta también la ayuda, y una captura nueva aún no existe:
	@# si falla por eso, crea el fichero vacío que nombra el diagnóstico y
	@# repite; el guion lo rehace con la imagen de verdad.
	@$(MAKE) --no-print-directory bundle
	@# Con el puerto ocupado se capturaría otro sitio, quizá uno viejo: se para.
	@if curl -s -o /dev/null 'http://127.0.0.1:$(CAPTURAS_PORT)/'; then \
		echo "El puerto $(CAPTURAS_PORT) ya está ocupado: pare lo que lo usa o pruebe con CAPTURAS_PORT=otro."; exit 1; \
	fi
	@mkdir -p artifacts; \
	npx @wp-playground/cli@$(PLAYGROUND_CLI_VERSION) server --blueprint=blueprint-local.json \
		--mount=.:/wordpress/$(APP_MOUNT) \
		--mount=./scripts/mu-plugins:/wordpress/wp-content/mu-plugins \
		--port=$(CAPTURAS_PORT) > artifacts/capturas-playground.log 2>&1 & PG=$$!; \
	trap "kill $$PG 2>/dev/null" EXIT; \
	n=0; until curl -s -L -b '' 'http://127.0.0.1:$(CAPTURAS_PORT)/?fmc_catalogo=1' | grep -q 'Catálogo de formación'; do \
		n=$$((n + 1)); \
		if [ $$n -ge 100 ] || ! kill -0 $$PG 2>/dev/null; then \
			echo "Playground no ha arrancado; lo que dijo está en artifacts/capturas-playground.log:"; tail -20 artifacts/capturas-playground.log; exit 1; \
		fi; \
		sleep 3; \
	done; \
	node scripts/help-screenshots.mjs http://127.0.0.1:$(CAPTURAS_PORT)
	@$(MAKE) --no-print-directory bundle

.PHONY: open-local-store seed-demo protect-documents test-js check-public check-provision test-plugin-check check-plugin release capturas
