<?php
/**
 * The documents of a design: upload, replace and remove, by kind.
 *
 * @package Fmc
 */

namespace Fmc\PublicFront;

use Fmc\PostType\PostTypes;

/**
 * Los documentos de un diseño son adjuntos de WordPress colgados de él, con el
 * fichero en un almacén privado (ADR-0025).
 *
 * Siguen siendo adjuntos para que la lista, el orden y la imagen destacada los
 * lleve WordPress; lo que cambia es dónde está el fichero y quién lo sirve. El
 * fichero va al almacén cerrado de {@see DocumentStore}, con nombre aleatorio,
 * y lo sirve el aplicativo en `?fmc_documento=ID`
 * tras preguntar si quien lo pide puede leer el diseño. Nunca el servidor web:
 * un borrador o un histórico solo los lee quien los escribe (ADR-0016), y eso
 * no vale nada si el fichero se descarga por su dirección física.
 *
 * La excepción es la ficha técnica —la clase «Diseño del curso»— de un diseño
 * que está en el catálogo: esa es pública, como lo es la ficha del catálogo.
 *
 * La clase de cada adjunto va en su meta `_fmc_kind`, y el nombre con el que
 * se subió, en `_fmc_name`. Cada clase admite sus formatos y ni uno más: se
 * comprueba el tipo real del fichero, no su extensión.
 */
final class Documents {

	/**
	 * Attachment meta holding the kind.
	 */
	public const KIND_META = '_fmc_kind';

	/**
	 * Attachment meta holding the name the file was uploaded with.
	 */
	public const NAME_META = '_fmc_name';

	/**
	 * `?fmc_documento=ID`: the download of one document.
	 */
	public const ARG = 'fmc_documento';

	/**
	 * Kinds that anyone may download when their design is in the catalogue.
	 */
	public const PUBLIC_KINDS = array( 'design' );

	/**
	 * Kinds the catalogue shows without being a download: the image of a card.
	 *
	 * La imagen representativa se sube para el catálogo. Mientras el diseño
	 * está en él, la ve cualquiera, como su ficha; fuera de él, solo quien lee
	 * el diseño.
	 */
	public const SHOWN_KINDS = array( 'image' );

	/**
	 * Kinds the browser may keep and revalidate with an ETag.
	 *
	 * La miniatura de la imagen representativa sale en la ficha cada vez que
	 * se abre. Con `no-cache` el navegador la guarda pero pregunta siempre: el
	 * permiso se comprueba en cada petición igual, y si no ha cambiado se
	 * contesta 304 sin mandar la imagen otra vez.
	 */
	public const REVALIDATED_KINDS = array( 'image' );

	/**
	 * Hook registration.
	 *
	 * @return void
	 */
	public static function register(): void {
		add_filter( 'wp_get_attachment_url', array( self::class, 'attachment_url' ), 10, 2 );
	}

	/**
	 * URL of a document: the application's, never the file's.
	 *
	 * @param int $attachment_id Attachment.
	 * @return string
	 */
	public static function url( int $attachment_id ): string {
		return add_query_arg( self::ARG, $attachment_id, home_url( '/' ) );
	}

	/**
	 * The URL WordPress gives for a document is the application's.
	 *
	 * Así ninguna pantalla —la mediateca, la REST, una plantilla— reparte la
	 * dirección física: toda descarga pasa por la comprobación.
	 *
	 * @param string|false $url           URL WordPress computed.
	 * @param int          $attachment_id Attachment.
	 * @return string|false
	 */
	public static function attachment_url( $url, $attachment_id ) {
		return '' === (string) get_post_meta( (int) $attachment_id, self::KIND_META, true ) ? $url : self::url( (int) $attachment_id );
	}

	/**
	 * Name to show for a document: the one it was uploaded with.
	 *
	 * @param int $attachment_id Attachment.
	 * @return string
	 */
	public static function name( int $attachment_id ): string {
		$name = (string) get_post_meta( $attachment_id, self::NAME_META, true );
		return '' !== $name ? $name : basename( (string) get_attached_file( $attachment_id ) );
	}

	/**
	 * The kinds of document, with what each one accepts.
	 *
	 * `per_format` is for a kind that keeps one document of each format: a new
	 * one replaces the one of its format and leaves the others.
	 *
	 * @return array<string, array{label:string, help:string, mimes:array<string, string>, multiple:bool, max_mb:int, per_format?:bool}>
	 */
	public static function kinds(): array {
		// Del diseño y de la escaleta se suben los editables; para conservar la
		// versión, los recursos en PDF (issue #11), o en un ZIP cuando son varios
		// ficheros, como los traen los diseños migrados.
		$texts  = array(
			'doc'  => 'application/msword',
			'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
			'odt'  => 'application/vnd.oasis.opendocument.text',
		);
		$slides = array(
			'ppt'  => 'application/vnd.ms-powerpoint',
			'pptx' => 'application/vnd.openxmlformats-officedocument.presentationml.presentation',
			'odp'  => 'application/vnd.oasis.opendocument.presentation',
		);
		$pdf    = array( 'pdf' => 'application/pdf' );
		return array(
			'image'    => array(
				'label'    => 'Imagen representativa',
				'help'     => 'JPG, PNG o GIF de hasta 3 MB. Se ve en el catálogo.',
				'mimes'    => array(
					'jpg|jpeg' => 'image/jpeg',
					'png'      => 'image/png',
					'gif'      => 'image/gif',
				),
				'multiple' => false,
				'max_mb'   => 3,
			),
			// Es la ficha técnica y el fichero maestro del diseño: la versión
			// vigente, en editable y, si se quiere, también en PDF. Uno por
			// formato; las versiones anteriores siguen donde se guardaban (issue
			// #26). De un curso del catálogo los descarga cualquiera (ADR-0025).
			'design'   => array(
				'label'      => 'Diseño del curso',
				'help'       => 'En formato editable (DOC, DOCX u ODT) y, si quiere, también en PDF. Uno por formato, la versión vigente. Se descargan desde el catálogo.',
				'mimes'      => array_merge( $texts, $pdf ),
				'multiple'   => true,
				'per_format' => true,
				'max_mb'     => 20,
			),
			'sessions' => array(
				'label'    => 'Escaleta de las sesiones',
				'help'     => 'En formato editable: DOC, DOCX u ODT.',
				'mimes'    => $texts,
				'multiple' => true,
				'max_mb'   => 20,
			),
			'slides'   => array(
				'label'    => 'Presentaciones',
				'help'     => 'En formato editable: PPT, PPTX u ODP.',
				'mimes'    => $slides,
				'multiple' => true,
				'max_mb'   => 250,
			),
			'support'  => array(
				'label'    => 'Recursos',
				'help'     => 'En PDF, para conservar la versión, o en ZIP si son varios ficheros.',
				'mimes'    => array_merge( $pdf, array( 'zip' => 'application/zip' ) ),
				'multiple' => true,
				'max_mb'   => 250,
			),
			'extra'    => array(
				'label'    => 'Otros documentos',
				'help'     => 'Cualquier otro documento del diseño: PDF, DOC, DOCX, ODT o ZIP.',
				'mimes'    => array_merge( $pdf, $texts, array( 'zip' => 'application/zip' ) ),
				'multiple' => true,
				'max_mb'   => 250,
			),
		);
	}

	/**
	 * Attachments of a design, by kind.
	 *
	 * @param int $post_id Design.
	 * @return array<string, \WP_Post[]>
	 */
	public static function of( int $post_id ): array {
		$out = array_fill_keys( array_keys( self::kinds() ), array() );
		if ( ! $post_id ) {
			return $out;
		}
		foreach ( get_children(
			array(
				'post_parent' => $post_id,
				'post_type'   => 'attachment',
				'orderby'     => 'menu_order date',
				'order'       => 'ASC',
			)
		) as $attachment ) {
			$kind = (string) get_post_meta( $attachment->ID, self::KIND_META, true );
			if ( isset( $out[ $kind ] ) ) {
				$out[ $kind ][] = $attachment;
			}
		}
		return $out;
	}

	/**
	 * Whether the current user may change the documents of a design.
	 *
	 * @param int $post_id Design.
	 * @return bool
	 */
	public static function can_manage( int $post_id ): bool {
		return current_user_can( 'upload_files' ) && current_user_can( 'edit_post', $post_id );
	}

	/**
	 * Check one uploaded file against its kind.
	 *
	 * @param string               $kind Kind.
	 * @param array<string, mixed> $file One entry shaped like `$_FILES['x']`.
	 * @return string Empty when valid, the reason otherwise.
	 */
	public static function check( string $kind, array $file ): string {
		$def = self::kinds()[ $kind ] ?? null;
		if ( ! $def ) {
			return 'Tipo de documento desconocido.';
		}
		if ( ! empty( $file['error'] ) ) {
			return 'No se ha podido subir «' . $file['name'] . '».';
		}
		if ( (int) $file['size'] > $def['max_mb'] * MB_IN_BYTES ) {
			return '«' . $file['name'] . '» supera el máximo de ' . $def['max_mb'] . ' MB.';
		}
		$type = wp_check_filetype_and_ext( (string) $file['tmp_name'], (string) $file['name'], $def['mimes'] );
		if ( empty( $type['type'] ) || ! in_array( $type['type'], $def['mimes'], true ) ) {
			return '«' . $file['name'] . '» no tiene un formato admitido. Se admite ' . self::formats( $def['mimes'] ) . '.';
		}
		return '';
	}

	/**
	 * «DOC, DOCX u ODT»: the extensions a kind accepts, to say so in a message.
	 *
	 * @param array<string, string> $mimes Extension pattern => MIME type.
	 * @return string
	 */
	public static function formats( array $mimes ): string {
		$ext  = array_map( 'strtoupper', explode( '|', implode( '|', array_keys( $mimes ) ) ) );
		$last = (string) array_pop( $ext );
		if ( ! $ext ) {
			return $last;
		}
		// «u» delante de una «o»: «DOCX u ODT».
		return implode( ', ', $ext ) . ( 0 === strpos( $last, 'O' ) ? ' u ' : ' o ' ) . $last;
	}

	/**
	 * Apply uploads, replacements and removals to a design.
	 *
	 * @param int                  $post_id Design.
	 * @param array<string, mixed> $files   Normalised uploads: kind => list of file arrays, and `replace` => attachment ID => file array.
	 * @param int[]                $remove  Attachment IDs to remove.
	 * @return string[] Problems, one per file that did not make it.
	 */
	public static function apply( int $post_id, array $files, array $remove ): array {
		if ( PostTypes::DESIGN !== get_post_type( $post_id ) || ! self::can_manage( $post_id ) ) {
			return array( 'No tiene permiso para cambiar los documentos.' );
		}
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/media.php';
		require_once ABSPATH . 'wp-admin/includes/image.php';

		$problems = array();
		$mine     = static function ( int $attachment_id ) use ( $post_id ): bool {
			return 'attachment' === get_post_type( $attachment_id ) && (int) get_post_field( 'post_parent', $attachment_id ) === $post_id;
		};

		foreach ( $remove as $attachment_id ) {
			if ( $mine( (int) $attachment_id ) ) {
				wp_delete_attachment( (int) $attachment_id, true );
			}
		}

		foreach ( (array) ( $files['replace'] ?? array() ) as $attachment_id => $file ) {
			$attachment_id = (int) $attachment_id;
			if ( ! $mine( $attachment_id ) ) {
				continue;
			}
			$kind  = (string) get_post_meta( $attachment_id, self::KIND_META, true );
			$error = self::check( $kind, $file );
			if ( '' !== $error ) {
				$problems[] = $error;
				continue;
			}
			$new = self::store( $post_id, $kind, $file );
			if ( is_string( $new ) ) {
				$problems[] = $new;
				continue;
			}
			// Se cambia en el mismo sitio de la lista y se borra el anterior.
			wp_update_post(
				array(
					'ID'         => $new,
					'menu_order' => (int) get_post_field( 'menu_order', $attachment_id ),
				)
			);
			wp_delete_attachment( $attachment_id, true );
			self::keep_one_per_format( $post_id, $kind, $new );
		}

		foreach ( self::kinds() as $kind => $def ) {
			$list = array_values( (array) ( $files[ $kind ] ?? array() ) );
			if ( ! $def['multiple'] ) {
				$list = array_slice( $list, 0, 1 );
			}
			foreach ( $list as $file ) {
				$error = self::check( $kind, $file );
				if ( '' !== $error ) {
					$problems[] = $error;
					continue;
				}
				if ( ! $def['multiple'] ) {
					foreach ( self::of( $post_id )[ $kind ] as $old ) {
						wp_delete_attachment( $old->ID, true );
					}
				}
				$new = self::store( $post_id, $kind, $file );
				if ( is_string( $new ) ) {
					$problems[] = $new;
					continue;
				}
				self::keep_one_per_format( $post_id, $kind, $new );
			}
		}

		$image = self::of( $post_id )['image'];
		if ( $image ) {
			set_post_thumbnail( $post_id, $image[0]->ID );
		} else {
			delete_post_thumbnail( $post_id );
		}
		return $problems;
	}

	/**
	 * In a kind that keeps one document per format, drop the others of the
	 * format of the one just stored.
	 *
	 * Se hace después de guardar el nuevo: si no se pudo guardar, el que había
	 * sigue ahí.
	 *
	 * @param int    $post_id Design.
	 * @param string $kind    Kind.
	 * @param int    $keep    Attachment just stored.
	 */
	private static function keep_one_per_format( int $post_id, string $kind, int $keep ): void {
		if ( empty( self::kinds()[ $kind ]['per_format'] ) ) {
			return;
		}
		$format = self::format( $keep );
		foreach ( self::of( $post_id )[ $kind ] as $doc ) {
			if ( $doc->ID !== $keep && self::format( $doc->ID ) === $format ) {
				wp_delete_attachment( $doc->ID, true );
			}
		}
	}

	/**
	 * The format of a document, to tell which ones are the same file in another format.
	 *
	 * @param int $attachment_id Attachment.
	 * @return string
	 */
	private static function format( int $attachment_id ): string {
		$mime = (string) get_post_mime_type( $attachment_id );
		// DOC y DOCX son el mismo formato a estos efectos: el de Word.
		return 'application/msword' === $mime ? 'application/vnd.openxmlformats-officedocument.wordprocessingml.document' : $mime;
	}

	/**
	 * Store one checked file as an attachment of the design, in the private store.
	 *
	 * El nombre físico es aleatorio y no dice nada —ni el curso ni el fichero
	 * original, que se queda en `_fmc_name`—, y no se generan miniaturas ni
	 * vistas previas: serían copias legibles del documento al lado del cerrado.
	 *
	 * @param int                  $post_id Design.
	 * @param string               $kind    Kind.
	 * @param array<string, mixed> $file    File array.
	 * @return int|string Attachment ID, or the problem.
	 */
	private static function store( int $post_id, string $kind, array $file ) {
		$original = sanitize_text_field( wp_basename( (string) $file['name'] ) );
		$type     = wp_check_filetype_and_ext( (string) $file['tmp_name'], $original, self::kinds()[ $kind ]['mimes'] );
		$hex      = bin2hex( random_bytes( 16 ) );
		if ( ! DocumentStore::prepare() ) {
			return '«' . $original . '»: no se ha podido preparar el almacén de documentos.';
		}
		$file['name'] = $hex . '.' . ( $type['ext'] ? $type['ext'] : strtolower( pathinfo( $original, PATHINFO_EXTENSION ) ) );

		$dir     = static function ( array $dirs ) use ( $hex ): array {
			$dirs['subdir'] = '/' . DocumentStore::DIR . '/' . substr( $hex, 0, 2 );
			$dirs['path']   = $dirs['basedir'] . $dirs['subdir'];
			$dirs['url']    = $dirs['baseurl'] . $dirs['subdir'];
			return $dirs;
		};
		$none    = static fn(): array => array();
		$filters = array(
			'upload_dir'                        => $dir,
			'intermediate_image_sizes_advanced' => $none,
			'fallback_intermediate_image_sizes' => $none,
			'big_image_size_threshold'          => '__return_false',
		);
		foreach ( $filters as $hook => $callback ) {
			add_filter( $hook, $callback );
		}
		try {
			// Sideload y no upload: `from_request()` ya descartó lo que no llegó por
			// una subida de verdad, y así el mismo camino sirve a los tests y a la
			// migración.
			$id = media_handle_sideload( $file, $post_id, null, array( 'post_title' => pathinfo( $original, PATHINFO_FILENAME ) ) );
		} finally {
			foreach ( $filters as $hook => $callback ) {
				remove_filter( $hook, $callback );
			}
		}
		if ( is_wp_error( $id ) ) {
			return '«' . $original . '»: ' . $id->get_error_message();
		}
		update_post_meta( (int) $id, self::KIND_META, $kind );
		update_post_meta( (int) $id, self::NAME_META, $original );
		if ( ! DocumentStore::close( (string) get_attached_file( (int) $id ) ) ) {
			// Un documento que no se puede cerrar no se da por guardado.
			wp_delete_attachment( (int) $id, true );
			return '«' . $original . '»: no se ha podido proteger el fichero.';
		}
		return (int) $id;
	}

	/**
	 * Who may have a document: everyone, someone with a session, or nobody.
	 *
	 * La regla es la del diseño, y no otra: quien puede leer el diseño puede
	 * leer sus documentos (`read_post`, con lo que añade ADR-0016). La ficha
	 * técnica de un diseño del catálogo es pública, como la ficha del catálogo.
	 *
	 * @param int $attachment_id Attachment.
	 * @return string `public`, `allowed`, `login` (ask for a session first) or `denied` (also when it does not exist).
	 */
	public static function verdict( int $attachment_id ): string {
		$kind   = (string) get_post_meta( $attachment_id, self::KIND_META, true );
		$design = get_post( (int) get_post_field( 'post_parent', $attachment_id ) );
		if ( 'attachment' !== get_post_type( $attachment_id ) || ! isset( self::kinds()[ $kind ] ) || ! $design instanceof \WP_Post || PostTypes::DESIGN !== $design->post_type ) {
			return 'denied';
		}
		if ( in_array( $kind, array_merge( self::PUBLIC_KINDS, self::SHOWN_KINDS ), true ) && Catalogue::is_listed( $design ) ) {
			return 'public';
		}
		if ( ! is_user_logged_in() ) {
			return 'login';
		}
		return current_user_can( 'read_post', $design->ID ) ? 'allowed' : 'denied';
	}

	/**
	 * Response headers of a download, in order.
	 *
	 * Siempre como descarga: el navegador no interpreta nada de lo que se sirve
	 * desde aquí, `nosniff` le impide adivinar el tipo y `no-store` que se
	 * quede en una caché compartida. Aparte del manejador para poder probarlas.
	 * La imagen representativa va con `private, no-cache` y su ETag
	 * ({@see self::REVALIDATED_KINDS}).
	 *
	 * @param int    $attachment_id Attachment.
	 * @param int    $length        Length of the body.
	 * @param string $etag          ETag of the body, for the kinds that are revalidated.
	 * @return string[]
	 */
	public static function headers( int $attachment_id, int $length, string $etag = '' ): array {
		$name  = self::name( $attachment_id );
		$ascii = sanitize_file_name( remove_accents( $name ) );
		return array_merge(
			array(
				'Content-Type: ' . sanitize_mime_type( (string) get_post_mime_type( $attachment_id ) ),
				'Content-Disposition: attachment; filename="' . ( '' !== $ascii ? $ascii : 'documento' ) . '"; filename*=UTF-8\'\'' . rawurlencode( $name ),
				'Content-Length: ' . $length,
				'X-Content-Type-Options: nosniff',
			),
			self::cache_headers( $attachment_id, $etag )
		);
	}

	/**
	 * Cache headers of a document: never stored, or revalidated by ETag.
	 *
	 * @param int    $attachment_id Attachment.
	 * @param string $etag          ETag of the body.
	 * @return string[]
	 */
	private static function cache_headers( int $attachment_id, string $etag ): array {
		if ( '' === $etag || ! self::revalidated( $attachment_id ) ) {
			return array( 'Cache-Control: private, no-store' );
		}
		// La imagen de un curso del catálogo es pública y sale en cada tarjeta:
		// el navegador la guarda una hora sin volver a preguntar. Si el curso
		// sale del catálogo, durante ese rato la sigue teniendo quien ya la vio.
		if ( 'public' === self::verdict( $attachment_id ) ) {
			return array( 'Cache-Control: public, max-age=' . HOUR_IN_SECONDS, 'ETag: ' . $etag );
		}
		return array( 'Cache-Control: private, no-cache', 'ETag: ' . $etag );
	}

	/**
	 * Whether the browser may keep a document and revalidate it.
	 *
	 * @param int $attachment_id Attachment.
	 * @return bool
	 */
	private static function revalidated( int $attachment_id ): bool {
		return in_array( (string) get_post_meta( $attachment_id, self::KIND_META, true ), self::REVALIDATED_KINDS, true );
	}

	/**
	 * What `?fmc_documento=ID` answers, without sending it.
	 *
	 * El identificador no autoriza nada: decide {@see self::verdict()}. Sin
	 * sesión, lo que no es público manda al acceso y vuelve aquí; con sesión y
	 * sin permiso, la respuesta es la misma que si no existiera. Aparte de
	 * {@see self::serve()}, que acaba en `exit`, para poder probarla.
	 *
	 * @param int    $attachment_id Attachment.
	 * @param string $if_none_match The request's `If-None-Match`, if any.
	 * @return array{redirect?: string, status?: int, headers?: string[], body?: string, file?: resource}
	 */
	public static function answer( int $attachment_id, string $if_none_match = '' ): array {
		$verdict = self::verdict( $attachment_id );
		if ( 'login' === $verdict ) {
			return array( 'redirect' => wp_login_url( self::url( $attachment_id ) ) );
		}
		$file = 'denied' === $verdict ? null : DocumentStore::open( $attachment_id );
		if ( null !== $file ) {
			// El 304 llega después de comprobar el permiso, nunca antes.
			$etag = self::revalidated( $attachment_id ) ? '"' . self::digest( $file ) . '"' : '';
			if ( '' !== $etag && in_array( $etag, array_map( 'trim', explode( ',', $if_none_match ) ), true ) ) {
				fclose( $file ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fclose -- no hace falta mandarlo.
				return array(
					'status'  => 304,
					'headers' => self::cache_headers( $attachment_id, $etag ),
					'body'    => '',
				);
			}
			$stat = fstat( $file );
			return array(
				'status'  => 200,
				'headers' => self::headers( $attachment_id, false === $stat ? 0 : (int) $stat['size'], $etag ),
				'body'    => '',
				'file'    => $file,
			);
		}
		$nocache = array();
		// Sin `Last-Modified`, que WordPress pone a `false` para que se quite.
		foreach ( array_filter( wp_get_nocache_headers() ) as $name => $value ) {
			$nocache[] = $name . ': ' . $value;
		}
		return array(
			'status'  => 'denied' === $verdict ? 404 : 503,
			'headers' => array_merge( $nocache, array( 'Content-Type: text/plain; charset=utf-8', 'X-Content-Type-Options: nosniff' ) ),
			'body'    => 'denied' === $verdict ? 'Este documento no existe o no tiene permiso para verlo.' : 'No se ha podido leer el documento. Inténtelo de nuevo dentro de un momento.',
		);
	}

	/**
	 * Serve `?fmc_documento=ID` and stop.
	 *
	 * @return void
	 */
	public static function serve(): void {
		$answer = self::answer( absint( Lists::arg( self::ARG ) ), isset( $_SERVER['HTTP_IF_NONE_MATCH'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_IF_NONE_MATCH'] ) ) : '' );
		if ( isset( $answer['redirect'] ) ) {
			Screen::leave( $answer['redirect'] );
			return;
		}
		self::emit( $answer );
		exit;
	}

	/**
	 * Send an answer from {@see self::answer()}: its status, its headers and its body or file.
	 *
	 * Aparte de {@see self::serve()}, que acaba en `exit`, para poder probarla.
	 *
	 * @param array{status: int, headers: string[], body: string, file?: resource} $answer Answer to send.
	 * @param int                                                                  $keep   Output buffers to leave open; the rest are dropped before a file.
	 * @return void
	 */
	public static function emit( array $answer, int $keep = 0 ): void {
		status_header( $answer['status'] );
		// Como `status_header()`: con la salida ya empezada, las cabeceras no se pueden mandar.
		foreach ( headers_sent() ? array() : $answer['headers'] as $line ) {
			header( $line );
		}
		if ( ! isset( $answer['file'] ) ) {
			echo $answer['body']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- un texto fijo, como text/plain y con nosniff.
			return;
		}
		// A trozos: un documento de cientos de MB no cabe en memoria, ni en un búfer de salida.
		while ( ob_get_level() > $keep ) {
			ob_end_clean();
		}
		fpassthru( $answer['file'] );
		fclose( $answer['file'] ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fclose -- el documento que se acaba de mandar.
	}

	/**
	 * MD5 of an open document, leaving the handle at its start.
	 *
	 * @param resource $file Handle from {@see DocumentStore::open()}.
	 * @return string
	 */
	private static function digest( $file ): string {
		$hash = hash_init( 'md5' );
		hash_update_stream( $hash, $file );
		rewind( $file );
		return hash_final( $hash );
	}

	/**
	 * Regroup `$_FILES['fmc_doc']` and `$_FILES['fmc_replace']` by kind.
	 *
	 * PHP entrega los ficheros de un campo con corchetes «al revés»: una lista
	 * por atributo (name, tmp_name…). Aquí se vuelven una lista de ficheros.
	 *
	 * @param array<string, mixed> $raw `$_FILES`.
	 * @return array<string, mixed>
	 */
	public static function from_request( array $raw ): array {
		$out = array();
		foreach ( array( 'fmc_doc', 'fmc_replace' ) as $field ) {
			if ( empty( $raw[ $field ]['name'] ) || ! is_array( $raw[ $field ]['name'] ) ) {
				continue;
			}
			foreach ( $raw[ $field ]['name'] as $key => $names ) {
				foreach ( (array) $names as $i => $name ) {
					if ( '' === (string) $name ) {
						continue;
					}
					$file = array();
					foreach ( array( 'name', 'type', 'tmp_name', 'error', 'size' ) as $attr ) {
						$value         = $raw[ $field ][ $attr ][ $key ];
						$file[ $attr ] = is_array( $value ) ? $value[ $i ] : $value;
					}
					// Solo lo que PHP recibió como subida: nada de rutas mandadas a mano.
					if ( ! is_uploaded_file( (string) $file['tmp_name'] ) ) {
						continue;
					}
					if ( 'fmc_doc' === $field ) {
						$out[ sanitize_key( (string) $key ) ][] = $file;
					} else {
						$out['replace'][ absint( $key ) ] = $file;
					}
				}
			}
		}
		return $out;
	}
}
