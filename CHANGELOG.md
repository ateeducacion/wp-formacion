# Changelog

Formato basado en [Keep a Changelog](https://keepachangelog.com/es-ES/1.1.0/)
y versionado [SemVer](https://semver.org/lang/es/).

La versión de este fichero es la **única** fuente de verdad: `make bundle` la
lee de la cabecera superior y la escribe en el `@version` del bundle.
`make release` crea el tag y la release en GitHub; el despliegue de los snippets
en el sitio de destino se hace después.

## [Unreleased]

## [1.0.10] — 2026-12-24

### Cambiado

- El kit se encarga de Plugin Check y de validar el informe. `make check-kit` verifica las referencias y los archivos generados. `make check-wp-env` aprovecha la provisión de PHPUnit. En Formación, `make capturas` prepara el PHP con `bundle --only=snippets/fmc-formacion-app.bundle.php` antes de abrir Playground. Después de tomar las capturas se regeneran los dos bundles.
- **El desarrollo pasa al kit `wp-snippet-app-kit`**. El empaquetador (los dos bundles, el del aplicativo y el de la ayuda con sus capturas), la sincronización con Code Snippets, el `Makefile` común, los presets de PHPCS, PHPMD y PHPUnit y el workflow de CI son los compartidos (adenda a la ADR-0002). El bundle de la ayuda sale idéntico y el del aplicativo cambia solo donde ya estaba previsto: líneas en blanco, espacios al final de algunas líneas y la descripción de la cabecera. El nombre, el ámbito, la prioridad, la etiqueta y el estado en Code Snippets no cambian
- PHP mínimo 8.3 en `composer.json`, `.phpcs.xml.dist` y la documentación
- `summary` exige también el informe SARIF de PHPMD. Se conserva el análisis semanal y la comparación con `main` en Code Scanning.

### Corregido

- `make provision` conserva la incidencia de demostración vinculada a la acción formativa en ejecuciones sucesivas. Si ya hay copias, las deja intactas.

### Eliminado

- `build/pack-snippet.php`, `build/pack-help.php`, `scripts/sync-snippets.php`, `scripts/snippet-check.php`, `scripts/lib/snippet-sync.php` y su test: los hace la CLI del kit (`make bundle`, `make sync-snippets`, `make check-snippets`)
- El workflow de actualización de skills (las del kit vienen con el kit)
- La skill `wp-project-triage`, que el kit ya no trae

## [1.0.9] — 2026-12-24

### Seguridad

- **El mapa del sitio de usuarios no enseña a quien solo firma diseños.** El catálogo público se ve igual

## [1.0.8] — 2026-12-21

### Cambiado

- **Las presentaciones, los recursos y los otros documentos de un diseño admiten hasta 250 MB cada uno**, no 50. Si el servidor tiene un límite de subida menor, la ficha enseña ese
- **Los documentos se descargan a trozos**, sin cargarlos enteros en memoria: uno grande ya no agota la memoria de PHP

## [1.0.7] — 2026-12-17

### Corregido

- **Los recursos de un diseño se pueden subir en ZIP**, además de en PDF: los diseños migrados los traían así y no se podían reemplazar. La sección pasa a llamarse «Recursos»

## [1.0.6] — 2026-12-15

### Corregido

- **La coordinación puede borrar cualquier acción formativa**: la manda a la papelera con expediente o sin él, en borrador o ya creada, para poder limpiar las que se crearon por duplicado. La asesoría sigue borrando solo sus borradores, y los diseños siguen siendo de administración

## [1.0.5] — 2026-12-04

### Cambiado

- **Las acciones en borrador se ven en amarillo**: en el calendario, rayadas y con el contorno a trazos, para no confundirlas con las aplazadas; en la lista, la fila entera, y la etiqueta «Borrador», también en la cabecera de la ficha
- **La leyenda del calendario trae «Borrador»**: al pulsarlo se ven solo los borradores

## [1.0.4] — 2026-12-02

### Añadido

- **El catálogo público se filtra por programa**, por ejemplo para enseñar solo los cursos de un programa a los centros. El filtro sale si la instalación tiene algún programa

### Cambiado

- **La asesoría sigue editando la acción que ha entregado** hasta que el servicio de perfeccionamiento le pone el expediente; desde entonces, los cambios van por incidencia, como antes. Estos cambios no dejan registro ni avisan a nadie (ADR-0020, adenda)
- **La asesoría manda a la papelera su acción en borrador**, con el icono de la papelera a la derecha de «Guardar borrador» y «Entregar», o desde su fila, y con confirmación. La entregada se sigue cancelando con una incidencia
- **El documento de identidad del ponente es obligatorio**. Quien edite un ponente que no lo tiene tendrá que rellenarlo para poder guardar
- **Al elegir ponente se ve su documento de identidad con tres asteriscos**, para distinguir a dos que se llaman igual: siempre el primer número y la letra. Los asteriscos van siempre en los mismos sitios para cada ponente, y el documento entero no llega a la pantalla
- **En un curso mixto, las horas en línea se ven junto al total de las sesiones** («+ 3 h en línea = 12 h»), con el aviso de que no se apuntan como sesión: vienen del diseño y ya contaban en las horas de la acción, en los listados y en lo impartido por cada ponente

## [1.0.3] — 2026-11-27

### Cambiado

- **Todo diseño finalizado sale en el catálogo público**. Desaparecen la casilla «Visible en el catálogo público», el ojo del listado de diseños y el filtro «Catálogo»: lo que no deba verse se deja en borrador o se pasa al histórico. **Antes de desplegar**, hay que repasar los diseños finalizados que no tenían la casilla marcada, porque pasan a verse, con su ficha técnica (ADR-0032)
- **«Con cargo al programa» solo sale si la asume el servicio**, que es quien carga a programas; con el área ya no. Lo ya guardado no se borra por editar otra cosa (ADR-0018, adenda)

## [1.0.2] — 2026-11-26

### Cambiado

- **«Abrir en elidd» abre el perfil en una ventana sobre la página**, en la ficha del diseño y en la del catálogo público, sin salir de ella; el resumen con los indicadores sale al pulsar «Generar». Con Ctrl, sin JavaScript o en una pantalla estrecha sigue abriendo su pestaña (ADR-0014)

## [1.0.1] — 2026-11-26

### Cambiado

- **Diseño del curso: la ficha técnica, en varios formatos**. Se puede subir en editable (DOC, DOCX u ODT) y también en PDF, uno por formato: al subir otro del mismo formato, sustituye al que había y deja los demás. El catálogo público y sus datos los ofrecen todos (ADR-0025)

### Corregido

- **El enlace al perfil de competencia digital lleva siempre a la herramienta**, con la selección del diseño, aunque el diseño lo guardara con la dirección de otra copia o de una página que ya no existe. Vale para «Abrir en elidd» y para el enlace que reciben las webs que enseñan el catálogo (ADR-0014)

## [1.0.0] — 2026-11-26

La primera versión que está en uso: el aplicativo ya es el planificador de
formación del área, con los datos del sistema anterior dentro.

### Añadido

- **Catálogo como datos: el perfil de competencia digital, ya resumido**. La ficha de un curso (`fmc/v1/catalogue/<id>`) trae `digcomp`: por áreas, cada competencia con el nivel más alto que trabaja el curso. Las webs que enseñan el catálogo pueden pintar el mismo cuadro que el aplicativo sin conocer el marco; `digcomp_url` sigue siendo el enlace al perfil entero (ADR-0028)

## [0.2.1] — 2026-11-26

### Cambiado

- **La ayuda de «Financiación», cada cosa en su sitio**: la sección dice solo quién asume el coste y cuándo se pide el programa. Cómo se pone solo el programa, y qué pasa si el diseño no está en ninguno vigente, va junto al campo «Con cargo al programa», que es donde se lee

## [0.2.0] — 2026-11-26

Lo que salió de la tercera revisión con la coordinación: quitar lo que no se
usa y dejar a la vista lo que se busca cada día.

### Añadido

- **El expediente interno lo pone el aplicativo** al crear la acción, con el prefijo que diga el despliegue (`fmc_internal_ref_prefix`). Es el que la asesoría da al servicio de perfeccionamiento. Va junto al del servicio, que ahora se llama «Expediente de perfeccionamiento», arriba en la ficha, bajo el título en la lista, en el calendario y en el CSV, cada uno en su línea. Bajo el título, el interno se nombra con ese prefijo —las siglas de la casa— (ADR-0030)
- **Estado «Completada»**: la acción entregada pasa a completada cuando el servicio le pone su expediente. Se filtra por borrador, entregada o completada, y quien pone el expediente tiene el contador «Sin expediente» (ADR-0030)
- **Al servicio de perfeccionamiento la planificación se le abre en lista**, con los dos expedientes en las primeras columnas
- **La leyenda del calendario filtra**: pulsar una situación, o «Sin expediente», enseña solo esas
- **«Las mías» y «Las de mi centro»**: la asesoría tiene a un clic, junto a los filtros de la planificación, las acciones de las que es responsable y las que gestiona su centro de referencia
- **El catálogo, como datos** para las webs que lo enseñan en sus páginas: `fmc/v1/catalogue`, público y de solo lectura. «Ver en el catálogo» lleva a donde diga el despliegue (`fmc_catalogue_url`) (ADR-0028)
- **Las tarjetas del catálogo llevan la imagen** del curso
- Botón **«Descargar»** en cada documento del diseño
- **Enviar una incidencia pide confirmar**: avisa de que no se puede modificar después y de que una cancelación o un cambio de fechas se aplican en el momento. Ahí mismo se recuerda que hay que hacer también el trámite en el sistema de gestión del servicio de perfeccionamiento; el despliegue lo dice con sus palabras (`fmc_incident_reminder`)

### Cambiado

- **La incidencia deja constancia y nadie la resuelve**: fuera aprobar y denegar, la campana y «pendiente / resuelta». Un solo cuadro obligatorio, «Justificación». Se elige el tipo —cambio de fechas, cambio de ponente, cancelación u otro cambio—, y la acción dice cuál fue (ADR-0029)
- **Un cambio de fechas mueve la acción** al enviar la incidencia, con sus sesiones los mismos días. Sin fecha nueva, queda aplazada (ADR-0029)
- **La acción cancelada sale tachada** y no va en el CSV, salvo que se filtre por «Cancelada»
- **El calendario, más limpio**: cada acción es una banda del color de su situación, sin borde lateral, y la leyenda usa esos mismos colores. Los días de la semana se quedan a la vista al bajar por el mes, el fin de semana vacío se estrecha en la vista de semana y la semana del mes que no trae ningún día laborable no se pinta
- **Fuera «Mandar a revisión»**: el diseño está en borrador, finalizado o en el histórico. Lo que estaba en revisión es un borrador (ADR-0004, adenda)
- **Un diseño en borrador solo pide el título**, para reservar su código. Lo demás se pide al marcarlo como finalizado
- **El listado de diseños sale por código**, del último al primero, con el código en la primera columna
- «Sale en el catálogo público» pasa a llamarse **«Visible en el catálogo público»**, sin letra pequeña
- **En el listado de diseños, el finalizado no lleva chapa**: es lo normal. Se marcan el borrador y el histórico, y un ojo junto al título dice si está visible en el catálogo público (tachado: finalizado, pero fuera)
- **Los diseños se ordenan también por tipo y por horas**
- **En el listado de acciones, las fechas van delante del título**: se lee como una agenda. Al servicio de perfeccionamiento le siguen saliendo primero los dos expedientes
- **Los listados, más limpios**: cabeceras en minúscula, títulos sin subrayar, chapas suaves con los colores del calendario y botones de fila sin cerco
- **El subtítulo de la acción deja de enseñarse** en la ficha, los listados, el calendario, el CSV y el buscador. Lo guardado se conserva (ADR-0009, adenda)
- **La línea estratégica se elige de una lista** que da el despliegue (`fmc_strategic_lines`). Sin lista, el campo no sale (ADR-0031)
- **«Con cargo al programa» solo sale si la asume el área o el servicio**. Lo ya guardado no se borra por editar otra cosa (ADR-0018, adenda)
- La cinta **!** del calendario marca la acción entregada que espera el expediente del servicio, y no la que no tiene plazas, que ya no se piden
- El correo de una incidencia dice en el asunto de qué tipo es y lleva los dos expedientes, las fechas y la justificación
- **Los filtros se aplican al cambiarlos**: desaparece el botón «Filtrar». Un desplegable o una fecha filtran al elegirlos; lo que se escribe, con Intro o con la lupa de «Buscar». «Búsqueda avanzada» pasa a llamarse **«Más filtros»**
- **Repaso de los textos de pantalla**, para que digan lo mismo con menos palabras: «Dar por finalizado» es **«Marcar como finalizado»**; «Devolver a borrador», «Volver a borrador»; la sección «Identidad» del diseño, «Datos generales»; «Qué se pide» de la incidencia, «Tipo de incidencia». Las cuentas se dicen en singular o en plural («1 acción», «3 acciones») y no con «(s)», y el aviso tras guardar dice qué se ha guardado («Incidencia creada»)

### Corregido

- **Cambiar de vista o de mes ya no pierde filtros**: se perdían la asesoría, el tipo de asesoría, el estado y las fechas
- El orden por código era el de un texto, y «A99» quedaba por delante de «A247»

## [0.1.4] — 2026-11-24

### Corregido

- **Documentos del diseño: la zona para añadir dice el tamaño máximo de verdad** («hasta 50 MB cada uno») y no «hasta 0 B». En un multisitio con la cuota de la biblioteca de medios agotada salía 0, aunque los documentos no van a la biblioteca y se podían subir igual

## [0.1.3] — 2026-11-24

### Cambiado

- **Documentos del diseño: cada documento es una ficha** con su tipo (PDF, DOCX, PPTX…), su nombre, su tamaño, un aspa para quitarlo y «Reemplazar». Quitar no borra nada hasta guardar: la ficha pasa a «Se quitará al guardar» con «Deshacer». La «Imagen representativa» enseña su miniatura (#101)
- **«+ Añadir» es una zona donde se pulsa o se sueltan los ficheros**; donde caben varios, elegir otra vez se suma a lo ya elegido, y cada fichero pendiente se puede quitar antes de guardar. Un fichero con un formato no admitido o que pasa del tamaño se marca en rojo antes de enviar, y la sección dice cuánto se puede subir entre todos en cada guardado: si se pasa, no deja guardar en vez de perder el formulario (#101)
- Soltar un fichero fuera de una zona ya no hace que el navegador lo abra y se pierda lo escrito; soltarlo sobre la ficha de un documento lo reemplaza (#101)
- Bootstrap pasa a la versión 5.3.9 (#98)

## [0.1.2] — 2026-11-17

### Cambiado

- **El calendario de acciones abre unas diez veces más rápido**: medido en local con unas 4000 acciones, la página pasa de 1,1–1,4 s a unos 0,1 s. La consulta de las fechas unía la tabla de metadatos consigo misma sin filtrar por clave y tardaba un segundo; ahora es una consulta escrita a mano que usa sus índices (unos 7 ms). Las tarjetas leen sus términos de la caché en vez de una consulta cada una (de 373 consultas a 17), y los desplegables de los filtros ya no cargan los metadatos de cada ponente

## [0.1.1] — 2026-11-17

### Corregido

- **«Diseño del curso» es un solo documento**: subir otro, también con «+ Añadir», quita el anterior. Antes quedaban los dos, y los dos se descargaban desde el catálogo. La ficha dice al subirlo que sale en el catálogo, y quien solo consulta ya no lee las instrucciones de subida
- El aviso de un formato no admitido dice qué formatos valen («Se admite DOC, DOCX u ODT»), y no la ayuda entera de la clase
- **El CSV de acciones escribe las sesiones** con su día y su horario, y no «Array»
- **El calendario no pierde acciones**: la que empieza en la semana o el día sin tener sesión en ellos sale en «Siguen en curso». La consulta solo trae lo que se cruza con el periodo, así que el tope de 500 ya no se llena con cursos de otros años
- **«Exportar CSV» desde el calendario exporta lo que se ve en él**: las acciones con sesión en el periodo, y no las que empiezan en él
- Al elegir el diseño de una acción antigua cuyo diseño es histórico, no sale el enlace a una ficha que no se puede abrir
- La ayuda ya no deja un hueco en blanco debajo de las preguntas frecuentes en pantallas anchas
- `make capturas` se para con un aviso si el puerto está ocupado o si Playground no arranca, en vez de esperar sin fin

### Cambiado

- El snippet «FMC — Ayuda» pasa a ámbito `front-end`: el escritorio deja de cargar sus 730 KB en cada petición (ADR-0026, adenda)

### Pendiente antes de desplegar

- En el sitio de destino, cambiar el ámbito del snippet «FMC — Ayuda» a «solo en el sitio» (`front-end`) al actualizarlo

## [0.1.0] — 2026-11-17

### Seguridad

- **Los documentos de un diseño ya no se descargan por su dirección**: estaban en la carpeta pública de subidas con su nombre de siempre, así que la escaleta o las presentaciones de un borrador o de un histórico se abrían sin sesión con solo saber la dirección. Ahora el fichero se guarda cerrado, con un nombre que no dice nada, y lo sirve el aplicativo a quien puede leer el diseño. Sin sesión, el enlace lleva al acceso y vuelve al documento
- `make protect-documents` mueve al almacén cerrado lo que ya estaba subido; se puede repetir sin miedo
- `make up` y `make coverage` abren antes el almacén del sitio local: al arrancar, wp-env copia las subidas al sitio de los tests y no podía leer un documento cerrado. En local ese cierre no protege nada, y el aplicativo vuelve a cerrar cada documento al leerlo

### Añadido

- **Al elegir el diseño de una acción se ve qué trae**: su tipo, su modalidad y sus horas, debajo del desplegable y antes de guardar, con un enlace a su ficha. Ayuda a no confundir dos diseños de título parecido o un curso mixto
- **Pestaña «Ayuda» con guías paso a paso y capturas**: qué es un diseño y qué es una acción, quién hace qué, cómo se escribe un diseño, cómo se agenda una acción, cómo se pide un cambio con una incidencia y cómo la resuelve el servicio, y preguntas frecuentes. Llega en su propio snippet, «FMC — Ayuda», que hay que desplegar junto al aplicativo; sin él, la pestaña no sale (ADR-0026)
- `make capturas` rehace todas las capturas de la ayuda desde Playground con los datos de demostración, que ahora traen ponentes, acciones en el mes en curso y una incidencia pendiente, todo inventado
- **La ficha técnica se descarga desde el catálogo público**: la ficha de un curso del catálogo lista sus documentos de «Diseño del curso», que se descargan sin sesión, como en el catálogo anterior. El resto de los documentos sigue siendo de trabajo
- **Las sesiones de una acción se eligen, no se escriben**: una fila por sesión con su día y su horario, «+ Añadir sesión» y el total de horas. Cada sesión tiene que caer en las fechas de la acción, y el calendario pinta cada una en su día, con su horario. Lo que se escribió a mano en «Días y horas» se conserva y se ve debajo, de solo lectura (ADR-0027)

### Cambiado

- **El documento «Diseño del curso» es el fichero maestro del diseño**, y la ficha lo dice: ahí va la versión vigente, guardada en el aplicativo; el histórico de versiones sigue en la nube

### Pendiente antes de desplegar

- Comprobar que el sitio de destino tiene de 500 MB a 1 GB de espacio de subida para los documentos de los diseños
- Crear en el sitio de destino el snippet nuevo **«FMC — Ayuda»** (`snippets/fmc-help.bundle.php`), activo y con ámbito global, además de actualizar el del aplicativo
- Pasar `make protect-documents` en el destino, o su equivalente, para cerrar los documentos de diseño que ya estaban subidos

## [0.0.13] — 2026-11-02

### Añadido

- **Las acciones del sistema anterior dicen quién las gestionó**: aquel sistema guardaba la asesoría como texto y no como cuenta, así que la mayoría de lo migrado llegó sin ella. Ese nombre se enseña ahora debajo del campo —«Asesoría en el sistema anterior: …»— mientras no se elija una cuenta
- **La acción guarda el nombre de su asesoría junto a la cuenta**, como ya hacía con el centro: borrar una cuenta deja de borrar el histórico

### Cambiado

- **En «Asesoría responsable» solo salen las asesorías**: la coordinación y el servicio de perfeccionamiento dejan de ofrecerse, porque no imparten ni gestionan formación. Quien fue asesoría y ya no lo es se queda en las acciones que gestionó, en cursiva y con su aviso, pero no se puede volver a elegir
- **Elegir un curso escolar lleva el calendario a ese curso**: si el mes que se está viendo no es de él, se va a septiembre, que es por donde empieza. Antes el filtro no movía el calendario y parecía que no hacía nada, porque manda el mes que se ve. Después, las flechas siguen mandando

## [0.0.12] — 2026-11-01

### Añadido

- **«Usuarios → Alta de asesorías»**: se pega la lista del curso —nombre, apellidos, correo, DNI y código del centro de referencia, separados por punto y coma, tabulador o coma, en el orden que sea— y a cada persona se le pone el perfil de asesoría, el tipo elegido para toda la lista y su centro. Quien ya tiene cuenta en la red se añade a este sitio; quien no la tiene la estrena con el DNI de usuario y **sin recibir ningún correo**. Volver a pegar la lista no duplica a nadie: completa lo que falte
- La misma pantalla puede **quitar la asesoría a quien no esté en la lista**, del tipo que se esté actualizando, para poner al día el reparto a principio de curso. La cuenta no se borra: pierde el perfil y lo recupera pegándola otra vez. Y hay una casilla, marcada de serie, para **ver antes qué haría sin tocar nada**

### Cambiado

- **La asesoría responsable va antes del ámbito, y lo pone**: al elegirla, el ámbito pasa a ser el de su centro de referencia, y con él se acotan los centros donde se imparte. Las dos cosas se pueden cambiar a mano después, que es lo que ocurre cuando la acción la organiza otro ámbito
- **Los centros que se ofrecen siguen al ámbito elegido en la ficha**, sin tener que guardar: al cambiar el ámbito se vuelve a pedir ese campo, con su lista y su línea de ayuda. Antes se quedaban los del ámbito con el que se abrió la ficha —o el catálogo entero, en una acción nueva—, que es lo que hacía parecer que no filtraba
- **La casilla «Por videoconferencia» se alinea con el campo del centro**, en vez de subirse a la altura de su etiqueta

### Corregido

- **La asesoría de una acción antigua ya no se pierde al guardar**: si quien la gestionó dejó de ser asesoría —cambió de destino o salió del reparto del curso—, su nombre desaparecía del desplegable y guardar la ficha dejaba la acción sin asesoría. Ahora se sigue ofreciendo, **en cursiva y con el aviso «— ya no es asesoría»**, para que se vea que está ahí porque la acción es antigua y no porque se pueda elegir. Elegir, solo se eligen las asesorías de ahora, que es lo que el servidor ya comprobaba

## [0.0.11] — 2026-11-01

### Cambiado

- **El listado de acciones se abre por el curso en marcha**: es lo que se consulta a diario, y pedir de golpe las de todos los cursos era lo que hacía lenta la pantalla. El desplegable «Curso escolar» dice en qué curso se está mirando, y con «Todos» se busca en el histórico como antes. Los contadores de situación cuentan también ese curso
- **«Tipo de asesoría» se va a «Búsqueda avanzada»**: a la vista se quedan «Buscar», «Situación» y «Curso escolar», que caben holgados; el tipo de asesoría, con los demás filtros, en el panel desplegable, donde la etiqueta cabe entera
- **El panel de «Búsqueda avanzada» se cierra con una X** en su esquina, además de volviendo a pulsar el botón
- **Las pantallas no repiten el título de la pestaña**: el listado de acciones, el de diseños, el de ponentes, el de incidencias y el calendario se quedan sin el titular y sin la línea que describía la pantalla, porque la pestaña activa ya lo dice. La tabla empieza más arriba. El título sigue siendo el encabezado del documento para quien usa un lector de pantalla, y las fichas conservan el suyo, que es el nombre de lo que se está viendo. La única línea que se mantiene es la que avisa a la asesoría de que los diseños se consultan finalizados y de solo lectura
- **El pie ya no repite el nombre del aplicativo**: está en la cabecera de todas las pantallas. En el pie se queda solo lo que pone quien despliega: quién está detrás y los enlaces legales

## [0.0.10] — 2026-11-01

### Cambiado

- **El pie reparte en dos lo que pone quien despliega**: quién está detrás, a la izquierda; los enlaces legales, a la derecha, como en los aplicativos hermanos. Antes salían pegados al nombre del aplicativo, porque el grupo de enlaces no tenía ningún estilo. En pantalla estrecha los enlaces bajan a su propia línea. El contenido del pie sigue siendo configuración de cada instalación

## [0.0.9] — 2026-11-01

Lo que salió de la reunión del 2026-10-30 con las asesorías TIC y el servicio
de perfeccionamiento: la ficha de la acción se queda en lo que de verdad se
rellena, y el listado vuelve a abrirse.

### Cambiado

- **Un programa que ya no está vigente no se puede elegir**: la ficha del diseño y la de la acción ofrecen solo los vigentes. El que la entrada ya tuviera se queda, con el aviso «— ya no está vigente», para que guardar no lo borre; y si no hay ningún programa marcado como vigente, se ofrecen todos. Los filtros del listado siguen ofreciéndolos todos, que es por donde se busca lo migrado
- **La tarjeta de filtros se abre contraída**: a la vista se quedan «Buscar», «Situación», «Curso escolar» y «Tipo de asesoría»; los demás filtros entran en **«Búsqueda avanzada»**, que se despliega al pulsarla y que se abre sola —con el número de filtros puestos al lado— cuando se llega con alguno aplicado. Ningún filtro se pierde
- **El centro donde se imparte solo ofrece los del ámbito** que gestiona la acción, en vez del catálogo entero, y lo dice debajo del campo. Son los centros que tienen por centro de referencia el del ámbito; mientras la copia local del catálogo no traiga ese dato, los de su isla. El centro ya guardado se conserva aunque sea de otro ámbito o ya no esté activo

- **El expediente es el primer campo de la ficha de la acción**: es el que más se busca y el único que rellena el servicio de perfeccionamiento, que ya no tiene que bajar hasta el final de la ficha para ponerlo
- Una acción está **en un plan de formación, en un seminario o en ninguno**: ya no son tres casillas que se puedan marcar a la vez, sino una elección, con «No está incluida en ninguno» de serie
- El expediente del plan o del seminario sale **justo debajo de esa elección**, y solo cuando se elige una de las dos
- «Expediente de formación» se llama ahora **«Expediente del plan o del seminario»**, para que no se confunda con el expediente de la propia acción
- La sección «Fechas» pasa a ser **«Fechas y horas»**: el horario de las sesiones se escribe ahí
- **La modalidad y las horas son las del diseño**: no se teclean en la acción, se copian del diseño al guardar —y se actualizan si se cambia de diseño—, y la ficha las enseña en su resumen, junto al curso escolar y las horas totales

### Eliminado

- De la ficha de la acción: **plazas, modalidad, horas presenciales, horas en línea, desdoblar, horas con desplazamiento y matrícula en línea**. Las plazas y la matrícula las lleva el sistema de gestión del servicio; la modalidad y las horas son del diseño. Pedirlas aquí era duplicar el dato y arrastrar la diferencia
- **Itinerario formativo**: ya no existe, ni como campo ni como opción
- **Criterios de certificación** y **espacio del curso en la plataforma**: están en la ficha técnica del diseño y en la plataforma del servicio
- **Técnico de la empresa** y **petición de servicio**: solo hacían falta cuando una empresa gestionaba la formación

Ninguna de esas claves se borra del aplicativo: lo que guardó el sistema
anterior se conserva y sigue saliendo en el CSV de lo migrado.

### Corregido

- **Las incidencias y las acciones de un centro del profesorado son de todas sus asesorías**, y no solo de quien tecleó la ficha. En la reunión no se pudo abrir una incidencia sobre una acción del propio centro registrada por otra persona: ahora se puede, se leen y se editan los borradores del centro, y lo entregado sigue cambiándose por incidencia. Sin «Centro de referencia» en el perfil, todo sigue como antes (adenda de ADR-0022)

- **El listado de acciones formativas no llegaba a pintarse**: en un sitio con unos miles de acciones, cada contador de situación —«Impartiéndose», «Realizada», «Aplazada», «Cancelada»— tardaba medio minuto, así que la vista «Lista» agotaba el tiempo del servidor y el calendario parecía la única que funcionaba. Ahora la situación se consulta con subconsultas y los cinco contadores salen en milésimas
- Filtrar el listado o el calendario por situación era igual de lento, y también se ha arreglado
- Elegir la asesoría responsable, o filtrar por ella, hacía dos consultas por cada cuenta de asesoría del sitio; ahora se leen todas de una vez
- **`make check` vuelve a estar en verde**: `make phpmd` llevaba en rojo desde antes de esta reunión. La comprobación de las opciones de la ficha se ha partido en tres y los avisos que quedan —cifras que pdepend no recalcula aunque el método se parta— están en la línea base, con el motivo escrito en ella

### Pendiente antes de desplegar

- **Poner al día el catálogo de centros** en «Ajustes → Centros educativos», con «Actualizar ahora». El acotado del centro donde se imparte necesita que la copia local diga a qué centro de referencia pertenece cada centro, y ese campo es nuevo en el catálogo maestro; mientras no se sincronice, se acota por isla. El cron lo hace una vez al día
- **Rellenar «Centro de referencia»** en la ficha de cada cuenta de asesoría que no lo tenga: sin él, ni las incidencias del centro ni el acotado del centro donde se imparte cambian nada para esa persona

## [0.0.8] — 2026-10-28

### Añadido

- **Una campana en la cabecera con las incidencias pendientes** y un enlace a ellas (adenda de la [ADR-0007](docs/adr/ADR-0007-la-incidencia-cuelga-de-su-accion.md)). La ve solo quien las resuelve —el servicio de perfeccionamiento, la coordinación y la administración—, porque es su cola de trabajo y se vacía al resolverlas

### Cambiado

- La lista de incidencias se abre por las **pendientes**. «Todas» y el contador del total siguen trayéndolas todas
- Una incidencia sin resolución guardada cuenta como pendiente: es lo que trae lo importado, y es justo lo que hay que ver

## [0.0.7] — 2026-10-28

### Cambiado

- **Los perfiles se llaman como los llama quien los usa**: el rol que da los diseños por finalizados pasa de «Validación de formación» a «Coordinación de formación», y «Servicio de formación», a «Servicio de Perfeccionamiento». Los sitios ya desplegados cogen el rótulo nuevo en la siguiente carga; los permisos y los identificadores de los roles no cambian
- El rótulo de cada rol se puede poner desde el despliegue con el filtro `fmc_role_labels`, porque cómo se llama un perfil en un organigrama no se versiona (adenda de la [ADR-0002](docs/adr/ADR-0002-se-hereda-la-plataforma-del-aplicativo-de-eventos.md)). El filtro cambia el rótulo y nada más: las capacidades siguen saliendo del código
- Los documentos, las ayudas de las fichas y los datos de ejemplo dicen «coordinación» y «servicio de perfeccionamiento». Las ADR ya publicadas no se reescriben: la traducción de nombres está en el [registro de ADR](docs/adr/registro.md)

## [0.0.6] — 2026-10-28

### Añadido

- **Centro de referencia de la asesoría** ([ADR-0022](docs/adr/ADR-0022-la-asesoria-pertenece-a-un-centro-y-solo-ve-sus-incidencias.md)): en el perfil del escritorio, elegido del catálogo de centros y guardado por su código
- Una acción formativa nueva se abre con la asesoría responsable y el ámbito ya propuestos —quien la crea y el ámbito de su centro—, y los dos se pueden cambiar antes de guardar

### Cambiado

- Cada asesoría ve solo las incidencias de sus acciones y las que ha abierto; el servicio de formación y la validación las siguen viendo todas
- Cualquier asesoría edita la ficha de cualquier ponente, y no solo la que dio de alta ella (adenda de la [ADR-0011](docs/adr/ADR-0011-los-ponentes-son-un-directorio-compartido-con-baja-motivada.md))
- La papelera de ponentes, con quién dio de baja a quién y por qué, sigue siendo solo de la validación

### Pendiente antes de desplegar

- Rellenar el centro de referencia en el perfil de cada asesoría: sin él no se propone ámbito y todo queda como hoy

## [0.0.5] — 2026-10-27

Lo que sale de la segunda revisión del aplicativo, el 2026-10-27: el porqué está en el §10 de [REQ-0001](docs/requisitos/REQ-0001-aplicativo-de-formacion.md), en la [ADR-0016](docs/adr/ADR-0016-lo-que-ya-no-se-imparte-es-un-estado-del-diseno.md) y la [ADR-0017](docs/adr/ADR-0017-la-asesoria-consulta-los-disenos-finalizados-y-no-los-escribe.md), y en las adendas de la 0004, la 0012 y la 0015.

### Añadido

- **Estado «Histórico» para los diseños** ([ADR-0016](docs/adr/ADR-0016-lo-que-ya-no-se-imparte-es-un-estado-del-diseno.md)): lo que ya no se imparte se pasa a histórico desde la ficha, y se recupera de él
- Un diseño histórico no sale en el catálogo público ni se puede elegir, y en el listado de diseños tiene su propio contador, aparte de los vigentes
- Solo la validación pasa un diseño a histórico o lo recupera
- **Lo que ha impartido cada ponente, acción por acción**: en el listado, «N acción(es)» abre un menú con las más recientes, cada una a su ficha, y el enlace al listado de acciones de ese ponente
- **Buscar ponentes por lo que se les recomienda**: el filtro «Impartido o recomendado» encuentra también a quien se recomienda para un diseño con esas palabras en el título o en el código, aunque todavía no lo haya impartido
- **Si no hay ninguna cuenta de asesoría**, la ficha de la acción dice por qué «Asesoría responsable» sale vacía
- **Tipo de asesoría** ([ADR-0019](docs/adr/ADR-0019-la-asesoria-es-una-cuenta-del-sitio-con-su-tipo.md)): TIC, STEAM u otra, en el perfil del usuario del escritorio, que pone la administración; se guarda por sitio
- Al elegir la asesoría responsable de una acción, cada cuenta lleva su tipo al lado, y el guardado comprueba que es una cuenta de asesoría del sitio
- El listado y el calendario de acciones se filtran por asesoría y por tipo de asesoría
- **El programa se imputa solo** ([ADR-0018](docs/adr/ADR-0018-el-servicio-imputa-la-accion-al-programa-activo-de-su-diseno.md)): si la acción la asume el servicio de formación, su programa es el programa activo que cubre el diseño
- Si el diseño no está en ningún programa activo, la acción no se guarda con el servicio de formación y se avisa de que la asume el centro
- Los programas llevan una casilla «Activo» en el escritorio de WordPress, que marca la administración
- Cada despliegue pone sus nombres a las opciones de «Asumida por» con el filtro `fmc_funders`
- **La situación de la acción se calcula** ([ADR-0020](docs/adr/ADR-0020-la-situacion-se-calcula-y-la-accion-se-entrega.md)): en blanco hasta que empieza, «Impartiéndose» en sus fechas y «Realizada» cuando pasan
- **La incidencia dice qué pide**: un cambio, aplazar la acción, con sus fechas nuevas, o cancelarla; al enviarla, la acción queda aplazada o cancelada, y una aplazada vuelve a ir por sus fechas cuando se le ponen las nuevas
- Al abrir una incidencia se avisa por correo a quien dice el despliegue con el filtro `fmc_incident_recipients`
- Una acción cancelada no cuenta horas, ni en lo impartido de los ponentes ni en la ficha ni en el CSV
- **La acción se guarda en borrador o se entrega**: el borrador sale marcado en el calendario y solo lo ven quien lo escribe y quien gestiona; entregada, la asesoría ya no la cambia y pide los cambios con una incidencia
- El listado de acciones se filtra por borrador o entregada, y el CSV lleva la situación
- **Cada temática dice lo que engloba**: al pasar por ella en el selector y debajo de la elegida, con la descripción del término
- **El centro donde se imparte se elige del catálogo de centros** ([ADR-0021](docs/adr/ADR-0021-el-centro-donde-se-imparte-se-elige-del-catalogo-por-su-codigo.md)), buscando por su nombre o su código; la acción guarda el código, y el nombre al lado para el calendario, el listado y el CSV
- El catálogo es una copia local que se pone al día sola cada día; si una descarga llega mal, se sigue con la copia anterior
- **«Ajustes → Centros educativos»** en el escritorio: la administración pone la dirección del listado de centros, ve el estado de la copia y la actualiza sin esperar

### Cambiado

- **El aplicativo se llama «Planificador de formación»**, y sus pestañas, «Planificación de acciones formativas» (el calendario) y «Diseño de acciones formativas»
- En el escritorio de WordPress, el menú de los diseños pasa a llamarse «Diseños de acciones formativas»
- El botón de alta de una acción dice «Agendar acción formativa», y en la ficha del diseño, «Agendar una acción con este diseño»
- **La asesoría consulta los diseños y no los escribe** ([ADR-0017](docs/adr/ADR-0017-la-asesoria-consulta-los-disenos-finalizados-y-no-los-escribe.md)): ve solo los finalizados, en la misma ficha de solo lectura y con sus documentos
- La asesoría no abre borradores ni históricos, tampoco tecleando la dirección
- La asesoría deja de poder subir ficheros: ya no sube documentos de diseño, y con ese permiso veía en la mediateca los de todos los diseños
- En un sitio ya desplegado, las capacidades de escribir diseños se le quitan a la asesoría en cuanto se despliega esta versión, sin hacer nada más
- **Solo se elige lo finalizado**: el diseño de una acción y «Recomendado para» ofrecen los diseños finalizados, estén o no en el catálogo público
- Lo que ya estaba elegido se conserva, con su estado al lado
- El guardado también lo comprueba: una acción con un diseño sin finalizar no se guarda, aunque el formulario llegue con él
- Pasar un diseño a histórico no pide completar los campos obligatorios
- **Al finalizar un diseño, los que sustituye pasan a histórico**, en vez de quedarse como estaban; «Sustituye a» lo explica en la ficha
- Cada diseño sustituido pasa a histórico una sola vez: si se recupera a mano, no vuelve a él
- El diseño nuevo puede llevar el mismo título que el que sustituye
- **El expediente lo pone solo el servicio de formación**: la validación deja de poder escribirlo, también en los sitios ya desplegados
- La ficha de la acción ya no tiene proceso, situación tecleada, negociado ni responsable del servicio
- **Las horas del diseño son obligatorias según la modalidad**: presencial, las presenciales; en línea, las en línea; mixta, las dos
- **El código del diseño lleva tres cifras**, y tras el `A999` viene el `B001`
- El número de un diseño borrado no vuelve a darse, aunque se borre definitivamente
- **Documentos del diseño**: el diseño y la escaleta de las sesiones se suben en editable (DOC, DOCX u ODT), las presentaciones en PPT, PPTX u ODP, y los recursos en PDF, para conservar la versión
- El centro escrito a mano antes se conserva, y la ficha lo enseña hasta que se elige uno de la lista; ya no se escribe a mano
- **La acción ya no pide los plazos de matrícula**: el inicio y el fin de la matrícula, su enlace, las listas provisional y definitiva y las reclamaciones se rellenan en el sistema de gestión del servicio; quedan la fecha de inicio, la de fin y los días y horas de las sesiones
- **El cargo del ponente distingue la etapa**: infantil y primaria, secundaria y bachillerato, formación profesional, escuela oficial de idiomas, o docente en activo sin etapa indicada

### Pendiente antes de desplegar

- **Volver a importar** con el importador de `.local/`, que ahora trae lo histórico del sistema anterior como «Histórico» y el cargo por etapa
- **El logotipo** de quien despliega va en `brand` del filtro `fmc_chrome`, en el snippet de despliegue
- **Desplegar también el snippet de roles**, que es el que le quita a la asesoría el permiso de subir ficheros
- **Marcar los programas activos** en el escritorio de WordPress: la migración no marca ninguno
- **Revisar el mapa de temáticas** viejas a nuevas, que es provisional, antes de importar
- **Poner el tipo de asesoría** en el perfil de cada cuenta de asesoría
- **Poner los destinatarios del aviso de incidencias** con el filtro `fmc_incident_recipients` en el snippet de despliegue

## [0.0.4] — 2026-10-22

Lo que sale de la primera revisión del aplicativo, el 2026-10-21: el porqué está en el §9 de [REQ-0001](docs/requisitos/REQ-0001-aplicativo-de-formacion.md) y en las ADR de la 0009 a la 0012.

### Añadido

- **Ponentes por lo que han impartido** ([ADR-0012](docs/adr/ADR-0012-un-diseno-puede-sustituir-a-otro-y-los-ponentes-se-buscan-por-lo-impartido.md)): filtro «Ha impartido» por palabra clave sobre los títulos y subtítulos de sus acciones, combinable con el prefijo del expediente y las fechas de inicio. Cada ponente dice cuántas acciones y cuántas horas ha impartido, y el listado se ordena por acciones, horas o zona.
- **Un diseño puede sustituir a otros** ([ADR-0012](docs/adr/ADR-0012-un-diseno-puede-sustituir-a-otro-y-los-ponentes-se-buscan-por-lo-impartido.md)): los ponentes recomendados para el diseño sustituido cuentan como recomendados para el nuevo, y el viejo sigue consultable como histórico.
- **Baja motivada de ponentes** ([ADR-0011](docs/adr/ADR-0011-los-ponentes-son-un-directorio-compartido-con-baja-motivada.md)): asesoría y validación mandan a la papelera cualquier ponente diciendo por qué, y queda quién, cuándo y el motivo. Se hace con el botón rojo «Dar de baja» de la barra de guardar, que pide el motivo en un aviso. La validación y la administración ven la papelera, con el motivo, desde el listado.
- **Aviso de protección de datos** en la ficha del ponente. El texto legal lo pone quien despliega con el filtro `fmc_privacy_notice`.
- **Calendario por semana y por día**, además de por mes. Calendario y listado de acciones pasan a ser una sola pestaña, «Acciones formativas», que se abre en el calendario; el listado de siempre es su vista «Lista». La cabecera es la misma en todas las vistas, para que nada se mueva al cambiar, y el periodo —flechas, «Hoy», título y recuento— va debajo de los filtros. Cambiar de vista conserva la fecha. Todas las vistas exportan a CSV; desde el calendario, lo que empieza en el periodo que se ve. Los enlaces viejos a la pestaña del calendario siguen llevando a él.
- **Listado de acciones: «Expediente empieza por»**, y la búsqueda de texto también encuentra por número de expediente. Con las fechas de inicio y el CSV, da lo que hoy se filtra a mano en una hoja de cálculo.
- **Incidencias pendientes a la vista**: la acción que tiene una se marca en el listado y en el calendario, y hay un filtro para verlas.
- **Catálogo público** ([ADR-0013](docs/adr/ADR-0013-el-catalogo-publico-es-una-pantalla-del-aplicativo.md)): `?fmc_catalogo=1` lista, sin sesión, los diseños finalizados que están en el catálogo, con búsqueda por título o código y filtros de tipo, modalidad y temática; `?fmc_curso=ID` es la ficha de un curso, con su descripción, destinatarios, objetivos, contenidos y perfil de competencia digital. La página que el tema daba a cada diseño lleva ahora a esa ficha, y un diseño fuera del catálogo ya no se ve por su dirección. Enlaces: «Ver el catálogo público» en el listado de diseños y «Ver en el catálogo» en la ficha.
- **Las tablas se ordenan por sus cabeceras**, en el servidor y en los dos sentidos: acciones por título o fechas, diseños por título o código, ponentes por nombre, isla o lo impartido, e incidencias por fecha. Lo que no tiene el dato va al final; filtrar, paginar, los contadores y el CSV respetan el orden.
- **El perfil de competencia digital se elige en elidd sin salir de la ficha** ([ADR-0014](docs/adr/ADR-0014-el-perfil-de-competencia-digital-se-elige-en-elidd-incrustada.md)): «Elegir los indicadores en elidd» la abre incrustada en un diálogo, con lo ya elegido, y su «Guardar» escribe la selección en el campo. La ficha y el catálogo pintan la tabla que da elidd al generar: por áreas y con sus colores, el nivel más alto de cada competencia, y todos al pasar el ratón. El filtro `fmc_digcomp_tool` apunta a otra copia de elidd; sin él, la pública. Necesita la versión de elidd con el modo incrustado.
- **La barra de administración de WordPress** sale en el aplicativo para la administración, y para quien ha cambiado a otro usuario con WPFront User Role Editor, para que pueda volver. Nunca dentro del panel lateral.

### Cambiado

- **La isla y el cargo del ponente se eligen de una lista** ([ADR-0015](docs/adr/ADR-0015-la-isla-del-ponente-es-una-taxonomia-y-el-cargo-una-lista-cerrada.md)). La isla o zona es una taxonomía nueva, `fmc_zone`, cuyas islas crea cada instalación. El cargo tiene tres opciones: docente en activo, docente jubilado y no docente o externo.
- **Al elegir los ponentes de una acción**, cada uno ocupa dos líneas: el nombre con «★ Recomendado» o «No disponible», y debajo su isla, su cargo y lo que ha impartido. Los no disponibles se pueden seguir añadiendo, pero salen en gris y al final de la lista.
- **Observaciones del ponente en un bocadillo**, junto al nombre, con un tooltip de Bootstrap: en el listado se leen al pasar el ratón y enteras al pulsarlo, y también al elegir ponentes para una acción. Para el tooltip se carga el JavaScript de Bootstrap 5.3.8, desde jsDelivr con SRI.
- **Los ponentes recomendados siguen al diseño**: al elegir o cambiar el diseño de la acción, su estrella se pone al día y suben los primeros de la lista, sin guardar ni recargar.
- **El título de la acción es el de su diseño** ([ADR-0009](docs/adr/ADR-0009-la-accion-lleva-el-titulo-de-su-diseno.md)): se pone al crearla y al cambiarle el diseño, y no se edita. Las acciones que ya tienen otro título lo conservan. El subtítulo se ve debajo del título en el listado, en el calendario y en la cabecera de la ficha, nunca en su lugar.
- **El código del diseño lo pone el aplicativo**: el siguiente al más alto, con el mismo prefijo. Nadie lo edita.
- **Toda asesoría consulta cualquier ponente** ([ADR-0011](docs/adr/ADR-0011-los-ponentes-son-un-directorio-compartido-con-baja-motivada.md)), documento de identidad incluido, de solo lectura. Cada una sigue editando solo los que dio de alta.
- **«Recomendado para» solo ofrece diseños del catálogo** ([ADR-0012](docs/adr/ADR-0012-un-diseno-puede-sustituir-a-otro-y-los-ponentes-se-buscan-por-lo-impartido.md)), en la ficha del ponente y en el filtro del listado, con el código delante del título para buscar por él. Las recomendaciones ya guardadas se conservan. Los filtros con buscador ocupan media fila y el elegido se ve en una línea.
- **El panel lateral se abre por encima de la barra de WordPress**, y los avisos, por encima del panel.
- **Los enlaces del aplicativo dentro del panel se quedan en el panel** («Abrir una incidencia», «Sobre la acción», cada incidencia de la ficha). Antes, los que no llevaban la clase del panel llevaban a la ficha suelta, sin estilos; y si esa dirección se abre como página —otra pestaña, un marcador—, ahora se pinta entera.
- **El título de una ficha nueva concuerda**: «Nueva incidencia», «Nueva acción formativa», «Nuevo diseño de curso», «Nuevo ponente».
- **Los botones de cada fila son iconos** —lápiz para editar, ojo para ver, aviso para abrir una incidencia y papelera para borrar—, con su nombre al pasar el ratón y para los lectores de pantalla. Los iconos son Bootstrap Icons 1.11.3, desde jsDelivr con SRI, como el resto de librerías.
- **En la lista de acciones, el expediente va debajo del título**: una columna menos, y «Ámbito y centro» tiene más sitio.
- **Ponentes sin tarjetas de recuento**: no tienen estados que contar. Encima de la tabla sale cuántos encuentran los filtros y, para la validación, el enlace a la papelera y de vuelta.
- **La asesoría abre cualquier acción publicada** desde el calendario o el listado, de solo lectura; sigue editando solo las suyas.
- El aspecto del aplicativo —cabecera, pestañas, menú de usuario, pie y paleta— se iguala al de los aplicativos hermanos. `fmc_chrome` admite una pieza más, `brand`, para el logotipo y el nombre de la organización delante del del aplicativo.

### Corregido

- **El snippet del aplicativo no se podía guardar con Code Snippets 4**, que dice «Cannot redeclare class MetaTypes»: su validador lee el código sin ejecutarlo y no ve la guarda contra la doble carga. Ahora cada clase va en su `class_exists()`, y las interpolaciones `{$…}`, que descuadraban al validador, se escriben sin llaves. `make snippet-check` vuelve a pasar.
- **«Recomendado para» confundía la posición en la lista con un diseño**: un ponente con dos recomendados contaba como recomendado también para el diseño número 1, porque la búsqueda miraba con `LIKE` dentro de la lista guardada. Ahora la lista se lee en PHP.

### Eliminado

- **«Cifras y cierre» de la acción** ([ADR-0010](docs/adr/ADR-0010-las-cifras-de-cierre-salen-de-la-ficha-de-la-accion.md)): matriculados, asistentes y certificados, documentación del expediente, entrega al servicio y proceso completado salen de la ficha, del resumen y del CSV. Se llevan en el sistema de gestión del servicio de formación; lo que ya esté guardado se conserva.
- **Exportar ponentes a CSV** ([ADR-0011](docs/adr/ADR-0011-los-ponentes-son-un-directorio-compartido-con-baja-motivada.md)): el botón desaparece y el servidor rechaza la exportación aunque se pida a mano.
- **«Áreas de competencia digital»** sale del formulario del diseño: se trabaja con el perfil de competencia. Los datos se conservan.

### Pendiente antes de desplegar

- Un snippet del despliegue que conteste al filtro `fmc_privacy_notice` con el texto legal del tratamiento de datos. Sin él, la ficha del ponente enseña un texto genérico.
- **Las islas o zonas** se crean en el destino (`fmc_zone`), y los ponentes que ya estén allí pasan su isla del campo de texto antiguo al término, y su profesión libre a uno de los tres cargos. Hasta entonces salen sin isla ni cargo, y guardar una ficha deja el cargo vacío.

## [0.0.3] — 2026-10-07

### Corregido

- **El calendario enseñaba a una asesoría los borradores de acciones ajenas**, con su título y su enlace, que el listado sí le escondía: la consulta del calendario se saltaba el filtro de visibilidad.

### Añadido

- **El filtro `fmc_chrome`**, vacío por defecto: lo que quien despliega añade a la cabecera (analítica, aviso de cookies) y al pie (enlaces legales) del aplicativo, sin versionarlo.
- Tests de las pantallas del aplicativo —listados, calendario, ficha de edición, documentos, enrutado y permisos por perfil—: la cobertura pasa del 56 % al 97 %, y Codecov exige el 90 % al proyecto y a cada PR.

### Cambiado

- Bootstrap entra en `package.json` con la misma versión que se carga de jsDelivr, como Tom Select y SweetAlert2; un test comprueba que cada librería del CDN coincide.
- Members deja de formar parte del entorno: los roles y sus capacidades salen del código. WPFront User Role Editor se queda, para suplantar a alguien y probar el aplicativo con su perfil.

## [0.0.2] — 2026-10-07

### Corregido

- El snippet del aplicativo se desactivaba al guardarlo en Code Snippets: su validador tomaba el método `count()` de los listados por una redeclaración de la función de PHP. Se renombra, y un test impide que un método vuelva a llamarse como una función nativa.

## [0.0.1] — 2026-10-07

Primera versión publicada: la que se lleva al sitio de destino.

### Añadido

- **Esqueleto del aplicativo de formación**, sobre la misma plataforma que el aplicativo de eventos ([ADR-0002](docs/adr/ADR-0002-se-hereda-la-plataforma-del-aplicativo-de-eventos.md)): entorno wp-env y Playground, empaquetado en un snippet, sincronización con Code Snippets, CI, comprobación de publicación y skills de agentes.
- **Cuatro tipos de contenido**: diseño de curso, acción formativa, ponente e incidencia, cada uno con sus capacidades.
- **Cuatro taxonomías**, una por dimensión: programa, temática, área de competencia digital y ámbito ([ADR-0003](docs/adr/ADR-0003-una-dimension-un-sitio.md)).
- **El ciclo del diseño con los estados de WordPress**: la asesoría escribe y manda a revisión; solo la validación lo da por finalizado, y finalizado ya no lo edita la asesoría ([ADR-0004](docs/adr/ADR-0004-el-ciclo-del-diseno-son-los-estados-de-wordpress.md)).
- **Permisos por campo en el servidor**: el número de expediente y la resolución de una incidencia solo los guarda el servicio de formación, aunque otro los mande ([ADR-0006](docs/adr/ADR-0006-los-permisos-se-deciden-en-el-servidor-campo-a-campo.md)).
- **Tres roles**: validación, asesoría y servicio de formación.
- **Requisitos, decisiones y plan de implantación y migración** en `docs/`.
- **El aplicativo en la portada del sitio**: tras iniciar sesión se abre directamente, con la cabecera y las pestañas del aplicativo de eventos.
- **Calendario mensual** de acciones: el color es la situación, el punto dice quién la paga, y las cintas marcan el desdoble y los datos incompletos. Con los filtros de ámbito, curso escolar, programa, modalidad, proceso y situación.
- **Listados** de acciones, diseños, ponentes e incidencias, con contadores que filtran, filtros y paginación.
- **Fichas de edición** por secciones para los cuatro tipos. Lo que no le toca a cada perfil sale deshabilitado y, además, no se guarda aunque se mande.
- **El ciclo del diseño en la ficha**: la asesoría guarda el borrador o lo manda a revisión; solo la validación lo da por finalizado o lo devuelve a borrador.
- **Incidencias desde su acción**: nacen colgadas de ella y pendientes.
- **Panel lateral para editar y añadir**, como en eventos: «Editar», el título de cada fila, «+ Añadir» y las acciones del calendario abren la ficha en un panel de Bootstrap que se desliza desde la derecha. Se guarda sin salir de él; al cerrarlo, la vista de debajo se recarga si se guardó algo.
- **Listas de varios con buscador** (Tom Select): ponentes, programas, áreas de competencia y diseños recomendados se ven como etiquetas con su «×» y se añaden escribiendo. Las listas largas de una sola opción —diseño, asesoría, ámbito— también llevan buscador.
- **Borrar, solo administración**, con confirmación de SweetAlert2: manda a la papelera.
- **Ajustes a partir del uso del sistema anterior** (comparando pantalla a pantalla):
  - Calendario de lunes a viernes (el fin de semana solo si ese mes hay algo), con el centro donde se imparte y quién asume el coste y de qué programa en cada acción; filtros por tipo y por ponente.
  - Listado de acciones con expediente, ámbito y centro, ponentes, tipo y horas, fechas con el texto de días y horas, y estado; «Incidencia» en cada fila; filtro por rango de fechas de inicio.
  - **Exportar CSV** en todos los listados, con los filtros aplicados y todas las columnas de la ficha: el «informe a la carta» de antes.
  - Catálogo con miniatura, competencias y marca de «en el catálogo»; filtro por catálogo.
  - Ponentes con contacto y diseños recomendados; filtro «recomendado para».
  - Incidencias con expediente, ámbito, quién la creó, motivos y resolución; la incidencia se llama como su acción.
  - El selector de diseño dice el tipo; lo que la acción deja en blanco (modalidad, horas) se toma del diseño; «Crear una acción con este diseño» desde un diseño finalizado; enlace para añadir un ponente que no está en la lista.
  - **Editor enriquecido** (el TinyMCE de WordPress) en los textos con formato: descripción, objetivos, contenidos, metodología… y en las observaciones y criterios de la acción.
- **Documentos del diseño**: imagen representativa, diseño, minutaje, material de apoyo y otros documentos. Cada uno se sube, se cambia por otro o se quita desde la ficha, y se comprueba su formato real (un texto con extensión .pdf no entra). Los del sistema anterior salen como enlaces.
- **Las reglas de los formularios anteriores**: las horas presenciales y en línea según la modalidad, el expediente de formación solo si la acción va en un plan o seminario, los criterios de certificación solo en línea o mixta, las observaciones de una incidencia solo si está resuelta; mínimos y máximos (horas, plazas, desdoble, cifras); y sin repetir el título de un diseño, el expediente de una acción ni el documento de identidad de un ponente. Lo que se oculta se guarda vacío.
- **Todos los campos del sistema anterior** que siguen en uso: planes e itinerario de formación, expediente de formación, línea estratégica, horas con desplazamiento, matrícula en línea, petición de servicio, personal del servicio y de la empresa, y documentos.
- El correo electrónico del ponente es obligatorio.
