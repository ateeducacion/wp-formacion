<?php
/**
 * The edit screen of every type, built from Fields, and its save handler.
 *
 * @package Fmc
 */

namespace Fmc\PublicFront;

use Fmc\Centre\CentreCatalogue;
use Fmc\Meta\ActionMetaKeys as A;
use Fmc\Domain\Sessions;
use Fmc\Meta\DesignMetaKeys as D;
use Fmc\Domain\DigComp;
use Fmc\Domain\SchoolYear;
use Fmc\Meta\IncidentMetaKeys as I;
use Fmc\Meta\MetaRegistration;
use Fmc\Meta\SpeakerMetaKeys as S;
use Fmc\PostType\PostTypes;
use Fmc\Taxonomy\Taxonomies;
use Fmc\User\Advisers;

/**
 * La ficha de edición, como el taller de eventos: tarjetas por sección, ayuda
 * bajo cada campo y un botón de guardar.
 *
 * Todo lo que no se puede escribir sale deshabilitado, y **además** el
 * guardado lo vuelve a comprobar campo a campo: deshabilitar en la pantalla no
 * protege nada (ADR-0006). Quien solo tiene un campo —el servicio de perfeccionamiento
 * con el expediente— ve la acción entera y puede guardar solo ese.
 */
final class Editor {

	/**
	 * Meta the migration left with the adviser's name, as the previous system
	 * wrote it: ahí no había cuentas, solo texto.
	 */
	public const LEGACY_ADVISER = '_fmc_legacy_adviser';

	/**
	 * Option with the last design code given, so a deleted one is not given again.
	 */
	public const CODE_OPTION = 'fmc_design_code_last';

	/**
	 * Private meta: the designs a design has already sent to the archive by replacing them.
	 */
	public const ARCHIVED_META = '_fmc_replaced_archived';

	/**
	 * What is said before an incident is sent: it cannot be taken back (ADR-0029).
	 */
	public const INCIDENT_WARNING = 'Una vez enviada no se puede modificar. Si es una cancelación o un cambio de fechas, se aplica a la acción en el momento.';

	/**
	 * What is recalled when an incident is sent, unless the deployment says it its own way.
	 */
	public const INCIDENT_REMINDER = 'Recuerde que debe hacer también el trámite correspondiente en el sistema de gestión del servicio de perfeccionamiento.';

	/**
	 * Nonce action for a post (0 when new).
	 *
	 * @param string $type Post type.
	 * @param int    $id   Post ID.
	 * @return string
	 */
	public static function nonce_action( string $type, int $id ): string {
		return 'fmc_save_' . $type . '_' . $id;
	}

	/**
	 * Whether the current user may open a post.
	 *
	 * Los ponentes son datos personales: abrirlos pide poder gestionarlos, no
	 * basta con que estén publicados. Quien los gestiona abre cualquiera, para
	 * consultarlo, aunque solo edite los suyos (ADR-0011). De los diseños, quien
	 * no los escribe abre los finalizados y nada más, ni por su dirección
	 * (ADR-0017).
	 *
	 * @param \WP_Post $post Post.
	 * @return bool
	 */
	public static function can_view( \WP_Post $post ): bool {
		if ( current_user_can( 'edit_post', $post->ID ) ) {
			return true;
		}
		switch ( $post->post_type ) {
			case PostTypes::DESIGN:
				return 'publish' === $post->post_status && current_user_can( 'read_post', $post->ID );
			case PostTypes::ACTION:
				// La que sale en el calendario se puede abrir para verla; se edita si es tuya.
				return 'publish' === $post->post_status && ( current_user_can( 'read_private_fmc_actions' ) || current_user_can( 'edit_fmc_actions' ) );
			case PostTypes::INCIDENT:
				// La abrió, es la asesoría de su acción, o la resuelve: lo decide
				// la capacidad, no la pantalla (ADR-0022).
				return current_user_can( PostTypes::CAP_RESOLVE ) || current_user_can( 'read_post', $post->ID );
			case PostTypes::SPEAKER:
				return 'publish' === $post->post_status && current_user_can( 'edit_fmc_speakers' );
		}
		return false;
	}

	/**
	 * Whether the current user may write a field.
	 *
	 * @param string $type Post type.
	 * @param string $key  Field key.
	 * @param int    $id   Post ID; 0 when new.
	 * @return bool
	 */
	public static function can_write( string $type, string $key, int $id ): bool {
		if ( 'docs' === $key ) {
			return $id ? Documents::can_manage( $id ) : current_user_can( 'upload_files' ) && current_user_can( get_post_type_object( $type )->cap->create_posts );
		}
		if ( ! empty( Fields::all( $type )[ $key ]['auto'] ) ) {
			return false;
		}
		$post_field = 'post_title' === $key || 'post_content' === $key || 0 === strpos( $key, 'tax:' );
		if ( 0 === $id ) {
			if ( ! current_user_can( get_post_type_object( $type )->cap->create_posts ) ) {
				return false;
			}
			$cap = MetaRegistration::guarded()[ $type ][ $key ] ?? '';
			return $post_field || '' === $cap || current_user_can( $cap );
		}
		if ( $post_field ) {
			return current_user_can( 'edit_post', $id );
		}
		return MetaRegistration::can_write( $type, $key, $id );
	}

	/**
	 * The screen for `?fmc_edit=ID` or `?fmc_new=type`.
	 *
	 * @param int    $id  Post ID.
	 * @param string $new_type Post type to create.
	 * @return array<string, string>
	 */
	public static function screen( int $id, string $new_type ): array {
		if ( $id ) {
			$post = get_post( $id );
			if ( ! $post instanceof \WP_Post || ! isset( PostTypes::definitions()[ $post->post_type ] ) || ! self::can_view( $post ) ) {
				return self::denied();
			}
			return self::render( $post->post_type, $post, array(), array() );
		}
		if ( ! isset( PostTypes::definitions()[ $new_type ] ) || ! current_user_can( get_post_type_object( $new_type )->cap->create_posts ) ) {
			return self::denied();
		}
		$parent = absint( Lists::arg( Screen::ARG_PARENT ) );
		if ( PostTypes::INCIDENT === $new_type && ! self::can_open_incident( $parent ) ) {
			return self::denied();
		}
		return self::render( $new_type, null, array(), array() );
	}

	/**
	 * The «not allowed» screen.
	 *
	 * @return array<string, string>
	 */
	private static function denied(): array {
		return array(
			'tab'   => '',
			'title' => 'No disponible',
			'body'  => '<div class="alert alert-warning">No existe o no tiene permiso para verlo.</div>',
		);
	}

	/**
	 * Stored value of a field.
	 *
	 * @param \WP_Post|null $post Post.
	 * @param string        $key  Field key.
	 * @return mixed
	 */
	public static function value( ?\WP_Post $post, string $key ) {
		if ( ! $post ) {
			return '';
		}
		if ( 'post_title' === $key || 'post_content' === $key ) {
			return $post->$key;
		}
		if ( 0 === strpos( $key, 'tax:' ) ) {
			$ids = wp_get_object_terms( $post->ID, substr( $key, 4 ), array( 'fields' => 'ids' ) );
			return is_array( $ids ) ? array_map( 'intval', $ids ) : array();
		}
		return get_post_meta( $post->ID, $key, true );
	}

	/**
	 * Render the edit screen.
	 *
	 * @param string                $type   Post type.
	 * @param \WP_Post|null         $post   Post, or null when new.
	 * @param array<string, mixed>  $values Submitted values that override the stored ones.
	 * @param array<string, string> $errors Field key => what is wrong with it.
	 * @return array<string, string>
	 */
	public static function render( string $type, ?\WP_Post $post, array $values, array $errors ): array {
		$id       = $post ? $post->ID : 0;
		$object   = get_post_type_object( $type );
		$tab      = Screen::tab_of( $type );
		$writable = false;
		$parent   = $post ? (int) $post->post_parent : absint( $values['_parent'] ?? Lists::arg( Screen::ARG_PARENT ) );

		// Una acción nueva desde un diseño (`fmc_diseno`): se abre con él
		// elegido. Solo si está finalizado: de otro, ni el título (ADR-0016).
		// Llega también, con «0» si se ha quitado, cuando el guion vuelve a
		// pedir la ficha para ordenar los ponentes.
		$from = Lists::arg( Screen::ARG_DESIGN );
		if ( PostTypes::ACTION === $type && '' !== $from && ( ! absint( $from ) || ( PostTypes::DESIGN === get_post_type( absint( $from ) ) && 'publish' === get_post_status( absint( $from ) ) ) ) ) {
			$values += array( A::DESIGN_ID => absint( $from ) );
		}

		// Una acción nueva la crea casi siempre la asesoría que la gestiona: se
		// proponen ella misma y el ámbito de su centro de referencia, y las dos
		// se pueden cambiar antes de guardar (ADR-0022).
		if ( ! $post && PostTypes::ACTION === $type ) {
			$me = get_current_user_id();
			if ( isset( Advisers::choices()[ $me ] ) ) {
				$values += array( A::ADVISER => $me );
				$scope   = Advisers::scope( $me );
				$values += $scope ? array( 'tax:' . Taxonomies::SCOPE => array( $scope ) ) : array();
			}
		}

		// El ámbito elegido en el formulario llega por la dirección cuando el
		// guion vuelve a pedir la ficha para poner al día los centros que se
		// ofrecen: manda sobre lo guardado, que es lo que se está cambiando.
		if ( PostTypes::ACTION === $type && '' !== Lists::arg( Screen::ARG_SCOPE ) ) {
			$chosen                               = absint( Lists::arg( Screen::ARG_SCOPE ) );
			$values[ 'tax:' . Taxonomies::SCOPE ] = $chosen ? array( $chosen ) : array();
		}
		// El centro y la videoconferencia, igual: de ellos sale la isla con
		// la que se ordenan los ponentes (ADR-0033). «0» es que no hay centro.
		if ( PostTypes::ACTION === $type && '' !== Lists::arg( Screen::ARG_VENUE ) ) {
			$values[ A::VENUE_CODE ] = '0' === Lists::arg( Screen::ARG_VENUE ) ? '' : Lists::arg( Screen::ARG_VENUE );
		}
		if ( PostTypes::ACTION === $type && '' !== Lists::arg( Screen::ARG_VIDEO ) ) {
			$values[ A::VIDEOCONFERENCE ] = '1' === Lists::arg( Screen::ARG_VIDEO );
		}

		// El código del diseño nuevo: el que le tocará al guardar.
		if ( ! $post && PostTypes::DESIGN === $type ) {
			$values += array( D::CODE => self::next_code() );
		}

		$body = '';
		if ( PostTypes::SPEAKER === $type ) {
			$body .= self::privacy_notice();
		}
		if ( $errors ) {
			$body .= '<div class="alert alert-danger" role="alert"><strong>No se ha guardado.</strong><ul class="mb-0">';
			foreach ( $errors as $message ) {
				$body .= '<li>' . esc_html( $message ) . '</li>';
			}
			$body .= '</ul></div>';
		}
		if ( PostTypes::INCIDENT === $type && $parent ) {
			$body .= '<div class="alert alert-light border">Sobre la acción: <a href="' . esc_url( Screen::url( array( Screen::ARG_EDIT => $parent ) ) ) . '">' . esc_html( get_the_title( $parent ) ) . '</a></div>';
		}
		if ( PostTypes::ACTION === $type && $post ) {
			$body .= self::action_summary( $post );
		}

		// Enviar una incidencia no tiene vuelta atrás y cambia la acción en el
		// momento: se avisa y se pide confirmar. Ahí mismo, en su párrafo, se
		// recuerda el trámite que hay que hacer fuera de aquí. Con JavaScript,
		// en el aviso; sin él, escrito sobre la ficha.
		$warning = PostTypes::INCIDENT === $type && ! $post ? trim( self::INCIDENT_WARNING . "\n\n" . self::incident_reminder() ) : '';
		$confirm = '' !== $warning ? ' data-fmc-confirm="¿Enviar la incidencia?" data-fmc-confirm-icon="warning" data-fmc-confirm-text="' . esc_attr( $warning ) . '" data-fmc-confirm-button="Enviar la incidencia"' : '';
		$body   .= '<form method="post" enctype="multipart/form-data" action="' . esc_url( home_url( '/' ) ) . '" class="fmc-form"' . $confirm . '>';
		$body   .= '' !== $warning ? '<noscript><div class="alert alert-warning" role="note">' . nl2br( esc_html( $warning ) ) . '</div></noscript>' : '';
		$body   .= wp_nonce_field( self::nonce_action( $type, $id ), '_fmc_nonce', true, false );
		$body   .= Screen::framed() ? '<input type="hidden" name="' . esc_attr( Screen::ARG_FRAME ) . '" value="1">' : '';
		$body   .= '<input type="hidden" name="fmc_save" value="1"><input type="hidden" name="fmc_type" value="' . esc_attr( $type ) . '"><input type="hidden" name="fmc_id" value="' . esc_attr( (string) $id ) . '">';
		if ( ! $post && $parent ) {
			$body .= '<input type="hidden" name="fmc_parent" value="' . esc_attr( (string) $parent ) . '">';
		}

		$read   = static fn( $k ) => array_key_exists( $k, $values ) ? $values[ $k ] : self::value( $post, $k );
		$island = PostTypes::ACTION === $type ? Speakers::island_of( (string) $read( A::VENUE_CODE ), (int) current( (array) $read( 'tax:' . Taxonomies::SCOPE ) ), (bool) $read( A::VIDEOCONFERENCE ) ) : '';

		foreach ( Fields::sections( $type ) as $section ) {
			$body .= '<fieldset class="card fmc-section mb-4"><legend class="fmc-section-title">' . esc_html( $section['title'] ) . '</legend><div class="card-body">';
			if ( '' !== $section['help'] ) {
				$body .= '<p class="text-secondary small">' . esc_html( $section['help'] ) . '</p>';
			}
			$body .= '<div class="row g-3">';
			foreach ( $section['fields'] as $key => $field ) {
				$can      = self::can_write( $type, $key, $id );
				$writable = $writable || $can;
				$value    = array_key_exists( $key, $values ) ? $values[ $key ] : self::value( $post, $key );
				$shown    = self::shown( $field, static fn( $k ) => array_key_exists( $k, $values ) ? $values[ $k ] : self::value( $post, $k ) );
				$scope    = (array) ( array_key_exists( 'tax:' . Taxonomies::SCOPE, $values ) ? $values[ 'tax:' . Taxonomies::SCOPE ] : self::value( $post, 'tax:' . Taxonomies::SCOPE ) );
				$field   += array(
					'design' => (int) ( array_key_exists( A::DESIGN_ID, $values ) ? $values[ A::DESIGN_ID ] : self::value( $post, A::DESIGN_ID ) ),
					'island' => $island,
					'post'   => $id,
					'scope'  => (int) ( false !== reset( $scope ) ? reset( $scope ) : 0 ),
					'stored' => self::value( $post, $key ),
				);
				$body    .= 'docs' === $field['w'] ? self::docs( $post, $can ) : self::field( $type, $key, $field, $value, $can, isset( $errors[ $key ] ), $shown );
			}
			$body .= '</div></div></fieldset>';
		}

		// Dar de baja a un ponente va en la misma barra, a la derecha del todo y
		// lejos de «Guardar»; sale también en solo lectura, porque cualquier
		// asesoría puede dar de baja la ficha de otra (ADR-0011).
		$leave = PostTypes::SPEAKER === $type && $post && Screen::can_delete( $post );
		// La acción en borrador va a la papelera desde la misma barra, con su
		// icono a la derecha del todo.
		$trash = self::trashes_draft( $type, $post ) ? 'fmc-borrar-' . $post->ID : '';
		if ( $writable || $leave ) {
			$body .= '<div class="fmc-savebar d-flex flex-wrap align-items-center gap-2">' . ( $writable ? self::buttons( $type, $post ) : '<span class="text-secondary">Esta ficha es de solo lectura.</span>' ) . ( $leave ? Screen::trash_button( $post ) : '' ) . ( '' !== $trash ? Screen::trash_icon( $post, $trash ) : '' ) . '</div>';
		} else {
			$body .= '<p class="text-secondary">Esta ficha es de solo lectura.</p>';
		}
		$body .= '</form>';

		if ( PostTypes::ACTION === $type && $post ) {
			$body .= self::incidents( $post );
		}
		if ( $leave ) {
			$body .= Screen::trash_form( $post );
		}
		if ( '' !== $trash ) {
			$body .= Screen::delete_form( $post, '', false, $trash );
		}

		$badges = $post ? Lists::badge( $post ) : '';
		return array(
			'tab'      => $tab,
			'back'     => '<a class="small" href="' . esc_url( Screen::url( array( Screen::ARG_TAB => $tab ) ) ) . '">← ' . esc_html( Screen::TITLES[ $tab ] ?? $object->labels->name ) . '</a>',
			'title'    => $post ? Lists::title( $post ) : $object->labels->new_item,
			// Debajo del título, los dos expedientes: es por lo que se la
			// conoce. El subtítulo ya no se enseña (adenda de ADR-0009).
			'subtitle' => $post && PostTypes::ACTION === $type ? A::file_numbers( $post->ID ) : '',
			'badges'   => $badges,
			'actions'  => self::header_actions( $type, $post ),
			'body'     => $body,
		);
	}

	/**
	 * The data-protection notice above a speaker record.
	 *
	 * El texto legal es de quien despliega (ADR-0002): llega por el filtro
	 * `fmc_privacy_notice`. El de serie dice lo que hay que saber sin nombrar a
	 * nadie.
	 *
	 * @return string
	 */
	public static function privacy_notice(): string {
		$text = (string) apply_filters(
			'fmc_privacy_notice',
			'<strong>Datos personales.</strong> Registre solo a quien imparte o va a impartir formación, y solo los datos que se piden aquí. Asegúrese de que la persona sabe que sus datos constan en este aplicativo para gestionar la formación. Si pide que se borren, dé de baja su ficha e indique el motivo.'
		);
		return '' !== $text ? '<div class="alert alert-info fmc-privacy" role="note">' . wp_kses_post( $text ) . '</div>' : '';
	}

	/**
	 * What whoever sends an incident is reminded of, if the deployment says anything.
	 *
	 * La incidencia deja constancia aquí, pero el cambio se tramita además por
	 * el cauce de cada casa: su sistema de gestión, su parte de cancelación.
	 * De serie se recuerda ese trámite sin nombrar la herramienta de nadie
	 * (`INCIDENT_REMINDER`); el despliegue lo dice con sus palabras —el nombre
	 * de su plataforma, su impreso— con el filtro `fmc_incident_reminder`, o lo
	 * quita devolviendo una cadena vacía (ADR-0002). El aviso de que no tiene
	 * vuelta atrás sale igual (`INCIDENT_WARNING`).
	 *
	 * @return string Plain text.
	 */
	public static function incident_reminder(): string {
		return trim( wp_strip_all_tags( (string) apply_filters( 'fmc_incident_reminder', self::INCIDENT_REMINDER ) ) );
	}

	/**
	 * The next design code: a letter and three digits, after the highest in use.
	 *
	 * Tras el `A999` viene el `B001`. Los números que se pierden al borrar un
	 * diseño no se reutilizan, aunque se borre para siempre: el último que se
	 * dio queda en una opción (`CODE_OPTION`). Un código ya ha podido salir en
	 * un documento, y debe seguir diciendo de qué diseño se trata.
	 *
	 * @return string
	 */
	public static function next_code(): string {
		// ponytail: dos altas en el mismo segundo podrían llevarse el mismo código;
		// si llega a pasar, un índice único en la meta.
		global $wpdb;
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery -- el mayor código en uso; no hay API para esto.
		$codes   = $wpdb->get_col( $wpdb->prepare( "SELECT meta_value FROM $wpdb->postmeta WHERE meta_key = %s", D::CODE ) );
		$codes[] = (string) get_option( self::CODE_OPTION, '' );
		$prefix  = D::CODE_PREFIX;
		$max     = 0;
		foreach ( $codes as $code ) {
			if ( ! preg_match( '/^([A-Za-z])(\d+)$/', trim( (string) $code ), $m ) ) {
				continue;
			}
			$letter = strtoupper( $m[1] );
			if ( strcmp( $letter, $prefix ) > 0 || ( $letter === $prefix && (int) $m[2] > $max ) ) {
				$prefix = $letter;
				$max    = (int) $m[2];
			}
		}
		if ( $max >= 999 && 'Z' !== $prefix ) {
			return chr( ord( $prefix ) + 1 ) . '001';
		}
		return $prefix . str_pad( (string) ( $max + 1 ), 3, '0', STR_PAD_LEFT );
	}

	/**
	 * Buttons next to the title of a record.
	 *
	 * @param string        $type Post type.
	 * @param \WP_Post|null $post Post.
	 * @return string
	 */
	private static function header_actions( string $type, ?\WP_Post $post ): string {
		if ( ! $post ) {
			return '';
		}
		$out = '';
		if ( PostTypes::DESIGN === $type && 'publish' === $post->post_status ) {
			if ( current_user_can( 'edit_fmc_actions' ) ) {
				$out .= '<a class="btn btn-primary btn-sm fmc-abre-panel" title="Nueva acción formativa" href="' . esc_url(
					Screen::url(
						array(
							Screen::ARG_NEW    => PostTypes::ACTION,
							Screen::ARG_DESIGN => $post->ID,
						)
					)
				) . '">Agendar una acción con este diseño</a> ';
			}
			// Solo lo que está en el catálogo tiene ficha pública.
			if ( Catalogue::is_listed( $post ) ) {
				$out .= '<a class="btn btn-outline-primary btn-sm" href="' . esc_url( Catalogue::public_url( $post->ID ) ) . '" target="_blank" rel="noopener">Ver en el catálogo</a> ';
			}
		}
		// El ponente se da de baja abajo, con su motivo; la acción en borrador
		// va a la papelera desde la barra de guardar.
		if ( PostTypes::SPEAKER !== $type && ! self::trashes_draft( $type, $post ) && Screen::can_delete( $post ) ) {
			$out .= Screen::delete_form( $post, 'btn-sm' );
		}
		return $out;
	}

	/**
	 * Whether the save bar carries the trash icon: an action in draft.
	 *
	 * @param string        $type Post type.
	 * @param \WP_Post|null $post Post.
	 * @return bool
	 */
	private static function trashes_draft( string $type, ?\WP_Post $post ): bool {
		return PostTypes::ACTION === $type && $post && 'draft' === $post->post_status && Screen::can_delete( $post );
	}

	/**
	 * Save buttons: the design ones move it through its cycle (ADR-0004,
	 * ADR-0016). Solo la coordinación finaliza, pasa a histórico y lo recupera.
	 * No hay «mandar a revisión»: hacía lo mismo que el borrador.
	 *
	 * @param string        $type Post type.
	 * @param \WP_Post|null $post Post.
	 * @return string
	 */
	private static function buttons( string $type, ?\WP_Post $post ): string {
		$button = static fn( string $status, string $label, string $css ): string => '<button class="btn ' . $css . '" type="submit" name="fmc_status" value="' . esc_attr( $status ) . '">' . esc_html( $label ) . '</button> ';
		if ( PostTypes::INCIDENT === $type && ! $post ) {
			return $button( 'publish', 'Enviar la incidencia', 'btn-primary' );
		}
		// La acción se guarda en borrador o se entrega; entregada, se guarda
		// tal cual hasta que tiene expediente (adenda de ADR-0020).
		if ( PostTypes::ACTION === $type && ( ! $post || 'publish' !== $post->post_status ) && current_user_can( 'publish_fmc_actions' ) ) {
			$owner = ! current_user_can( 'edit_others_fmc_actions' );
			return $button( 'draft', 'Guardar borrador', 'btn-outline-primary' ) . $button( 'publish', 'Entregar', 'btn-primary' )
				. ( $owner ? '<span class="form-text m-0">Entregada, podrá cambiarla hasta que el servicio de perfeccionamiento le ponga el expediente. Después, los cambios se comunican con una incidencia.</span>' : '' );
		}
		if ( PostTypes::DESIGN !== $type ) {
			return $button( '', 'Guardar', 'btn-primary' );
		}
		$status = $post ? $post->post_status : 'draft';
		$out    = '';
		if ( ! in_array( $status, array( 'publish', PostTypes::ARCHIVED ), true ) ) {
			$out .= $button( 'draft', 'Guardar borrador', 'btn-outline-primary' );
		}
		if ( ! current_user_can( 'publish_fmc_designs' ) ) {
			return $out;
		}
		if ( PostTypes::ARCHIVED === $status ) {
			return $out . $button( PostTypes::ARCHIVED, 'Guardar', 'btn-primary' ) . $button( 'publish', 'Recuperar del histórico', 'btn-outline-success' );
		}
		return $out . ( 'publish' === $status
			? $button( 'publish', 'Guardar', 'btn-primary' ) . $button( 'draft', 'Volver a borrador', 'btn-outline-secondary' ) . $button( PostTypes::ARCHIVED, 'Pasar a histórico', 'btn-outline-dark' )
			: $button( 'publish', 'Marcar como finalizado', 'btn-success' ) );
	}

	/**
	 * One field.
	 *
	 * @param string               $type  Post type.
	 * @param string               $key   Field key.
	 * @param array<string, mixed> $f     Field definition.
	 * @param mixed                $value Value.
	 * @param bool                 $can   Whether it can be written.
	 * @param bool                 $error Whether it failed validation.
	 * @param bool                 $shown Whether its `show` condition holds now.
	 * @return string
	 */
	private static function field( string $type, string $key, array $f, $value, bool $can, bool $error, bool $shown = true ): string {
		$id       = 'f-' . sanitize_html_class( str_replace( ':', '-', $key ) );
		$name     = 'f[' . $key . ']';
		$disabled = $can ? '' : ' disabled';
		$invalid  = $error ? ' is-invalid' : '';
		$label    = '<label class="form-label fw-semibold" for="' . esc_attr( $id ) . '">' . esc_html( $f['label'] ) . ( ! empty( $f['req'] ) ? ' <span class="text-danger" aria-hidden="true">*</span>' : '' ) . '</label>';
		$help     = ! empty( $f['help'] ) ? '<div class="form-text">' . esc_html( $f['help'] ) . '</div>' : '';
		if ( ! $can && isset( MetaRegistration::guarded()[ $type ][ $key ] ) ) {
			$help .= '<div class="form-text fst-italic">Lo rellena el servicio de perfeccionamiento.</div>';
		}
		// «Añadir ponente nuevo no incluido en la lista», como en el formulario
		// anterior: se abre en otra pestaña y luego se elige aquí.
		// Sin cuentas de asesoría, la lista sale vacía: que se sepa por qué.
		if ( $can && 'adviser' === $f['w'] && array() === Advisers::choices() ) {
			$help .= '<div class="form-text">Todavía no hay ninguna asesoría con cuenta. La administración las da de alta en «Usuarios», con el perfil «Asesoría de formación».</div>';
		}
		if ( 'centre' === $f['w'] ) {
			$help .= self::centre_help( (int) ( $f['post'] ?? 0 ), is_string( $value ) ? $value : '', $can, (int) ( $f['scope'] ?? 0 ) );
		}
		if ( 'adviser' === $f['w'] ) {
			$help .= self::adviser_help( (int) ( $f['post'] ?? 0 ), absint( $value ) );
		}
		if ( $can && ! empty( $f['add'] ) && current_user_can( get_post_type_object( $f['add'] )->cap->create_posts ) ) {
			$help .= '<div class="form-text"><a href="' . esc_url(
				Screen::url(
					array(
						Screen::ARG_NEW   => $f['add'],
						Screen::ARG_FRAME => '',
					)
				)
			) . '" target="_blank" rel="noopener">¿No está en la lista? Añádalo en otra pestaña</a> y vuelva a abrir esta ficha.</div>';
		}

		switch ( $f['w'] ) {
			case 'sessions':
				$input = self::sessions_field( $id, $name, $value, $can, $error, (float) get_post_meta( (int) ( $f['design'] ?? 0 ), D::HOURS_ONLINE, true ) );
				$label = '<span class="form-label fw-semibold d-block" id="' . esc_attr( $id ) . '-label">' . esc_html( $f['label'] ) . '</span>';
				break;
			case 'legacy':
				// Lo escrito a mano antes de que existiera el campo nuevo: se
				// enseña si lo hay y no se puede cambiar (ADR-0027).
				if ( '' === trim( is_string( $value ) ? $value : '' ) ) {
					return '';
				}
				$label = '<span class="form-label fw-semibold d-block">' . esc_html( $f['label'] ) . '</span>';
				$input = '<div class="fmc-legacy">' . nl2br( esc_html( (string) $value ) ) . '</div>';
				break;
			case 'textarea':
			case 'rich':
				$rich  = 'rich' === $f['w'] ? ' data-fmc-rich' : '';
				$input = '<textarea class="form-control' . $invalid . '" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" rows="' . ( $rich ? 6 : 4 ) . '"' . $rich . $disabled . '>' . esc_textarea( (string) $value ) . '</textarea>';
				break;
			case 'checkbox':
				$input = '<div class="form-check fmc-check-aligned"><input type="hidden" name="' . esc_attr( $name ) . '" value="0"' . $disabled . '><input class="form-check-input" type="checkbox" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="1"' . self::refreshes( $f ) . checked( (bool) $value, true, false ) . $disabled . '><label class="form-check-label" for="' . esc_attr( $id ) . '">' . esc_html( $f['label'] ) . '</label></div>';
				// La casilla se queda sin etiqueta propia —la lleva al lado—, y
				// en su lugar va una línea en blanco: así se alinea con el campo
				// de su fila en vez de subirse a la altura de las etiquetas.
				$label = '<span class="form-label d-none d-md-block" aria-hidden="true">&nbsp;</span>';
				break;
			case 'select':
			case 'term':
			case 'design':
			case 'adviser':
			case 'centre':
				$choices = self::choices( $f, $key );
				$current = is_array( $value ) ? (string) ( $value[0] ?? '' ) : (string) $value;
				// Lo guardado que ya no está en la lista del despliegue se sigue
				// viendo, marcado: quitarlo es decisión de quien edita, no de la lista.
				if ( ! empty( $f['closed'] ) && '' !== $current && ! isset( $choices[ $current ] ) && (string) ( $f['stored'] ?? '' ) === $current ) {
					$choices[ $current ] = $current . ' — ya no se usa';
				}
				// El diseño guardado de una acción antigua se conserva aunque ya no
				// se ofrezca; uno que llegue por la dirección o el formulario, no. Su
				// título no descubre nada: la acción se llama como él (ADR-0009).
				$kept = absint( $current );
				if ( 'design' === $f['w'] && $kept && ! isset( $choices[ $kept ] ) && absint( $f['stored'] ?? 0 ) === $kept && PostTypes::DESIGN === get_post_type( $kept ) ) {
					$choices[ $kept ] = self::design_label( get_post( $kept ) );
				}
				// Las listas largas llevan buscador (Tom Select); las cortas, el select de siempre.
				$search = count( $choices ) > 10 ? ' data-fmc-ts data-placeholder="Escriba para buscar…"' : '';
				// Lo que significa cada término, si lo dice: al pasar por la opción y debajo del elegido.
				$hints = 0 === strpos( $key, 'tax:' ) ? self::term_hints( substr( $key, 4 ) ) : array();
				// El diseño de una acción dice, al elegirlo, su tipo, su modalidad y
				// sus horas, y enlaza a su ficha: hay títulos casi iguales y cursos
				// mixtos que solo se distinguen así (#57).
				$urls = array();
				if ( 'design' === $f['w'] ) {
					$hints = self::design_hints( array_keys( $choices ) );
					// El conservado que ya no se ofrece, solo si se puede abrir: si
					// no, el enlace llevaría a «No existe o no tiene permiso».
					if ( $kept && isset( $hints[ $kept ] ) && ! self::can_view( get_post( $kept ) ) ) {
						unset( $hints[ $kept ] );
					}
					foreach ( array_keys( $hints ) as $design ) {
						$urls[ $design ] = Screen::url(
							array(
								Screen::ARG_EDIT  => $design,
								Screen::ARG_FRAME => '',
							)
						);
					}
				}
				// Un campo puede poner el valor de otro (`sets`) o hacer que se
				// vuelva a pedir al servidor (`refreshes`): la asesoría pone el
				// ámbito, y el ámbito decide qué centros se ofrecen.
				$links  = ( ! empty( $f['sets'] ) ? ' data-fmc-sets="f[' . esc_attr( (string) $f['sets'] ) . ']"' : '' ) . self::refreshes( $f );
				$scopes = 'adviser' === $f['w'] && ! empty( $f['sets'] ) ? Advisers::scopes() : array();
				// La asesoría que ya no lo es sigue ahí porque la acción es
				// antigua: se marca para que se lea en cursiva y se vea que no
				// es una de las de ahora.
				$gone  = 'adviser' === $f['w'] && '' !== $current && ! isset( Advisers::choices()[ (int) $current ] ) ? $current : '';
				$input = '<select class="form-select' . $invalid . '" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '"' . $search . $links . ( $hints ? ' data-fmc-hints' : '' ) . $disabled . '><option value="">—</option>';
				foreach ( $choices as $v => $text ) {
					$sets  = isset( $scopes[ (int) $v ] ) ? ' data-fmc-value="' . (int) $scopes[ (int) $v ] . '"' : '';
					$sets .= '' !== $gone && (string) $v === $gone ? ' data-fmc-gone="1"' : '';
					// Las horas en línea del diseño, para el total de las sesiones.
					$sets  .= 'design' === $f['w'] ? ' data-fmc-online="' . esc_attr( (string) ( (float) get_post_meta( (int) $v, D::HOURS_ONLINE, true ) + 0 ) ) . '"' : '';
					$input .= '<option value="' . esc_attr( (string) $v ) . '"' . selected( $current, (string) $v, false ) . $sets . ( isset( $hints[ $v ] ) ? ' data-fmc-hint="' . esc_attr( $hints[ $v ] ) . '"' : '' ) . ( isset( $urls[ $v ] ) ? ' data-fmc-hint-url="' . esc_url( $urls[ $v ] ) . '"' : '' ) . '>' . esc_html( $text ) . '</option>';
				}
				$input .= '</select>';
				if ( $hints ) {
					$input .= '<div class="form-text fmc-hint" data-fmc-hint-for="' . esc_attr( $id ) . '">' . self::hint_html( $hints[ (int) $current ] ?? '', $urls[ (int) $current ] ?? '' ) . '</div>';
				}
				break;
			case 'speakers':
			case 'designs':
			case 'terms':
				// Varios de una lista: Tom Select enseña cada elegido como una
				// etiqueta con su «×», y se añaden más escribiendo. El oculto vacío
				// hace que quitarlos todos también se guarde.
				$choices = self::choices( $f, $key );
				$current = array_map( 'strval', array_filter( (array) $value ) );
				// Lo ya guardado se conserva aunque la lista ya no lo ofrezca (un diseño histórico).
				$stored  = array_map( 'strval', array_filter( (array) ( $f['stored'] ?? array() ) ) );
				$current = array_values( array_intersect( $current, array_merge( array_map( 'strval', array_keys( $choices ) ), $stored ) ) );
				foreach ( array_diff( $current, array_map( 'strval', array_keys( $choices ) ) ) as $kept ) {
					$choices[ $kept ] = 'speakers' === $f['w'] ? get_the_title( (int) $kept ) : self::kept_label( (int) $kept );
				}
				$people = 'speakers' === $f['w'];
				$stats  = $people ? Speakers::stats() : array();
				$hours  = $people ? self::programme_hours( (int) ( $f['design'] ?? 0 ) ) : null;
				$input  = '<input type="hidden" name="' . esc_attr( $name ) . '[]" value=""' . $disabled . '><select class="form-select" multiple data-fmc-ts data-placeholder="Escriba para añadir…"' . ( $people ? ' data-fmc-speakers="f[' . esc_attr( A::DESIGN_ID ) . ']"' : '' ) . ' id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '[]"' . $disabled . '>';
				foreach ( $choices as $v => $text ) {
					$input .= '<option value="' . esc_attr( (string) $v ) . '"' . ( in_array( (string) $v, $current, true ) ? ' selected' : '' ) . ( $people ? self::speaker_data( (int) $v, $stats, $hours ) : '' ) . '>' . esc_html( $text ) . '</option>';
				}
				$input .= '</select>';
				break;
			case 'radio':
			case 'checks':
				$choices = self::choices( $f, $key );
				$multi   = 'radio' !== $f['w'];
				$current = array_map( 'strval', (array) $value );
				$input   = '<div class="fmc-checks' . ( count( $choices ) > 8 ? ' is-long' : '' ) . '">' . ( $multi ? '<input type="hidden" name="' . esc_attr( $name ) . '[]" value=""' . $disabled . '>' : '' );
				foreach ( $choices as $v => $text ) {
					$cid    = $id . '-' . sanitize_html_class( (string) $v );
					$input .= '<div class="form-check"><input class="form-check-input" type="' . ( $multi ? 'checkbox' : 'radio' ) . '" id="' . esc_attr( $cid ) . '" name="' . esc_attr( $name . ( $multi ? '[]' : '' ) ) . '" value="' . esc_attr( (string) $v ) . '"' . ( in_array( (string) $v, $current, true ) ? ' checked' : '' ) . $disabled . '><label class="form-check-label" for="' . esc_attr( $cid ) . '">' . esc_html( $text ) . '</label></div>';
				}
				$input .= '</div>';
				$label  = '<span class="form-label fw-semibold d-block">' . esc_html( $f['label'] ) . ( ! empty( $f['req'] ) ? ' <span class="text-danger" aria-hidden="true">*</span>' : '' ) . '</span>';
				break;
			default:
				$types = array(
					'number' => 'number',
					'date'   => 'date',
					'url'    => 'url',
					'email'  => 'email',
				);
				$range = 'number' === $f['w'] ? ' step="any" min="' . (int) ( $f['min'] ?? 0 ) . '"' . ( isset( $f['max'] ) ? ' max="' . (int) $f['max'] . '"' : '' ) : '';
				$input = '<input class="form-control' . $invalid . '" type="' . ( $types[ $f['w'] ] ?? 'text' ) . '"' . $range . ' id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( is_array( $value ) ? '' : (string) $value ) . '"' . $disabled . '>';
		}
		if ( D::DIGCOMP_URL === $key ) {
			$input .= self::digcomp_field( $id, $can, is_string( $value ) ? $value : '' );
		}
		$show = '';
		foreach ( (array) ( $f['show'] ?? array() ) as $other => $wanted ) {
			$show = ' data-fmc-show="' . esc_attr( 'f[' . $other . ']' ) . '" data-fmc-show-values="' . esc_attr( implode( ',', $wanted ) ) . '"';
		}
		return '<div class="col-12 col-md-' . (int) ( $f['col'] ?? 12 ) . ( $shown ? '' : ' d-none' ) . '"' . $show . '>' . $label . $input . $help . '</div>';
	}

	/**
	 * The sessions of an action: one row per session, with its day and hours.
	 *
	 * Una fila vacía al final para añadir sin JavaScript; con él, «+ Añadir
	 * sesión» saca otra de la plantilla y la suma de horas se pone al día
	 * (`assets/js/fmc-app.js`). Quien no puede escribir solo las ve.
	 *
	 * @param string $id    Field id.
	 * @param string $name  Field name.
	 * @param mixed  $value Sessions, or the rows submitted.
	 * @param bool   $can   Whether it can be written.
	 * @param bool   $error  Whether it failed validation.
	 * @param float  $online Online hours of the action's design.
	 * @return string
	 */
	private static function sessions_field( string $id, string $name, $value, bool $can, bool $error, float $online = 0.0 ): string {
		$rows = array_values( array_filter( is_array( $value ) ? $value : array(), 'is_array' ) );
		if ( $can ) {
			$rows[] = array();
		}
		$disabled = $can ? '' : ' disabled';
		$row      = static function ( string $index, array $s ) use ( $name, $disabled, $can ): string {
			$cell = static function ( string $part, string $type, string $label ) use ( $name, $index, $s, $disabled ): string {
				return '<td><input class="form-control form-control-sm" type="' . $type . '" name="' . esc_attr( $name . '[' . $index . '][' . $part . ']' ) . '" value="' . esc_attr( (string) ( $s[ $part ] ?? '' ) ) . '" aria-label="' . esc_attr( $label ) . '"' . $disabled . '></td>';
			};
			$out  = '<tr data-fmc-session>' . $cell( 'day', 'date', 'Día' ) . $cell( 'from', 'time', 'Desde' ) . $cell( 'to', 'time', 'Hasta' );
			$out .= '<td class="text-end">' . ( $can ? '<button type="button" class="btn btn-sm btn-outline-secondary" data-fmc-session-remove aria-label="Quitar esta sesión" title="Quitar esta sesión">×</button>' : '' ) . '</td></tr>';
			return $out;
		};
		$out      = '<div class="fmc-sessions' . ( $error ? ' is-invalid' : '' ) . '" id="' . esc_attr( $id ) . '" role="group" aria-labelledby="' . esc_attr( $id ) . '-label" data-fmc-sessions data-fmc-next="' . count( $rows ) . '" data-fmc-online="' . esc_attr( (string) ( $online + 0 ) ) . '">';
		if ( ! $rows ) {
			return $out . '<p class="small text-secondary mb-0">Sin sesiones.</p></div>';
		}
		$out .= '<table class="table table-sm align-middle mb-2"><thead><tr><th scope="col">Día</th><th scope="col">Desde</th><th scope="col">Hasta</th><th scope="col"><span class="visually-hidden">Quitar</span></th></tr></thead><tbody>';
		foreach ( $rows as $i => $s ) {
			$out .= $row( (string) $i, $s );
		}
		$out .= '</tbody></table>';
		if ( $can ) {
			$out .= '<template data-fmc-session-template>' . $row( '__i__', array() ) . '</template>';
			$out .= '<button type="button" class="btn btn-sm btn-outline-primary" data-fmc-session-add>+ Añadir sesión</button> ';
		}
		$hours = Sessions::hours( Sessions::clean( $value ) );
		$out  .= '<span class="small text-secondary ms-2">Total: <strong data-fmc-sessions-total>' . esc_html( ( $hours + 0 ) . ' h' ) . '</strong>';
		// Las horas en línea de un curso mixto no son una sesión: vienen del
		// diseño y ya cuentan en las de la acción. Se dicen aquí para que nadie
		// se invente una sesión para ellas (lo mismo pinta `updateSessions()`).
		$out .= '<span data-fmc-sessions-online' . ( $online > 0 ? '' : ' hidden' ) . '>' . esc_html( self::online_note( $hours, $online ) ) . '</span></span>';
		return $out . '</div>';
	}

	/**
	 * What the online hours add to the sessions: «+ 3 h en línea = 12 h».
	 *
	 * @param float $hours  Hours of the sessions.
	 * @param float $online Online hours of the design.
	 * @return string
	 */
	private static function online_note( float $hours, float $online ): string {
		return $online > 0 ? ' + ' . ( $online + 0 ) . ' h en línea = ' . ( round( $hours + $online, 2 ) + 0 ) . ' h. Las horas en línea vienen del diseño: no se apuntan como sesión.' : '';
	}

	/**
	 * Whether a field's `show` condition holds, given how to read other fields.
	 *
	 * @param array<string, mixed> $f    Field definition.
	 * @param callable             $read Reads a field value by key.
	 * @return bool
	 */
	public static function shown( array $f, callable $read ): bool {
		foreach ( (array) ( $f['show'] ?? array() ) as $other => $wanted ) {
			if ( ! array_intersect( array_map( 'strval', (array) $read( $other ) ), $wanted ) ) {
				return false;
			}
		}
		return true;
	}

	/**
	 * The documents section of a design.
	 *
	 * Each kind is a list of file cards, followed by the area to add more.
	 * Everything travels with the form and is applied on save. Without
	 * JavaScript it works the same: the remove "×" and "Undo" are labels of
	 * the same `fmc_remove[]` checkbox, and the add area is the file input
	 * itself, stretched transparently over it, so it takes clicks and drops.
	 *
	 * @param \WP_Post|null $post Design.
	 * @param bool          $can  Whether they can be changed.
	 * @return string
	 */
	private static function docs( ?\WP_Post $post, bool $can ): string {
		$current = Documents::of( $post ? $post->ID : 0 );
		$legacy  = array(
			'image'    => D::IMAGE,
			'design'   => D::DESIGN_FILE,
			'sessions' => D::SESSIONS_FILE,
			'support'  => D::SUPPORT_FILE,
		);
		// Lo que PHP admite en un envío entero: si los ficheros lo pasan, PHP
		// tira el formulario y no se guarda nada, así que se dice y el guion
		// no deja enviarlo.
		$total = $can ? self::post_max() : 0;
		$out   = '<div class="col-12 fmc-docs"' . ( $total ? ' data-fmc-post-max="' . esc_attr( (string) $total ) . '"' : '' ) . '><p class="visually-hidden" aria-live="polite" data-fmc-doc-status></p>';
		if ( $total ) {
			$out .= '<p class="fmc-doc-total form-text mt-0">Cada vez que guarde puede subir, entre todos los ficheros, hasta ' . esc_html( (string) size_format( $total ) ) . '.</p>';
		}
		if ( $can ) {
			$out .= '<p class="alert alert-danger fmc-doc-alert" role="alert" tabindex="-1" data-fmc-doc-alert hidden></p>';
		}
		foreach ( Documents::kinds() as $kind => $def ) {
			$out .= '<div class="fmc-doc-kind"><div class="fmc-doc-head"><span class="fw-semibold">' . esc_html( $def['label'] ) . '</span>' . ( $can ? '<span class="form-text m-0">' . esc_html( $def['help'] ) . '</span>' : '' ) . '</div><ul class="fmc-doc-list">';
			foreach ( $current[ $kind ] as $doc ) {
				$out .= self::doc_card( $doc, $kind, $def, $can );
			}
			$old = isset( $legacy[ $kind ] ) && $post ? (string) get_post_meta( $post->ID, $legacy[ $kind ], true ) : '';
			if ( '' !== $old ) {
				$name = rawurldecode( basename( (string) wp_parse_url( $old, PHP_URL_PATH ) ) );
				$out .= '<li class="fmc-doc"><div class="fmc-doc-card">' . self::doc_badge( $name ) . '<div class="fmc-doc-main"><a class="fmc-doc-name" href="' . esc_url( $old ) . '" target="_blank" rel="noopener">' . esc_html( $name ) . '</a><span class="fmc-doc-meta">Sistema anterior</span></div></div></li>';
			}
			if ( ! $current[ $kind ] && '' === $old && ! $can ) {
				$out .= '<li class="fmc-doc-none">Ninguno.</li>';
			}
			$out .= '</ul>';
			// De una clase de un solo documento —la imagen—, el que hay se
			// cambia con su «Reemplazar»; la zona para añadir sale cuando no
			// hay ninguno. El diseño, uno por formato, la tiene siempre.
			if ( $can && ( $def['multiple'] || ! $current[ $kind ] ) ) {
				$out .= self::drop_zone( $kind, $def );
			}
			$out .= '</div>';
		}
		return $out . '</div>';
	}

	/**
	 * The most a whole form submission may weigh, in bytes: PHP's `post_max_size`.
	 *
	 * @return int 0 when there is no limit.
	 */
	private static function post_max(): int {
		return (int) wp_convert_hr_to_bytes( (string) ini_get( 'post_max_size' ) );
	}

	/**
	 * The most one document of a kind may weigh, in bytes.
	 *
	 * The kind's own cap, lowered to PHP's `upload_max_filesize` when that is
	 * smaller. Not `wp_max_upload_size()`: on a multisite it also applies the
	 * media library quota, and returns 0 once that quota is used up, while
	 * these documents live in their own store and never count towards it.
	 *
	 * @param array<string, mixed> $def Kind definition, from {@see Documents::kinds()}.
	 * @return int
	 */
	private static function file_max( array $def ): int {
		$max = (int) $def['max_mb'] * MB_IN_BYTES;
		$php = (int) wp_convert_hr_to_bytes( (string) ini_get( 'upload_max_filesize' ) );
		return $php > 0 ? min( $max, $php ) : $max;
	}

	/**
	 * Attributes of a file input that let the browser check a file as the server will.
	 *
	 * @param array<string, mixed> $def Kind definition, from {@see Documents::kinds()}.
	 * @return string `accept`, `data-fmc-exts` and `data-fmc-max`, ready to print.
	 */
	private static function file_rules( array $def ): string {
		$exts = explode( '|', implode( '|', array_keys( $def['mimes'] ) ) );
		$max  = self::file_max( $def );
		return ' accept="' . esc_attr( '.' . implode( ',.', $exts ) ) . '" data-fmc-exts="' . esc_attr( implode( ',', $exts ) ) . '" data-fmc-max="' . esc_attr( (string) $max ) . '"';
	}

	/**
	 * One stored document, as a file card: download it, replace it or mark it for removal.
	 *
	 * The `fmc_remove[]` checkbox comes after the card, so the tab order follows
	 * what is seen (name, "Replace", "×"), and before the "will be removed" bar;
	 * CSS shows one or the other. Focus stays on the checkbox and its ring is
	 * drawn on whichever label is visible.
	 *
	 * @param \WP_Post             $doc  Attachment.
	 * @param string               $kind Kind; the representative image gets a thumbnail instead of the badge.
	 * @param array<string, mixed> $def  Kind definition.
	 * @param bool                 $can  Whether it can be changed.
	 * @return string
	 */
	private static function doc_card( \WP_Post $doc, string $kind, array $def, bool $can ): string {
		$name = Documents::name( $doc->ID );
		$url  = Documents::url( $doc->ID );
		$file = get_attached_file( $doc->ID );
		$size = $file && file_exists( $file ) ? size_format( (int) filesize( $file ) ) : '';
		$id   = (string) $doc->ID;
		$rid  = 'fmc-replace-' . $id;
		$xid  = 'fmc-remove-' . $id;
		$out  = '<li class="fmc-doc"><div class="fmc-doc-card">';
		$out .= 'image' === $kind ? '<img class="fmc-doc-thumb" src="' . esc_url( $url ) . '" alt="" width="44" height="44" loading="lazy">' : self::doc_badge( $name );
		$out .= '<div class="fmc-doc-main"><a class="fmc-doc-name" href="' . esc_url( $url ) . '" target="_blank" rel="noopener" title="' . esc_attr( $name ) . '">' . esc_html( $name ) . '</a>';
		$out .= '' !== $size ? '<span class="fmc-doc-meta">' . esc_html( $size ) . '</span>' : '';
		if ( $can ) {
			$out .= '<input class="visually-hidden fmc-file" type="file" id="' . esc_attr( $rid ) . '" name="fmc_replace[' . esc_attr( $id ) . ']"' . self::file_rules( $def ) . '><label class="fmc-doc-replace" for="' . esc_attr( $rid ) . '">' . self::icon( 'replace' ) . 'Reemplazar<span class="visually-hidden">: ' . esc_html( $name ) . '</span></label>';
			$out .= '<p class="fmc-doc-pending" data-fmc-picked="' . esc_attr( $rid ) . '" hidden><span>Se reemplazará al guardar por: <strong data-fmc-picked-name></strong></span> <button type="button" class="fmc-doc-link" data-fmc-file-clear="' . esc_attr( $rid ) . '">Cancelar</button></p>';
		}
		$out .= '</div>';
		// Descargar, a la vista y con su nombre: quien solo consulta el diseño
		// viene a esto, y un nombre de fichero no dice que se pueda pulsar.
		$out .= '<a class="btn btn-sm btn-outline-primary fmc-doc-get" href="' . esc_url( $url ) . '">' . self::icon( 'download' ) . 'Descargar<span class="visually-hidden">: ' . esc_html( $name ) . '</span></a>';
		if ( $can ) {
			$out .= '<label class="fmc-doc-x" for="' . esc_attr( $xid ) . '" title="Quitar">' . self::icon( 'x' ) . '<span class="visually-hidden">Quitar: ' . esc_html( $name ) . '</span></label>';
		}
		$out .= '</div>';
		if ( $can ) {
			$out .= '<input class="fmc-doc-rm visually-hidden" type="checkbox" id="' . esc_attr( $xid ) . '" name="fmc_remove[]" value="' . esc_attr( $id ) . '" aria-label="' . esc_attr( 'Quitar: ' . $name ) . '" data-fmc-doc-name="' . esc_attr( $name ) . '">';
			$out .= '<div class="fmc-doc-gone"><span class="fmc-doc-gone-text">Se quitará al guardar: <strong>' . esc_html( $name ) . '</strong></span><label class="fmc-doc-undo" for="' . esc_attr( $xid ) . '">Deshacer</label></div>';
		}
		return $out . '</li>';
	}

	/**
	 * The area to add documents of a kind: the file input itself, spread over it.
	 *
	 * It takes a click or a dropped file with or without JavaScript, and states
	 * the formats and size the server checks.
	 *
	 * @param string               $kind Kind.
	 * @param array<string, mixed> $def  Kind definition, from {@see Documents::kinds()}.
	 * @return string
	 */
	private static function drop_zone( string $kind, array $def ): string {
		$aid   = 'fmc-add-' . $kind;
		$max   = self::file_max( $def );
		$many  = (bool) $def['multiple'];
		$limit = Documents::formats( $def['mimes'] ) . ' · hasta ' . size_format( $max ) . ( $many ? ' cada uno' : '' );
		return '<div class="fmc-drop-wrap"><label class="fmc-drop" for="' . esc_attr( $aid ) . '">'
			. '<input class="fmc-file fmc-drop-input" type="file" id="' . esc_attr( $aid ) . '" name="fmc_doc[' . esc_attr( $kind ) . '][]"' . self::file_rules( $def ) . ( $many ? ' multiple' : '' ) . '>'
			. '<span class="fmc-drop-badge">' . self::icon( 'upload' ) . '</span>'
			. '<span class="fmc-drop-text"><span class="visually-hidden">' . esc_html( $def['label'] ) . ': </span>' . ( $many ? '<strong>Elija ficheros</strong> o arrástrelos aquí' : '<strong>Elija un fichero</strong> o arrástrelo aquí' ) . '</span>'
			. '<span class="fmc-drop-limit">' . esc_html( $limit ) . '</span>'
			. '</label><ul class="fmc-doc-list fmc-drop-list" data-fmc-picked="' . esc_attr( $aid ) . '"></ul></div>';
	}

	/**
	 * The type badge of a file card: its extension, coloured by family.
	 *
	 * @param string $name File name.
	 * @return string
	 */
	private static function doc_badge( string $name ): string {
		$ext      = strtolower( (string) pathinfo( $name, PATHINFO_EXTENSION ) );
		$families = array(
			'pdf'    => array( 'pdf' ),
			'text'   => array( 'doc', 'docx', 'odt', 'rtf', 'txt' ),
			'slides' => array( 'ppt', 'pptx', 'odp' ),
			'image'  => array( 'jpg', 'jpeg', 'png', 'gif', 'webp' ),
		);
		$family   = 'other';
		foreach ( $families as $key => $list ) {
			if ( in_array( $ext, $list, true ) ) {
				$family = $key;
			}
		}
		$label = '' !== $ext ? strtoupper( substr( $ext, 0, 4 ) ) : 'FICH';
		return '<span class="fmc-doc-type" data-family="' . esc_attr( $family ) . '" aria-hidden="true">' . esc_html( $label ) . '</span>';
	}

	/**
	 * An inline SVG icon, hidden from assistive technology.
	 *
	 * @param string $name `x`, `replace` or `upload`.
	 * @return string
	 */
	private static function icon( string $name ): string {
		$paths = array(
			'x'        => '<path d="M6 6l12 12M18 6L6 18"/>',
			'replace'  => '<path d="M4 9h13l-3-3M20 15H7l3 3"/>',
			'upload'   => '<path d="M12 16V4M7 9l5-5 5 5M5 20h14"/>',
			'download' => '<path d="M12 4v12M7 11l5 5 5-5M5 20h14"/>',
		);
		return '<svg class="fmc-icon" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $paths[ $name ] . '</svg>';
	}

	/**
	 * Choices of a field.
	 *
	 * @param array<string, mixed> $f   Field definition.
	 * @param string               $key Field key.
	 * @return array<string|int, string>
	 */
	private static function choices( array $f, string $key ): array {
		if ( isset( $f['choices'] ) ) {
			return $f['choices'];
		}
		if ( 0 === strpos( $key, 'tax:' ) ) {
			return self::term_choices( substr( $key, 4 ), (array) ( $f['stored'] ?? array() ) );
		}
		if ( 'adviser' === $f['w'] ) {
			return self::adviser_choices( absint( $f['stored'] ?? 0 ), (int) ( $f['post'] ?? 0 ) );
		}
		if ( 'centre' === $f['w'] ) {
			return self::centre_choices( (string) ( $f['stored'] ?? '' ), (int) ( $f['post'] ?? 0 ), (int) ( $f['scope'] ?? 0 ) );
		}
		$type = 'speakers' === $f['w'] ? PostTypes::SPEAKER : PostTypes::DESIGN;
		// El diseño de una acción, como los recomendados, ha de estar finalizado:
		// un borrador aún no se imparte (ADR-0016).
		$query = self::posts_query( $type, ! empty( $f['active'] ) || 'design' === $f['w'] );
		if ( PostTypes::SPEAKER === $type ) {
			return self::speaker_choices( get_posts( $query ), (int) ( $f['design'] ?? 0 ), (string) ( $f['island'] ?? '' ) );
		}
		$out = array();
		foreach ( get_posts( $query ) as $p ) {
			$out[ $p->ID ] = self::design_label( $p );
		}
		// Un diseño no se sustituye a sí mismo.
		unset( $out[ (int) ( $f['post'] ?? 0 ) ] );
		return $out;
	}

	/**
	 * The adviser accounts a field offers: the current ones, and the one it has.
	 *
	 * Elegir solo se puede una asesoría de ahora, pero una acción antigua puede
	 * llevar a alguien que dejó de serlo —cambió de destino, o salió del
	 * reparto del curso (ADR-0023)—. Esa se sigue ofreciendo, con el aviso de
	 * que ya no es asesoría, para que guardar la ficha no la borre; es la misma
	 * regla que el programa que ya no está vigente (ADR-0018) y el centro que
	 * se desactivó (ADR-0021).
	 *
	 * @param int $stored Adviser the entry already has.
	 * @param int $action Action ID; 0 when new.
	 * @return array<int, string>
	 */
	private static function adviser_choices( int $stored, int $action = 0 ): array {
		$choices = Advisers::choices();
		if ( ! $stored || isset( $choices[ $stored ] ) ) {
			return $choices;
		}
		// Si la cuenta se borró, el nombre lo dice la acción, que lo guardó al
		// elegirla (ADR-0024).
		$user               = get_user_by( 'id', $stored );
		$name               = $user instanceof \WP_User ? $user->display_name : (string) get_post_meta( $action, A::ADVISER_NAME, true );
		$choices[ $stored ] = ( '' !== $name ? $name : 'Cuenta ' . $stored ) . ' — ya no es asesoría';

		return $choices;
	}

	/**
	 * The terms a field offers: all of them, or only the programmes in force.
	 *
	 * Un programa que ya no está vigente se queda en lo guardado pero sale de
	 * la elección: es la misma regla que el diseño histórico que una acción
	 * antigua conserva (ADR-0016, ADR-0018). Lo que la entrada ya tenía sigue
	 * ofreciéndose, con su nombre y el aviso de que dejó de estar vigente, para
	 * que guardar la ficha no lo borre. Y si nadie ha marcado ningún programa
	 * como vigente, se ofrecen todos: mejor la lista entera que una vacía.
	 *
	 * Las demás taxonomías no tienen vigencia y se ofrecen enteras.
	 *
	 * @param string            $taxonomy Taxonomy.
	 * @param array<int, mixed> $stored   Term IDs the entry already has.
	 * @return array<int, string>
	 */
	private static function term_choices( string $taxonomy, array $stored ): array {
		$terms = get_terms(
			array(
				'taxonomy'   => $taxonomy,
				'hide_empty' => false,
			)
		);
		$terms = is_array( $terms ) ? $terms : array();

		$active = Taxonomies::PROGRAMME === $taxonomy ? Taxonomies::active_programmes() : array();
		$kept   = $active ? array_map( 'intval', $stored ) : array();

		$out = array();
		foreach ( $terms as $t ) {
			$id = (int) $t->term_id;
			if ( ! $active || in_array( $id, $active, true ) ) {
				$out[ $id ] = $t->name;
				continue;
			}
			if ( in_array( $id, $kept, true ) ) {
				$out[ $id ] = $t->name . ' — ya no está vigente';
			}
		}
		return $out;
	}

	/**
	 * The active centres of the catalogue, and the one an action already has.
	 *
	 * Se ofrecen los centros del ámbito que gestiona la acción: los que tienen
	 * por centro del profesorado de referencia el del ámbito. El centro
	 * guardado se conserva aunque haya dejado de estar activo o sea de otro
	 * ámbito, con el nombre que tenía al elegirlo (ADR-0021).
	 *
	 * @param string $stored Code stored in the action.
	 * @param int    $action Action ID; 0 when new.
	 * @param int    $scope  Scope term chosen in the form; 0 for none.
	 * @return array<string, string> Code => «name (code)».
	 */
	private static function centre_choices( string $stored, int $action, int $scope = 0 ): array {
		$centre = self::scope_centre( $scope );
		$out    = array();
		foreach ( CentreCatalogue::active_options( (string) ( $centre['code'] ?? '' ), (string) ( $centre['island'] ?? '' ) ) as $code => $name ) {
			$out[ $code ] = CentreCatalogue::label( (string) $code, $name );
		}
		if ( '' !== $stored && ! isset( $out[ $stored ] ) ) {
			// Lo guardado no se pierde nunca: ni un centro que se desactivó, ni
			// uno de otro ámbito que se eligió antes de acotar la lista.
			$suffix         = CentreCatalogue::is_active( $stored ) ? ' — fuera del ámbito elegido' : ' — ya no está activo';
			$out[ $stored ] = CentreCatalogue::label( $stored, (string) get_post_meta( $action, A::VENUE_CENTRE, true ) ) . $suffix;
		}
		return $out;
	}

	/**
	 * The reference centre that manages the action, null when unknown.
	 *
	 * Una acción se imparte en los centros del ámbito que la gestiona, y el
	 * ámbito se llama como su centro de referencia en el catálogo (ADR-0022):
	 * de su ficha salen el código con el que se acota la lista y, mientras la
	 * copia local no diga a qué centro de referencia pertenece cada centro, su
	 * isla. Sin ámbito elegido o sin término con ese nombre, se ofrecen todos.
	 *
	 * @param int $scope Scope term ID.
	 * @return array{code:string, name:string, island:string, municipality:string, type:string, cep:string, active:bool}|null
	 */
	private static function scope_centre( int $scope ): ?array {
		if ( ! $scope ) {
			return null;
		}
		$term = get_term( $scope, Taxonomies::SCOPE );
		if ( ! $term instanceof \WP_Term ) {
			return null;
		}
		return CentreCatalogue::find_by_name( $term->name );
	}

	/**
	 * What the adviser field says below it.
	 *
	 * El sistema anterior guardaba la asesoría como texto, no como cuenta, y
	 * de las 3.983 acciones migradas la mayoría llegó así. Ese nombre se
	 * enseña mientras no se elija una cuenta, igual que el centro escrito a
	 * mano (ADR-0021, ADR-0024): el histórico dice quién la gestionó aunque
	 * esa persona no tenga cuenta en el aplicativo.
	 *
	 * @param int $action Action ID; 0 when new.
	 * @param int $chosen Account chosen in the field.
	 * @return string
	 */
	private static function adviser_help( int $action, int $chosen ): string {
		if ( $chosen || ! $action ) {
			return '';
		}
		$legacy = trim( (string) get_post_meta( $action, self::LEGACY_ADVISER, true ) );
		if ( '' === $legacy ) {
			$legacy = trim( (string) get_post_meta( $action, A::ADVISER_NAME, true ) );
		}

		return '' === $legacy ? '' : '<div class="form-text">Asesoría en el sistema anterior: «' . esc_html( $legacy ) . '».</div>';
	}

	/**
	 * What the centre field says below it.
	 *
	 * El centro escrito a mano en el sistema anterior se enseña hasta que se
	 * elige uno de la lista; y si la lista está vacía, por qué.
	 *
	 * @param int    $action Action ID; 0 when new.
	 * @param string $code   Code in the field.
	 * @param bool   $can    Whether the viewer can change it.
	 * @param int    $scope  Scope term chosen in the form; 0 for none.
	 * @return string
	 */
	private static function centre_help( int $action, string $code, bool $can, int $scope = 0 ): string {
		$help   = '';
		$centre = self::scope_centre( $scope );
		if ( $can && null !== $centre ) {
			// Se dice por qué la lista está acotada con el criterio que de
			// verdad se ha aplicado: el centro de referencia, o la isla
			// mientras la copia local del catálogo no lo traiga.
			$where = CentreCatalogue::knows_cep() ? (string) $centre['name'] : (string) ( $centre['island'] ?? '' );
			if ( '' !== $where ) {
				$help .= '<div class="form-text">Solo salen los centros de ' . esc_html( $where ) . ', el ámbito elegido arriba. Para ver los de otro, cambie el ámbito.</div>';
			}
		}
		$legacy = '' === $code && $action ? (string) get_post_meta( $action, A::VENUE_CENTRE, true ) : '';
		if ( '' !== $legacy ) {
			$help .= '<div class="form-text">Escrito a mano en el sistema anterior: «' . esc_html( $legacy ) . '».' . ( $can ? ' Elija el centro de la lista para sustituirlo.' : '' ) . '</div>';
		}
		if ( $can && 0 === CentreCatalogue::active_count() ) {
			$help .= '<div class="form-text">El catálogo de centros está vacío. La administración lo actualiza en «Ajustes → Centros educativos».</div>';
		}
		return $help;
	}

	/**
	 * A design kept in a field though no longer offered, as the viewer may see it.
	 *
	 * A quien no puede leerlo —un histórico o un borrador, para la asesoría—
	 * no se le dice ni el título (ADR-0017).
	 *
	 * @param int $id Design ID.
	 * @return string
	 */
	private static function kept_label( int $id ): string {
		$post = get_post( $id );
		if ( ! $post instanceof \WP_Post || PostTypes::DESIGN !== $post->post_type || ! current_user_can( 'read_post', $id ) ) {
			return 'Un diseño que ya no se ofrece';
		}
		return self::design_label( $post );
	}

	/**
	 * A design as a choice: code, title, type and, unless finalised, its status.
	 *
	 * @param \WP_Post $p Design.
	 * @return string
	 */
	private static function design_label( \WP_Post $p ): string {
		$code  = (string) get_post_meta( $p->ID, D::CODE, true );
		$kind  = D::TYPES[ (string) get_post_meta( $p->ID, D::TYPE, true ) ] ?? '';
		$notes = array_filter( array( $kind, 'publish' !== $p->post_status ? Lists::DESIGN_STATUSES[ PostTypes::design_status( $p->post_status ) ][0] ?? '' : '' ) );
		return ( '' !== $code ? $code . ' · ' : '' ) . get_the_title( $p ) . ( $notes ? ' (' . implode( ', ', $notes ) . ')' : '' );
	}

	/**
	 * The query of the posts a field chooses from.
	 *
	 * Un diseño que sustituye a otros puede sustituir a uno histórico: esa
	 * lista lleva todos los estados, para quien escribe diseños. Las demás, y
	 * para quien solo los consulta, solo lo finalizado.
	 *
	 * @param string $type   Post type.
	 * @param bool   $active Only finalised designs.
	 * @return array<string, mixed>
	 */
	private static function posts_query( string $type, bool $active ): array {
		$all = PostTypes::DESIGN === $type && ! $active && current_user_can( 'edit_others_fmc_designs' );
		return array(
			'post_type'        => $type,
			'post_status'      => $all ? array( 'publish', 'pending', 'draft', PostTypes::ARCHIVED ) : 'publish',
			'posts_per_page'   => -1,
			'orderby'          => 'title',
			'order'            => 'ASC',
			'fmc_visible'      => ! current_user_can( 'edit_others_' . $type . 's' ),
			'suppress_filters' => false,
			'no_found_rows'    => true,
		);
	}

	/**
	 * Speakers to choose from, in the order to choose them, with what helps.
	 *
	 * El orden es el de ADR-0033: primero, los recomendados para el diseño de
	 * la acción —quien se ofreció a darlo—; dentro de ellos, y también entre
	 * los demás, por cómo llegan a la isla donde se imparte y, a igualdad,
	 * quien menos horas lleva este curso en el programa del diseño. Quien no
	 * llega a la isla va detrás, y quien no está disponible, al final de todo:
	 * se pueden elegir igual.
	 *
	 * @param \WP_Post[] $speakers Speakers.
	 * @param int        $design   Design of the action, if any.
	 * @param string     $island   Island where the action is given; '' for none.
	 * @return array<int, string>
	 */
	private static function speaker_choices( array $speakers, int $design, string $island ): array {
		$stats       = Speakers::stats();
		$hours       = self::programme_hours( $design );
		$recommended = array_flip( Speakers::recommended_for( $design ) );
		$out         = array();
		$rank        = array();
		foreach ( $speakers as $p ) {
			$given = (int) ( $stats[ $p->ID ]['actions'] ?? 0 );
			$off   = (bool) get_post_meta( $p->ID, S::UNAVAILABLE, true );
			$reach = Speakers::reach( $island, Lists::terms( $p->ID, Taxonomies::ZONE ), (bool) get_post_meta( $p->ID, S::TRAVELS, true ) );
			$had   = (float) ( $hours[ $p->ID ] ?? 0 );
			// Cada criterio, en el orden en que se mira.
			$rank[ $p->ID ] = array( (int) $off, (int) ! isset( $recommended[ $p->ID ] ), $reach ? $reach : PHP_INT_MAX, $had );
			$details        = self::speaker_details( $p->ID, null !== $hours ? $had : null, $given, $off );
			// El documento, a medias: distingue a dos que se llaman igual.
			$doc           = S::masked_id( (string) get_post_meta( $p->ID, S::ID_NUMBER, true ), $p->ID );
			$out[ $p->ID ] = ( isset( $recommended[ $p->ID ] ) ? '★ ' : '' ) . get_the_title( $p ) . ( '' !== $doc ? ' · ' . $doc : '' ) . ( $details ? ' · ' . implode( ' · ', $details ) : '' );
		}
		uksort(
			$out,
			static function ( $a, $b ) use ( $out, $rank ) {
				$first = $rank[ $a ] <=> $rank[ $b ];
				return 0 !== $first ? $first : strcmp( $out[ $a ], $out[ $b ] );
			}
		);
		return $out;
	}

	/**
	 * What is said of a speaker next to the name, when choosing them.
	 *
	 * @param int        $speaker Speaker ID.
	 * @param float|null $hours   Hours in the design's programmes; null when it has none.
	 * @param int        $given   Actions given.
	 * @param bool       $off     Whether they are unavailable.
	 * @return string[]
	 */
	private static function speaker_details( int $speaker, ?float $hours, int $given, bool $off ): array {
		return array_filter(
			array(
				Lists::terms( $speaker, Taxonomies::ZONE ),
				get_post_meta( $speaker, S::TRAVELS, true ) ? 'Se desplaza' : '',
				null !== $hours ? self::hours_label( $hours ) . ' en el programa' : '',
				$given ? Screen::counted( $given, 'acción', 'acciones' ) : '',
				$off ? 'No disponible' : '',
			)
		);
	}

	/**
	 * Hours each speaker gave this school year in the programmes of a design.
	 *
	 * @param int $design Design ID.
	 * @return array<int, float>|null speaker => hours; null when the design has no programme.
	 */
	private static function programme_hours( int $design ): ?array {
		$terms = $design ? wp_get_object_terms( $design, Taxonomies::PROGRAMME, array( 'fields' => 'ids' ) ) : array();
		if ( ! is_array( $terms ) || ! $terms ) {
			return null;
		}
		return Speakers::hours_in( array_map( 'intval', $terms ), SchoolYear::of( current_time( 'Y-m-d' ) ) );
	}

	/**
	 * Hours as people read them: «12 h», «2,5 h».
	 *
	 * @param float $hours Hours.
	 * @return string
	 */
	private static function hours_label( float $hours ): string {
		return str_replace( '.', ',', (string) round( $hours, 1 ) ) . ' h';
	}

	/**
	 * The attributes that make the script ask again for the fields that depend on this one.
	 *
	 * `data-fmc-refreshes`: los campos que vuelve a pedir al servidor al
	 * cambiar este; `data-fmc-arg`: con qué nombre va su valor en la dirección
	 * al pedirlos, para que el servidor los pinte con lo que hay puesto en la
	 * ficha y no con lo guardado.
	 *
	 * @param array<string, mixed> $f Field.
	 * @return string
	 */
	private static function refreshes( array $f ): string {
		$names = array_map( static fn( $key ) => 'f[' . $key . ']', (array) ( $f['refreshes'] ?? array() ) );
		return ( $names ? ' data-fmc-refreshes="' . esc_attr( implode( ',', $names ) ) . '"' : '' ) . ( ! empty( $f['arg'] ) ? ' data-fmc-arg="' . esc_attr( (string) $f['arg'] ) . '"' : '' );
	}

	/**
	 * Data of a speaker option that `fmc-app.js` reads.
	 *
	 * Con ellos pinta cada ponente en dos líneas: el nombre con sus etiquetas
	 * y, debajo, isla, cargo, horas en el programa y lo impartido.
	 * `data-fmc-off`: no está disponible; `data-fmc-mentor`: es de la
	 * mentoría; `data-fmc-note`: sus observaciones, en un bocadillo.
	 *
	 * @param int                                         $speaker Speaker ID.
	 * @param array<int, array{actions:int, hours:float}> $stats   Speakers::stats().
	 * @param array<int, float>|null                      $hours   Hours in the design's programmes; null for none.
	 * @return string
	 */
	private static function speaker_data( int $speaker, array $stats, ?array $hours ): string {
		$given = (int) ( $stats[ $speaker ]['actions'] ?? 0 );
		$data  = array(
			'name'   => get_the_title( $speaker ),
			'doc'    => S::masked_id( (string) get_post_meta( $speaker, S::ID_NUMBER, true ), $speaker ),
			'zone'   => Lists::terms( $speaker, Taxonomies::ZONE ),
			'travel' => get_post_meta( $speaker, S::TRAVELS, true ) ? 'Se desplaza' : '',
			'role'   => S::PROFESSIONS[ (string) get_post_meta( $speaker, S::PROFESSION, true ) ] ?? '',
			'hours'  => null !== $hours ? self::hours_label( (float) ( $hours[ $speaker ] ?? 0 ) ) . ' en el programa' : '',
			'given'  => $given ? Screen::counted( $given, 'acción', 'acciones' ) : '',
			'mentor' => get_post_meta( $speaker, S::MENTOR, true ) ? '1' : '',
			'off'    => get_post_meta( $speaker, S::UNAVAILABLE, true ) ? '1' : '',
			'note'   => trim( (string) get_post_meta( $speaker, S::NOTES, true ) ),
		);
		$out   = '';
		foreach ( array_filter( $data, 'strlen' ) as $key => $value ) {
			$out .= ' data-fmc-' . $key . '="' . esc_attr( $value ) . '"';
		}
		return $out;
	}

	/**
	 * Under the profile field: the button that opens elidd, and the summary.
	 *
	 * La herramienta elidd se abre incrustada en un diálogo (`assets/js/fmc-app.js`); su
	 * «Guardar» devuelve la selección, que se escribe en el campo como la
	 * dirección del perfil. Sin JavaScript, la dirección se pega a mano.
	 *
	 * @param string $id    Field id.
	 * @param bool   $can   Whether the user may edit it.
	 * @param string $value Profile URL.
	 * @return string
	 */
	private static function digcomp_field( string $id, bool $can, string $value ): string {
		$out = '';
		if ( $can ) {
			$out .= '<div class="mt-2"><button type="button" class="btn btn-outline-primary btn-sm" data-fmc-tool="' . esc_attr( $id ) . '" data-fmc-tool-url="' . esc_url( self::digcomp_tool() ) . '">Elegir los indicadores en elidd</button></div>';
		}
		return $out . ( '' !== $value ? self::digcomp( $value ) : '' );
	}

	/**
	 * Where profiles are chosen and opened: elidd, or the copy the deployment says.
	 *
	 * @return string
	 */
	public static function digcomp_tool(): string {
		return (string) apply_filters( 'fmc_digcomp_tool', DigComp::TOOL );
	}

	/**
	 * The profile summary, as elidd shows it when it generates.
	 *
	 * @param string $url Profile URL.
	 * @return string
	 */
	public static function digcomp( string $url ): string {
		$profile = DigComp::profile( $url );
		if ( array() === $profile ) {
			return '<div class="form-text text-warning">En esa dirección no se ha encontrado ninguna competencia.</div>';
		}
		// La tabla que da elidd al generar: por áreas, el nivel más alto marcado
		// en cada competencia. Al pasar el ratón, todos sus niveles.
		$areas = '';
		$codes = '';
		$cells = '';
		foreach ( $profile as $area ) {
			$css    = 'fmc-area-' . $area['area'];
			$areas .= '<th scope="colgroup" colspan="' . count( $area['competences'] ) . '" class="' . $css . '">' . esc_html( $area['area'] . '. ' . $area['name'] ) . '</th>';
			foreach ( $area['competences'] as $competence ) {
				$levels = $competence['levels'];
				$detail = implode( ', ', array_map( static fn( $level, $n ) => $level . ' (' . $n . ')', array_keys( $levels ), $levels ) );
				$codes .= '<th scope="col" class="' . $css . '" title="' . esc_attr( $competence['name'] ) . '">' . esc_html( $competence['code'] ) . '</th>';
				$cells .= '<td class="' . $css . '"' . ( '' !== $detail ? ' title="' . esc_attr( $competence['name'] . ': ' . $detail . ' indicador(es)' ) . '"' : '' ) . '>' . esc_html( $competence['level'] ) . '</td>';
			}
		}
		return '<div class="fmc-digcomp card card-body mt-2"><div class="d-flex align-items-center mb-2"><strong class="me-auto">Resumen del perfil</strong><a class="btn btn-sm btn-outline-primary" href="' . esc_url( DigComp::tool_link( $url, self::digcomp_tool() ) ) . '" target="_blank" rel="noopener" data-fmc-tool-view>Abrir en elidd</a></div>'
			. '<div class="table-responsive"><table class="fmc-digcomp-table"><thead><tr>' . $areas . '</tr><tr>' . $codes . '</tr></thead><tbody><tr>' . $cells . '</tr></tbody></table></div>'
			. '<div class="form-text">Se muestra el nivel más alto marcado en cada competencia. Pase el ratón por encima para ver todos, con sus indicadores.</div></div>';
	}

	/**
	 * Totals and school year of an action, computed.
	 *
	 * @param \WP_Post $post Action.
	 * @return string
	 */
	private static function action_summary( \WP_Post $post ): string {
		$m        = static fn( string $k ): float => (float) get_post_meta( $post->ID, $k, true );
		$hours    = $m( A::HOURS_ONSITE ) + $m( A::HOURS_ONLINE );
		$replicas = max( 1, (int) $m( A::REPLICAS ) );
		// Las cifras de matrícula y certificación las lleva el servicio de perfeccionamiento (ADR-0010).
		$items = array(
			// Borrador, entregada o, con el expediente del servicio, completada.
			'Estado'        => A::DELIVERY[ A::delivery( $post ) ] ?? '',
			'Curso escolar' => \Fmc\Domain\SchoolYear::of( (string) get_post_meta( $post->ID, A::START, true ) ),
			// Del diseño, como las horas: aquí se ven sin abrirlo.
			'Modalidad'     => D::MODALITIES[ (string) get_post_meta( $post->ID, A::MODALITY, true ) ] ?? '',
			// Una cancelada no se imparte: sus horas no cuentan (ADR-0020).
			'Horas totales' => 'cancelled' === A::situation( $post->ID ) ? 'Cancelada' : ( $hours ? ( $hours + 0 ) . ' h' . ( $replicas > 1 ? ' (' . ( $hours * $replicas + 0 ) . ' h con el desdoble)' : '' ) : '' ),
			'Ponentes'      => (string) count( array_filter( (array) get_post_meta( $post->ID, A::SPEAKERS, true ) ) ),
		);
		$out   = '<div class="fmc-counters mb-4">';
		foreach ( $items as $label => $value ) {
			$out .= '<div class="fmc-counter"><strong>' . esc_html( '' !== $value ? $value : '—' ) . '</strong><span>' . esc_html( $label ) . '</span></div>';
		}
		return $out . '</div>';
	}

	/**
	 * The incidents of an action, and the button to open one.
	 *
	 * @param \WP_Post $post Action.
	 * @return string
	 */
	private static function incidents( \WP_Post $post ): string {
		$list = get_posts(
			array(
				'post_type'      => PostTypes::INCIDENT,
				'post_parent'    => $post->ID,
				'post_status'    => array( 'publish', 'draft' ),
				'posts_per_page' => -1,
				'orderby'        => 'date',
				'order'          => 'DESC',
			)
		);
		$out  = '<section class="card fmc-section mt-2"><div class="card-body"><div class="d-flex align-items-center mb-2"><h2 class="h5 me-auto mb-0">Incidencias</h2>';
		if ( self::can_open_incident( $post->ID ) ) {
			$out .= '<a class="btn btn-outline-primary btn-sm" href="' . esc_url(
				Screen::url(
					array(
						Screen::ARG_NEW    => PostTypes::INCIDENT,
						Screen::ARG_PARENT => $post->ID,
					)
				)
			) . '">Abrir una incidencia</a>';
		}
		$out .= '</div>';
		if ( array() === $list ) {
			return $out . '<p class="text-secondary mb-0">Ninguna.</p></div></section>';
		}
		$out .= '<ul class="list-group list-group-flush">';
		foreach ( $list as $incident ) {
			$kind = I::KINDS[ (string) get_post_meta( $incident->ID, I::REQUEST, true ) ] ?? '';
			$out .= '<li class="list-group-item d-flex gap-2"><a href="' . esc_url( Screen::url( array( Screen::ARG_EDIT => $incident->ID ) ) ) . '">' . esc_html( get_the_date( 'd/m/Y', $incident ) ) . '</a><span class="text-truncate">' . esc_html( wp_trim_words( (string) get_post_meta( $incident->ID, I::REASON, true ), 14 ) ) . '</span>' . ( '' !== $kind ? '<span class="ms-auto badge text-bg-light">' . esc_html( $kind ) . '</span>' : '' ) . '</li>';
		}
		return $out . '</ul></div></section>';
	}

	/**
	 * Handle the POST of the edit screen.
	 *
	 * @return void
	 */
	public static function save(): void {
		// phpcs:disable WordPress.Security.NonceVerification.Missing -- verificado justo debajo.
		$type = isset( $_POST['fmc_type'] ) ? sanitize_key( wp_unslash( $_POST['fmc_type'] ) ) : '';
		$id   = isset( $_POST['fmc_id'] ) ? absint( $_POST['fmc_id'] ) : 0;
		// phpcs:enable
		if ( ! isset( PostTypes::definitions()[ $type ] ) ) {
			Screen::leave( Screen::url( array( Screen::ARG_NOTICE => 'denied' ) ) );
		}
		check_admin_referer( self::nonce_action( $type, $id ), '_fmc_nonce' );

		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- cada campo se sanea con el saneado de su tipo al guardarlo.
		$raw    = isset( $_POST['f'] ) && is_array( $_POST['f'] ) ? wp_unslash( $_POST['f'] ) : array();
		$status = isset( $_POST['fmc_status'] ) ? sanitize_key( wp_unslash( $_POST['fmc_status'] ) ) : '';
		$parent = isset( $_POST['fmc_parent'] ) ? absint( $_POST['fmc_parent'] ) : 0;

		$files  = Documents::from_request( $_FILES );
		$remove = isset( $_POST['fmc_remove'] ) ? array_map( 'absint', (array) wp_unslash( $_POST['fmc_remove'] ) ) : array();
		$result = self::apply( $type, $id, $raw, $status, $parent, $files, $remove );
		if ( 'denied' === $result['outcome'] ) {
			Screen::leave( Screen::url( array( Screen::ARG_NOTICE => 'denied' ) ) );
		}
		if ( 'invalid' === $result['outcome'] ) {
			if ( $files ) {
				$result['errors']['_files'] = 'Los documentos elegidos no se han subido. Vuelva a elegirlos cuando corrija lo anterior.';
			}
			// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- document() escapa.
			echo Screen::document( self::render( $type, $id ? get_post( $id ) : null, $result['values'], $result['errors'] ) );
			exit;
		}
		$id = $result['id'];
		if ( $result['problems'] ) {
			set_transient( 'fmc_problems_' . get_current_user_id(), $result['problems'], MINUTE_IN_SECONDS );
		}

		Screen::leave(
			Screen::url(
				array(
					Screen::ARG_EDIT   => $id,
					Screen::ARG_NOTICE => $result['outcome'],
				)
			)
		);
	}

	/**
	 * Validate and store a submission, field by field, as the current user.
	 *
	 * Sin nonce ni redirecciones: eso es de {@see save()}. Aquí solo se decide
	 * qué se guarda, y es lo que prueban los tests.
	 *
	 * @param string               $type   Post type.
	 * @param int                  $id     Post ID; 0 when new.
	 * @param array<string, mixed> $raw    Submitted `f[...]` values.
	 * @param string               $status Status button pressed.
	 * @param int                  $parent_id Parent action of a new incident.
	 * @param array<string, mixed> $files  Uploads, as `Documents::from_request()` returns them.
	 * @param int[]                $remove Documents to remove.
	 * @return array{outcome:string, id:int, values:array<string, mixed>, errors:array<string, string>, problems:string[]}
	 */
	public static function apply( string $type, int $id, array $raw, string $status, int $parent_id, array $files = array(), array $remove = array() ): array {
		$denied = array(
			'outcome'  => 'denied',
			'id'       => $id,
			'values'   => array(),
			'errors'   => array(),
			'problems' => array(),
		);
		if ( ! isset( PostTypes::definitions()[ $type ] ) ) {
			return $denied;
		}
		$post = $id ? get_post( $id ) : null;
		if ( $id && ( ! $post instanceof \WP_Post || $post->post_type !== $type ) ) {
			return $denied;
		}

		$fields   = Fields::all( $type );
		$values   = array();
		$errors   = array();
		$writable = array();
		// Lo que la acción era antes de guardar: una aplazada sale de ahí con fechas nuevas.
		$was_start     = $post ? (string) get_post_meta( $post->ID, A::START, true ) : '';
		$was_situation = $post ? (string) get_post_meta( $post->ID, A::SITUATION, true ) : '';
		$was_venue     = $post ? (string) get_post_meta( $post->ID, A::VENUE_CODE, true ) : '';
		// Lo que pasa a histórico no se completa: ni obligatorios ni título único.
		$archiving = PostTypes::DESIGN === $type && PostTypes::ARCHIVED === self::next_status( $type, $post, $status );
		// Un diseño en borrador solo necesita el título: se da de alta para
		// reservar su código, y lo demás se pide al darlo por finalizado.
		$drafting = PostTypes::DESIGN === $type && 'draft' === self::next_status( $type, $post, $status );
		$sessions = array();
		foreach ( $fields as $key => $f ) {
			if ( in_array( $f['w'], array( 'docs', 'legacy' ), true ) || ! self::can_write( $type, $key, $id ) ) {
				continue;
			}
			$writable[ $key ] = true;
			// Las sesiones son filas de tres valores: tienen su propia lectura,
			// que dice qué fila está mal; las demás listas son de valores sueltos.
			if ( 'sessions' === $f['w'] ) {
				$parsed = Sessions::read( $raw[ $key ] ?? array() );
				if ( '' !== $parsed['error'] ) {
					$sessions[ $key ] = $parsed['error'];
					$values[ $key ]   = self::rows( $raw[ $key ] ?? array() );
				} else {
					$values[ $key ] = $parsed['sessions'];
				}
				continue;
			}
			$value = $raw[ $key ] ?? ( in_array( $f['w'], array( 'checkbox' ), true ) ? '0' : '' );
			if ( is_array( $value ) ) {
				$value = array_values( array_filter( array_map( 'sanitize_text_field', $value ), 'strlen' ) );
			} else {
				$value = in_array( $f['w'], array( 'textarea', 'rich' ), true ) ? (string) $value : sanitize_text_field( (string) $value );
			}
			$values[ $key ] = $value;
		}

		$errors = self::check_choices( $fields, $values, $post ) + $sessions;

		if ( PostTypes::ACTION === $type && ! isset( $errors[ A::DESIGN_ID ] ) ) {
			$errors += self::impute_programme( $values, $post );
		}

		// Las reglas se miran con los valores ya reunidos: `show` depende de otro campo.
		$read = static function ( string $k ) use ( &$values, $post ) {
			return array_key_exists( $k, $values ) ? $values[ $k ] : self::value( $post, $k );
		};
		foreach ( $values as $key => $value ) {
			$f = $fields[ $key ];
			if ( ! self::shown( $f, $read ) ) {
				// El programa de una acción ya guardada a la que no se le cambia
				// quién la asume se deja como está: lo migrado lo trae aunque la
				// pagara el centro, y editar otra cosa no puede borrarlo.
				if ( $post && 'tax:' . Taxonomies::PROGRAMME === $key && (string) self::value( $post, A::FUNDED_BY ) === (string) $read( A::FUNDED_BY ) ) {
					unset( $values[ $key ] );
					continue;
				}
				// Oculto por la regla: no cuenta y se guarda vacío.
				$values[ $key ] = is_array( $value ) ? array() : '';
				continue;
			}
			if ( isset( $errors[ $key ] ) ) {
				continue;
			}
			$empty = '' === $value || array() === $value;
			// Un número obligatorio sin mínimo propio, como las horas, no vale cero.
			$missing = $empty || ( 'number' === $f['w'] && ! isset( $f['min'] ) && (float) $value <= 0 );
			if ( ! empty( $f['req'] ) && $missing && ! $archiving && ! ( $drafting && 'post_title' !== $key ) && ! ( 'post_title' === $key && PostTypes::ACTION === $type ) ) {
				$errors[ $key ] = 'Falta rellenar «' . $f['label'] . '».';
				continue;
			}
			if ( ! $empty && 'number' === $f['w'] && ( ( isset( $f['min'] ) && (float) $value < $f['min'] ) || ( isset( $f['max'] ) && (float) $value > $f['max'] ) ) ) {
				$errors[ $key ] = '«' . $f['label'] . '» tiene que estar entre ' . (int) ( $f['min'] ?? 0 ) . ' y ' . (int) $f['max'] . '.';
				continue;
			}
			// El diseño que se sustituye puede llevar el mismo título que el nuevo.
			$others = PostTypes::DESIGN === $type ? array_map( 'intval', (array) $read( D::REPLACES ) ) : array();
			if ( ! $empty && ! empty( $f['unique'] ) && ! $archiving && self::taken( $type, $key, (string) $value, $id, $others ) ) {
				$errors[ $key ] = 'Ya hay otro con ese valor en «' . $f['label'] . '».';
			}
		}

		// Cada sesión, dentro de las fechas de la acción: de ellas salen el
		// curso escolar y el sitio en el listado (ADR-0027).
		if ( PostTypes::ACTION === $type && ! empty( $values[ A::SESSIONS ] ) && ! isset( $errors[ A::SESSIONS ] ) ) {
			$outside = Sessions::outside( $values[ A::SESSIONS ], (string) $read( A::START ), (string) $read( A::END ) );
			if ( '' !== $outside ) {
				$errors[ A::SESSIONS ] = $outside;
			}
		}

		// Las fechas nuevas de una incidencia: la de fin, con la de inicio y no antes que ella.
		if ( PostTypes::INCIDENT === $type && '' !== (string) ( $values[ I::NEW_END ] ?? '' ) ) {
			if ( '' === (string) ( $values[ I::NEW_START ] ?? '' ) ) {
				$errors += array( I::NEW_START => 'Falta rellenar «' . $fields[ I::NEW_START ]['label'] . '».' );
			} elseif ( (string) $values[ I::NEW_END ] < (string) $values[ I::NEW_START ] ) {
				$errors += array( I::NEW_END => '«' . $fields[ I::NEW_END ]['label'] . '» no puede ser anterior a la de inicio.' );
			}
		}

		if ( array() === $writable ) {
			return $denied;
		}
		if ( PostTypes::INCIDENT === $type && ! $id && ! self::can_open_incident( $parent_id ) ) {
			return $denied;
		}
		if ( $errors ) {
			$values['_parent'] = $parent_id;
			return array(
				'outcome'  => 'invalid',
				'id'       => $id,
				'values'   => $values,
				'errors'   => $errors,
				'problems' => array(),
			);
		}

		// La modalidad y las horas no se teclean en la acción: son las del
		// diseño que se ha elegido, y se copian al guardar para que el listado,
		// el calendario y el CSV las tengan sin ir a buscarlas.
		if ( PostTypes::ACTION === $type && ! empty( $values[ A::DESIGN_ID ] ) ) {
			foreach ( array(
				A::MODALITY     => D::MODALITY,
				A::HOURS_ONSITE => D::HOURS_ONSITE,
				A::HOURS_ONLINE => D::HOURS_ONLINE,
			) as $key => $of_design ) {
				$values[ $key ] = (string) get_post_meta( (int) $values[ A::DESIGN_ID ], $of_design, true );
			}
		}

		$postarr = array( 'post_type' => $type );
		if ( $post ) {
			$postarr['ID'] = $post->ID;
		}
		if ( isset( $writable['post_title'] ) ) {
			$postarr['post_title'] = (string) $values['post_title'];
		}
		// La acción lleva el título de su diseño: al crearla y al cambiarle el
		// diseño. Las antiguas con un título propio lo conservan (ADR-0009).
		if ( PostTypes::ACTION === $type && ! empty( $values[ A::DESIGN_ID ] ) && ( ! $post || '' === trim( $post->post_title ) || (int) get_post_meta( $post->ID, A::DESIGN_ID, true ) !== (int) $values[ A::DESIGN_ID ] ) ) {
			$postarr['post_title'] = get_the_title( (int) $values[ A::DESIGN_ID ] );
		}
		// El expediente interno de la acción, también: al crearla, y a la que
		// llegó sin él, la primera vez que se guarda.
		if ( PostTypes::ACTION === $type && ( ! $post || '' === (string) get_post_meta( $post->ID, A::INTERNAL_REF, true ) ) ) {
			$values[ A::INTERNAL_REF ] = A::internal_ref( get_current_user_id() );
		}
		// El código del diseño lo pone el aplicativo, la primera vez que se guarda.
		if ( PostTypes::DESIGN === $type && ( ! $post || '' === (string) get_post_meta( $post->ID, D::CODE, true ) ) ) {
			$values[ D::CODE ] = self::next_code();
			update_option( self::CODE_OPTION, $values[ D::CODE ], false );
		}
		if ( PostTypes::SPEAKER === $type && isset( $values['fmc_last_name'] ) ) {
			$postarr['post_title'] = trim( $values['fmc_last_name'] . ', ' . $values['fmc_first_name'], ', ' );
		}
		if ( isset( $writable['post_content'] ) ) {
			$postarr['post_content'] = wp_kses_post( (string) $values['post_content'] );
		}
		$postarr['post_status'] = self::next_status( $type, $post, $status );
		if ( ! $post && PostTypes::INCIDENT === $type ) {
			$postarr['post_parent'] = $parent_id;
			// La incidencia se llama como su acción: así se lee en cualquier lista.
			$postarr['post_title'] = get_the_title( $parent_id );
		}

		$can_edit_post = $post ? current_user_can( 'edit_post', $post->ID ) : true;
		if ( $can_edit_post ) {
			$result = $post ? wp_update_post( $postarr, true ) : wp_insert_post( $postarr, true );
			if ( is_wp_error( $result ) ) {
				return $denied;
			}
			$id = (int) $result;
		}

		foreach ( $values as $key => $value ) {
			if ( in_array( $key, array( 'post_title', 'post_content', '_parent' ), true ) ) {
				continue;
			}
			if ( 0 === strpos( $key, 'tax:' ) ) {
				if ( $can_edit_post ) {
					wp_set_object_terms( $id, array_map( 'intval', (array) $value ), substr( $key, 4 ) );
				}
				continue;
			}
			// Vacío es «sin dato», no un cero ni una cadena vacía guardada.
			if ( '' === $value || array() === $value ) {
				delete_post_meta( $id, $key );
				continue;
			}
			update_post_meta( $id, $key, $value );
		}
		// La incidencia hace sobre la acción lo que pide, al enviarla, y avisa (ADR-0029).
		if ( ! $post && PostTypes::INCIDENT === $type ) {
			self::incident_effect( $id, $parent_id );
			self::notify_incident( $id );
		}
		if ( PostTypes::ACTION === $type && 'postponed' === $was_situation && (string) get_post_meta( $id, A::START, true ) !== $was_start ) {
			delete_post_meta( $id, A::SITUATION );
		}
		if ( PostTypes::ACTION === $type && array_key_exists( A::VENUE_CODE, $values ) ) {
			self::venue_name( $id, (string) $values[ A::VENUE_CODE ], $was_venue );
		}
		if ( PostTypes::ACTION === $type && array_key_exists( A::ADVISER, $values ) ) {
			self::adviser_name( $id, absint( $values[ A::ADVISER ] ) );
		}

		$problems = array();
		if ( PostTypes::DESIGN === $type && ( $files || $remove ) ) {
			$problems = Documents::apply( $id, $files, $remove );
		}
		if ( PostTypes::DESIGN === $type && 'publish' === get_post_status( $id ) ) {
			self::archive_replaced( $id );
		}

		return array(
			'outcome'  => $post ? 'saved' : 'created',
			'id'       => $id,
			'values'   => $values,
			'errors'   => array(),
			'problems' => $problems,
		);
	}

	/**
	 * What a new incident does to its action (ADR-0029).
	 *
	 * Nadie la aprueba, así que lo hace al enviarla:
	 *
	 * - una cancelación deja la acción cancelada;
	 * - un cambio de fechas con la fecha nueva la pasa a esas fechas, y sus
	 *   sesiones se mueven los mismos días —las que no caben se quitan—; la
	 *   incidencia se queda con las fechas que tenía, que es lo que deja
	 *   constancia;
	 * - sin fecha nueva, la acción queda aplazada hasta que se le pongan;
	 * - un cambio de ponente, u otro, solo queda apuntado.
	 *
	 * Una acción cancelada no vuelve a la vida por cambiarle las fechas.
	 *
	 * @param int $incident Incident just created.
	 * @param int $action   Its action.
	 * @return void
	 */
	private static function incident_effect( int $incident, int $action ): void {
		$m       = static fn( int $id, string $key ): string => (string) get_post_meta( $id, $key, true );
		$request = $m( $incident, I::REQUEST );
		$start   = $m( $incident, I::NEW_START );
		// Lo que deja en la situación: cancelada, o aplazada si aún no hay fecha.
		$left = array(
			'cancel'   => 'cancelled',
			'postpone' => '' === $start ? 'postponed' : '',
		)[ $request ] ?? '';
		if ( '' !== $left ) {
			update_post_meta( $action, A::SITUATION, $left );
		}
		if ( 'postpone' !== $request || '' === $start ) {
			return;
		}
		$was   = array(
			I::OLD_START => $m( $action, A::START ),
			I::OLD_END   => $m( $action, A::END ),
		);
		$moved = Sessions::moved( Sessions::clean( get_post_meta( $action, A::SESSIONS, true ) ), $was[ I::OLD_START ], $was[ I::OLD_END ], $start, $m( $incident, I::NEW_END ) );
		// La incidencia se queda con las fechas que tenía la acción.
		foreach ( array_filter( $was, 'strlen' ) as $key => $value ) {
			update_post_meta( $incident, $key, $value );
		}
		// Vacío es «sin dato»: se quita, como al guardar la ficha.
		foreach ( array(
			A::START    => $start,
			A::END      => $moved['end'],
			A::SESSIONS => $moved['sessions'],
		) as $key => $value ) {
			if ( '' === $value || array() === $value ) {
				delete_post_meta( $action, $key );
				continue;
			}
			update_post_meta( $action, $key, $value );
		}
		if ( 'postponed' === $m( $action, A::SITUATION ) ) {
			delete_post_meta( $action, A::SITUATION );
		}
	}

	/**
	 * Keep the name of the venue next to its code.
	 *
	 * El nombre se guarda al elegir el centro: lo leen el calendario, el
	 * listado y el CSV, y se queda aunque el centro cierre y salga del
	 * catálogo. Lo escrito a mano antes se conserva mientras no se elija un
	 * centro; quitar el que había lo borra (ADR-0021).
	 *
	 * @param int    $action Action ID.
	 * @param string $code   Code saved.
	 * @param string $was    Code it had before.
	 * @return void
	 */
	private static function venue_name( int $action, string $code, string $was ): void {
		$centre = CentreCatalogue::find( $code );
		if ( null !== $centre ) {
			update_post_meta( $action, A::VENUE_CENTRE, $centre['name'] );
		} elseif ( '' === $code && '' !== $was ) {
			delete_post_meta( $action, A::VENUE_CENTRE );
		}
	}

	/**
	 * Keep the name of the adviser next to their account.
	 *
	 * La cuenta puede borrarse —quien deja de estar se va de la red— y el
	 * histórico tiene que seguir diciendo quién gestionó la acción. Es lo
	 * mismo que se hace con el centro (ADR-0021): el código y el nombre
	 * (ADR-0024).
	 *
	 * @param int $action  Action ID.
	 * @param int $adviser Account saved; 0 for none.
	 * @return void
	 */
	private static function adviser_name( int $action, int $adviser ): void {
		$user = $adviser ? get_user_by( 'id', $adviser ) : false;
		if ( $user instanceof \WP_User ) {
			update_post_meta( $action, A::ADVISER_NAME, $user->display_name );
			return;
		}
		if ( ! $adviser ) {
			delete_post_meta( $action, A::ADVISER_NAME );
		}
	}

	/**
	 * Send to the archive the designs a finalised design replaces (ADR-0016).
	 *
	 * Cada uno, una vez: lo que ya se pasó queda apuntado en `ARCHIVED_META`, y
	 * uno que se recupera a mano del histórico no vuelve a él al guardar el
	 * nuevo, ni al finalizarlo otra vez. Mientras el nuevo no está finalizado,
	 * el viejo sigue en uso. Solo lo hace quien finaliza; lo que no puede
	 * editar no se toca, y lo que ya es histórico o está en la papelera se
	 * queda como está.
	 *
	 * @param int $design Finalised design.
	 * @return void
	 */
	private static function archive_replaced( int $design ): void {
		if ( ! current_user_can( 'publish_fmc_designs' ) ) {
			return;
		}
		$done = array_map( 'intval', (array) get_post_meta( $design, self::ARCHIVED_META, true ) );
		foreach ( array_diff( array_map( 'intval', (array) get_post_meta( $design, D::REPLACES, true ) ), $done ) as $old ) {
			$post = get_post( $old );
			if ( $old === $design || ! $post instanceof \WP_Post || PostTypes::DESIGN !== $post->post_type || ! current_user_can( 'edit_post', $old ) ) {
				continue;
			}
			if ( in_array( $post->post_status, Lists::DESIGN_CURRENT, true ) ) {
				wp_update_post(
					array(
						'ID'          => $old,
						'post_status' => PostTypes::ARCHIVED,
					)
				);
			}
			$done[] = $old;
		}
		update_post_meta( $design, self::ARCHIVED_META, array_values( array_filter( $done ) ) );
	}

	/**
	 * Charge the action to the active programme that covers its design (ADR-0018).
	 *
	 * Si la asume quien cobra a programas, el programa no se elige: es el
	 * activo que cubre el diseño. Si no hay ninguno, la asume el centro de
	 * formación, y se dice. Una acción ya guardada a la que no se le cambia ni
	 * quién paga ni el diseño se deja como está: su programa ha podido cerrarse
	 * después.
	 *
	 * @param array<string, mixed> $values Submitted values; the programme is set here.
	 * @param \WP_Post|null        $post   Action being saved.
	 * @return array<string, string> Field key => what is wrong with it.
	 */
	private static function impute_programme( array &$values, ?\WP_Post $post ): array {
		$read   = static fn( string $key ) => array_key_exists( $key, $values ) ? $values[ $key ] : self::value( $post, $key );
		$funder = (string) $read( A::FUNDED_BY );
		$design = (int) $read( A::DESIGN_ID );
		if ( A::PROGRAMME_FUNDER !== $funder || ! $design ) {
			return array();
		}
		if ( $post && (string) self::value( $post, A::FUNDED_BY ) === $funder && (int) self::value( $post, A::DESIGN_ID ) === $design ) {
			return array();
		}
		$terms   = wp_get_object_terms( $design, Taxonomies::PROGRAMME, array( 'fields' => 'ids' ) );
		$covered = array_values( array_intersect( is_array( $terms ) ? array_map( 'intval', $terms ) : array(), Taxonomies::active_programmes() ) );
		if ( array() === $covered ) {
			$names = A::funders();
			return array( A::FUNDED_BY => sprintf( 'El diseño no está en ningún programa activo, así que no la puede asumir «%1$s». La asume «%2$s».', $names[ A::PROGRAMME_FUNDER ], $names[ A::FALLBACK_FUNDER ] ) );
		}
		$values[ 'tax:' . Taxonomies::PROGRAMME ] = array_map( 'strval', $covered );
		return array();
	}

	/**
	 * Submitted session rows, as text, to show them again when they are wrong.
	 *
	 * @param mixed $raw Rows.
	 * @return list<array{day:string, from:string, to:string}>
	 */
	private static function rows( $raw ): array {
		$out = array();
		foreach ( is_array( $raw ) ? $raw : array() as $row ) {
			if ( is_array( $row ) ) {
				$out[] = array(
					'day'  => sanitize_text_field( (string) ( $row['day'] ?? '' ) ),
					'from' => sanitize_text_field( (string) ( $row['from'] ?? '' ) ),
					'to'   => sanitize_text_field( (string) ( $row['to'] ?? '' ) ),
				);
			}
		}
		return array_values( array_filter( $out, static fn( $r ) => '' !== implode( '', $r ) ) );
	}

	/**
	 * The hint under a select: what the chosen option is, and a link to it.
	 *
	 * Lo mismo que pinta `showHint()` en `assets/js/fmc-app.js` al elegir otra
	 * opción. El enlace abre otra pestaña: la ficha a medias no se pierde.
	 *
	 * @param string $text Hint text.
	 * @param string $url  URL of the chosen item, or ''.
	 * @return string
	 */
	private static function hint_html( string $text, string $url ): string {
		$out = esc_html( $text );
		if ( '' !== $text && '' !== $url ) {
			$out .= ' <a href="' . esc_url( $url ) . '" target="_blank" rel="noopener">Ver la ficha del diseño</a>';
		}
		return $out;
	}

	/**
	 * What each design brings to an action: type, modality and hours.
	 *
	 * «Curso · Mixta · 20 h (8 presenciales + 12 en línea)»: lo que la acción
	 * va a copiar del diseño al guardarse (#50), visto antes de guardar.
	 *
	 * @param array<int|string> $ids Design IDs.
	 * @return array<int, string> Design ID => hint.
	 */
	public static function design_hints( array $ids ): array {
		$out = array();
		foreach ( $ids as $id ) {
			$id     = (int) $id;
			$onsite = (float) get_post_meta( $id, D::HOURS_ONSITE, true );
			$online = (float) get_post_meta( $id, D::HOURS_ONLINE, true );
			$hours  = '';
			if ( $onsite > 0 && $online > 0 ) {
				$hours = ( $onsite + $online ) . ' h (' . ( $onsite + 0 ) . ' presenciales + ' . ( $online + 0 ) . ' en línea)';
			} elseif ( $onsite + $online > 0 ) {
				$hours = ( $onsite + $online ) . ' h';
			}
			$parts = array_filter(
				array(
					D::TYPES[ (string) get_post_meta( $id, D::TYPE, true ) ] ?? '',
					D::MODALITIES[ (string) get_post_meta( $id, D::MODALITY, true ) ] ?? '',
					$hours,
				)
			);
			if ( $parts ) {
				$out[ $id ] = implode( ' · ', $parts );
			}
		}
		return $out;
	}

	/**
	 * What each term of a taxonomy means: its description, as plain text.
	 *
	 * @param string $taxonomy Taxonomy.
	 * @return array<int, string> Term ID => description, only the ones that have it.
	 */
	private static function term_hints( string $taxonomy ): array {
		$terms = get_terms(
			array(
				'taxonomy'   => $taxonomy,
				'hide_empty' => false,
			)
		);
		$out   = array();
		foreach ( is_array( $terms ) ? $terms : array() as $t ) {
			$text = trim( wp_strip_all_tags( (string) $t->description ) );
			if ( '' !== $text ) {
				$out[ (int) $t->term_id ] = $text;
			}
		}
		return $out;
	}

	/**
	 * The designs and speakers chosen exist and may be chosen.
	 *
	 * La lista de la pantalla no protege nada: el formulario puede llegar con
	 * cualquier identificador. El diseño de una acción y «Recomendado para» han
	 * de ser diseños finalizados; «Sustituye a», un diseño que quien guarda
	 * puede leer; un ponente, un ponente publicado. Lo que ya estaba guardado se
	 * conserva aunque haya dejado de cumplirlo (ADR-0016).
	 *
	 * @param array<string, array<string, mixed>> $fields Fields of the type.
	 * @param array<string, mixed>                $values Submitted values; unknown ones are dropped.
	 * @param \WP_Post|null                       $post   Post being saved.
	 * @return array<string, string> Field key => what is wrong with it.
	 */
	private static function check_choices( array $fields, array &$values, ?\WP_Post $post ): array {
		$errors = array();
		foreach ( $values as $key => $value ) {
			$w     = $fields[ $key ]['w'];
			$error = self::check_account( $w, $value, $post, (string) $key );
			// De una lista que da el despliegue: o uno de ella, o el que ya estaba.
			if ( '' === $error && ! empty( $fields[ $key ]['closed'] ) && '' !== $value && ! isset( $fields[ $key ]['choices'][ (string) $value ] ) && (string) self::value( $post, (string) $key ) !== (string) $value ) {
				$error = 'En «' . $fields[ $key ]['label'] . '» hay que elegir un valor de la lista.';
			}
			if ( '' === $error && in_array( $w, array( 'design', 'designs', 'speakers' ), true ) ) {
				$error = self::check_refs( $fields[ $key ], (string) $key, $values, $post );
			}
			if ( '' !== $error ) {
				$errors[ $key ] = $error;
			}
		}
		return $errors;
	}

	/**
	 * The adviser or the centre chosen is one of the site's, or the stored one.
	 *
	 * @param string        $w     Widget of the field.
	 * @param mixed         $value Submitted value.
	 * @param \WP_Post|null $post  Post being saved.
	 * @param string        $key   Field key.
	 * @return string What is wrong with it, or '' when it is fine.
	 */
	private static function check_account( string $w, $value, ?\WP_Post $post, string $key ): string {
		if ( '' === $value ) {
			return '';
		}
		if ( 'adviser' === $w && ! isset( Advisers::choices()[ absint( $value ) ] ) && absint( $value ) !== absint( self::value( $post, $key ) ) ) {
			return 'La asesoría elegida no es una cuenta de asesoría de este sitio.';
		}
		if ( 'centre' === $w && ! CentreCatalogue::is_active( (string) $value ) && (string) self::value( $post, $key ) !== $value ) {
			return 'El centro elegido no está en el catálogo de centros activos.';
		}
		return '';
	}

	/**
	 * The designs and speakers chosen exist and may be chosen; the ones that may
	 * not are dropped from a list, and refused when they are the only choice.
	 *
	 * @param array<string, mixed> $field  Field of the type.
	 * @param string               $key    Field key.
	 * @param array<string, mixed> $values Submitted values; the list is filtered in place.
	 * @param \WP_Post|null        $post   Post being saved.
	 * @return string What is wrong with it, or '' when it is fine.
	 */
	private static function check_refs( array $field, string $key, array &$values, ?\WP_Post $post ): string {
		$value = $values[ $key ];
		if ( '' === $value || array() === $value ) {
			return '';
		}
		$w      = (string) $field['w'];
		$type   = 'speakers' === $w ? PostTypes::SPEAKER : PostTypes::DESIGN;
		$active = 'designs' !== $w || ! empty( $field['active'] );
		$stored = array_map( 'intval', (array) self::value( $post, $key ) );
		$ok     = static function ( int $id ) use ( $type, $active, $stored ): bool {
			$p = get_post( $id );
			if ( in_array( $id, $stored, true ) ) {
				return true;
			}
			if ( ! $p instanceof \WP_Post || $type !== $p->post_type ) {
				return false;
			}
			return $active ? 'publish' === $p->post_status : 'trash' !== $p->post_status && current_user_can( 'read_post', $id );
		};
		if ( 'design' === $w ) {
			return $ok( absint( $value ) ) ? '' : 'El diseño elegido no está finalizado. Solo se pueden agendar acciones de diseños finalizados.';
		}
		$values[ $key ] = array_values( array_filter( (array) $value, static fn( $v ) => $ok( absint( $v ) ) ) );
		return '';
	}

	/**
	 * Whether another post of the type already holds a value.
	 *
	 * @param string $type   Post type.
	 * @param string $key    Field key: `post_title` or a meta key.
	 * @param string $value  Value.
	 * @param int    $id     Post being saved, which does not count.
	 * @param int[]  $others Other posts that do not count either.
	 * @return bool
	 */
	public static function taken( string $type, string $key, string $value, int $id, array $others = array() ): bool {
		// Un histórico no cuenta: la versión nueva de un curso puede llevar su título.
		$args = array(
			'post_type'      => $type,
			'post_status'    => array( 'publish', 'pending', 'draft', 'private' ),
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'no_found_rows'  => true,
			'post__not_in'   => array_merge( array( $id ), $others ), // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_post__not_in -- una sola fila.
		);
		if ( 'post_title' === $key ) {
			$args['title'] = $value;
		} else {
			$args['meta_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- comprobar que el valor no se repite.
				array(
					'key'   => $key,
					'value' => $value,
				),
			);
		}
		return array() !== get_posts( $args );
	}

	/**
	 * The status a save leaves the post in.
	 *
	 * @param string        $type      Post type.
	 * @param \WP_Post|null $post      Post, or null when new.
	 * @param string        $requested Status the button asked for.
	 * @return string
	 */
	public static function next_status( string $type, ?\WP_Post $post, string $requested ): string {
		$current = $post ? $post->post_status : '';
		if ( PostTypes::DESIGN === $type ) {
			// Lo que se quedó «en revisión» es un borrador: el estado salió del ciclo.
			$current = PostTypes::design_status( $current );
			// Finalizar, pasar a histórico y sacar de él, solo la coordinación.
			$moves = in_array( $requested, array( 'publish', PostTypes::ARCHIVED ), true ) || ( PostTypes::ARCHIVED === $current && '' !== $requested );
			if ( $moves && ! current_user_can( 'publish_fmc_designs' ) ) {
				return '' !== $current ? $current : 'draft';
			}
			return in_array( $requested, array( 'draft', 'publish', PostTypes::ARCHIVED ), true ) ? $requested : ( '' !== $current ? $current : 'draft' );
		}
		if ( PostTypes::ACTION === $type ) {
			// Entregar pide poder publicar; volver a borrador lo entregado, editar lo ajeno.
			if ( 'publish' === $requested && current_user_can( 'publish_fmc_actions' ) ) {
				return 'publish';
			}
			if ( 'draft' === $requested && ( 'publish' !== $current || current_user_can( 'edit_others_fmc_actions' ) ) ) {
				return 'draft';
			}
			return '' !== $current ? $current : 'draft';
		}
		if ( '' !== $current ) {
			return $current;
		}
		return current_user_can( get_post_type_object( $type )->cap->publish_posts ) ? 'publish' : 'draft';
	}

	/**
	 * Mail a new incident to who follows them (ADR-0020).
	 *
	 * La gestión de la incidencia queda aquí, y se avisa por correo a quien la
	 * tiene que llevar. A quién, lo dice cada despliegue con el filtro
	 * `fmc_incident_recipients`, vacío por defecto: sin destinatarios, no se
	 * manda nada.
	 *
	 * @param int $incident Incident ID.
	 * @return bool Whether a mail was sent.
	 */
	public static function notify_incident( int $incident ): bool {
		$action = (int) get_post_field( 'post_parent', $incident );
		$to     = array_values( array_filter( array_map( 'sanitize_email', (array) apply_filters( 'fmc_incident_recipients', array(), $incident, $action ) ), 'is_email' ) );
		if ( array() === $to ) {
			return false;
		}
		$m     = static fn( string $key ): string => (string) get_post_meta( $incident, $key, true );
		$kind  = I::KINDS[ $m( I::REQUEST ) ] ?? '';
		$lines = array(
			'Acción: ' . get_the_title( $action ),
			'Expediente interno: ' . (string) get_post_meta( $action, A::INTERNAL_REF, true ),
			'Expediente de perfeccionamiento: ' . (string) get_post_meta( $action, A::FILE_NUMBER, true ),
			'Tipo: ' . $kind,
			'Fechas que tenía: ' . trim( Lists::dates( $m( I::OLD_START ), $m( I::OLD_END ) ) ),
			'Fechas nuevas: ' . trim( Lists::dates( $m( I::NEW_START ), $m( I::NEW_END ) ) ),
			'Abierta por: ' . get_the_author_meta( 'display_name', (int) get_post_field( 'post_author', $incident ) ),
			'',
			'Justificación:',
			$m( I::REASON ),
			'',
			Screen::url( array( Screen::ARG_EDIT => $incident ) ),
		);
		$lines = array_filter( $lines, static fn( $line ) => ! preg_match( '/: $/', (string) $line ) );
		// El asunto dice ya de qué va: una cancelación no se lee igual que un cambio de ponente.
		return (bool) wp_mail( $to, 'Incidencia' . ( '' !== $kind ? ' (' . mb_strtolower( $kind ) . ')' : '' ) . ': ' . wp_strip_all_tags( get_the_title( $action ) ), implode( "\n", $lines ) );
	}

	/**
	 * Whether the current user may open an incident on an action.
	 *
	 * Quien puede editarla, quien la entregó o quien es del centro del
	 * profesorado que la gestiona: entregada ya no se edita, y es por la
	 * incidencia por donde se piden los cambios (ADR-0007, ADR-0020, y la
	 * adenda de ADR-0022).
	 *
	 * @param int $action Action ID.
	 * @return bool
	 */
	public static function can_open_incident( int $action ): bool {
		if ( PostTypes::ACTION !== get_post_type( $action ) || ( 'publish' !== get_post_status( $action ) && ! current_user_can( 'edit_post', $action ) ) ) {
			return false;
		}
		$me = get_current_user_id();
		return current_user_can( 'edit_fmc_incidents' )
			&& ( current_user_can( 'edit_post', $action ) || (int) get_post_field( 'post_author', $action ) === $me || PostTypes::same_scope( $me, $action ) );
	}
}
