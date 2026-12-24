<?php
/**
 * Snippet Name: FMC — Aplicativo de formación (CPT)
 * Description: Diseños de curso, acciones formativas, ponentes e incidencias, sus taxonomías y los permisos por campo. Código generado desde src/Fmc — no editar a mano; ejecutar php build/pack-snippet.php.
 * Scope: global
 * Priority: 15
 *
 * @package Fmc
 * @version 1.0.9
 */

// phpcs:disable








namespace Fmc\Meta;





defined( 'ABSPATH' ) || exit;





if ( \defined( 'FMC_BUNDLE_LOADED' ) ) {
	return;
}
\define( 'FMC_BUNDLE_LOADED', true );









if ( ! class_exists( 'Fmc\Meta\MetaTypes', false ) ) {
final class MetaTypes {

	public const STRING = 'string';
	public const TEXT   = 'text';
	public const HTML   = 'html';
	public const INT    = 'int';
	public const NUMBER = 'number';
	public const BOOL   = 'bool';
	public const DATE   = 'date';
	public const URL    = 'url';
	public const EMAIL  = 'email';
	public const IDS    = 'ids';
	public const LIST   = 'list';




	public const SESSIONS = 'sessions';







	public static function wp_type( string $type ): string {
		switch ( $type ) {
			case self::INT:
				return 'integer';
			case self::NUMBER:
				return 'number';
			case self::BOOL:
				return 'boolean';
			case self::IDS:
			case self::LIST:
			case self::SESSIONS:
				return 'array';
			default:
				return 'string';
		}
	}











	public static function sanitize( string $type, $value ) {
		switch ( $type ) {
			case self::TEXT:
				return sanitize_textarea_field( (string) $value );
			case self::HTML:
				return wp_kses_post( (string) $value );
			case self::INT:
				return max( 0, (int) $value );
			case self::NUMBER:
				return max( 0.0, round( (float) str_replace( ',', '.', (string) $value ), 2 ) );
			case self::BOOL:
				return (bool) filter_var( $value, FILTER_VALIDATE_BOOLEAN );
			case self::DATE:
				return self::ymd( (string) $value );
			case self::URL:
				return esc_url_raw( (string) $value, array( 'http', 'https' ) );
			case self::EMAIL:
				return (string) sanitize_email( (string) $value );
			case self::IDS:
				return array_values( array_unique( array_filter( array_map( 'absint', (array) $value ) ) ) );
			case self::LIST:
				return array_values( array_unique( array_filter( array_map( 'sanitize_key', (array) $value ) ) ) );
			case self::SESSIONS:
				return \Fmc\Domain\Sessions::clean( $value );
			default:
				return sanitize_text_field( (string) $value );
		}
	}







	private static function ymd( string $value ): string {
		$value = trim( $value );
		if ( ! preg_match( '/^(\d{4})-(\d{2})-(\d{2})$/', $value, $m ) ) {
			return '';
		}
		return checkdate( (int) $m[2], (int) $m[3], (int) $m[1] ) ? $value : '';
	}
}
}








namespace Fmc\Meta;









if ( ! class_exists( 'Fmc\Meta\DesignMetaKeys', false ) ) {
final class DesignMetaKeys {

	public const CODE          = 'fmc_code';
	public const TYPE          = 'fmc_type';
	public const MODALITY      = 'fmc_modality';
	public const HOURS_ONSITE  = 'fmc_hours_onsite';
	public const HOURS_ONLINE  = 'fmc_hours_online';
	public const AUDIENCE      = 'fmc_audience';
	public const OBJECTIVES    = 'fmc_objectives';
	public const CONTENTS      = 'fmc_contents';
	public const METHODOLOGY   = 'fmc_methodology';
	public const PRACTICE      = 'fmc_practice';
	public const TIMING        = 'fmc_timing';
	public const NOTES         = 'fmc_notes';
	public const AUTHORSHIP    = 'fmc_authorship';
	public const DIGCOMP_URL   = 'fmc_digcomp_url';
	public const IMAGE         = 'fmc_image';
	public const DESIGN_FILE   = 'fmc_design_file';
	public const SESSIONS_FILE = 'fmc_sessions_file';
	public const SUPPORT_FILE  = 'fmc_support_file';
	public const REPLACES      = 'fmc_replaces';




	public const CODE_PREFIX = 'A';




	public const TYPES = array(
		'course'       => 'Curso',
		'one_off'      => 'Acción puntual',
		'e_learning'   => 'Teleformación',
		'self_paced'   => 'Autodirigido',
		'in_classroom' => 'Intervención en aula',
	);




	public const MODALITIES = array(
		'onsite'  => 'Presencial',
		'online'  => 'En línea',
		'blended' => 'Mixta',
	);






	public static function map(): array {
		return array(
			self::CODE          => MetaTypes::STRING,
			self::TYPE          => MetaTypes::STRING,
			self::MODALITY      => MetaTypes::STRING,
			self::HOURS_ONSITE  => MetaTypes::NUMBER,
			self::HOURS_ONLINE  => MetaTypes::NUMBER,
			self::AUDIENCE      => MetaTypes::HTML,
			self::OBJECTIVES    => MetaTypes::HTML,
			self::CONTENTS      => MetaTypes::HTML,
			self::METHODOLOGY   => MetaTypes::HTML,
			self::PRACTICE      => MetaTypes::HTML,
			self::TIMING        => MetaTypes::HTML,
			self::NOTES         => MetaTypes::HTML,
			self::AUTHORSHIP    => MetaTypes::STRING,
			self::DIGCOMP_URL   => MetaTypes::URL,

			self::IMAGE         => MetaTypes::URL,
			self::DESIGN_FILE   => MetaTypes::URL,
			self::SESSIONS_FILE => MetaTypes::URL,
			self::SUPPORT_FILE  => MetaTypes::URL,
			self::REPLACES      => MetaTypes::IDS,
		);
	}
}
}








namespace Fmc\Meta;








if ( ! class_exists( 'Fmc\Meta\ActionMetaKeys', false ) ) {
final class ActionMetaKeys {

	public const DESIGN_ID        = 'fmc_design_id';
	public const FILE_NUMBER      = 'fmc_file_number';
	public const INTERNAL_REF     = 'fmc_internal_ref';
	public const TRAINING_FILE    = 'fmc_training_file';
	public const TRAINING_PLANS   = 'fmc_training_plans';
	public const ITINERARY        = 'fmc_itinerary';
	public const STRATEGIC_LINE   = 'fmc_strategic_line';
	public const TRAVEL_HOURS     = 'fmc_travel_hours';
	public const ONLINE_ENROL     = 'fmc_online_enrolment';
	public const SERVICE_REQUEST  = 'fmc_service_request';
	public const SERVICE_OFFICER  = 'fmc_service_officer';
	public const SERVICE_MANAGER  = 'fmc_service_manager';
	public const COMPANY_TECH     = 'fmc_company_technician';
	public const DOCS_FILE        = 'fmc_docs_file';
	public const SUBTITLE         = 'fmc_subtitle';
	public const FUNDED_BY        = 'fmc_funded_by';
	public const VIDEOCONFERENCE  = 'fmc_videoconference';
	public const VENUE_CENTRE     = 'fmc_venue_centre';
	public const VENUE_CODE       = 'fmc_venue_centre_code';
	public const PLACES           = 'fmc_places';
	public const MODALITY         = 'fmc_modality';
	public const HOURS_ONSITE     = 'fmc_hours_onsite';
	public const HOURS_ONLINE     = 'fmc_hours_online';
	public const REPLICAS         = 'fmc_replicas';
	public const ENROL_START      = 'fmc_enrol_start';
	public const ENROL_END        = 'fmc_enrol_end';
	public const ENROL_URL        = 'fmc_enrol_url';
	public const PROVISIONAL_LIST = 'fmc_provisional_list';
	public const CLAIMS_START     = 'fmc_claims_start';
	public const CLAIMS_END       = 'fmc_claims_end';
	public const FINAL_LIST       = 'fmc_final_list';
	public const START            = 'fmc_start';
	public const END              = 'fmc_end';
	public const SCHEDULE         = 'fmc_schedule';





	public const SESSIONS         = 'fmc_sessions';
	public const CERTIFICATION    = 'fmc_certification';
	public const COURSE_SPACE_URL = 'fmc_course_space_url';
	public const NOTES            = 'fmc_notes';
	public const PROCESS          = 'fmc_process';
	public const SITUATION        = 'fmc_situation';
	public const ADVISER          = 'fmc_adviser';





	public const ADVISER_NAME    = 'fmc_adviser_name';
	public const SPEAKERS        = 'fmc_speakers';
	public const ENROLLED_MEN    = 'fmc_enrolled_men';
	public const ENROLLED_WOMEN  = 'fmc_enrolled_women';
	public const ATTENDED_MEN    = 'fmc_attended_men';
	public const ATTENDED_WOMEN  = 'fmc_attended_women';
	public const CERTIFIED_MEN   = 'fmc_certified_men';
	public const CERTIFIED_WOMEN = 'fmc_certified_women';
	public const DOCS_DELIVERED  = 'fmc_docs_delivered';
	public const COMPLETED       = 'fmc_completed';





	public const TRAINING_PLAN_KINDS = array(
		'plan'    => 'Incluida en su plan de formación',
		'seminar' => 'Incluida en un seminario o grupo de trabajo',
	);




	public const FUNDERS = array(
		'none'    => 'Sin coste',
		'centre'  => 'Centro de formación',
		'area'    => 'Área',
		'service' => 'Servicio de Perfeccionamiento',
	);





	public const PROGRAMME_FUNDER = 'service';




	public const FALLBACK_FUNDER = 'centre';











	public static function funders(): array {
		$names = (array) apply_filters( 'fmc_funders', self::FUNDERS );
		$out   = array();
		foreach ( self::FUNDERS as $key => $label ) {
			$out[ $key ] = isset( $names[ $key ] ) && is_string( $names[ $key ] ) && '' !== trim( $names[ $key ] ) ? $names[ $key ] : $label;
		}
		return $out;
	}





	public const PROCESSES = array(
		'draft'     => 'En borrador',
		'paid'      => 'Pagada por el centro',
		'delivered' => 'Entregada al área',
		'closed'    => 'Cerrada y entregada al servicio',
	);




	public const SITUATIONS = array(
		'running'   => 'Impartiéndose',
		'done'      => 'Realizada',
		'postponed' => 'Aplazada',
		'cancelled' => 'Cancelada',
	);









	public const DELIVERY = array(
		'draft'     => 'Borrador',
		'publish'   => 'Entregada',
		'completed' => 'Completada',
	);




	public const INTERNAL_REF_PREFIX = 'AF';







	public static function delivery( \WP_Post $action ): string {
		if ( 'publish' !== $action->post_status ) {
			return $action->post_status;
		}
		return '' !== trim( (string) get_post_meta( $action->ID, self::FILE_NUMBER, true ) ) ? 'completed' : 'publish';
	}









	public static function file_numbers( int $action, bool $short = false ): string {
		$lines = array();
		foreach ( array(
			self::INTERNAL_REF => $short ? self::internal_ref_label() : 'Expediente interno',
			self::FILE_NUMBER  => $short ? 'Perfeccionamiento' : 'Expediente de perfeccionamiento',
		) as $key => $label ) {
			$value = trim( (string) get_post_meta( $action, $key, true ) );
			if ( '' !== $value ) {
				$lines[] = $label . ': ' . $value;
			}
		}
		return implode( "\n", $lines );
	}






	public static function internal_ref_prefix(): string {
		return (string) preg_replace( '/[^A-Za-z0-9]/', '', (string) apply_filters( 'fmc_internal_ref_prefix', self::INTERNAL_REF_PREFIX ) );
	}










	public static function internal_ref_label(): string {
		$prefix = self::internal_ref_prefix();
		return in_array( $prefix, array( '', self::INTERNAL_REF_PREFIX ), true ) ? 'Interno' : $prefix;
	}












	public static function internal_ref( int $user ): string {
		return self::internal_ref_prefix() . $user . '-' . current_time( 'd/m/Y' ) . '-' . current_time( 'H:i:s' );
	}










	public static function strategic_lines(): array {
		$out = array();
		foreach ( (array) apply_filters( 'fmc_strategic_lines', array() ) as $line ) {
			$line = is_string( $line ) ? sanitize_text_field( $line ) : '';
			if ( '' !== $line ) {
				$out[ $line ] = $line;
			}
		}
		return $out;
	}










	public static function situation( int $action ): string {
		return \Fmc\Domain\Situation::of(
			(string) get_post_meta( $action, self::START, true ),
			(string) get_post_meta( $action, self::END, true ),
			(string) get_post_meta( $action, self::SITUATION, true ),
			current_time( 'Y-m-d' )
		);
	}






	public static function map(): array {
		return array(
			self::DESIGN_ID        => MetaTypes::INT,
			self::FILE_NUMBER      => MetaTypes::STRING,
			self::INTERNAL_REF     => MetaTypes::STRING,
			self::TRAINING_FILE    => MetaTypes::STRING,
			self::TRAINING_PLANS   => MetaTypes::LIST,
			self::ITINERARY        => MetaTypes::STRING,
			self::STRATEGIC_LINE   => MetaTypes::STRING,
			self::TRAVEL_HOURS     => MetaTypes::BOOL,
			self::ONLINE_ENROL     => MetaTypes::BOOL,
			self::SERVICE_REQUEST  => MetaTypes::BOOL,
			self::SERVICE_OFFICER  => MetaTypes::STRING,
			self::SERVICE_MANAGER  => MetaTypes::STRING,
			self::COMPANY_TECH     => MetaTypes::STRING,
			self::DOCS_FILE        => MetaTypes::URL,
			self::SUBTITLE         => MetaTypes::STRING,
			self::FUNDED_BY        => MetaTypes::STRING,
			self::VIDEOCONFERENCE  => MetaTypes::BOOL,
			self::VENUE_CENTRE     => MetaTypes::STRING,
			self::VENUE_CODE       => MetaTypes::STRING,
			self::PLACES           => MetaTypes::INT,
			self::MODALITY         => MetaTypes::STRING,
			self::HOURS_ONSITE     => MetaTypes::NUMBER,
			self::HOURS_ONLINE     => MetaTypes::NUMBER,
			self::REPLICAS         => MetaTypes::INT,
			self::ENROL_START      => MetaTypes::DATE,
			self::ENROL_END        => MetaTypes::DATE,
			self::ENROL_URL        => MetaTypes::URL,
			self::PROVISIONAL_LIST => MetaTypes::DATE,
			self::CLAIMS_START     => MetaTypes::DATE,
			self::CLAIMS_END       => MetaTypes::DATE,
			self::FINAL_LIST       => MetaTypes::DATE,
			self::START            => MetaTypes::DATE,
			self::END              => MetaTypes::DATE,
			self::SCHEDULE         => MetaTypes::TEXT,
			self::SESSIONS         => MetaTypes::SESSIONS,
			self::CERTIFICATION    => MetaTypes::HTML,
			self::COURSE_SPACE_URL => MetaTypes::URL,
			self::NOTES            => MetaTypes::HTML,
			self::PROCESS          => MetaTypes::STRING,
			self::SITUATION        => MetaTypes::STRING,
			self::ADVISER          => MetaTypes::INT,
			self::ADVISER_NAME     => MetaTypes::STRING,
			self::SPEAKERS         => MetaTypes::IDS,
			self::ENROLLED_MEN     => MetaTypes::INT,
			self::ENROLLED_WOMEN   => MetaTypes::INT,
			self::ATTENDED_MEN     => MetaTypes::INT,
			self::ATTENDED_WOMEN   => MetaTypes::INT,
			self::CERTIFIED_MEN    => MetaTypes::INT,
			self::CERTIFIED_WOMEN  => MetaTypes::INT,
			self::DOCS_DELIVERED   => MetaTypes::DATE,
			self::COMPLETED        => MetaTypes::DATE,
		);
	}
}
}








namespace Fmc\Meta;







if ( ! class_exists( 'Fmc\Meta\SpeakerMetaKeys', false ) ) {
final class SpeakerMetaKeys {

	public const FIRST_NAME  = 'fmc_first_name';
	public const LAST_NAME   = 'fmc_last_name';
	public const ID_NUMBER   = 'fmc_id_number';
	public const PHONE       = 'fmc_phone';
	public const PROFESSION  = 'fmc_profession';
	public const EMAIL       = 'fmc_email';
	public const EMAIL_ALT   = 'fmc_email_alt';
	public const WEBSITE     = 'fmc_website';
	public const ADDRESS     = 'fmc_address';
	public const UNAVAILABLE = 'fmc_unavailable';
	public const NOTES       = 'fmc_notes';
	public const RECOMMENDED = 'fmc_recommended_designs';
	public const TRAVELS     = 'fmc_travels';







	public const MENTOR = 'fmc_mentor';










	public const PROFESSIONS = array(
		'primary_teacher'    => 'Docente de infantil y primaria',
		'secondary_teacher'  => 'Docente de secundaria y bachillerato',
		'vocational_teacher' => 'Docente de formación profesional',
		'language_teacher'   => 'Docente de escuela oficial de idiomas',
		'teacher'            => 'Docente en activo, sin etapa indicada',
		'retired_teacher'    => 'Docente jubilado',
		'external'           => 'No docente o externo',
	);




	public const TRASH_REASON = 'fmc_trash_reason';
	public const TRASHED_BY   = 'fmc_trashed_by';
	public const TRASHED_AT   = 'fmc_trashed_at';














	public static function masked_id( string $number, int $seed ): string {
		$chars = str_split( strtoupper( (string) preg_replace( '/[\s.\-]+/', '', $number ) ) );
		if ( count( $chars ) < 3 ) {
			return '';
		}
		$first  = ctype_alpha( $chars[0] ) ? 2 : 1;
		$middle = range( $first, count( $chars ) - 2 );
		if ( ! $middle || $first > count( $chars ) - 2 ) {
			return implode( '', $chars );
		}
		usort(
			$middle,
			static fn( int $a, int $b ): int => crc32( $seed . ':' . $a ) <=> crc32( $seed . ':' . $b )
		);
		foreach ( array_slice( $middle, 0, 3 ) as $i ) {
			$chars[ $i ] = '*';
		}
		return implode( '', $chars );
	}






	public static function map(): array {
		return array(
			self::FIRST_NAME   => MetaTypes::STRING,
			self::LAST_NAME    => MetaTypes::STRING,
			self::ID_NUMBER    => MetaTypes::STRING,
			self::PHONE        => MetaTypes::STRING,
			self::PROFESSION   => MetaTypes::STRING,
			self::EMAIL        => MetaTypes::EMAIL,
			self::EMAIL_ALT    => MetaTypes::EMAIL,
			self::WEBSITE      => MetaTypes::URL,
			self::ADDRESS      => MetaTypes::TEXT,
			self::UNAVAILABLE  => MetaTypes::BOOL,
			self::NOTES        => MetaTypes::TEXT,
			self::RECOMMENDED  => MetaTypes::IDS,
			self::TRAVELS      => MetaTypes::BOOL,
			self::MENTOR       => MetaTypes::BOOL,
			self::TRASH_REASON => MetaTypes::TEXT,
			self::TRASHED_BY   => MetaTypes::INT,
			self::TRASHED_AT   => MetaTypes::STRING,
		);
	}
}
}








namespace Fmc\Meta;













if ( ! class_exists( 'Fmc\Meta\IncidentMetaKeys', false ) ) {
final class IncidentMetaKeys {

	public const REASON           = 'fmc_reason';
	public const PROPOSAL         = 'fmc_proposal';
	public const HAS_COST         = 'fmc_has_cost';
	public const RESOLUTION       = 'fmc_resolution';
	public const RESOLUTION_NOTES = 'fmc_resolution_notes';
	public const REQUEST          = 'fmc_request';
	public const NEW_START        = 'fmc_new_start';
	public const NEW_END          = 'fmc_new_end';




	public const OLD_START = 'fmc_old_start';
	public const OLD_END   = 'fmc_old_end';







	public const KINDS = array(
		'postpone' => 'Cambio de fechas',
		'speaker'  => 'Cambio de ponente',
		'cancel'   => 'Cancelación',
		'change'   => 'Otro cambio',
	);





	public const RESOLUTIONS = array(
		'pending'  => 'Pendiente',
		'approved' => 'Aprobada',
		'denied'   => 'Denegada',
	);






	public static function map(): array {
		return array(
			self::REASON           => MetaTypes::TEXT,
			self::PROPOSAL         => MetaTypes::TEXT,
			self::HAS_COST         => MetaTypes::BOOL,
			self::RESOLUTION       => MetaTypes::STRING,
			self::RESOLUTION_NOTES => MetaTypes::TEXT,
			self::REQUEST          => MetaTypes::STRING,
			self::NEW_START        => MetaTypes::DATE,
			self::NEW_END          => MetaTypes::DATE,
			self::OLD_START        => MetaTypes::DATE,
			self::OLD_END          => MetaTypes::DATE,
		);
	}
}
}








namespace Fmc\Meta;

use Fmc\PostType\PostTypes;









if ( ! class_exists( 'Fmc\Meta\MetaRegistration', false ) ) {
final class MetaRegistration {






	public static function register(): void {
		add_action( 'init', array( self::class, 'register_meta' ), 12 );
	}






	public static function maps(): array {
		return array(
			PostTypes::DESIGN   => DesignMetaKeys::map(),
			PostTypes::ACTION   => ActionMetaKeys::map(),
			PostTypes::SPEAKER  => SpeakerMetaKeys::map(),
			PostTypes::INCIDENT => IncidentMetaKeys::map(),
		);
	}






	public static function enums(): array {
		return array(
			PostTypes::DESIGN   => array(
				DesignMetaKeys::TYPE     => DesignMetaKeys::TYPES,
				DesignMetaKeys::MODALITY => DesignMetaKeys::MODALITIES,
			),
			PostTypes::ACTION   => array(
				ActionMetaKeys::MODALITY       => DesignMetaKeys::MODALITIES,
				ActionMetaKeys::FUNDED_BY      => ActionMetaKeys::FUNDERS,
				ActionMetaKeys::PROCESS        => ActionMetaKeys::PROCESSES,
				ActionMetaKeys::SITUATION      => ActionMetaKeys::SITUATIONS,
				ActionMetaKeys::TRAINING_PLANS => ActionMetaKeys::TRAINING_PLAN_KINDS,
			),
			PostTypes::SPEAKER  => array(
				SpeakerMetaKeys::PROFESSION => SpeakerMetaKeys::PROFESSIONS,
			),
			PostTypes::INCIDENT => array(
				IncidentMetaKeys::RESOLUTION => IncidentMetaKeys::RESOLUTIONS,
				IncidentMetaKeys::REQUEST    => IncidentMetaKeys::KINDS,
			),
		);
	}






	public static function guarded(): array {
		return array(
			PostTypes::ACTION   => array(
				ActionMetaKeys::FILE_NUMBER     => PostTypes::CAP_SERVICE_FIELDS,
				ActionMetaKeys::SITUATION       => PostTypes::CAP_SERVICE_FIELDS,
				ActionMetaKeys::SERVICE_OFFICER => PostTypes::CAP_SERVICE_FIELDS,
				ActionMetaKeys::SERVICE_MANAGER => PostTypes::CAP_SERVICE_FIELDS,
			),

			PostTypes::SPEAKER  => array(
				SpeakerMetaKeys::MENTOR => 'publish_' . PostTypes::DESIGN . 's',
			),
			PostTypes::INCIDENT => array(
				IncidentMetaKeys::RESOLUTION       => PostTypes::CAP_RESOLVE,
				IncidentMetaKeys::RESOLUTION_NOTES => PostTypes::CAP_RESOLVE,
			),
		);
	}






	public static function register_meta(): void {
		foreach ( self::maps() as $type => $map ) {
			foreach ( $map as $key => $value_type ) {
				register_post_meta(
					$type,
					$key,
					array(
						'type'              => MetaTypes::wp_type( $value_type ),
						'single'            => true,
						'show_in_rest'      => false,
						'sanitize_callback' => static function ( $value ) use ( $type, $key ) {
							return self::sanitize( $type, $key, $value );
						},
						'auth_callback'     => static function ( $allowed, $meta_key, $post_id ) use ( $type ) {
							unset( $allowed );
							return self::can_write( $type, (string) $meta_key, (int) $post_id );
						},
					)
				);
			}
		}
	}









	public static function sanitize( string $type, string $key, $value ) {
		$value_type = self::maps()[ $type ][ $key ] ?? MetaTypes::STRING;
		$clean      = MetaTypes::sanitize( $value_type, $value );

		$list = self::enums()[ $type ][ $key ] ?? null;
		if ( null === $list ) {
			return $clean;
		}
		if ( is_array( $clean ) ) {
			return array_values( array_intersect( $clean, array_keys( $list ) ) );
		}
		return array_key_exists( (string) $clean, $list ) ? $clean : '';
	}









	public static function can_write( string $type, string $key, int $post_id ): bool {
		$cap = self::guarded()[ $type ][ $key ] ?? '';
		if ( '' !== $cap ) {
			return current_user_can( $cap );
		}
		return current_user_can( 'edit_post', $post_id );
	}
}
}








namespace Fmc\Domain;







if ( ! class_exists( 'Fmc\Domain\SchoolYear', false ) ) {
final class SchoolYear {




	public const FIRST_MONTH = 9;







	public static function of( string $date ): string {
		if ( ! preg_match( '/^(\d{4})-(\d{2})-\d{2}$/', $date, $m ) ) {
			return '';
		}
		$start = (int) $m[2] >= self::FIRST_MONTH ? (int) $m[1] : (int) $m[1] - 1;
		return $start . '-' . ( $start + 1 );
	}
}
}








namespace Fmc\Domain;









if ( ! class_exists( 'Fmc\Domain\Situation', false ) ) {
final class Situation {




	public const SET_BY_INCIDENT = array( 'postponed', 'cancelled' );










	public static function of( string $start, string $end, string $stored, string $today ): string {
		if ( in_array( $stored, self::SET_BY_INCIDENT, true ) ) {
			return $stored;
		}
		if ( ! self::is_date( $start ) || $today < $start ) {
			return '';
		}
		$last = self::is_date( $end ) && $end >= $start ? $end : $start;
		return $today <= $last ? 'running' : 'done';
	}







	private static function is_date( string $value ): bool {
		return 1 === preg_match( '/^\d{4}-\d{2}-\d{2}$/', $value );
	}
}
}








namespace Fmc\Domain;










if ( ! class_exists( 'Fmc\Domain\Sessions', false ) ) {
final class Sessions {




	public const MAX = 100;











	public static function read( $raw ): array {
		$out   = array();
		$error = '';
		foreach ( is_array( $raw ) ? $raw : array() as $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}
			$day  = self::day( (string) ( $row['day'] ?? '' ) );
			$from = self::clock( (string) ( $row['from'] ?? '' ) );
			$to   = self::clock( (string) ( $row['to'] ?? '' ) );
			$any  = '' !== trim( (string) ( $row['day'] ?? '' ) . (string) ( $row['from'] ?? '' ) . (string) ( $row['to'] ?? '' ) );
			if ( ! $any ) {
				continue;
			}
			if ( '' === $day || '' === $from || '' === $to ) {
				$error = $error ? $error : 'Cada sesión necesita el día, la hora de inicio y la de fin.';
				continue;
			}
			if ( $to <= $from ) {
				$error = $error ? $error : 'La sesión del ' . self::date_label( $day ) . ' acaba antes de empezar.';
				continue;
			}
			$out[ $day . ' ' . $from . ' ' . $to ] = array(
				'day'  => $day,
				'from' => $from,
				'to'   => $to,
			);
		}
		ksort( $out );
		if ( count( $out ) > self::MAX ) {
			$error = $error ? $error : 'Son más de ' . self::MAX . ' sesiones: revise la lista.';
		}
		return array(
			'sessions' => array_slice( array_values( $out ), 0, self::MAX ),
			'error'    => $error,
		);
	}







	public static function clean( $raw ): array {
		return self::read( $raw )['sessions'];
	}













	public static function outside( array $sessions, string $start, string $end ): string {
		foreach ( $sessions as $s ) {
			if ( ( '' !== $start && $s['day'] < $start ) || ( '' !== $end && $s['day'] > $end ) ) {
				return 'La sesión del ' . self::date_label( $s['day'] ) . ' está fuera de las fechas de inicio y de fin de la acción.';
			}
		}
		return '';
	}







	public static function hours( array $sessions ): float {
		$minutes = 0;
		foreach ( $sessions as $s ) {
			$minutes += self::minutes( $s['to'] ) - self::minutes( $s['from'] );
		}
		return round( $minutes / 60, 2 );
	}







	public static function label( array $s ): string {
		return self::date_label( $s['day'] ) . ', de ' . $s['from'] . ' a ' . $s['to'];
	}







	public static function summary( array $sessions ): string {
		$n = count( $sessions );
		if ( 0 === $n ) {
			return '';
		}
		return $n . ( 1 === $n ? ' sesión' : ' sesiones' ) . ' · ' . ( self::hours( $sessions ) + 0 ) . ' h';
	}







	public static function by_day( array $sessions ): array {
		$out = array();
		foreach ( $sessions as $s ) {
			$out[ $s['day'] ][] = $s;
		}
		return $out;
	}







	private static function day( string $value ): string {
		$value = trim( $value );
		return preg_match( '/^(\d{4})-(\d{2})-(\d{2})$/', $value, $m ) && checkdate( (int) $m[2], (int) $m[3], (int) $m[1] ) ? $value : '';
	}







	private static function clock( string $value ): string {
		if ( ! preg_match( '/^([01]?\d|2[0-3]):([0-5]\d)$/', trim( $value ), $m ) ) {
			return '';
		}
		return sprintf( '%02d:%s', (int) $m[1], $m[2] );
	}







	private static function minutes( string $time ): int {
		return (int) substr( $time, 0, 2 ) * 60 + (int) substr( $time, 3, 2 );
	}







	private static function date_label( string $day ): string {
		return substr( $day, 8, 2 ) . '/' . substr( $day, 5, 2 ) . '/' . substr( $day, 0, 4 );
	}








	public static function days_between( string $from, string $to ): int {
		$a = \DateTimeImmutable::createFromFormat( '!Y-m-d', $from );
		$b = \DateTimeImmutable::createFromFormat( '!Y-m-d', $to );
		if ( false === $a || false === $b ) {
			return 0;
		}
		$diff = $a->diff( $b );
		return (int) $diff->days * ( $diff->invert ? -1 : 1 );
	}











	public static function shift( array $sessions, int $days ): array {
		$out = array();
		foreach ( $sessions as $session ) {
			$day = \DateTimeImmutable::createFromFormat( '!Y-m-d', (string) ( $session['day'] ?? '' ) );
			if ( false === $day ) {
				continue;
			}
			$session['day'] = $day->modify( ( $days < 0 ? '-' : '+' ) . abs( $days ) . ' days' )->format( 'Y-m-d' );
			$out[]          = $session;
		}
		return $out;
	}















	public static function moved( array $sessions, string $was_start, string $was_end, string $start, string $end ): array {
		$days = self::days_between( $was_start, $start );
		if ( '' === $end && '' !== $was_start ) {
			$end = self::shift( array( array( 'day' => $was_end ) ), $days )[0]['day'] ?? '';
		}
		$sessions = self::shift( $sessions, $days );
		return array(
			'end'      => $end,
			'sessions' => '' === self::outside( $sessions, $start, $end ) ? $sessions : array(),
		);
	}
}
}








namespace Fmc\Domain;











if ( ! class_exists( 'Fmc\Domain\DigComp', false ) ) {
final class DigComp {





	public const TOOL = 'https://elidd.ernesto.es/';




	public const AREAS = array(
		1 => 'Compromiso profesional',
		2 => 'Contenidos digitales',
		3 => 'Enseñanza y aprendizaje',
		4 => 'Evaluación y retroalimentación',
		5 => 'Empoderamiento del alumnado',
		6 => 'Desarrollo de la competencia digital del alumnado',
	);




	public const COMPETENCES = array(
		'1.1' => 'Comunicación organizativa',
		'1.2' => 'Participación, colaboración y coordinación profesional',
		'1.3' => 'Práctica reflexiva',
		'1.4' => 'Desarrollo profesional digital continuo',
		'1.5' => 'Protección de datos personales, privacidad, seguridad y bienestar digital',
		'2.1' => 'Búsqueda y selección de contenidos digitales',
		'2.2' => 'Creación y modificación de contenidos digitales',
		'2.3' => 'Protección, gestión y compartición de contenidos digitales',
		'3.1' => 'Enseñanza',
		'3.2' => 'Orientación y apoyo en el aprendizaje',
		'3.3' => 'Aprendizaje entre iguales',
		'3.4' => 'Aprendizaje autorregulado',
		'4.1' => 'Estrategias de evaluación',
		'4.2' => 'Analíticas y evidencias de aprendizaje',
		'4.3' => 'Retroalimentación, programación y toma de decisiones',
		'5.1' => 'Accesibilidad e inclusión',
		'5.2' => 'Atención a las diferencias personales en el aprendizaje',
		'5.3' => 'Compromiso activo del alumnado con su propio aprendizaje',
		'6.1' => 'Alfabetización mediática y en el tratamiento de la información y de los datos',
		'6.2' => 'Comunicación, colaboración y ciudadanía digital',
		'6.3' => 'Creación de contenidos digitales',
		'6.4' => 'Uso responsable y bienestar digital',
		'6.5' => 'Resolución de problemas',
	);







	public static function summary( string $url ): array {
		$out = array();
		foreach ( self::indicators( $url ) as $item ) {
			list( $area, $competence, $level ) = explode( '.', $item );
			$code                              = $area . '.' . $competence;
			$out[ $code ][ $level ]            = ( $out[ $code ][ $level ] ?? 0 ) + 1;
		}
		ksort( $out );
		foreach ( $out as &$levels ) {
			ksort( $levels );
		}
		return $out;
	}











	public static function profile( string $url ): array {
		$summary = self::summary( $url );
		if ( array() === $summary ) {
			return array();
		}
		$out = array();
		foreach ( self::AREAS as $area => $name ) {
			$competences = array();
			foreach ( self::COMPETENCES as $code => $title ) {
				if ( (int) $code !== $area ) {
					continue;
				}
				$levels        = $summary[ $code ] ?? array();
				$competences[] = array(
					'code'   => (string) $code,
					'name'   => $title,
					'level'  => (string) array_key_last( $levels ),
					'levels' => $levels,
				);
			}
			$out[] = array(
				'area'        => $area,
				'name'        => $name,
				'competences' => $competences,
			);
		}
		return $out;
	}












	public static function tool_link( string $url, string $tool ): string {
		$selection = self::indicators( $url );
		return array() === $selection ? $url : rtrim( $tool, '/' ) . '/?c=' . implode( '|', $selection );
	}







	private static function indicators( string $url ): array {
		$query = (string) parse_url( $url, PHP_URL_QUERY ); 
		parse_str( $query, $args );
		$items = array_map( 'trim', explode( '|', is_string( $args['c'] ?? null ) ? $args['c'] : '' ) );
		return array_values( array_filter( $items, static fn( $item ) => 1 === preg_match( '/^\d\.\d\.[ABC][12]\.\d+$/', $item ) ) );
	}
}
}








namespace Fmc\PostType;

use Fmc\Meta\ActionMetaKeys;
use Fmc\Taxonomy\Taxonomies;
use Fmc\User\Advisers;











if ( ! class_exists( 'Fmc\PostType\PostTypes', false ) ) {
final class PostTypes {

	public const DESIGN   = 'fmc_design';
	public const ACTION   = 'fmc_action';
	public const SPEAKER  = 'fmc_speaker';
	public const INCIDENT = 'fmc_incident';




	public const ARCHIVED = 'fmc_archived';





	public const CAP_SERVICE_FIELDS = 'fmc_edit_service_fields';




	public const CAP_RESOLVE = 'fmc_resolve_incidents';






	public static function definitions(): array {
		return array(
			self::DESIGN   => array(

				'singular' => 'Diseño de acción formativa',
				'plural'   => 'Diseños de acciones formativas',
				'new'      => 'Nuevo diseño de acción formativa',

				'public'   => true,
				'icon'     => 'dashicons-welcome-learn-more',
			),
			self::ACTION   => array(
				'singular' => 'Acción formativa',
				'plural'   => 'Acciones formativas',
				'new'      => 'Nueva acción formativa',
				'public'   => false,
				'icon'     => 'dashicons-calendar-alt',
			),
			self::SPEAKER  => array(
				'singular' => 'Ponente',
				'plural'   => 'Ponentes',
				'new'      => 'Nuevo ponente',

				'public'   => false,
				'icon'     => 'dashicons-groups',
			),
			self::INCIDENT => array(
				'singular' => 'Incidencia',
				'plural'   => 'Incidencias',
				'new'      => 'Nueva incidencia',
				'public'   => false,
				'icon'     => 'dashicons-flag',
			),
		);
	}










	public static function leave_out_of_user_sitemap( $args ) {
		$args['has_published_posts'] = array_values( array_diff( (array) $args['has_published_posts'], array( self::DESIGN ) ) );
		return $args;
	}






	public static function register(): void {
		foreach ( self::definitions() as $type => $def ) {
			register_post_type(
				$type,
				array(
					'labels'          => array(
						'name'          => $def['plural'],
						'singular_name' => $def['singular'],
						'new_item'      => $def['new'],
						'menu_name'     => $def['plural'],
					),
					'public'          => $def['public'],
					'show_ui'         => true,
					'show_in_rest'    => false,
					'menu_icon'       => $def['icon'],
					'supports'        => array( 'title', 'editor', 'author', 'revisions' ),
					'has_archive'     => false,
					'capability_type' => array( $type, $type . 's' ),
					'map_meta_cap'    => true,
				)
			);
		}

		add_filter( 'wp_sitemaps_users_query_args', array( self::class, 'leave_out_of_user_sitemap' ) );



		register_post_status(
			self::ARCHIVED,
			array(
				'label'                     => 'Histórico',
				'label_count'               => array(
					0          => 'Histórico <span class="count">(%s)</span>',
					1          => 'Históricos <span class="count">(%s)</span>',
					'singular' => 'Histórico <span class="count">(%s)</span>',
					'plural'   => 'Históricos <span class="count">(%s)</span>',
					'context'  => null,
					'domain'   => null,
				),
				'public'                    => false,
				'protected'                 => true,
				'exclude_from_search'       => false,
				'show_in_admin_all_list'    => true,
				'show_in_admin_status_list' => true,
			)
		);
	}














	public static function lock_archived( $caps, $cap, $user_id, $args ) {
		unset( $user_id );
		if ( ! in_array( $cap, array( 'edit_post', 'delete_post' ), true ) || empty( $args[0] ) ) {
			return $caps;
		}
		$post = get_post( $args[0] );
		if ( ! $post instanceof \WP_Post || self::DESIGN !== $post->post_type || self::ARCHIVED !== $post->post_status ) {
			return $caps;
		}
		$caps[] = 'edit_post' === $cap ? 'edit_published_fmc_designs' : 'delete_published_fmc_designs';
		return array_values( array_unique( $caps ) );
	}
















	public static function hide_unfinished( $caps, $cap, $user_id, $args ) {
		if ( 'read_post' !== $cap || empty( $args[0] ) ) {
			return $caps;
		}
		$post = get_post( $args[0] );
		if ( ! $post instanceof \WP_Post || self::DESIGN !== $post->post_type || in_array( $post->post_status, array( 'publish', 'trash' ), true ) ) {
			return $caps;
		}
		return map_meta_cap( 'edit_post', (int) $user_id, $post->ID );
	}

















	public static function own_incidents( $caps, $cap, $user_id, $args ) {
		if ( ! in_array( $cap, array( 'read_post', 'edit_post', 'delete_post' ), true ) || empty( $args[0] ) ) {
			return $caps;
		}
		$post = get_post( $args[0] );
		if ( ! $post instanceof \WP_Post || self::INCIDENT !== $post->post_type ) {
			return $caps;
		}
		if ( user_can( $user_id, 'read_private_fmc_incidents' ) || user_can( $user_id, 'edit_others_fmc_incidents' ) ) {
			return $caps;
		}
		$mine = (int) $post->post_author === (int) $user_id
			|| ( $post->post_parent && (int) get_post_meta( (int) $post->post_parent, ActionMetaKeys::ADVISER, true ) === (int) $user_id )
			|| self::same_scope( (int) $user_id, (int) $post->post_parent );
		return $mine ? $caps : array( 'do_not_allow' );
	}



















	public static function scope_actions( $caps, $cap, $user_id, $args ) {
		if ( ! in_array( $cap, array( 'read_post', 'edit_post', 'delete_post' ), true ) || empty( $args[0] ) ) {
			return $caps;
		}
		$post = get_post( $args[0] );
		if ( ! $post instanceof \WP_Post || self::ACTION !== $post->post_type || (int) $post->post_author === (int) $user_id ) {
			return $caps;
		}
		if ( ! self::same_scope( (int) $user_id, $post->ID ) ) {
			return $caps;
		}
		return array_map(
			static fn( $primitive ) => 'read_private_fmc_actions' === $primitive ? 'read' : str_replace( '_others_', '_', (string) $primitive ),
			(array) $caps
		);
	}














	public static function lock_completed( $caps, $cap, $user_id, $args ) {
		unset( $user_id );
		if ( 'edit_post' !== $cap || empty( $args[0] ) ) {
			return $caps;
		}
		$post = get_post( $args[0] );
		if ( ! $post instanceof \WP_Post || self::ACTION !== $post->post_type || 'completed' !== ActionMetaKeys::delivery( $post ) ) {
			return $caps;
		}
		$caps[] = 'edit_others_fmc_actions';
		return array_values( array_unique( $caps ) );
	}








	public static function same_scope( int $user_id, int $action ): bool {
		$scope = $action ? Advisers::scope( $user_id ) : 0;
		if ( ! $scope ) {
			return false;
		}
		$terms = get_the_terms( $action, Taxonomies::SCOPE );
		return is_array( $terms ) && in_array( $scope, array_map( 'intval', wp_list_pluck( $terms, 'term_id' ) ), true );
	}










	public static function design_status( string $status ): string {
		return 'pending' === $status ? 'draft' : $status;
	}










	public static function is_training_service(): bool {
		return current_user_can( self::CAP_SERVICE_FIELDS ) && ! current_user_can( 'edit_others_fmc_actions' );
	}









	public static function role_caps(): array {
		$all = array( 'edit', 'edit_others', 'edit_private', 'edit_published', 'publish', 'read_private', 'delete', 'delete_others', 'delete_private', 'delete_published' );
		$own = array( 'edit', 'edit_published', 'publish', 'delete' );


		$deliver = array( 'edit', 'edit_published', 'publish', 'delete' );

		return array(
			'administrator'        => array_fill_keys( array_keys( self::definitions() ), $all ),
			'fmc_curator'          => array_fill_keys( array_keys( self::definitions() ), $all ),
			'fmc_adviser'          => array(

				self::DESIGN   => array(),
				self::ACTION   => $deliver,



				self::SPEAKER  => array_merge( $own, array( 'edit_others', 'delete_others', 'delete_published' ) ),
				self::INCIDENT => array( 'edit', 'publish' ),
			),


			'fmc_training_service' => array(
				self::ACTION   => array( 'read_private' ),
				self::INCIDENT => array( 'read_private' ),
			),
		);
	}









	public static function revoked_caps(): array {
		return array(

			'fmc_adviser' => array( 'edit_fmc_designs', 'delete_fmc_designs' ),

			'fmc_curator' => array( self::CAP_SERVICE_FIELDS ),
		);
	}








	public static function grant_caps_to_roles(): void {
		foreach ( self::role_caps() as $slug => $types ) {
			$role = get_role( $slug );
			if ( ! $role ) {
				continue;
			}
			foreach ( $types as $type => $primitives ) {
				foreach ( $primitives as $primitive ) {
					$cap = $primitive . '_' . $type . 's';
					if ( ! $role->has_cap( $cap ) ) {
						$role->add_cap( $cap );
					}
				}
			}
		}

		$extra = array(
			'administrator'        => array( self::CAP_SERVICE_FIELDS, self::CAP_RESOLVE ),
			'fmc_curator'          => array( self::CAP_RESOLVE ),
			'fmc_training_service' => array( self::CAP_SERVICE_FIELDS, self::CAP_RESOLVE ),
		);
		foreach ( $extra as $slug => $caps ) {
			$role = get_role( $slug );
			foreach ( $role ? $caps : array() as $cap ) {
				if ( ! $role->has_cap( $cap ) ) {
					$role->add_cap( $cap );
				}
			}
		}

		foreach ( self::revoked_caps() as $slug => $caps ) {
			$role = get_role( $slug );
			foreach ( $role ? $caps : array() as $cap ) {
				if ( isset( $role->capabilities[ $cap ] ) ) {
					$role->remove_cap( $cap );
				}
			}
		}
	}
}
}








namespace Fmc\Taxonomy;

use Fmc\Meta\ActionMetaKeys;
use Fmc\PostType\PostTypes;










if ( ! class_exists( 'Fmc\Taxonomy\Taxonomies', false ) ) {
final class Taxonomies {

	public const PROGRAMME  = 'fmc_programme';
	public const TOPIC      = 'fmc_topic';
	public const COMPETENCE = 'fmc_competence';
	public const SCOPE      = 'fmc_scope';
	public const ZONE       = 'fmc_zone';




	public const ACTIVE = 'fmc_active';






	public static function definitions(): array {
		return array(
			self::PROGRAMME  => array(
				'singular'     => 'Programa',
				'plural'       => 'Programas',
				'types'        => array( PostTypes::DESIGN, PostTypes::ACTION ),
				'hierarchical' => false,
			),
			self::TOPIC      => array(
				'singular'     => 'Temática',
				'plural'       => 'Temáticas',
				'types'        => array( PostTypes::DESIGN ),
				'hierarchical' => false,
			),
			self::COMPETENCE => array(
				'singular'     => 'Área de competencia digital',
				'plural'       => 'Áreas de competencia digital',
				'types'        => array( PostTypes::DESIGN ),
				'hierarchical' => false,
			),


			self::SCOPE      => array(
				'singular'     => 'Ámbito',
				'plural'       => 'Ámbitos',
				'types'        => array( PostTypes::ACTION ),
				'hierarchical' => true,
			),



			self::ZONE       => array(
				'singular'     => 'Isla o zona',
				'plural'       => 'Islas o zonas',
				'types'        => array( PostTypes::SPEAKER ),
				'hierarchical' => false,
			),
		);
	}






	public static function register(): void {
		foreach ( self::definitions() as $slug => $def ) {
			register_taxonomy(
				$slug,
				$def['types'],
				array(
					'labels'            => array(
						'name'          => $def['plural'],
						'singular_name' => $def['singular'],
					),
					'public'            => false,
					'show_ui'           => true,
					'show_admin_column' => true,
					'show_in_rest'      => false,
					'hierarchical'      => $def['hierarchical'],
					'rewrite'           => false,
					'capabilities'      => array(
						'manage_terms' => 'fmc_manage_app',
						'edit_terms'   => 'fmc_manage_app',
						'delete_terms' => 'fmc_manage_app',
						'assign_terms' => 'read',
					),
				)
			);
		}

		register_term_meta(
			self::PROGRAMME,
			self::ACTIVE,
			array(
				'type'              => 'boolean',
				'single'            => true,
				'show_in_rest'      => false,
				'sanitize_callback' => static fn( $value ): bool => (bool) $value,
				'auth_callback'     => static fn(): bool => current_user_can( 'fmc_manage_app' ),
			)
		);
	}









	public static function hooks(): void {
		add_action( self::PROGRAMME . '_add_form_fields', array( self::class, 'add_active_field' ) );
		add_action( self::PROGRAMME . '_edit_form_fields', array( self::class, 'edit_active_field' ) );
		add_action( 'created_' . self::PROGRAMME, array( self::class, 'save_active' ) );
		add_action( 'edited_' . self::PROGRAMME, array( self::class, 'save_active' ) );
		add_filter( 'manage_edit-' . self::PROGRAMME . '_columns', array( self::class, 'active_column' ) );
		add_filter( 'manage_' . self::PROGRAMME . '_custom_column', array( self::class, 'active_cell' ), 10, 3 );
	}






	public static function active_programmes(): array {
		$ids = get_terms(
			array(
				'taxonomy'   => self::PROGRAMME,
				'hide_empty' => false,
				'fields'     => 'ids',
				'meta_query' => array( 
					array(
						'key'   => self::ACTIVE,
						'value' => '1',
					),
				),
			)
		);
		return is_array( $ids ) ? array_map( 'intval', $ids ) : array();
	}






	public static function add_active_field(): void {
		wp_nonce_field( 'fmc_programme_active', '_fmc_programme_nonce' );
		echo '<div class="form-field"><label><input type="checkbox" name="fmc_active" value="1"> Activo</label><p>' . esc_html( self::active_help() ) . '</p></div>';
	}







	public static function edit_active_field( $term ): void {
		echo '<tr class="form-field"><th scope="row">Activo</th><td>';
		wp_nonce_field( 'fmc_programme_active', '_fmc_programme_nonce' );
		echo '<label><input type="checkbox" name="fmc_active" value="1"' . checked( (bool) get_term_meta( $term->term_id, self::ACTIVE, true ), true, false ) . '> Activo</label><p class="description">' . esc_html( self::active_help() ) . '</p></td></tr>';
	}






	private static function active_help(): string {
		return sprintf( 'Mientras está activo, las acciones de los diseños de este programa que asuma «%s» se le imputan solas.', ActionMetaKeys::funders()[ ActionMetaKeys::PROGRAMME_FUNDER ] );
	}







	public static function save_active( $term_id ): void {
		if ( ! isset( $_POST['_fmc_programme_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['_fmc_programme_nonce'] ) ), 'fmc_programme_active' ) || ! current_user_can( 'fmc_manage_app' ) ) {
			return;
		}
		if ( ! empty( $_POST['fmc_active'] ) ) {
			update_term_meta( (int) $term_id, self::ACTIVE, '1' );
		} else {
			delete_term_meta( (int) $term_id, self::ACTIVE );
		}
	}







	public static function active_column( $columns ): array {
		$columns['fmc_active'] = 'Activo';
		return (array) $columns;
	}









	public static function active_cell( $content, $column, $term_id ): string {
		if ( 'fmc_active' !== $column ) {
			return (string) $content;
		}
		return get_term_meta( (int) $term_id, self::ACTIVE, true ) ? 'Sí' : '—';
	}
}
}








namespace Fmc\User;

use Fmc\Centre\CentreCatalogue;
use Fmc\Taxonomy\Taxonomies;











if ( ! class_exists( 'Fmc\User\Advisers', false ) ) {
final class Advisers {




	public const KIND = 'fmc_adviser_kind';




	public const CENTRE = 'fmc_adviser_centre';




	public const KINDS = array(
		'ict'   => 'TIC',
		'steam' => 'STEAM',
		'other' => 'Otra',
	);









	public const ROLES = array( 'fmc_adviser' );







	public static function hooks(): void {
		add_action( 'show_user_profile', array( self::class, 'profile_field' ) );
		add_action( 'edit_user_profile', array( self::class, 'profile_field' ) );
		add_action( 'personal_options_update', array( self::class, 'save_profile' ) );
		add_action( 'edit_user_profile_update', array( self::class, 'save_profile' ) );
		add_filter( 'manage_users_columns', array( self::class, 'kind_column' ) );
		add_filter( 'manage_users_custom_column', array( self::class, 'kind_cell' ), 10, 3 );
	}







	public static function kind( int $user_id ): string {
		$kind = (string) get_user_option( self::KIND, $user_id );
		return isset( self::KINDS[ $kind ] ) ? $kind : '';
	}







	public static function centre( int $user_id ): string {
		$code = trim( (string) get_user_option( self::CENTRE, $user_id ) );
		return null !== CentreCatalogue::find( $code ) ? $code : '';
	}













	public static function scope( int $user_id ): int {
		$centre = CentreCatalogue::find( self::centre( $user_id ) );
		$name   = trim( (string) ( $centre['name'] ?? '' ) );
		if ( '' === $name ) {
			return 0;
		}
		$term = get_term_by( 'name', $name, Taxonomies::SCOPE );
		return $term instanceof \WP_Term ? (int) $term->term_id : 0;
	}










	public static function scopes(): array {
		$terms   = get_terms(
			array(
				'taxonomy'   => Taxonomies::SCOPE,
				'hide_empty' => false,
			)
		);
		$by_name = array();
		foreach ( is_array( $terms ) ? $terms : array() as $t ) {
			$by_name[ trim( (string) $t->name ) ] = (int) $t->term_id;
		}

		$out = array();
		foreach ( array_keys( self::choices() ) as $id ) {
			$centre = CentreCatalogue::find( self::centre( (int) $id ) );
			$name   = trim( (string) ( $centre['name'] ?? '' ) );
			if ( '' !== $name && isset( $by_name[ $name ] ) ) {
				$out[ (int) $id ] = $by_name[ $name ];
			}
		}
		return $out;
	}






	public static function choices(): array {
		$out   = array();
		$users = get_users(
			array(
				'role__in' => self::ROLES,
				'orderby'  => 'display_name',
				'fields'   => array( 'ID', 'display_name' ),
			)
		);


		cache_users( wp_list_pluck( $users, 'ID' ) );
		foreach ( $users as $u ) {
			$kind                = self::kind( (int) $u->ID );
			$out[ (int) $u->ID ] = $u->display_name . ( '' !== $kind ? ' · ' . self::KINDS[ $kind ] : '' );
		}
		return $out;
	}







	public static function of_kind( string $kind ): array {
		return array_values( array_filter( array_keys( self::choices() ), static fn( int $id ): bool => self::kind( $id ) === $kind ) );
	}







	public static function profile_field( $user ): void {
		if ( ! current_user_can( 'promote_users' ) ) {
			return;
		}
		$kind = self::kind( (int) $user->ID );
		echo '<h2>Formación</h2><table class="form-table" role="presentation"><tr><th><label for="fmc-adviser-kind">Tipo de asesoría</label></th><td>';
		wp_nonce_field( 'fmc_adviser_kind', '_fmc_adviser_nonce' );
		echo '<select id="fmc-adviser-kind" name="fmc_adviser_kind"><option value="">—</option>';
		foreach ( self::KINDS as $value => $label ) {
			echo '<option value="' . esc_attr( $value ) . '"' . selected( $kind, $value, false ) . '>' . esc_html( $label ) . '</option>';
		}
		echo '</select><p class="description">Si la cuenta es de una asesoría, de qué tipo es en este sitio. Sale junto a su nombre al elegir la asesoría responsable de una acción.</p></td></tr>';

		$code     = self::centre( (int) $user->ID );
		$centres  = CentreCatalogue::active_options();
		$centres += '' !== $code && ! isset( $centres[ $code ] ) ? array( $code => (string) ( CentreCatalogue::find( $code )['name'] ?? $code ) ) : array();
		echo '<tr><th><label for="fmc-adviser-centre">Centro de referencia</label></th><td>';
		if ( array() === $centres ) {
			echo '<p class="description">Todavía no hay catálogo de centros. Actualícelo en «Ajustes → Centros educativos».</p>';
		} else {
			echo '<select id="fmc-adviser-centre" name="fmc_adviser_centre"><option value="">—</option>';
			foreach ( $centres as $value => $label ) {
				echo '<option value="' . esc_attr( (string) $value ) . '"' . selected( $code, (string) $value, false ) . '>' . esc_html( CentreCatalogue::label( (string) $value, $label ) ) . '</option>';
			}
			echo '</select>';
		}
		echo '<p class="description">El centro del profesorado al que pertenece. De él sale el ámbito que se propone al crear una acción formativa, que se puede cambiar.</p></td></tr></table>';
	}







	public static function save_profile( $user_id ): void {
		if ( ! isset( $_POST['_fmc_adviser_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['_fmc_adviser_nonce'] ) ), 'fmc_adviser_kind' ) || ! current_user_can( 'promote_users' ) || ! current_user_can( 'edit_user', (int) $user_id ) ) {
			return;
		}
		$kind = isset( $_POST['fmc_adviser_kind'] ) ? sanitize_key( wp_unslash( $_POST['fmc_adviser_kind'] ) ) : '';
		if ( isset( self::KINDS[ $kind ] ) ) {
			update_user_option( (int) $user_id, self::KIND, $kind );
		} else {
			delete_user_option( (int) $user_id, self::KIND );
		}



		$centre = isset( $_POST['fmc_adviser_centre'] ) ? sanitize_text_field( wp_unslash( $_POST['fmc_adviser_centre'] ) ) : '';
		if ( null !== CentreCatalogue::find( $centre ) ) {
			update_user_option( (int) $user_id, self::CENTRE, $centre );
		} else {
			delete_user_option( (int) $user_id, self::CENTRE );
		}
	}







	public static function kind_column( $columns ): array {
		$columns[ self::KIND ] = 'Asesoría';
		return (array) $columns;
	}









	public static function kind_cell( $output, $column, $user_id ): string {
		if ( self::KIND !== $column ) {
			return (string) $output;
		}
		$kind = self::kind( (int) $user_id );
		return '' !== $kind ? esc_html( self::KINDS[ $kind ] ) : '—';
	}
}
}








namespace Fmc\User;

use Fmc\Centre\CentreCatalogue;












if ( ! class_exists( 'Fmc\User\AdviserRoster', false ) ) {
final class AdviserRoster {




	public const ROLE = 'fmc_adviser';






	public const KEEP = array( 'fmc_curator', 'fmc_training_service', 'administrator' );













	public static function parse_line( string $line ): ?array {
		$parts = array_filter( array_map( 'trim', explode( self::separator( $line ), trim( $line ) ) ) );
		$found = array(
			'email'  => '',
			'nif'    => '',
			'centre' => '',
		);
		$words = array();
		foreach ( $parts as $part ) {
			$field = self::field_of( (string) $part, $found );
			if ( '' === $field ) {
				$words[] = sanitize_text_field( (string) $part );
				continue;
			}
			$found[ $field ] = 'email' === $field ? sanitize_email( (string) $part ) : strtoupper( (string) $part );
		}

		return '' === $found['email'] . $found['nif'] ? null : $found + array(
			'name'    => (string) reset( $words ),
			'surname' => implode( ' ', array_slice( $words, 1 ) ),
		);
	}







	private static function separator( string $line ): string {
		foreach ( array( ';', "\t" ) as $sep ) {
			if ( false !== strpos( $line, $sep ) ) {
				return $sep;
			}
		}
		return ',';
	}








	private static function field_of( string $part, array $found ): string {
		if ( '' === $found['email'] && is_email( $part ) ) {
			return 'email';
		}
		if ( '' === $found['nif'] && preg_match( '/^[0-9XYZxyz][0-9]{7}[A-Za-z]$/', $part ) ) {
			return 'nif';
		}


		if ( '' === $found['centre'] && preg_match( '/^\d{8}$/', $part ) ) {
			return 'centre';
		}
		return '';
	}











	private static function find( array $row ): ?\WP_User {
		$user = '' !== $row['nif'] ? get_user_by( 'login', sanitize_user( $row['nif'], true ) ) : false;
		if ( ! $user && '' !== $row['email'] ) {
			$user = get_user_by( 'email', $row['email'] );
		}
		return $user instanceof \WP_User ? $user : null;
	}













	public static function import_row( array $row, string $kind, bool $dry = false ): array {
		$user   = self::find( $row );
		$others = $user ? array_intersect( (array) $user->roles, self::KEEP ) : array();
		if ( $others ) {
			return array( (int) $user->ID, 'ya tiene otro perfil (' . implode( ', ', $others ) . '): no se toca' );
		}

		$status = 'ya tenía cuenta';
		if ( ! $user ) {
			list( $id, $status ) = self::create_account( $row, $dry );
			if ( ! $id ) {
				return array( 0, $status );
			}
			$user = get_user_by( 'id', $id );
		}

		return array( (int) $user->ID, $status . self::apply_profile( $user, $kind, $row, $dry ) );
	}













	private static function create_account( array $row, bool $dry ): array {
		if ( '' === $row['nif'] . $row['email'] || '' === $row['nif'] || '' === $row['email'] ) {
			return array( 0, 'no tiene cuenta y la lista no trae su ' . ( '' === $row['nif'] ? 'DNI' : 'correo' ) . ': no se crea' );
		}
		if ( $dry ) {
			return array( 0, 'se crearía la cuenta' );
		}

		$id = wp_insert_user(
			array(
				'user_login'   => sanitize_user( $row['nif'], true ),
				'user_email'   => $row['email'],
				'user_pass'    => wp_generate_password( 24 ),
				'first_name'   => $row['name'],
				'last_name'    => $row['surname'],
				'display_name' => trim( $row['name'] . ' ' . $row['surname'] ),
				'role'         => self::ROLE,
			)
		);

		return is_wp_error( $id ) ? array( 0, $id->get_error_message() ) : array( (int) $id, 'cuenta creada' );
	}










	private static function apply_profile( \WP_User $user, string $kind, array $row, bool $dry ): string {
		$id   = (int) $user->ID;
		$said = self::join_site( $user, $dry );

		if ( Advisers::kind( $id ) !== $kind ) {
			$said .= ', tipo ' . ( Advisers::KINDS[ $kind ] ?? $kind );
			if ( ! $dry ) {
				update_user_option( $id, Advisers::KIND, $kind );
			}
		}



		if ( '' !== $row['centre'] && null === CentreCatalogue::find( $row['centre'] ) ) {
			return $said . ', el centro ' . $row['centre'] . ' no está en el catálogo: no se pone';
		}
		if ( '' !== $row['centre'] && Advisers::centre( $id ) !== $row['centre'] ) {
			$said .= ', centro ' . CentreCatalogue::label( $row['centre'] );
			if ( ! $dry ) {
				update_user_option( $id, Advisers::CENTRE, $row['centre'] );
			}
		}

		return $said;
	}











	private static function join_site( \WP_User $user, bool $dry ): string {
		$id = (int) $user->ID;
		if ( is_multisite() && ! is_user_member_of_blog( $id ) ) {
			if ( ! $dry ) {
				add_user_to_blog( get_current_blog_id(), $id, self::ROLE );
			}
			return ', añadida al sitio';
		}
		if ( in_array( self::ROLE, (array) $user->roles, true ) ) {
			return '';
		}
		if ( ! $dry ) {
			$user->add_role( self::ROLE );
		}
		return ', con el perfil de asesoría';
	}














	public static function retire_missing( array $keep, string $kind, bool $dry = false ): array {
		$report = array();
		foreach ( get_users( array( 'role' => self::ROLE ) ) as $user ) {
			$id = (int) $user->ID;
			if ( in_array( $id, $keep, true ) || Advisers::kind( $id ) !== $kind || array_intersect( (array) $user->roles, self::KEEP ) ) {
				continue;
			}
			$report[] = array( $user->display_name, $dry ? 'se le quitaría la asesoría: no está en la lista' : 'ya no es asesoría: no está en la lista' );
			if ( ! $dry ) {
				delete_user_option( $id, Advisers::KIND );
				$user->remove_role( self::ROLE );
			}
		}
		return $report;
	}
}
}








namespace Fmc\User;







if ( ! class_exists( 'Fmc\User\AdviserImport', false ) ) {
final class AdviserImport {




	public const PAGE = 'fmc-alta-asesorias';




	public const ACTION = 'fmc_import_advisers';




	public const CAP = 'fmc_manage_app';






	public static function register(): void {
		add_action( 'admin_menu', array( self::class, 'menu' ), 11 );
	}






	public static function menu(): void {
		add_submenu_page( 'users.php', 'Alta de asesorías', 'Alta de asesorías', self::CAP, self::PAGE, array( self::class, 'render' ) );
	}






	private static function request(): ?array {

		$nonce = isset( $_POST['_fmc_nonce'] ) ? sanitize_text_field( wp_unslash( (string) $_POST['_fmc_nonce'] ) ) : '';
		if ( ! wp_verify_nonce( $nonce, self::ACTION ) ) {
			return null;
		}
		$kind = isset( $_POST['fmc_kind'] ) ? sanitize_key( wp_unslash( (string) $_POST['fmc_kind'] ) ) : '';

		return array(
			'kind'   => isset( Advisers::KINDS[ $kind ] ) ? $kind : 'other',
			'dry'    => isset( $_POST['fmc_dry'] ),
			'retire' => isset( $_POST['fmc_retire'] ),
			'list'   => isset( $_POST['fmc_list'] ) ? sanitize_textarea_field( wp_unslash( (string) $_POST['fmc_list'] ) ) : '',
		);
	}






	private static function run(): array {
		$form = self::request();
		if ( null === $form ) {
			return array(
				'report' => array(),
				'kind'   => 'ict',
				'dry'    => true,
			);
		}

		$report = array();
		$keep   = array();
		foreach ( (array) preg_split( '/\r\n|\r|\n/', $form['list'] ) as $line ) {
			list( $id, $said ) = self::run_line( (string) $line, $form['kind'], $form['dry'] );
			$keep              = $id ? array_merge( $keep, array( $id ) ) : $keep;
			$report            = null === $said ? $report : array_merge( $report, array( $said ) );
		}
		if ( $form['retire'] ) {
			$report = array_merge( $report, AdviserRoster::retire_missing( $keep, $form['kind'], $form['dry'] ) );
		}

		return array(
			'report' => $report,
			'kind'   => $form['kind'],
			'dry'    => $form['dry'],
		);
	}









	private static function run_line( string $line, string $kind, bool $dry ): array {
		$row = AdviserRoster::parse_line( $line );
		if ( null === $row ) {
			return array( 0, '' === trim( $line ) ? null : array( $line, 'ni correo ni DNI: se omite' ) );
		}
		list( $id, $what ) = AdviserRoster::import_row( $row, $kind, $dry );

		return array( $id, array( '' !== $row['email'] ? $row['email'] : $row['nif'], $what ) );
	}






	public static function render(): void {
		if ( ! current_user_can( self::CAP ) ) {
			wp_die( 'No tiene permiso.' );
		}
		$run = self::run();

		echo '<div class="wrap"><h1>Alta de asesorías</h1>';
		echo '<p>Pegue la lista del curso, una persona por línea: nombre, apellidos, correo, DNI y código de su centro de referencia. Valen el punto y coma, el tabulador y la coma, y el orden de las columnas da igual. Si la persona ya tiene cuenta se la añade a este sitio con el perfil de asesoría; si no la tiene, se le crea con el DNI de usuario y <strong>sin enviarle ningún correo</strong>. Volver a pegar la lista no duplica a nadie: completa lo que falte.</p>';
		echo '<p><code>Ana;Pérez Gómez;ana.perez@ejemplo.org;12345678Z;38001234</code></p>';
		self::report_html( $run['report'], $run['dry'] );
		self::form_html( $run['kind'] );
		echo '</div>';
	}








	private static function report_html( array $report, bool $dry ): void {
		if ( ! $report ) {
			return;
		}
		echo '<h2>' . ( $dry ? 'Lo que haría' : 'Lo que ha hecho' ) . '</h2>';
		echo '<table class="widefat striped" style="max-width:52em;margin-bottom:1em;"><thead><tr><th>Persona</th><th>Resultado</th></tr></thead><tbody>';
		foreach ( $report as $row ) {
			printf( '<tr><td>%s</td><td>%s</td></tr>', esc_html( $row[0] ), esc_html( $row[1] ) );
		}
		echo '</tbody></table>';
	}







	private static function form_html( string $kind ): void {
		echo '<form method="post">';
		wp_nonce_field( self::ACTION, '_fmc_nonce' );
		echo '<p><label>Tipo de asesoría para toda la lista <select name="fmc_kind">';
		foreach ( Advisers::KINDS as $slug => $label ) {
			printf( '<option value="%s"%s>%s</option>', esc_attr( $slug ), selected( $kind, $slug, false ), esc_html( $label ) );
		}
		echo '</select></label></p>';
		echo '<textarea name="fmc_list" rows="12" style="width:100%;max-width:52em;font-family:monospace;"></textarea>';
		echo '<p><label><input type="checkbox" name="fmc_retire" value="1"> Quitar la asesoría a quien no esté en la lista, del tipo elegido. No se borra ninguna cuenta: pierde el perfil y vuelve a tenerlo si se la pega otra vez.</label></p>';
		echo '<p><label><input type="checkbox" name="fmc_dry" value="1" checked> Solo ver qué haría, sin tocar nada.</label></p>';
		echo '<p><button type="submit" class="button button-primary">Dar de alta</button></p>';
		echo '</form>';
	}
}
}








namespace Fmc\Centre;









if ( ! class_exists( 'Fmc\Centre\CentreCatalogue', false ) ) {
final class CentreCatalogue {

	public const OPTION_CATALOGUE = 'fmc_centres_catalogue';

	public const OPTION_STATUS = 'fmc_centres_catalogue_status';






	public static function all(): array {
		$raw = get_option( self::OPTION_CATALOGUE, array() );
		return is_array( $raw ) ? $raw : array();
	}






	public static function all_active(): array {
		$all = self::all();
		$out = array();
		foreach ( $all as $code => $centre ) {
			if ( ! empty( $centre['active'] ) ) {
				$out[ $code ] = $centre;
			}
		}
		return $out;
	}













	public static function active_options( string $cep = '', string $island = '' ): array {
		$active = self::all_active();
		$key    = '' !== $cep && self::knows_cep() ? 'cep' : 'island';
		$value  = 'cep' === $key ? $cep : $island;
		if ( '' !== $value ) {
			$active = array_filter( $active, static fn( $centre ) => isset( $centre[ $key ] ) && (string) $centre[ $key ] === $value );
		}
		$out = array();
		foreach ( $active as $code => $centre ) {
			$name = isset( $centre['name'] ) ? trim( (string) $centre['name'] ) : '';
			if ( '' !== $name ) {
				$out[ (string) $code ] = $name;
			}
		}

		uasort(
			$out,
			static function ( string $a, string $b ): int {
				return strcoll( $a, $b );
			}
		);

		return $out;
	}










	public static function knows_cep(): bool {
		foreach ( self::all() as $centre ) {
			if ( isset( $centre['cep'] ) && '' !== trim( (string) $centre['cep'] ) ) {
				return true;
			}
		}
		return false;
	}











	public static function find_by_name( string $name ): ?array {
		$name = trim( $name );
		if ( '' === $name ) {
			return null;
		}
		foreach ( self::all() as $centre ) {
			if ( isset( $centre['name'] ) && trim( (string) $centre['name'] ) === $name ) {
				return $centre;
			}
		}
		return null;
	}







	public static function find( string $code ): ?array {
		$code = trim( $code );
		if ( '' === $code ) {
			return null;
		}
		$all = self::all();
		return isset( $all[ $code ] ) && is_array( $all[ $code ] ) ? $all[ $code ] : null;
	}











	public static function label( string $code, string $name = '' ): string {
		if ( '' === $name ) {
			$name = (string) ( self::find( $code )['name'] ?? '' );
		}
		return '' === $code ? $name : trim( $name . ' (' . $code . ')' );
	}







	public static function is_active( string $code ): bool {
		$centre = self::find( $code );
		return null !== $centre && ! empty( $centre['active'] );
	}






	public static function status(): array {
		$defaults = array(
			'schema_version'       => 0,
			'sha256'               => '',
			'catalogue_updated_at' => '',
			'last_checked_at'      => '',
			'last_success_at'      => '',
			'last_error'           => '',
			'record_count'         => 0,
			'active_count'         => 0,
		);

		$raw = get_option( self::OPTION_STATUS, array() );
		if ( ! is_array( $raw ) ) {
			return $defaults;
		}

		return array_merge( $defaults, $raw );
	}






	public static function total(): int {
		return count( self::all() );
	}






	public static function active_count(): int {
		return count( self::all_active() );
	}
}
}








namespace Fmc\Centre;

use RuntimeException;








if ( ! class_exists( 'Fmc\Centre\CentreCatalogueSync', false ) ) {
final class CentreCatalogueSync {

	public const OPTION_MANIFEST_URL = 'fmc_centres_manifest_url';

	public const OPTION_CATALOGUE_URL = 'fmc_centres_catalogue_url';

	public const OPTION_LOCK = 'fmc_centres_sync_lock';

	public const LOCK_TTL = 300;

	public const CRON_HOOK = 'fmc_centres_cron_sync';

	public const HTTP_TIMEOUT = 30;






	public static function register_cron(): void {
		add_action( self::CRON_HOOK, array( self::class, 'cron_sync' ) );

		if ( ! wp_next_scheduled( self::CRON_HOOK ) ) {
			wp_schedule_event( time() + 3600, 'daily', self::CRON_HOOK );
		}
	}






	public static function cron_sync(): void {
		try {
			self::sync( false );
		} catch ( RuntimeException $e ) {

			unset( $e );
		}
	}







	public static function is_valid_https_url( string $url ): bool {
		$url = trim( $url );
		if ( '' === $url ) {
			return false;
		}
		$scheme = wp_parse_url( $url, PHP_URL_SCHEME );
		$host   = wp_parse_url( $url, PHP_URL_HOST );
		return 'https' === strtolower( (string) $scheme ) && '' !== trim( (string) $host );
	}






	public static function manifest_url(): string {
		$url = '';
		if ( defined( 'FMC_CENTRES_MANIFEST_URL' ) ) {
			$url = (string) FMC_CENTRES_MANIFEST_URL;
		}
		if ( '' === $url ) {
			$url = (string) get_option( self::OPTION_MANIFEST_URL, '' );
		}





		$filtered = apply_filters( 'fmc_centres_manifest_url', $url );
		return is_string( $filtered ) ? trim( $filtered ) : '';
	}







	public static function catalogue_url( string $manifest_url = '' ): string {
		$url = '';
		if ( defined( 'FMC_CENTRES_CATALOGUE_URL' ) ) {
			$url = (string) FMC_CENTRES_CATALOGUE_URL;
		}
		if ( '' === $url ) {
			$url = (string) get_option( self::OPTION_CATALOGUE_URL, '' );
		}
		if ( '' === $url && '' !== $manifest_url ) {
			$dir = dirname( $manifest_url );
			if ( 'http:' === $dir || 'https:' === $dir ) {
				$dir = $manifest_url;
			}
			$url = trailingslashit( $dir ) . 'centros.min.json';
		}





		$filtered = apply_filters( 'fmc_centres_catalogue_url', $url );
		return is_string( $filtered ) ? trim( $filtered ) : '';
	}










	public static function acquire_lock() {
		$token   = wp_generate_password( 32, false );
		$payload = array(
			'token' => $token,
			'time'  => time(),
		);

		wp_cache_delete( self::OPTION_LOCK, 'options' );
		wp_cache_delete( 'notoptions', 'options' );

		if ( add_option( self::OPTION_LOCK, $payload, '', 'no' ) ) {
			return $token;
		}

		$current = get_option( self::OPTION_LOCK );
		if ( is_array( $current ) && isset( $current['time'] ) ) {
			$elapsed = time() - (int) $current['time'];
			if ( $elapsed > self::LOCK_TTL ) {
				global $wpdb;

				$deleted = $wpdb->query(
					$wpdb->prepare(
						"DELETE FROM $wpdb->options WHERE option_name = %s AND option_value = %s",
						self::OPTION_LOCK,
						maybe_serialize( $current )
					)
				);

				if ( $deleted ) {
					wp_cache_delete( self::OPTION_LOCK, 'options' );
					wp_cache_delete( 'notoptions', 'options' );

					if ( add_option( self::OPTION_LOCK, $payload, '', 'no' ) ) {
						return $token;
					}
				}
			}
		}

		return false;
	}







	public static function release_lock( string $token ): bool {
		wp_cache_delete( self::OPTION_LOCK, 'options' );
		$current = get_option( self::OPTION_LOCK );
		if ( is_array( $current ) && isset( $current['token'] ) && hash_equals( (string) $current['token'], $token ) ) {
			global $wpdb;

			$deleted = $wpdb->query(
				$wpdb->prepare(
					"DELETE FROM $wpdb->options WHERE option_name = %s AND option_value = %s",
					self::OPTION_LOCK,
					maybe_serialize( $current )
				)
			);
			if ( $deleted ) {
				wp_cache_delete( self::OPTION_LOCK, 'options' );
				wp_cache_delete( 'notoptions', 'options' );
				return true;
			}
		}
		return false;
	}








	public static function sync( bool $force = false ): array {
		$token = self::acquire_lock();
		if ( false === $token ) {
			throw new RuntimeException( 'Hay otra sincronización de centros en curso. Espere a que finalice.' );
		}

		$status = CentreCatalogue::status();

		try {
			$manifest_url = self::manifest_url();
			if ( ! self::is_valid_https_url( $manifest_url ) ) {
				throw new RuntimeException( 'URL de manifest de centros inválida o no utiliza HTTPS.' );
			}


			$manifest = self::manifest( self::download( $manifest_url, 'manifest.json', self::HTTP_TIMEOUT ) );


			if ( ! $force && $manifest['sha256'] === $status['sha256'] && ! empty( $status['sha256'] ) && CentreCatalogue::total() > 0 ) {
				$status['last_checked_at'] = current_time( 'mysql' );
				$status['last_error']      = '';
				update_option( CentreCatalogue::OPTION_STATUS, $status, false );

				return array(
					'status'  => 'unchanged',
					'sha256'  => $manifest['sha256'],
					'records' => $status['record_count'],
					'active'  => $status['active_count'],
				);
			}


			$catalogue_url = self::catalogue_url( $manifest_url );
			if ( ! self::is_valid_https_url( $catalogue_url ) ) {
				throw new RuntimeException( 'URL del catálogo de centros inválida o no utiliza HTTPS.' );
			}
			$body = self::download( $catalogue_url, 'centros.min.json', 45 );


			if ( ! hash_equals( $manifest['sha256'], hash( 'sha256', $body ) ) ) {
				throw new RuntimeException( 'El hash SHA-256 del archivo descargado no coincide con el declarado en manifest.json.' );
			}


			$indexed      = self::catalogue( $body, $manifest['records'] );
			$active_count = count( array_filter( array_column( $indexed, 'active' ) ) );


			update_option( CentreCatalogue::OPTION_CATALOGUE, $indexed, false );

			$status = array(
				'schema_version'       => 1,
				'sha256'               => $manifest['sha256'],
				'catalogue_updated_at' => $manifest['updated_at'],
				'last_checked_at'      => current_time( 'mysql' ),
				'last_success_at'      => current_time( 'mysql' ),
				'last_error'           => '',
				'record_count'         => count( $indexed ),
				'active_count'         => $active_count,
			);
			update_option( CentreCatalogue::OPTION_STATUS, $status, false );

			return array(
				'status'  => 'updated',
				'sha256'  => $manifest['sha256'],
				'records' => count( $indexed ),
				'active'  => $active_count,
			);
		} catch ( RuntimeException $e ) {
			$status['last_checked_at'] = current_time( 'mysql' );
			$status['last_error']      = $e->getMessage();
			update_option( CentreCatalogue::OPTION_STATUS, $status, false );

			throw $e;
		} finally {
			self::release_lock( $token );
		}
	}










	private static function download( string $url, string $name, int $timeout ): string {
		$response = wp_safe_remote_get(
			$url,
			array(
				'timeout'    => $timeout,
				'sslverify'  => true,
				'user-agent' => 'WordPress/Fmc',
			)
		);

		if ( is_wp_error( $response ) ) {

			throw new RuntimeException( 'Error al descargar ' . $name . ': ' . $response->get_error_message() );
		}

		$code = wp_remote_retrieve_response_code( $response );
		if ( 200 !== $code ) {

			throw new RuntimeException( sprintf( 'El servidor devolvió HTTP %d al solicitar %s.', $code, $name ) );
		}

		return wp_remote_retrieve_body( $response );
	}








	private static function manifest( string $body ): array {
		$manifest = json_decode( $body, true );
		if ( ! is_array( $manifest ) ) {
			throw new RuntimeException( 'El archivo manifest.json no contiene un JSON válido.' );
		}

		if ( empty( $manifest['schema_version'] ) || 1 !== (int) $manifest['schema_version'] ) {
			throw new RuntimeException( 'Versión de esquema incompatible en manifest.json.' );
		}

		$file = $manifest['files']['centros.min.json'] ?? array();
		if ( empty( $file['sha256'] ) ) {
			throw new RuntimeException( 'El manifest.json no declara la entrada de centros.min.json con su sha256.' );
		}

		return array(
			'sha256'     => trim( (string) $file['sha256'] ),
			'records'    => (int) ( $file['records'] ?? 0 ),
			'updated_at' => isset( $manifest['catalogue_updated_at'] ) && is_scalar( $manifest['catalogue_updated_at'] ) ? trim( (string) $manifest['catalogue_updated_at'] ) : '',
		);
	}









	private static function catalogue( string $body, int $expected ): array {
		$items = json_decode( $body, true );
		if ( ! is_array( $items ) ) {
			throw new RuntimeException( 'El archivo centros.min.json no contiene un array JSON válido.' );
		}

		if ( $expected > 0 && count( $items ) !== $expected ) {
			$msg = sprintf( 'El número de registros (%d) no coincide con el declarado en el manifest (%d).', count( $items ), $expected );

			throw new RuntimeException( $msg );
		}

		$indexed = array();
		foreach ( $items as $idx => $item ) {
			$centre = self::record( $item, (int) $idx );
			if ( isset( $indexed[ $centre['code'] ] ) ) {
				$msg = sprintf( 'Código oficial duplicado en centros.min.json: "%s".', $centre['code'] );

				throw new RuntimeException( $msg );
			}
			$indexed[ $centre['code'] ] = $centre;
		}
		return $indexed;
	}









	private static function record( $item, int $idx ): array {
		if ( ! is_array( $item ) ) {
			$msg = sprintf( 'Registro en posición %d no es un objeto válido.', $idx );

			throw new RuntimeException( $msg );
		}

		$text = static fn( string $key ): string => isset( $item[ $key ] ) && is_scalar( $item[ $key ] ) ? trim( (string) $item[ $key ] ) : '';
		$code = $text( 'code' );
		if ( 1 !== preg_match( '/^\d{8}$/', $code ) ) {
			$msg = sprintf( 'Código de centro inválido en registro %d (debe tener exactamente 8 dígitos): "%s".', $idx, $code );

			throw new RuntimeException( $msg );
		}

		if ( '' === $text( 'name' ) ) {
			$msg = sprintf( 'Denominación vacía para el centro con código "%s".', $code );

			throw new RuntimeException( $msg );
		}

		if ( ! isset( $item['active'] ) || ! is_bool( $item['active'] ) ) {
			$msg = sprintf( 'El campo "active" debe ser booleano para el centro con código "%s".', $code );

			throw new RuntimeException( $msg );
		}

		return array(
			'code'         => $code,
			'name'         => $text( 'name' ),
			'island'       => $text( 'island' ),
			'municipality' => $text( 'municipality' ),
			'type'         => $text( 'type' ),
			'cep'          => $text( 'cep' ),
			'active'       => $item['active'],
		);
	}
}
}








namespace Fmc\Centre;

use RuntimeException;









if ( ! class_exists( 'Fmc\Centre\CentreSettings', false ) ) {
final class CentreSettings {




	public const PAGE = 'fmc-centros';




	public const ACTION = 'fmc_centres_sync';




	public const CAP = 'fmc_manage_app';






	public static function register(): void {
		add_action( 'admin_menu', array( self::class, 'menu' ) );
		add_action( 'admin_post_' . self::ACTION, array( self::class, 'handle' ) );
	}






	public static function menu(): void {
		add_options_page( 'Centros educativos', 'Centros educativos', self::CAP, self::PAGE, array( self::class, 'render' ) );
	}







	public static function url( string $outcome = '' ): string {
		$args = array( 'page' => self::PAGE );
		if ( '' !== $outcome ) {
			$args['fmc_centres'] = $outcome;
		}
		return add_query_arg( $args, admin_url( 'options-general.php' ) );
	}






	public static function handle(): void {
		if ( ! current_user_can( self::CAP ) ) {
			wp_die( esc_html( 'No tiene permiso para gestionar el catálogo de centros.' ), '', array( 'response' => 403 ) );
		}
		check_admin_referer( self::ACTION );

		$url = isset( $_POST['manifest_url'] ) ? (string) wp_unslash( $_POST['manifest_url'] ) : null;
		wp_safe_redirect( self::url( self::submit( $url ) ) );
		exit;
	}










	public static function submit( ?string $url ): string {
		if ( null !== $url ) {
			$url = esc_url_raw( trim( $url ) );
			if ( '' !== $url && ! CentreCatalogueSync::is_valid_https_url( $url ) ) {
				return 'bad_url';
			}
			update_option( CentreCatalogueSync::OPTION_MANIFEST_URL, $url, false );
		}
		if ( '' === CentreCatalogueSync::manifest_url() ) {
			return 'no_source';
		}
		try {
			return CentreCatalogueSync::sync( true )['status'];
		} catch ( RuntimeException $e ) {

			unset( $e );
			return 'error';
		}
	}






	public static function render(): void {
		if ( ! current_user_can( self::CAP ) ) {
			wp_die( esc_html( 'No tiene permiso para gestionar el catálogo de centros.' ), '', array( 'response' => 403 ) );
		}
		$status  = CentreCatalogue::status();
		$total   = CentreCatalogue::total();
		$active  = CentreCatalogue::active_count();
		$stored  = (string) get_option( CentreCatalogueSync::OPTION_MANIFEST_URL, '' );
		$source  = CentreCatalogueSync::manifest_url();
		$notices = array(
			'updated'   => array( 'success', sprintf( 'Catálogo actualizado: %d centros, %d activos.', $total, $active ) ),
			'unchanged' => array( 'success', 'El catálogo ya estaba al día.' ),
			'error'     => array( 'error', 'No se ha podido actualizar el catálogo: ' . $status['last_error'] . ' Se sigue usando el que había.' ),
			'bad_url'   => array( 'error', 'La dirección tiene que empezar por https://. No se ha guardado.' ),
			'no_source' => array( 'warning', 'Falta la dirección del listado de centros: sin ella no se descarga nada.' ),
		);

		$outcome = isset( $_GET['fmc_centres'] ) ? sanitize_key( wp_unslash( $_GET['fmc_centres'] ) ) : '';
		$rows    = array(
			'Centros'                       => sprintf( '%d, de ellos %d activos', $total, $active ),
			'Fecha del catálogo'            => $status['catalogue_updated_at'],
			'Última comprobación'           => $status['last_checked_at'],
			'Última actualización correcta' => $status['last_success_at'],
			'Último error'                  => $status['last_error'],
		);
		?>
		<div class="wrap">
			<h1>Centros educativos</h1>
			<p class="description" style="max-width:46rem">
				El centro donde se imparte una acción se elige de este catálogo, por su código.
				Se copia de su fuente una vez al día; aquí se puede actualizar sin esperar.
				Si una actualización falla, se sigue usando la última copia buena.
			</p>
			<?php if ( isset( $notices[ $outcome ] ) ) : ?>
				<div class="notice notice-<?php echo esc_attr( $notices[ $outcome ][0] ); ?> is-dismissible"><p><?php echo esc_html( $notices[ $outcome ][1] ); ?></p></div>
			<?php endif; ?>

			<table class="widefat striped" style="max-width:46rem">
				<tbody>
				<?php foreach ( $rows as $label => $value ) : ?>
					<tr>
						<th scope="row" style="width:40%"><?php echo esc_html( $label ); ?></th>
						<td><?php echo esc_html( '' !== (string) $value ? (string) $value : '—' ); ?></td>
					</tr>
				<?php endforeach; ?>
				</tbody>
			</table>

			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="max-width:46rem;margin-top:1.5rem">
				<input type="hidden" name="action" value="<?php echo esc_attr( self::ACTION ); ?>">
				<?php wp_nonce_field( self::ACTION ); ?>
				<p>
					<label for="fmc-manifest-url"><strong>Dirección del <code>manifest.json</code></strong></label><br>
					<input type="url" class="large-text code" id="fmc-manifest-url" name="manifest_url" value="<?php echo esc_attr( $stored ); ?>" placeholder="https://…/manifest.json">
				</p>
				<p class="description">
					El catálogo, <code>centros.min.json</code>, se busca junto a él.
					<?php if ( '' !== $source && $source !== $stored ) : ?>
						Este sitio la tiene fijada por configuración, y manda sobre la de aquí: <code><?php echo esc_html( $source ); ?></code>.
					<?php endif; ?>
				</p>
				<?php submit_button( 'Guardar y actualizar ahora', 'secondary' ); ?>
			</form>
		</div>
		<?php
	}
}
}








namespace Fmc\PublicFront;






if ( ! class_exists( 'Fmc\PublicFront\Assets', false ) ) {
final class Assets {






	private static $inline = array();







	public static function set_inline( array $assets ): void {
		self::$inline = $assets;
	}







	public static function contents( string $rel ): string {
		if ( isset( self::$inline[ $rel ] ) ) {
			return self::$inline[ $rel ];
		}
		$path = defined( 'FMC_SRC_DIR' ) ? dirname( FMC_SRC_DIR, 2 ) . '/assets/' . $rel : '';

		return '' !== $path && is_readable( $path ) ? (string) file_get_contents( $path ) : '';
	}






	public static function css(): string {
		return self::contents( 'css/fmc-app.css' );
	}
}
}








namespace Fmc\PublicFront;

use Fmc\Meta\ActionMetaKeys as A;
use Fmc\Meta\DesignMetaKeys as D;
use Fmc\Meta\IncidentMetaKeys as I;
use Fmc\Meta\SpeakerMetaKeys as S;
use Fmc\PostType\PostTypes;






















if ( ! class_exists( 'Fmc\PublicFront\Fields', false ) ) {
final class Fields {







	public static function sections( string $type ): array {
		$builders = array(
			PostTypes::DESIGN   => 'design',
			PostTypes::ACTION   => 'action',
			PostTypes::SPEAKER  => 'speaker',
			PostTypes::INCIDENT => 'incident',
		);
		if ( ! isset( $builders[ $type ] ) ) {
			return array();
		}
		$sections = call_user_func( array( self::class, $builders[ $type ] ) );
		$rules    = self::rules()[ $type ] ?? array();
		foreach ( $sections as &$section ) {
			foreach ( $section['fields'] as $key => &$field ) {
				$field = array_merge( $field, $rules[ $key ] ?? array() );
			}
		}
		return $sections;
	}






	public static function rules(): array {
		$onsite = array( 'onsite', 'blended' );
		$online = array( 'online', 'blended' );


		$rich = array( 'w' => 'rich' );
		return array(
			PostTypes::DESIGN   => array(
				'post_title'    => array( 'unique' => true ),
				'post_content'  => $rich,
				D::AUDIENCE     => $rich,
				D::OBJECTIVES   => $rich,
				D::CONTENTS     => $rich,
				D::METHODOLOGY  => $rich,
				D::PRACTICE     => $rich,
				D::TIMING       => $rich,
				D::NOTES        => $rich,


				D::HOURS_ONSITE => array(
					'max'  => 200,
					'req'  => true,
					'show' => array( D::MODALITY => $onsite ),
				),
				D::HOURS_ONLINE => array(
					'max'  => 200,
					'req'  => true,
					'show' => array( D::MODALITY => $online ),
				),
			),
			PostTypes::ACTION   => array(
				A::FILE_NUMBER      => array( 'unique' => true ),
				A::TRAINING_FILE    => array( 'show' => array( A::TRAINING_PLANS => array( 'plan', 'seminar' ) ) ),


				'tax:fmc_programme' => array( 'show' => array( A::FUNDED_BY => array( A::PROGRAMME_FUNDER ) ) ),
				A::NOTES            => $rich,
				A::SPEAKERS         => array( 'add' => PostTypes::SPEAKER ),
			),
			PostTypes::SPEAKER  => array(
				S::ID_NUMBER   => array( 'unique' => true ),


				S::RECOMMENDED => array( 'active' => true ),
			),
			PostTypes::INCIDENT => array(

				I::NEW_START => array( 'show' => array( I::REQUEST => array( 'postpone' ) ) ),
				I::NEW_END   => array( 'show' => array( I::REQUEST => array( 'postpone' ) ) ),
			),
		);
	}







	public static function all( string $type ): array {
		$out = array();
		foreach ( self::sections( $type ) as $section ) {
			$out += $section['fields'];
		}
		return $out;
	}






	private static function design(): array {
		return array(
			array(
				'title'  => 'Datos generales',
				'help'   => 'El código se asigna solo y no cambia. Para guardar un borrador basta con el título; el resto se pide al marcarlo como finalizado.',
				'fields' => array(
					'post_title'    => array(
						'label' => 'Título',
						'w'     => 'text',
						'req'   => true,
						'help'  => 'Tal como se verá en el catálogo. Empiece por «Curso:» o «APU:» si es lo habitual.',
					),
					D::CODE         => array(
						'label' => 'Código',
						'w'     => 'text',
						'auto'  => true,
						'col'   => 4,
						'help'  => 'Se asigna solo la primera vez que se guarda.',
					),
					D::TYPE         => array(
						'label'   => 'Tipo de formación',
						'w'       => 'select',
						'choices' => D::TYPES,
						'col'     => 4,
						'req'     => true,
					),
					D::MODALITY     => array(
						'label'   => 'Modalidad',
						'w'       => 'select',
						'choices' => D::MODALITIES,
						'col'     => 4,
						'req'     => true,
					),
					D::HOURS_ONSITE => array(
						'label' => 'Horas presenciales',
						'w'     => 'number',
						'col'   => 4,
					),
					D::HOURS_ONLINE => array(
						'label' => 'Horas en línea',
						'w'     => 'number',
						'col'   => 4,
					),
				),
			),
			array(
				'title'  => 'Clasificación',
				'help'   => 'Sirve para buscar y agrupar los diseños.',
				'fields' => array(
					'tax:fmc_programme' => array(
						'label' => 'Programas',
						'w'     => 'terms',
						'help'  => sprintf( 'Programas o proyectos a los que pertenece este diseño; puede ser más de uno. Solo se pueden elegir los vigentes, pero un diseño conserva los que ya tenía. Mientras un programa esté activo, las acciones de este diseño que asuma «%s» se imputan a ese programa.', A::funders()[ A::PROGRAMME_FUNDER ] ),
					),
					'tax:fmc_topic'     => array(
						'label' => 'Temática',
						'w'     => 'term',
						'col'   => 6,
					),
					D::REPLACES         => array(
						'label' => 'Sustituye a',
						'w'     => 'designs',
						'col'   => 6,
						'help'  => 'Al marcar este diseño como finalizado, los que sustituye pasan a histórico y sus ponentes recomendados pasan a este.',
					),


					D::DIGCOMP_URL      => array(
						'label' => 'Perfil de competencia digital',
						'w'     => 'url',
						'help'  => 'Pulse «Elegir los indicadores en elidd», márquelos y pulse «Guardar». También puede pegar aquí la dirección que da elidd al compartir. La tabla se ve al guardar la ficha.',
					),
				),
			),
			array(
				'title'  => 'Contenido del diseño',
				'help'   => 'La descripción, los destinatarios, los objetivos y los contenidos se publican en el catálogo. El resto es de uso interno.',
				'fields' => array(
					'post_content' => array(
						'label' => 'Descripción',
						'w'     => 'textarea',
						'req'   => true,
					),
					D::AUDIENCE    => array(
						'label' => 'Destinatarios',
						'w'     => 'textarea',
					),
					D::OBJECTIVES  => array(
						'label' => 'Objetivos',
						'w'     => 'textarea',
					),
					D::CONTENTS    => array(
						'label' => 'Contenidos',
						'w'     => 'textarea',
					),
					D::METHODOLOGY => array(
						'label' => 'Metodología',
						'w'     => 'textarea',
					),
					D::PRACTICE    => array(
						'label' => 'Fase práctica',
						'w'     => 'textarea',
					),
					D::TIMING      => array(
						'label' => 'Temporalización',
						'w'     => 'textarea',
					),
					D::NOTES       => array(
						'label' => 'Observaciones',
						'w'     => 'textarea',
					),
					D::AUTHORSHIP  => array(
						'label' => 'Autoría del diseño',
						'w'     => 'text',
					),
				),
			),
			array(
				'title'  => 'Documentos',
				'help'   => 'El diseño, la escaleta y las presentaciones se suben en formato editable; los recursos, en PDF. Cada documento se puede reemplazar o quitar, y los cambios se aplican al guardar.',
				'fields' => array(
					'docs' => array(
						'label' => 'Documentos',
						'w'     => 'docs',
					),
				),
			),
		);
	}






	private static function action(): array {
		$funders = A::funders();
		$lines   = A::strategic_lines();
		$out     = array(
			array(
				'title'  => 'La acción',
				'help'   => 'El título, la modalidad y las horas son siempre los del diseño.',
				'fields' => array(




					A::INTERNAL_REF    => array(
						'label' => 'Expediente interno',
						'w'     => 'text',
						'auto'  => true,
						'col'   => 6,
						'help'  => 'Se genera solo la primera vez que se guarda la acción y no cambia. Es el que se da al servicio de perfeccionamiento para que la localice.',
					),
					A::FILE_NUMBER     => array(
						'label' => 'Expediente de perfeccionamiento',
						'w'     => 'text',
						'col'   => 6,
						'help'  => 'El número que le da el servicio de perfeccionamiento en su sistema de gestión. Al rellenarlo, la acción pasa a «Completada».',
					),


					A::DESIGN_ID       => array(
						'label'     => 'Diseño',
						'w'         => 'design',
						'req'       => true,
						'help'      => 'Solo se pueden elegir diseños finalizados. La acción toma el título del diseño.',


						'refreshes' => array( A::SPEAKERS ),
						'arg'       => Screen::ARG_DESIGN,
					),




					A::ADVISER         => array(
						'label' => 'Asesoría responsable',
						'w'     => 'adviser',
						'col'   => 6,
						'sets'  => 'tax:fmc_scope',
					),
					'tax:fmc_scope'    => array(
						'label'     => 'Ámbito que la gestiona',
						'w'         => 'term',
						'col'       => 6,
						'req'       => true,
						'refreshes' => array( A::VENUE_CODE, A::SPEAKERS ),
						'arg'       => Screen::ARG_SCOPE,
					),

					A::VENUE_CODE      => array(
						'label'     => 'Centro donde se imparte',
						'w'         => 'centre',
						'col'       => 8,
						'refreshes' => array( A::SPEAKERS ),
						'arg'       => Screen::ARG_VENUE,
					),
					A::VIDEOCONFERENCE => array(
						'label'     => 'Por videoconferencia',
						'w'         => 'checkbox',
						'col'       => 4,
						'refreshes' => array( A::SPEAKERS ),
						'arg'       => Screen::ARG_VIDEO,
					),
					A::SPEAKERS        => array(
						'label' => 'Ponentes',
						'w'     => 'speakers',
						'help'  => 'Escriba para buscar y añadir; la «×» quita a cada uno. El orden ayuda a repartir: primero, con «★», quien está recomendado para el diseño elegido; después, quien vive en la isla donde se imparte y quien puede desplazarse desde otra isla cercana, y, a igualdad, quien menos horas lleva este curso en el programa del diseño. Detrás, quien no llega a esa isla; en gris y al final, quien no está disponible. Se puede elegir a cualquiera. La isla es la del centro donde se imparte o, sin centro, la del ámbito; por videoconferencia no cuenta. El bocadillo indica que tiene observaciones.',
					),
				),
			),
			array(
				'title'  => 'Financiación',

				'help'   => sprintf( 'Indique quién asume el coste. El programa solo se pide si la asume «%s».', $funders[ A::PROGRAMME_FUNDER ] ),
				'fields' => array(
					A::FUNDED_BY        => array(
						'label'   => 'Asumida por',
						'w'       => 'select',
						'choices' => $funders,
						'col'     => 6,
					),
					'tax:fmc_programme' => array(
						'label' => 'Con cargo al programa',
						'w'     => 'terms',
						'col'   => 6,
						'help'  => sprintf( 'Solo salen los programas vigentes. Si la asume «%1$s», no hace falta elegirlo: al guardar se pone el programa vigente de su diseño y, si el diseño no está en ninguno, la acción pasa a «%2$s».', $funders[ A::PROGRAMME_FUNDER ], $funders[ A::FALLBACK_FUNDER ] ),
					),



					A::STRATEGIC_LINE   => array(
						'label'   => 'Línea estratégica',
						'w'       => 'select',
						'choices' => $lines,
						'closed'  => true,
						'col'     => 6,
					),



					A::TRAINING_PLANS   => array(
						'label'   => 'Planes de formación de los centros',
						'w'       => 'radio',
						'choices' => array( '' => 'No está incluida en ninguno' ) + A::TRAINING_PLAN_KINDS,
					),
					A::TRAINING_FILE    => array(
						'label' => 'Expediente del plan o del seminario',
						'w'     => 'text',
						'col'   => 6,
						'help'  => 'Número de expediente del plan de formación del centro o del seminario en el que se incluye esta acción. Déjelo en blanco si todavía no lo tiene.',
					),
				),
			),




			array(
				'title'  => 'Fechas y horas',
				'help'   => 'El curso escolar se calcula a partir de la fecha de inicio. La matrícula (plazos, enlace y listas) se lleva en el sistema de gestión del servicio de perfeccionamiento.',


				'fields' => array(
					A::START    => array(
						'label' => 'Fecha de inicio',
						'w'     => 'date',
						'col'   => 6,
						'req'   => true,
					),
					A::END      => array(
						'label' => 'Fecha de fin',
						'w'     => 'date',
						'col'   => 6,
					),



					A::SESSIONS => array(
						'label' => 'Sesiones',
						'w'     => 'sessions',
						'help'  => 'Día y horario de cada sesión, dentro de las fechas de inicio y de fin. Cada sesión aparece en su día en el calendario.',
					),
					A::SCHEDULE => array(
						'label' => 'Días y horas (texto anterior)',
						'w'     => 'legacy',
						'help'  => 'Lo que se escribió a mano cuando aún no había sesiones. Se conserva tal cual y no se puede cambiar.',
					),
				),
			),




			array(
				'title'  => 'Observaciones',

				'help'   => 'La situación se calcula sola: «Impartiéndose» durante sus fechas y «Realizada» cuando pasan. Una incidencia puede aplazarla o cancelarla.',
				'fields' => array(
					A::NOTES => array(
						'label' => 'Observaciones',
						'w'     => 'textarea',
					),
				),
			),
		);

		if ( array() === $lines ) {
			unset( $out[1]['fields'][ A::STRATEGIC_LINE ] );
		}
		return $out;
	}






	private static function speaker(): array {
		return array(
			array(
				'title'  => 'Datos personales',
				'help'   => 'Los ve quien gestiona acciones formativas. Cada asesoría puede editar las fichas que ha dado de alta.',
				'fields' => array(
					S::FIRST_NAME  => array(
						'label' => 'Nombre',
						'w'     => 'text',
						'col'   => 6,
						'req'   => true,
					),
					S::LAST_NAME   => array(
						'label' => 'Apellidos',
						'w'     => 'text',
						'col'   => 6,
						'req'   => true,
					),


					S::ID_NUMBER   => array(
						'label' => 'Documento de identidad',
						'w'     => 'text',
						'col'   => 4,
						'req'   => true,
					),
					S::PHONE       => array(
						'label' => 'Teléfono',
						'w'     => 'text',
						'col'   => 4,
					),
					'tax:fmc_zone' => array(
						'label' => 'Isla o zona',
						'w'     => 'term',
						'col'   => 4,
					),
					S::EMAIL       => array(
						'label' => 'Correo electrónico',
						'w'     => 'email',
						'col'   => 6,
						'req'   => true,
					),
					S::EMAIL_ALT   => array(
						'label' => 'Correo alternativo',
						'w'     => 'email',
						'col'   => 6,
					),
					S::PROFESSION  => array(
						'label'   => 'Cargo',
						'w'       => 'select',
						'choices' => S::PROFESSIONS,
						'col'     => 6,
					),
					S::WEBSITE     => array(
						'label' => 'Sitio web',
						'w'     => 'url',
						'col'   => 6,
					),
					S::ADDRESS     => array(
						'label' => 'Dirección',
						'w'     => 'textarea',
					),
				),
			),
			array(
				'title'  => 'Disponibilidad',
				'help'   => '',
				'fields' => array(
					S::UNAVAILABLE => array(
						'label' => 'No disponible',
						'w'     => 'checkbox',
						'col'   => 6,
						'help'  => 'Se puede seguir eligiendo para una acción, pero aparece en gris y con un aviso. Explique el motivo en las observaciones.',
					),
					S::TRAVELS     => array(
						'label' => 'Puede desplazarse a otra isla',
						'w'     => 'checkbox',
						'col'   => 6,
						'help'  => 'Al elegir ponentes para una acción en otra isla, sale detrás de quien vive en ella.',
					),
					S::MENTOR      => array(
						'label' => 'Mentoría',
						'w'     => 'checkbox',
						'col'   => 6,
						'help'  => 'Forma parte del equipo de mentoría. Solo lo marca la coordinación.',
					),
					S::RECOMMENDED => array(
						'label' => 'Recomendado para los diseños',
						'w'     => 'designs',
						'help'  => 'Escriba para buscar y añadir; la «×» quita cada uno. Solo se pueden elegir diseños finalizados.',
					),
					S::NOTES       => array(
						'label' => 'Observaciones',
						'w'     => 'textarea',
						'help'  => 'Se ven en un bocadillo junto al nombre, en el listado y al elegir ponentes para una acción.',
					),
				),
			),
		);
	}






	private static function incident(): array {
		return array(
			array(
				'title'  => 'La incidencia',

				'help'   => 'La incidencia deja constancia de un cambio en la acción y no necesita aprobación. Una vez enviada no se puede modificar; si hay que corregirla, abra otra. Al enviarla, una cancelación deja la acción cancelada y un cambio de fechas la pasa a las fechas nuevas.',
				'fields' => array(
					I::REQUEST   => array(
						'label'   => 'Tipo de incidencia',
						'w'       => 'radio',
						'choices' => I::KINDS,
						'req'     => true,
					),
					I::NEW_START => array(
						'label' => 'Nueva fecha de inicio',
						'w'     => 'date',
						'col'   => 6,
						'help'  => 'Si todavía no se sabe, déjela en blanco y la acción quedará aplazada. Si la indica, las sesiones se desplazan los mismos días; las que no quepan en las fechas nuevas se quitan.',
					),
					I::NEW_END   => array(
						'label' => 'Nueva fecha de fin',
						'w'     => 'date',
						'col'   => 6,
						'help'  => 'Si la deja en blanco, la acción conserva su duración.',
					),
					I::REASON    => array(
						'label' => 'Justificación',
						'w'     => 'textarea',
						'req'   => true,
					),
				),
			),
		);
	}
}
}








namespace Fmc\PublicFront;









if ( ! class_exists( 'Fmc\PublicFront\DocumentStore', false ) ) {
final class DocumentStore {




	public const DIR = 'fmc-private';




	public const MODE_CLOSED = 0200;




	private const MODE_OPEN = 0400;






	public static function root(): string {
		return wp_normalize_path( (string) wp_upload_dir( null, false )['basedir'] ) . '/' . self::DIR;
	}







	public static function is_private( string $path ): bool {
		$dir = realpath( dirname( $path ) );
		return false !== $dir && 0 === strpos( wp_normalize_path( $dir ) . '/', self::root() . '/' );
	}










	public static function prepare(): bool {
		$root = self::root();
		if ( ! wp_mkdir_p( $root ) ) {
			return false;
		}
		$guards = array(
			'.htaccess' => "# Los documentos de los diseños los sirve el aplicativo (ADR-0025).\n<IfModule mod_authz_core.c>\n\tRequire all denied\n</IfModule>\n<IfModule !mod_authz_core.c>\n\tDeny from all\n</IfModule>\n",
			'index.php' => "<?php\n// Silence is golden.\n",
		);
		foreach ( $guards as $name => $contents ) {
			if ( ! file_exists( $root . '/' . $name ) ) {
				file_put_contents( $root . '/' . $name, $contents ); 
			}
		}
		return true;
	}







	public static function close( string $path ): bool {

		$done = '' !== $path && chmod( $path, self::MODE_CLOSED );
		clearstatcache( true, $path );
		return $done;
	}











	public static function protect( int $attachment_id ): string {
		$path = self::file_of( $attachment_id );
		if ( '' === $path ) {
			return 'El documento ' . $attachment_id . ' no tiene fichero.';
		}
		if ( self::is_private( $path ) ) {
			return self::closed( $attachment_id, $path );
		}
		$source = self::source_of( $attachment_id, $path );
		$target = self::move( $source );
		if ( '' === $target ) {
			return 'No se ha podido mover el documento ' . $attachment_id . '.';
		}

		add_post_meta( $attachment_id, Documents::NAME_META, wp_basename( $path ), true );
		self::drop_copies( $attachment_id, $path, $source, $target );
		return self::closed( $attachment_id, $target );
	}








	private static function source_of( int $attachment_id, string $path ): string {
		$original = (string) wp_get_original_image_path( $attachment_id );
		return is_file( $original ) ? $original : $path;
	}







	private static function file_of( int $attachment_id ): string {
		$path = (string) get_attached_file( $attachment_id );
		$kind = (string) get_post_meta( $attachment_id, Documents::KIND_META, true );
		return '' !== $kind && is_file( $path ) ? $path : '';
	}








	private static function closed( int $attachment_id, string $path ): string {
		return self::close( $path ) ? '' : 'No se ha podido cerrar el documento ' . $attachment_id . '.';
	}







	private static function move( string $source ): string {
		$hex    = bin2hex( random_bytes( 16 ) );
		$target = self::root() . '/' . substr( $hex, 0, 2 ) . '/' . $hex . '.' . strtolower( pathinfo( $source, PATHINFO_EXTENSION ) );

		$moved = self::prepare() && wp_mkdir_p( dirname( $target ) ) && rename( $source, $target );
		return $moved ? $target : '';
	}










	public static function read( int $attachment_id ): ?string {
		$handle = self::open( $attachment_id );
		if ( null === $handle ) {
			return null;
		}
		$bytes = stream_get_contents( $handle );
		fclose( $handle ); 
		return false === $bytes ? null : $bytes;
	}















	public static function open( int $attachment_id ) {
		$path = (string) get_attached_file( $attachment_id );
		if ( '' === $path || ! file_exists( $path ) ) {
			return null;
		}
		if ( ! self::is_private( $path ) ) {
			$handle = fopen( $path, 'rb' ); 
			return false === $handle ? null : $handle;
		}


		$lock = fopen( self::root() . '/.lock', 'c' ); 
		if ( false === $lock ) {
			return null;
		}
		$try = 0;
		while ( ! flock( $lock, LOCK_EX | LOCK_NB ) ) {
			if ( ++$try > 50 ) {
				fclose( $lock ); 
				return null;
			}
			usleep( 100000 );
		}
		$handle = false;
		try {

			chmod( $path, self::MODE_OPEN );
			clearstatcache( true, $path );
			$handle = fopen( $path, 'rb' ); 
		} finally {
			if ( ! self::close( $path ) ) {

				error_log( 'fmc: no se ha podido volver a cerrar el documento ' . $attachment_id );
			}
			flock( $lock, LOCK_UN );
			fclose( $lock ); 
		}
		return false === $handle ? null : $handle;
	}













	private static function drop_copies( int $attachment_id, string $path, string $source, string $target ): void {
		update_attached_file( $attachment_id, $target );
		$meta = wp_get_attachment_metadata( $attachment_id );
		if ( ! is_array( $meta ) ) {
			return;
		}
		foreach ( (array) ( $meta['sizes'] ?? array() ) as $size ) {
			wp_delete_file( dirname( $path ) . '/' . $size['file'] );
		}
		if ( $source !== $path ) {
			wp_delete_file( $path );
		}
		$meta['sizes'] = array();
		$meta['file']  = _wp_relative_upload_path( $target );
		unset( $meta['original_image'] );
		wp_update_attachment_metadata( $attachment_id, $meta );
	}
}
}








namespace Fmc\PublicFront;

use Fmc\PostType\PostTypes;




















if ( ! class_exists( 'Fmc\PublicFront\Documents', false ) ) {
final class Documents {




	public const KIND_META = '_fmc_kind';




	public const NAME_META = '_fmc_name';




	public const ARG = 'fmc_documento';




	public const PUBLIC_KINDS = array( 'design' );








	public const SHOWN_KINDS = array( 'image' );









	public const REVALIDATED_KINDS = array( 'image' );






	public static function register(): void {
		add_filter( 'wp_get_attachment_url', array( self::class, 'attachment_url' ), 10, 2 );
	}







	public static function url( int $attachment_id ): string {
		return add_query_arg( self::ARG, $attachment_id, home_url( '/' ) );
	}











	public static function attachment_url( $url, $attachment_id ) {
		return '' === (string) get_post_meta( (int) $attachment_id, self::KIND_META, true ) ? $url : self::url( (int) $attachment_id );
	}







	public static function name( int $attachment_id ): string {
		$name = (string) get_post_meta( $attachment_id, self::NAME_META, true );
		return '' !== $name ? $name : basename( (string) get_attached_file( $attachment_id ) );
	}









	public static function kinds(): array {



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







	public static function can_manage( int $post_id ): bool {
		return current_user_can( 'upload_files' ) && current_user_can( 'edit_post', $post_id );
	}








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







	public static function formats( array $mimes ): string {
		$ext  = array_map( 'strtoupper', explode( '|', implode( '|', array_keys( $mimes ) ) ) );
		$last = (string) array_pop( $ext );
		if ( ! $ext ) {
			return $last;
		}

		return implode( ', ', $ext ) . ( 0 === strpos( $last, 'O' ) ? ' u ' : ' o ' ) . $last;
	}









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







	private static function format( int $attachment_id ): string {
		$mime = (string) get_post_mime_type( $attachment_id );

		return 'application/msword' === $mime ? 'application/vnd.openxmlformats-officedocument.wordprocessingml.document' : $mime;
	}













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

			wp_delete_attachment( (int) $id, true );
			return '«' . $original . '»: no se ha podido proteger el fichero.';
		}
		return (int) $id;
	}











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








	private static function cache_headers( int $attachment_id, string $etag ): array {
		if ( '' === $etag || ! self::revalidated( $attachment_id ) ) {
			return array( 'Cache-Control: private, no-store' );
		}



		if ( 'public' === self::verdict( $attachment_id ) ) {
			return array( 'Cache-Control: public, max-age=' . HOUR_IN_SECONDS, 'ETag: ' . $etag );
		}
		return array( 'Cache-Control: private, no-cache', 'ETag: ' . $etag );
	}







	private static function revalidated( int $attachment_id ): bool {
		return in_array( (string) get_post_meta( $attachment_id, self::KIND_META, true ), self::REVALIDATED_KINDS, true );
	}













	public static function answer( int $attachment_id, string $if_none_match = '' ): array {
		$verdict = self::verdict( $attachment_id );
		if ( 'login' === $verdict ) {
			return array( 'redirect' => wp_login_url( self::url( $attachment_id ) ) );
		}
		$file = 'denied' === $verdict ? null : DocumentStore::open( $attachment_id );
		if ( null !== $file ) {

			$etag = self::revalidated( $attachment_id ) ? '"' . self::digest( $file ) . '"' : '';
			if ( '' !== $etag && in_array( $etag, array_map( 'trim', explode( ',', $if_none_match ) ), true ) ) {
				fclose( $file ); 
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

		foreach ( array_filter( wp_get_nocache_headers() ) as $name => $value ) {
			$nocache[] = $name . ': ' . $value;
		}
		return array(
			'status'  => 'denied' === $verdict ? 404 : 503,
			'headers' => array_merge( $nocache, array( 'Content-Type: text/plain; charset=utf-8', 'X-Content-Type-Options: nosniff' ) ),
			'body'    => 'denied' === $verdict ? 'Este documento no existe o no tiene permiso para verlo.' : 'No se ha podido leer el documento. Inténtelo de nuevo dentro de un momento.',
		);
	}






	public static function serve(): void {
		$answer = self::answer( absint( Lists::arg( self::ARG ) ), isset( $_SERVER['HTTP_IF_NONE_MATCH'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_IF_NONE_MATCH'] ) ) : '' );
		if ( isset( $answer['redirect'] ) ) {
			Screen::leave( $answer['redirect'] );
			return;
		}
		self::emit( $answer );
		exit;
	}










	public static function emit( array $answer, int $keep = 0 ): void {
		status_header( $answer['status'] );

		foreach ( headers_sent() ? array() : $answer['headers'] as $line ) {
			header( $line );
		}
		if ( ! isset( $answer['file'] ) ) {
			echo $answer['body']; 
			return;
		}

		while ( ob_get_level() > $keep ) {
			ob_end_clean();
		}
		fpassthru( $answer['file'] );
		fclose( $answer['file'] ); 
	}







	private static function digest( $file ): string {
		$hash = hash_init( 'md5' );
		hash_update_stream( $hash, $file );
		rewind( $file );
		return hash_final( $hash );
	}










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
}








namespace Fmc\PublicFront;

use Fmc\Centre\CentreCatalogue;
use Fmc\Domain\SchoolYear;
use Fmc\Meta\ActionMetaKeys as A;
use Fmc\Meta\DesignMetaKeys as D;
use Fmc\Meta\SpeakerMetaKeys as S;
use Fmc\PostType\PostTypes;
use Fmc\Taxonomy\Taxonomies;









if ( ! class_exists( 'Fmc\PublicFront\Speakers', false ) ) {
final class Speakers {










	private static function actions(): array {
		static $cache = array();
		$changed      = wp_cache_get_last_changed( 'posts' );
		if ( isset( $cache[ $changed ] ) ) {
			return $cache[ $changed ];
		}
		global $wpdb;
		$keys = array(
			'speakers'  => A::SPEAKERS,
			'file'      => A::FILE_NUMBER,
			'start'     => A::START,
			'onsite'    => A::HOURS_ONSITE,
			'online'    => A::HOURS_ONLINE,
			'replicas'  => A::REPLICAS,
			'situation' => A::SITUATION,
		);
		$join = '';
		foreach ( $keys as $alias => $key ) {
			$join .= $wpdb->prepare( " LEFT JOIN $wpdb->postmeta AS m_$alias ON ( m_$alias.post_id = p.ID AND m_$alias.meta_key = %s )", $key ); 
		}
		$cols = implode( ', ', array_map( static fn( $alias ) => "m_$alias.meta_value AS $alias", array_keys( $keys ) ) );

		$found = $wpdb->get_results( $wpdb->prepare( "SELECT p.ID AS id, p.post_title AS title, $cols FROM $wpdb->posts p $join WHERE p.post_type = %s AND p.post_status = 'publish' AND m_speakers.meta_value IS NOT NULL", PostTypes::ACTION ), ARRAY_A );

		$rows = array();
		foreach ( (array) $found as $r ) {

			if ( 'cancelled' === $r['situation'] ) {
				continue;
			}
			$rows[] = array(
				'id'       => (int) $r['id'],
				'title'    => (string) $r['title'],
				'text'     => self::fold( (string) $r['title'] ),
				'file'     => (string) $r['file'],
				'start'    => (string) $r['start'],
				'hours'    => ( (float) $r['onsite'] + (float) $r['online'] ) * max( 1, (int) $r['replicas'] ),
				'speakers' => array_map( 'intval', (array) maybe_unserialize( $r['speakers'] ) ),
			);
		}
		$cache = array( $changed => $rows );
		return $rows;
	}







	public static function fold( string $text ): string {
		return mb_strtolower( remove_accents( $text ) );
	}









	public static function stats( string $given = '', string $file = '', string $from = '' ): array {
		$out = array();
		foreach ( self::matching( $given, $file, $from ) as $row ) {
			foreach ( array_unique( $row['speakers'] ) as $id ) {
				$out[ $id ]['actions'] = ( $out[ $id ]['actions'] ?? 0 ) + 1;
				$out[ $id ]['hours']   = ( $out[ $id ]['hours'] ?? 0.0 ) + $row['hours'];
			}
		}
		return $out;
	}












	public static function hours_in( array $programmes, string $year ): array {
		$ids = $programmes ? get_objects_in_term( $programmes, Taxonomies::PROGRAMME ) : array();
		if ( ! is_array( $ids ) || ! $ids ) {
			return array();
		}
		$ids = array_flip( array_map( 'intval', $ids ) );
		$out = array();
		foreach ( self::actions() as $row ) {
			if ( isset( $ids[ $row['id'] ] ) && SchoolYear::of( $row['start'] ) === $year ) {
				foreach ( array_unique( $row['speakers'] ) as $id ) {
					$out[ $id ] = ( $out[ $id ] ?? 0.0 ) + $row['hours'];
				}
			}
		}
		return $out;
	}













	public static function island_of( string $venue, int $scope, bool $video ): string {
		if ( $video ) {
			return '';
		}
		$centre = '' !== $venue ? CentreCatalogue::find( $venue ) : null;
		if ( ! $centre && $scope ) {
			$term   = get_term( $scope, Taxonomies::SCOPE );
			$centre = $term instanceof \WP_Term ? CentreCatalogue::find_by_name( $term->name ) : null;
		}
		return (string) ( $centre['island'] ?? '' );
	}

















	public static function reach( string $where, string $home, bool $travels ): int {
		$where = self::fold( trim( $where ) );
		if ( '' === $where || self::fold( trim( $home ) ) === $where ) {
			return 1;
		}
		if ( ! $travels ) {
			return 0;
		}
		$near = array();
		foreach ( (array) apply_filters( 'fmc_zone_near', array() ) as $island => $list ) {
			$near[ self::fold( trim( (string) $island ) ) ] = array_map( static fn( $one ) => self::fold( trim( (string) $one ) ), (array) $list );
		}
		if ( ! isset( $near[ $where ] ) ) {
			return 2;
		}
		$at = array_search( self::fold( trim( $home ) ), $near[ $where ], true );
		return false === $at ? 0 : $at + 2;
	}












	public static function given( int $speaker, string $given = '', string $file = '', string $from = '' ): array {
		$out = array();
		foreach ( self::matching( $given, $file, $from ) as $row ) {
			if ( in_array( $speaker, $row['speakers'], true ) ) {
				$out[] = array(
					'id'    => $row['id'],
					'title' => $row['title'],
					'start' => $row['start'],
				);
			}
		}
		usort(
			$out,
			static function ( $a, $b ) {
				$order = strcmp( $b['start'], $a['start'] );
				return 0 !== $order ? $order : $b['id'] <=> $a['id'];
			}
		);
		return $out;
	}









	private static function matching( string $given, string $file, string $from ): array {

		static $cache = array();
		$key          = wp_cache_get_last_changed( 'posts' ) . '|' . $given . '|' . $file . '|' . $from;
		if ( isset( $cache[ $key ] ) ) {
			return $cache[ $key ];
		}
		$words = self::words( $given );
		$file  = self::fold( $file );
		$out   = array();
		foreach ( self::actions() as $row ) {
			if ( '' !== $file && 0 !== strpos( self::fold( $row['file'] ), $file ) ) {
				continue;
			}
			if ( '' !== $from && $row['start'] < $from ) {
				continue;
			}
			if ( self::has_words( $row['text'], $words ) ) {
				$out[] = $row;
			}
		}
		$cache[ $key ] = $out;
		return $out;
	}












	public static function recommended_matching( string $given ): array {
		$words = self::words( $given );
		if ( array() === $words ) {
			return array();
		}
		$map     = self::recommended_map();
		$designs = array_values( array_unique( array_merge( array(), ...array_values( $map ) ) ) );
		update_meta_cache( 'post', $designs );
		$titles = array();
		foreach ( $designs as $design ) {
			if ( current_user_can( 'read_post', $design ) ) {

				$titles[ $design ] = self::fold( get_post_field( 'post_title', $design, 'raw' ) . ' ' . get_post_meta( $design, D::CODE, true ) );
			}
		}
		$out = array();
		foreach ( $map as $speaker => $chain ) {
			foreach ( array_intersect( $chain, array_keys( $titles ) ) as $design ) {
				if ( self::has_words( $titles[ $design ], $words ) ) {
					$out[] = (int) $speaker;
					break;
				}
			}
		}
		return $out;
	}







	private static function words( string $text ): array {
		return array_values( array_filter( explode( ' ', self::fold( $text ) ), 'strlen' ) );
	}








	private static function has_words( string $text, array $words ): bool {
		foreach ( $words as $word ) {
			if ( false === strpos( $text, $word ) ) {
				return false;
			}
		}
		return true;
	}







	public static function lineage( int $design ): array {
		$seen = array();
		$todo = array( $design );
		while ( $todo ) {
			$id = (int) array_shift( $todo );
			if ( $id <= 0 || isset( $seen[ $id ] ) ) {
				continue;
			}
			$seen[ $id ] = true;
			$todo        = array_merge( $todo, array_map( 'intval', (array) get_post_meta( $id, D::REPLACES, true ) ) );
		}
		return array_keys( $seen );
	}







	public static function recommended_for( int $design ): array {
		if ( $design <= 0 ) {
			return array();
		}
		return array_keys( array_filter( self::recommended_map(), static fn( $designs ) => in_array( $design, $designs, true ) ) );
	}












	public static function recommended_map(): array {

		$successors = array();
		foreach ( self::with_meta( PostTypes::DESIGN, D::REPLACES, 'any' ) as $id ) {
			foreach ( array_map( 'intval', (array) get_post_meta( $id, D::REPLACES, true ) ) as $old ) {
				$successors[ $old ][] = $id;
			}
		}
		$out = array();
		foreach ( self::with_meta( PostTypes::SPEAKER, S::RECOMMENDED, 'publish' ) as $speaker ) {
			$seen = array();
			$todo = array_map( 'intval', (array) get_post_meta( $speaker, S::RECOMMENDED, true ) );
			while ( $todo ) {
				$id = (int) array_shift( $todo );
				if ( $id <= 0 || isset( $seen[ $id ] ) ) {
					continue;
				}
				$seen[ $id ] = true;
				$todo        = array_merge( $todo, $successors[ $id ] ?? array() );
			}
			if ( $seen ) {
				$out[ $speaker ] = array_keys( $seen );
			}
		}
		return $out;
	}









	private static function with_meta( string $type, string $key, $status ): array {
		return array_map(
			'intval',
			get_posts(
				array(
					'post_type'      => $type,
					'post_status'    => $status,
					'posts_per_page' => -1,
					'fields'         => 'ids',
					'no_found_rows'  => true,
					'meta_key'       => $key, 
				)
			)
		);
	}
}
}








namespace Fmc\PublicFront;

use Fmc\Centre\CentreCatalogue;
use Fmc\Domain\SchoolYear;
use Fmc\Domain\Sessions;
use Fmc\Domain\Situation;
use Fmc\Meta\ActionMetaKeys as A;
use Fmc\Meta\DesignMetaKeys as D;
use Fmc\Meta\IncidentMetaKeys as I;
use Fmc\Meta\SpeakerMetaKeys as S;
use Fmc\PostType\PostTypes;
use Fmc\Taxonomy\Taxonomies;
use Fmc\User\Advisers;







if ( ! class_exists( 'Fmc\PublicFront\Lists', false ) ) {
final class Lists {

	public const PER_PAGE = 50;




	public const SUBTITLE_DESIGN_READER = 'Los diseños finalizados, con su ficha y sus documentos.';




	public const SITUATION_COLOURS = array(
		'running'   => 'primary',
		'done'      => 'success',
		'postponed' => 'warning',
		'cancelled' => 'danger',
	);







	public const DESIGN_STATUSES = array(
		'draft'             => array( 'Borrador', 'light border' ),
		'publish'           => array( 'Finalizado', 'success' ),
		PostTypes::ARCHIVED => array( 'Histórico', 'dark' ),
	);







	public const DESIGN_CURRENT = array( 'draft', 'pending', 'publish' );




	public const DESIGN_DRAFTS = array( 'draft', 'pending' );









	private const LEADING = array( 'Código', 'Expediente interno', 'Expediente de perfeccionamiento', 'Fechas' );




	public const SEARCH_BUTTON = '<button class="btn btn-outline-dark" type="submit" title="Buscar" aria-label="Buscar"><i class="bi bi-search" aria-hidden="true"></i></button>';




	public const ADD_LABELS = array(
		PostTypes::ACTION  => 'Agendar acción formativa',
		PostTypes::DESIGN  => 'Añadir diseño',
		PostTypes::SPEAKER => 'Añadir ponente',
	);




	public const GIVEN_MENU = 15;






	public static function register(): void {
		add_filter( 'posts_where', array( self::class, 'where' ), 10, 2 );
		add_filter( 'posts_clauses', array( self::class, 'order_by_meta' ), 10, 2 );
	}















	public static function order_by_meta( $clauses, $query ) {
		$order = $query instanceof \WP_Query ? $query->get( 'fmc_order_meta' ) : null;
		if ( ! is_array( $order ) || count( $order ) < 2 ) {
			return $clauses;
		}
		global $wpdb;
		$dir = 'asc' === $order[1] ? 'ASC' : 'DESC';


		$mode               = $order[2] ?? '';
		$length             = in_array( $mode, array( true, 'code' ), true ) ? "LENGTH( fmc_sort.meta_value ) $dir, " : '';
		$clauses['join']   .= $wpdb->prepare( " LEFT JOIN $wpdb->postmeta AS fmc_sort ON ( fmc_sort.post_id = $wpdb->posts.ID AND fmc_sort.meta_key = %s )", (string) $order[0] );
		$clauses['orderby'] = "( fmc_sort.meta_value IS NULL OR fmc_sort.meta_value = '' ) ASC, $length fmc_sort.meta_value $dir, $wpdb->posts.ID $dir";

		if ( 'sum' === $mode && ! empty( $order[3] ) ) {
			$clauses['join']   .= $wpdb->prepare( " LEFT JOIN $wpdb->postmeta AS fmc_sort2 ON ( fmc_sort2.post_id = $wpdb->posts.ID AND fmc_sort2.meta_key = %s )", (string) $order[3] );
			$clauses['orderby'] = "( COALESCE( fmc_sort.meta_value, '' ) = '' AND COALESCE( fmc_sort2.meta_value, '' ) = '' ) ASC, ( CAST( COALESCE( NULLIF( fmc_sort.meta_value, '' ), '0' ) AS DECIMAL( 10, 2 ) ) + CAST( COALESCE( NULLIF( fmc_sort2.meta_value, '' ), '0' ) AS DECIMAL( 10, 2 ) ) ) $dir, $wpdb->posts.ID $dir";
		}
		return $clauses;
	}







	public const SORTABLE = array(
		PostTypes::ACTION   => array(
			'Acción formativa' => 'title',
			'Fechas'           => 'start',
		),
		PostTypes::DESIGN   => array(
			'Diseño de acción formativa' => 'title',
			'Código'                     => 'code',
			'Tipo'                       => 'type',
			'Horas'                      => 'hours',
		),
		PostTypes::SPEAKER  => array(
			'Ponente'      => 'name',
			'Isla o zona'  => 'zone',
			'Ha impartido' => 'actions',
		),
		PostTypes::INCIDENT => array( 'Creada' => 'date' ),
	);




	private const DESCENDING = array( 'start', 'date', 'actions', 'hours', 'code' );




	private const COMPARISONS = array( '=', '<', '<=', '>', '>=' );







	private static function sort_of( string $type ): array {
		$own  = array(
			PostTypes::ACTION   => 'start',


			PostTypes::DESIGN   => 'code',
			PostTypes::SPEAKER  => self::speaker_filtered() ? 'actions' : 'name',
			PostTypes::INCIDENT => 'date',
		);
		$keys = array_values( self::SORTABLE[ $type ] ?? array() );
		if ( PostTypes::SPEAKER === $type ) {

			$keys[] = 'hours';
		}
		$key = in_array( self::arg( 'fmc_sort' ), $keys, true ) ? self::arg( 'fmc_sort' ) : ( $own[ $type ] ?? 'title' );
		$dir = self::arg( 'fmc_dir' );
		if ( 'asc' !== $dir && 'desc' !== $dir ) {
			$dir = in_array( $key, self::DESCENDING, true ) ? 'desc' : 'asc';
		}
		return array( $key, $dir );
	}








	private static function sorted( string $type, array $args ): array {
		list( $key, $dir ) = self::sort_of( $type );


		$metas = array(
			PostTypes::ACTION => array( 'start' => array( A::START ) ),
			PostTypes::DESIGN => array(
				'code'  => array( D::CODE, 'code' ),
				'type'  => array( D::TYPE ),
				'hours' => array( D::HOURS_ONSITE, 'sum', D::HOURS_ONLINE ),
			),
		);
		$meta  = $metas[ $type ][ $key ] ?? null;
		if ( $meta ) {
			$args['fmc_order_meta'] = array( $meta[0], $dir, $meta[1] ?? '', $meta[2] ?? '' );
		} elseif ( 'title' === $key || 'date' === $key ) {
			$args['orderby'] = $key;
			$args['order']   = strtoupper( $dir );
		}
		return $args;
	}









	public static function where( $where, $query ) {
		if ( ! $query instanceof \WP_Query ) {
			return $where;
		}
		return $where . self::visible_sql( $query ) . self::text_sql( $query ) . self::situation_sql( $query ) . self::delivery_sql( $query );
	}














	private static function visible_sql( \WP_Query $query ): string {
		global $wpdb;
		$me = get_current_user_id();
		if ( $query->get( 'fmc_own_incidents' ) ) {
			$sql   = $wpdb->prepare(
				" AND ( $wpdb->posts.post_author = %d OR EXISTS ( SELECT 1 FROM $wpdb->postmeta fmc_a WHERE fmc_a.post_id = $wpdb->posts.post_parent AND fmc_a.meta_key = %s AND fmc_a.meta_value = %s )",
				$me,
				A::ADVISER,
				(string) $me
			);
			$scope = Advisers::scope( $me );
			$term  = $scope ? get_term( $scope, Taxonomies::SCOPE ) : null;
			if ( $term instanceof \WP_Term ) {
				$sql .= $wpdb->prepare(
					" OR EXISTS ( SELECT 1 FROM $wpdb->term_relationships fmc_r WHERE fmc_r.object_id = $wpdb->posts.post_parent AND fmc_r.term_taxonomy_id = %d )",
					$term->term_taxonomy_id
				);
			}
			return $sql . ' )';
		}
		if ( ! $query->get( 'fmc_visible' ) ) {
			return '';
		}
		return $wpdb->prepare( " AND ( $wpdb->posts.post_status = 'publish' OR $wpdb->posts.post_author = %d )", $me );
	}











	private static function text_sql( \WP_Query $query ): string {
		if ( '' === (string) $query->get( 'fmc_text' ) ) {
			return '';
		}
		global $wpdb;
		$like = '%' . $wpdb->esc_like( (string) $query->get( 'fmc_text' ) ) . '%';
		$keys = array_map( 'strval', (array) $query->get( 'fmc_text_keys' ) );
		$in   = implode( ', ', array_fill( 0, count( $keys ), '%s' ) );

		return $wpdb->prepare( " AND ( $wpdb->posts.post_title LIKE %s OR EXISTS ( SELECT 1 FROM $wpdb->postmeta fmc_t WHERE fmc_t.post_id = $wpdb->posts.ID AND fmc_t.meta_key IN ( $in ) AND fmc_t.meta_value LIKE %s ) )", array_merge( array( $like ), $keys, array( $like ) ) );
	}









	private static function incidents(): array {
		global $wpdb;

		$rows = $wpdb->get_results( $wpdb->prepare( "SELECT p.post_parent AS action, r.meta_value AS request FROM $wpdb->posts p LEFT JOIN $wpdb->postmeta r ON ( r.post_id = p.ID AND r.meta_key = %s ) WHERE p.post_type = %s AND p.post_status = 'publish' AND p.post_parent > 0 ORDER BY p.post_date ASC, p.ID ASC", I::REQUEST, PostTypes::INCIDENT ), ARRAY_A );
		$out  = array();
		foreach ( (array) $rows as $r ) {
			$action         = (int) $r['action'];
			$out[ $action ] = array(
				'total' => ( $out[ $action ]['total'] ?? 0 ) + 1,
				'last'  => isset( I::KINDS[ (string) $r['request'] ] ) ? (string) $r['request'] : '',
			);
		}
		return $out;
	}







	public static function arg( string $key ): string {

		$set = isset( $_GET[ $key ] );

		$value = $set ? sanitize_text_field( wp_unslash( $_GET[ $key ] ) ) : '';
		if ( 'fmc_year' === $key ) {




			return $set ? $value : SchoolYear::of( gmdate( 'Y-m-d' ) );
		}
		return $value;
	}








	public static function query_args( string $type, bool $with_state = true ): array {
		$args = array(
			'post_type'      => $type,
			'post_status'    => array( 'publish', 'pending', 'draft' ),
			'posts_per_page' => self::PER_PAGE,
			'orderby'        => 'title',
			'order'          => 'ASC',
			's'              => self::arg( 'fmc_s' ),
			'meta_query'     => array(), 
			'tax_query'      => array(), 
		);
		if ( ! current_user_can( 'edit_others_' . $type . 's' ) ) {
			$args['fmc_visible'] = true;
		}

		$meta = static function ( string $key, string $value ) use ( &$args ): void {
			if ( '' !== $value ) {
				$args['meta_query'][] = array(
					'key'   => $key,
					'value' => $value,
				);
			}
		};
		$term = static function ( string $taxonomy, string $slug ) use ( &$args ): void {
			if ( '' !== $slug ) {
				$args['tax_query'][] = array(
					'taxonomy' => $taxonomy,
					'field'    => 'slug',
					'terms'    => $slug,
				);
			}
		};

		switch ( $type ) {
			case PostTypes::ACTION:
				$args = self::action_search( $args );
				$term( 'fmc_scope', self::arg( 'fmc_scope' ) );
				$term( 'fmc_programme', self::arg( 'fmc_programme' ) );
				$meta( A::MODALITY, self::arg( 'fmc_modality' ) );


				if ( isset( A::DELIVERY[ self::arg( 'fmc_status' ) ] ) ) {
					$args['post_status'] = 'draft' === self::arg( 'fmc_status' ) ? 'draft' : 'publish';
					if ( 'draft' !== self::arg( 'fmc_status' ) ) {
						$args['fmc_delivery'] = self::arg( 'fmc_status' );
					}
				}

				$meta( A::ADVISER, absint( self::arg( 'fmc_adviser' ) ) ? (string) absint( self::arg( 'fmc_adviser' ) ) : '' );
				if ( isset( Advisers::KINDS[ self::arg( 'fmc_adviser_kind' ) ] ) ) {
					$of_kind              = Advisers::of_kind( self::arg( 'fmc_adviser_kind' ) );
					$args['meta_query'][] = array(
						'key'     => A::ADVISER,
						'value'   => $of_kind ? $of_kind : array( 0 ),
						'compare' => 'IN',
					);
				}

				if ( isset( D::TYPES[ self::arg( 'fmc_type' ) ] ) ) {
					$designs              = get_posts(
						array(
							'post_type'      => PostTypes::DESIGN,
							'post_status'    => 'any',
							'posts_per_page' => -1,
							'fields'         => 'ids',
							'meta_key'       => D::TYPE, 
							'meta_value'     => self::arg( 'fmc_type' ), 
						)
					);
					$args['meta_query'][] = array(
						'key'     => A::DESIGN_ID,
						'value'   => $designs ? $designs : array( 0 ),
						'compare' => 'IN',
					);
				}

				if ( absint( self::arg( 'fmc_speaker' ) ) ) {
					$args['meta_query'][] = array(
						'key'     => A::SPEAKERS,
						'value'   => 'i:' . absint( self::arg( 'fmc_speaker' ) ) . ';',
						'compare' => 'LIKE',
					);
				}
				foreach ( array(
					'fmc_from' => '>=',
					'fmc_to'   => '<=',
				) as $arg => $compare ) {
					if ( preg_match( '/^\d{4}-\d{2}-\d{2}$/', self::arg( $arg ) ) ) {
						$args['meta_query'][] = array(
							'key'     => A::START,
							'value'   => self::arg( $arg ),
							'compare' => $compare,
						);
					}
				}
				if ( $with_state && isset( A::SITUATIONS[ self::arg( 'fmc_situation' ) ] ) ) {
					$args['fmc_in_situation'] = self::arg( 'fmc_situation' );
				}
				$year = self::arg( 'fmc_year' );
				if ( preg_match( '/^(\d{4})-\d{4}$/', $year, $m ) ) {
					$args['meta_query'][] = array(
						'key'     => A::START,
						'value'   => array( $m[1] . '-09-01', ( (int) $m[1] + 1 ) . '-08-31' ),
						'compare' => 'BETWEEN',
					);
				}
				break;
			case PostTypes::DESIGN:
				$term( 'fmc_programme', self::arg( 'fmc_programme' ) );
				$term( 'fmc_topic', self::arg( 'fmc_topic' ) );
				$meta( D::TYPE, self::arg( 'fmc_type' ) );
				$meta( D::MODALITY, self::arg( 'fmc_modality' ) );


				if ( ! self::writes_designs() ) {
					$args['post_status'] = 'publish';
					unset( $args['fmc_visible'] );
					break;
				}

				$args['post_status'] = self::DESIGN_CURRENT;
				if ( $with_state && isset( self::DESIGN_STATUSES[ self::arg( 'fmc_status' ) ] ) ) {
					$args['post_status'] = 'draft' === self::arg( 'fmc_status' ) ? self::DESIGN_DRAFTS : self::arg( 'fmc_status' );
				}
				break;
			case PostTypes::SPEAKER:
				$args = self::speaker_args( $args, $with_state );
				break;
			case PostTypes::INCIDENT:

				if ( $with_state && isset( I::KINDS[ self::arg( 'fmc_request' ) ] ) ) {
					$args['meta_query'][] = array(
						'key'   => I::REQUEST,
						'value' => self::arg( 'fmc_request' ),
					);
				}


				if ( ! current_user_can( 'read_private_fmc_incidents' ) && ! current_user_can( 'edit_others_fmc_incidents' ) ) {
					unset( $args['fmc_visible'] );
					$args['fmc_own_incidents'] = true;
				}
				break;
		}
		return self::sorted( $type, $args );
	}




















	private static function situation_sql( \WP_Query $query ): string {
		$key = (string) $query->get( 'fmc_in_situation' );
		if ( ! isset( A::SITUATIONS[ $key ] ) ) {
			return '';
		}
		global $wpdb;

		$exists = static function ( string $meta, string $comparison = '', string $value = '', bool $as_date = false ) use ( $wpdb ): string {
			$test = '';
			if ( in_array( $comparison, self::COMPARISONS, true ) ) {
				$column = $as_date ? 'CAST( fmc_e.meta_value AS DATE )' : 'fmc_e.meta_value';

				$test = $wpdb->prepare( " AND $column $comparison %s", $value );
			}

			return "EXISTS ( SELECT 1 FROM $wpdb->postmeta fmc_e WHERE fmc_e.post_id = $wpdb->posts.ID AND fmc_e.meta_key = " . $wpdb->prepare( '%s', $meta ) . $test . ' )';
		};
		if ( in_array( $key, Situation::SET_BY_INCIDENT, true ) ) {
			return ' AND ' . $exists( A::SITUATION, '=', $key );
		}
		$today = current_time( 'Y-m-d' );

		$open = array();
		foreach ( Situation::SET_BY_INCIDENT as $set ) {
			$open[] = 'NOT ' . $exists( A::SITUATION, '=', $set );
		}

		$ends = 'running' === $key
			? array( $exists( A::END, '>=', $today, true ), $exists( A::START, '=', $today, true ) )
			: array( $exists( A::END, '<', $today, true ), $exists( A::START, '<', $today, true ) );
		return ' AND ' . implode( ' AND ', $open )
			. ' AND ' . $exists( A::START, '<=', $today, true )
			. ' AND ( ' . $ends[0] . ' OR ( NOT ' . $exists( A::END ) . ' AND ' . $ends[1] . ' ) )';
	}












	private static function delivery_sql( \WP_Query $query ): string {
		global $wpdb;
		$sql = '';

		if ( $query->get( 'fmc_not_cancelled' ) ) {
			$sql .= $wpdb->prepare( " AND NOT EXISTS ( SELECT 1 FROM $wpdb->postmeta fmc_c WHERE fmc_c.post_id = $wpdb->posts.ID AND fmc_c.meta_key = %s AND fmc_c.meta_value = 'cancelled' )", A::SITUATION );
		}
		$state = (string) $query->get( 'fmc_delivery' );
		if ( 'publish' !== $state && 'completed' !== $state ) {
			return $sql;
		}
		$has = $wpdb->prepare( "EXISTS ( SELECT 1 FROM $wpdb->postmeta fmc_f WHERE fmc_f.post_id = $wpdb->posts.ID AND fmc_f.meta_key = %s AND TRIM( fmc_f.meta_value ) <> '' )", A::FILE_NUMBER );
		return $sql . ' AND ' . ( 'completed' === $state ? '' : 'NOT ' ) . $has;
	}






	private static function writes_designs(): bool {
		return current_user_can( 'edit_others_fmc_designs' );
	}









	private static function speaker_trash(): bool {


		return 'trash' === self::arg( 'fmc_status' ) && current_user_can( 'read_private_fmc_speakers' );
	}








	private static function speaker_args( array $args, bool $with_state ): array {
		if ( '' !== self::arg( 'fmc_zone' ) ) {
			$args['tax_query'][] = array(
				'taxonomy' => Taxonomies::ZONE,
				'field'    => 'slug',
				'terms'    => self::arg( 'fmc_zone' ),
			);
		}
		$args = self::speaker_order( $args );


		$recommended = absint( self::arg( 'fmc_recommended' ) );
		if ( $recommended && PostTypes::DESIGN === get_post_type( $recommended ) && current_user_can( 'read_post', $recommended ) ) {
			$wanted           = Speakers::recommended_for( absint( self::arg( 'fmc_recommended' ) ) );
			$args['post__in'] = array_values( isset( $args['post__in'] ) ? array_intersect( $args['post__in'], $wanted ) : $wanted );
			$args['post__in'] = $args['post__in'] ? $args['post__in'] : array( 0 );
		}
		if ( $with_state && self::speaker_trash() ) {
			$args['post_status'] = 'trash';
		}
		if ( $with_state && '' !== self::arg( 'fmc_available' ) ) {
			$args['meta_query'][] = '1' === self::arg( 'fmc_available' )
				? array(
					'key'     => S::UNAVAILABLE,
					'compare' => 'NOT EXISTS',
				)
				: array(
					'key'   => S::UNAVAILABLE,
					'value' => '1',
				);
		}
		return $args;
	}







	private static function action_search( array $args ): array {

		$args['fmc_text']      = $args['s'];
		$args['fmc_text_keys'] = array( A::FILE_NUMBER, A::INTERNAL_REF );
		$args['s']             = '';

		if ( '' !== self::arg( 'fmc_file' ) ) {
			$args['meta_query'][] = array(
				'key'     => A::FILE_NUMBER,
				'value'   => '^' . preg_quote( self::arg( 'fmc_file' ), '' ),
				'compare' => 'REGEXP',
			);
		}
		if ( '' !== self::arg( 'fmc_incident' ) ) {

			$kind             = self::arg( 'fmc_incident' );
			$with             = array_filter( self::incidents(), static fn( $c ) => ! isset( I::KINDS[ $kind ] ) || $c['last'] === $kind );
			$args['post__in'] = $with ? array_keys( $with ) : array( 0 );
		}
		return $args;
	}











	private static function speaker_order( array $args ): array {
		list( $sort, $dir ) = self::sort_of( PostTypes::SPEAKER );
		$filtered           = self::speaker_filtered();
		if ( 'name' === $sort ) {
			$args['order'] = strtoupper( $dir );
			if ( ! $filtered ) {
				return $args;
			}
		}
		$stats = self::speaker_stats();
		$ids   = $filtered ? self::speaker_matches( $stats ) : get_posts(
			array(
				'post_type'      => PostTypes::SPEAKER,
				'post_status'    => 'publish',
				'posts_per_page' => -1,
				'fields'         => 'ids',
				'no_found_rows'  => true,
			)
		);
		$key   = static function ( int $id ) use ( $stats, $sort ) {
			if ( 'zone' === $sort ) {
				return self::terms( $id, Taxonomies::ZONE );
			}
			return - (float) ( $stats[ $id ][ 'hours' === $sort ? 'hours' : 'actions' ] ?? 0 );
		};

		if ( 'name' !== $sort ) {
			usort(
				$ids,
				static function ( $a, $b ) use ( $key ) {
					$order = $key( (int) $a ) <=> $key( (int) $b );
					return 0 !== $order ? $order : $a <=> $b;
				}
			);

			if ( ( in_array( $sort, self::DESCENDING, true ) ? 'desc' : 'asc' ) !== $dir ) {
				$ids = array_reverse( $ids );
			}
			$args['orderby'] = 'post__in';
		}
		$args['post__in'] = $ids ? array_map( 'intval', $ids ) : array( 0 );
		return $args;
	}












	private static function speaker_matches( array $stats ): array {
		$ids = array_keys( $stats );
		if ( '' !== self::arg( 'fmc_given' ) && '' === self::arg( 'fmc_file' ) . self::arg( 'fmc_from' ) ) {
			$ids = array_values( array_unique( array_merge( $ids, Speakers::recommended_matching( self::arg( 'fmc_given' ) ) ) ) );
		}
		return $ids;
	}






	private static function speaker_filtered(): bool {
		return '' !== self::arg( 'fmc_given' ) . self::arg( 'fmc_file' ) . self::arg( 'fmc_from' );
	}






	private static function speaker_stats(): array {
		return Speakers::stats( self::arg( 'fmc_given' ), self::arg( 'fmc_file' ), self::arg( 'fmc_from' ) );
	}







	private static function total( array $args ): int {
		$args['posts_per_page'] = 1;
		$args['fields']         = 'ids';


		$args['orderby'] = 'none';
		unset( $args['fmc_order_meta'] );
		$q = new \WP_Query( $args );
		return (int) $q->found_posts;
	}







	public static function counters( string $type ): array {
		$base = self::query_args( $type, false );
		$out  = array(
			array(

				'label' => PostTypes::DESIGN === $type && self::writes_designs() ? 'Vigentes' : 'En total',
				'n'     => self::total( $base ),
				'arg'   => '',
				'value' => '',
			),
		);
		$by   = array();
		switch ( $type ) {
			case PostTypes::ACTION:
				foreach ( A::SITUATIONS as $key => $label ) {
					$by[] = array( $label, 'fmc_situation', $key, array( 'fmc_in_situation' => $key ) );
				}


				if ( current_user_can( PostTypes::CAP_SERVICE_FIELDS ) ) {
					$by[] = array(
						'Sin expediente',
						'fmc_status',
						'publish',
						array(
							'post_status'  => 'publish',
							'fmc_delivery' => 'publish',
						),
					);
				}
				break;
			case PostTypes::DESIGN:
				foreach ( self::writes_designs() ? self::DESIGN_STATUSES : array() as $key => $status ) {
					$by[] = array( $status[0], 'fmc_status', $key, array( 'post_status' => 'draft' === $key ? self::DESIGN_DRAFTS : $key ) );
				}
				break;
			case PostTypes::SPEAKER:
				if ( current_user_can( 'edit_others_fmc_speakers' ) ) {
					$by[] = array( 'En la papelera', 'fmc_status', 'trash', array( 'post_status' => 'trash' ) );
				}
				break;
			case PostTypes::INCIDENT:
				foreach ( I::KINDS as $key => $label ) {
					$by[] = array(
						$label,
						'fmc_request',
						$key,
						array(
							'meta_query' => array_merge( 
								$base['meta_query'],
								array(
									array(
										'key'   => I::REQUEST,
										'value' => $key,
									),
								)
							),
						),
					);
				}
				break;
		}
		foreach ( $by as list( $label, $arg, $value, $extra ) ) {
			$out[] = array(
				'label' => $label,
				'n'     => self::total( array_merge( $base, $extra ) ),
				'arg'   => $arg,
				'value' => $value,
			);
		}
		return $out;
	}








	public static function screen( string $tab, string $type ): array {
		$page = max( 1, (int) self::arg( 'fmc_page' ) );
		$args = self::query_args( $type ) + array( 'paged' => $page );
		$q    = new \WP_Query( $args );

		$object  = get_post_type_object( $type );
		$actions = current_user_can( $object->cap->create_posts ) && isset( self::ADD_LABELS[ $type ] )
			? '<a class="btn btn-primary fmc-abre-panel" href="' . esc_url( Screen::url( array( Screen::ARG_NEW => $type ) ) ) . '">+ ' . esc_html( self::ADD_LABELS[ $type ] ) . '</a>'
			: '';



		if ( PostTypes::SPEAKER !== $type ) {
			$actions .= ' <a class="btn btn-outline-secondary" href="' . esc_url(
				Screen::url(
					array_merge(
						self::current_filters(),
						array(
							Screen::ARG_TAB => $tab,
							'fmc_csv'       => '1',
						)
					)
				)
			) . '">Exportar CSV</a>';
		}
		if ( PostTypes::DESIGN === $type ) {
			$actions .= ' <a class="btn btn-outline-secondary" href="' . esc_url( Catalogue::public_url() ) . '" target="_blank" rel="noopener">Ver el catálogo público</a>';
		}

		if ( PostTypes::ACTION === $type ) {
			$actions = Calendar::views_html( 'list' ) . ' ' . $actions;
		}



		$plain = PostTypes::SPEAKER === $type || ( PostTypes::DESIGN === $type && ! self::writes_designs() );
		$body  = $plain ? '' : self::counters_html( $tab, self::counters( $type ) );
		$body .= self::filters_html( $tab, $type );
		$body .= $plain ? self::found_html( $tab, (int) $q->found_posts, $type ) : '';
		$body .= self::table_html( $type, $q->posts );
		$body .= self::pager_html( $page, (int) $q->max_num_pages );

		return array(
			'tab'      => $tab,
			'title'    => Screen::TITLES[ $tab ] ?? $object->labels->name,



			'subtitle' => PostTypes::DESIGN === $type && ! self::writes_designs() ? self::SUBTITLE_DESIGN_READER . ( current_user_can( 'edit_fmc_actions' ) ? ' Desde la ficha puede agendar una acción.' : '' ) : '',
			'actions'  => $actions,
			'body'     => $body,
		);
	}









	private static function found_html( string $tab, int $found, string $type = PostTypes::SPEAKER ): string {
		if ( PostTypes::DESIGN === $type ) {
			return '<p class="fmc-found">' . esc_html( Screen::counted( $found, 'diseño finalizado', 'diseños finalizados' ) ) . '</p>';
		}
		$trash = self::speaker_trash();
		$out   = '<p class="fmc-found">' . esc_html( $trash ? sprintf( '%s en la papelera', number_format_i18n( $found ) ) : Screen::counted( $found, 'ponente', 'ponentes' ) );
		if ( current_user_can( 'read_private_fmc_speakers' ) ) {
			$args = array_merge( self::current_filters(), array( Screen::ARG_TAB => $tab ) );

			$args['fmc_status'] = $trash ? '' : 'trash';
			$out               .= ' · <a href="' . esc_url( Screen::url( $args ) ) . '">' . ( $trash ? 'Volver a los ponentes' : 'Ver la papelera' ) . '</a>';
		}
		return $out . '</p>';
	}








	private static function counters_html( string $tab, array $counters ): string {
		$out = '<div class="fmc-counters mb-3">';
		foreach ( $counters as $c ) {
			$args   = array_merge( self::current_filters(), array( Screen::ARG_TAB => $tab ) );
			$active = '' !== $c['arg'] ? self::arg( (string) $c['arg'] ) === $c['value'] : '' === self::arg( 'fmc_situation' ) . self::arg( 'fmc_status' ) . self::arg( 'fmc_request' );
			unset( $args['fmc_situation'], $args['fmc_status'], $args['fmc_request'], $args['fmc_page'] );
			if ( '' !== $c['arg'] ) {
				$args[ (string) $c['arg'] ] = $c['value'];
			}
			$out .= '<a class="fmc-counter' . ( $active ? ' is-active' : '' ) . '" href="' . esc_url( Screen::url( $args ) ) . '"><strong>' . esc_html( number_format_i18n( (int) $c['n'] ) ) . '</strong><span>' . esc_html( (string) $c['label'] ) . '</span></a>';
		}
		return $out . '</div>';
	}






	public static function current_filters(): array {
		$out = array();
		foreach ( array( 'fmc_s', 'fmc_scope', 'fmc_programme', 'fmc_topic', 'fmc_modality', 'fmc_process', 'fmc_situation', 'fmc_year', 'fmc_type', 'fmc_status', 'fmc_zone', 'fmc_available', 'fmc_request', 'fmc_month', 'fmc_speaker', 'fmc_from', 'fmc_to', 'fmc_recommended', 'fmc_file', 'fmc_incident', 'fmc_given', 'fmc_sort', 'fmc_dir', 'fmc_view', 'fmc_adviser', 'fmc_adviser_kind' ) as $key ) {

			if ( 'fmc_year' === $key && ! isset( $_GET[ $key ] ) ) {


				continue;
			}
			if ( '' !== self::arg( $key ) ) {
				$out[ $key ] = self::arg( $key );
			}
		}
		return $out;
	}








	public static function filters_html( string $tab, string $type ): string {
		$placeholders = array(
			PostTypes::ACTION  => 'Título o expediente…',
			PostTypes::SPEAKER => 'Nombre…',
		);
		$quick        = array();
		$fields       = array();
		$mine         = '';
		switch ( $type ) {
			case PostTypes::ACTION:
				$mine = self::mine_html( $tab );


				$quick[]  = self::select( 'fmc_situation', 'Situación', A::SITUATIONS, 'Todas' );
				$quick[]  = self::select( 'fmc_year', 'Curso escolar', self::school_years(), 'Todos' );
				$fields[] = self::select( 'fmc_adviser_kind', 'Tipo de asesoría', Advisers::KINDS, 'Todos' );
				$fields[] = self::text_field( 'fmc_file', 'Expediente empieza por', 'Prefijo' );
				$fields[] = self::select( 'fmc_scope', 'Ámbito', self::term_choices( 'fmc_scope' ), 'Todos' );
				$fields[] = self::select( 'fmc_programme', 'Programa', self::term_choices( 'fmc_programme' ), 'Todos' );
				$fields[] = self::select( 'fmc_modality', 'Modalidad', D::MODALITIES, 'Todas' );
				$fields[] = self::select( 'fmc_type', 'Tipo', D::TYPES, 'Todos' );
				$fields[] = self::select( 'fmc_status', 'Estado', A::DELIVERY, 'Todos' );
				$fields[] = self::select( 'fmc_speaker', 'Ponente', self::post_choices( PostTypes::SPEAKER ), 'Todos', true );
				$fields[] = self::select( 'fmc_adviser', 'Asesoría', Advisers::choices(), 'Todas', true );
				$fields[] = self::select( 'fmc_incident', 'Incidencias', array( 'any' => 'Con alguna' ) + I::KINDS, 'Todas' );
				$fields[] = self::date_field( 'fmc_from', 'Empieza desde' );
				$fields[] = self::date_field( 'fmc_to', 'hasta' );
				break;
			case PostTypes::DESIGN:
				$quick[]  = self::select( 'fmc_type', 'Tipo', D::TYPES, 'Todos' );
				$fields[] = self::select( 'fmc_modality', 'Modalidad', D::MODALITIES, 'Todas' );
				$fields[] = self::select( 'fmc_programme', 'Programa', self::term_choices( 'fmc_programme' ), 'Todos' );
				$fields[] = self::select( 'fmc_topic', 'Temática', self::term_choices( 'fmc_topic' ), 'Todas' );
				if ( self::writes_designs() ) {
					$fields[] = self::select( 'fmc_status', 'Estado', array_map( static fn( $s ) => $s[0], self::DESIGN_STATUSES ), 'Vigentes' );
				}
				break;
			case PostTypes::SPEAKER:
				$quick[]  = self::select( 'fmc_zone', 'Isla o zona', self::term_choices( Taxonomies::ZONE ), 'Todas' );
				$fields[] = self::select(
					'fmc_available',
					'Disponibilidad',
					array(
						'1' => 'Disponibles',
						'0' => 'No disponibles',
					),
					'Todos'
				);
				$fields[] = self::select( 'fmc_recommended', 'Recomendado para', self::post_choices( PostTypes::DESIGN ), 'Cualquier diseño', true );


				$fields[] = self::text_field( 'fmc_given', 'Impartido o recomendado', 'Palabras del título' );
				$fields[] = self::text_field( 'fmc_file', 'Expediente empieza por', 'Prefijo' );
				$fields[] = self::date_field( 'fmc_from', 'Acciones desde' );
				$fields[] = self::select(
					'fmc_sort',
					'Ordenar por',
					array(
						'name'    => 'Nombre',
						'actions' => 'Acciones impartidas',
						'hours'   => 'Horas impartidas',
						'zone'    => 'Isla o zona',
					),
					'Lo filtrado'
				);
				break;
			case PostTypes::INCIDENT:
				$quick[] = self::select( 'fmc_request', 'Tipo', I::KINDS, 'Todos' );
				break;
		}

		$out  = '<form class="card card-body mb-3 fmc-filters" method="get" action="' . esc_url( home_url( '/' ) ) . '">';
		$out .= '<input type="hidden" name="' . esc_attr( Screen::ARG_TAB ) . '" value="' . esc_attr( $tab ) . '">';


		foreach ( array_merge( array( 'fmc_view', 'fmc_month', 'fmc_day', 'fmc_dir' ), PostTypes::SPEAKER === $type ? array() : array( 'fmc_sort' ) ) as $key ) {
			if ( '' !== self::arg( $key ) ) {
				$out .= '<input type="hidden" name="' . esc_attr( $key ) . '" value="' . esc_attr( self::arg( $key ) ) . '">';
			}
		}
		$reset = array(
			Screen::ARG_TAB => $tab,
			'fmc_view'      => self::arg( 'fmc_view' ),
		);



		$set = 0;
		foreach ( $fields as $field ) {
			$set += preg_match( '/name="(fmc_[a-z_]+)"/', $field, $m ) && '' !== self::arg( $m[1] ) ? 1 : 0;
		}



		$out .= '<div class="row g-2 align-items-end"><div class="col-12 col-md-3"><label class="form-label small fw-semibold" for="fmc_s">Buscar</label><div class="input-group"><input class="form-control" id="fmc_s" name="fmc_s" type="search" value="' . esc_attr( self::arg( 'fmc_s' ) ) . '" placeholder="' . esc_attr( $placeholders[ $type ] ?? 'Título…' ) . '">' . self::SEARCH_BUTTON . '</div></div>' . implode( '', $quick );
		$out .= '<div class="col-auto">' . $mine;
		if ( array() !== $fields ) {


			$out .= ' <button class="btn btn-link" type="button" data-bs-toggle="collapse" data-bs-target="#fmc-advanced" aria-expanded="' . ( $set ? 'true' : 'false' ) . '" aria-controls="fmc-advanced">Más filtros' . ( $set ? ' <span class="badge text-bg-secondary">' . (int) $set . '</span>' : '' ) . '</button>';
		}
		$out .= ' <a class="btn btn-link" href="' . esc_url( Screen::url( $reset ) ) . '">Quitar filtros</a></div></div>';
		if ( array() !== $fields ) {



			$out .= '<div class="collapse' . ( $set ? ' show' : '' ) . '" id="fmc-advanced"><div class="position-relative"><button class="btn-close position-absolute top-0 end-0 mt-1" type="button" data-bs-toggle="collapse" data-bs-target="#fmc-advanced" aria-controls="fmc-advanced" aria-label="Cerrar los filtros" title="Cerrar los filtros"></button><div class="row g-2 align-items-end mt-1 pe-4">' . implode( '', $fields ) . '</div></div></div>';
		}
		return $out . '</form>';
	}












	private static function mine_html( string $tab ): string {
		$user = get_current_user_id();

		$scope = get_term( Advisers::scope( $user ), Taxonomies::SCOPE );
		$scope = $scope instanceof \WP_Term ? $scope->slug : '';
		$out   = '';
		foreach ( array(
			'fmc_adviser' => array( array_intersect( Advisers::ROLES, (array) wp_get_current_user()->roles ) ? (string) $user : '', 'Las mías', 'Las acciones de las que soy la asesoría responsable' ),
			'fmc_scope'   => array( $scope, 'Las de mi centro', 'Las acciones que gestiona mi centro de referencia' ),
		) as $arg => $own ) {
			if ( '' === $own[0] ) {
				continue;
			}
			$on   = self::arg( $arg ) === $own[0];
			$args = array_merge(
				self::current_filters(),
				array(
					Screen::ARG_TAB => $tab,
					'fmc_day'       => self::arg( 'fmc_day' ),
					$arg            => $on ? '' : $own[0],
				)
			);
			$out .= '<a class="btn btn-sm fmc-mine ' . ( $on ? 'btn-dark' : 'btn-outline-dark' ) . '" href="' . esc_url( Screen::url( $args ) ) . '" title="' . esc_attr( $own[2] ) . '"' . ( $on ? ' aria-current="true"' : '' ) . '>' . esc_html( $own[1] ) . '</a> ';
		}
		return $out;
	}









	private static function text_field( string $name, string $label, string $placeholder ): string {
		return '<div class="col-6 col-md-2"><label class="form-label small fw-semibold" for="' . esc_attr( $name ) . '">' . esc_html( $label ) . '</label><input class="form-control" type="text" id="' . esc_attr( $name ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( self::arg( $name ) ) . '" placeholder="' . esc_attr( $placeholder ) . '"></div>';
	}











	public static function select( string $name, string $label, array $choices, string $all, bool $search = false ): string {

		$wide = $search ? 'col-12 col-lg-6' : 'col-6 col-md';
		$out  = '<div class="' . $wide . '"><label class="form-label small fw-semibold" for="' . esc_attr( $name ) . '">' . esc_html( $label ) . '</label><select class="form-select" id="' . esc_attr( $name ) . '" name="' . esc_attr( $name ) . '"' . ( $search ? ' data-fmc-ts data-placeholder="' . esc_attr( $all ) . '"' : '' ) . '><option value="">' . esc_html( $all ) . '</option>';
		foreach ( $choices as $value => $text ) {
			$out .= '<option value="' . esc_attr( (string) $value ) . '"' . selected( self::arg( $name ), (string) $value, false ) . '>' . esc_html( $text ) . '</option>';
		}
		return $out . '</select></div>';
	}








	private static function date_field( string $name, string $label ): string {
		return '<div class="col-6 col-md-2"><label class="form-label small fw-semibold" for="' . esc_attr( $name ) . '">' . esc_html( $label ) . '</label><input class="form-control" type="date" id="' . esc_attr( $name ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( self::arg( $name ) ) . '"></div>';
	}







	public static function post_choices( string $type ): array {
		$args = array(
			'post_type'              => $type,
			'post_status'            => 'publish',
			'posts_per_page'         => -1,
			'orderby'                => 'title',
			'order'                  => 'ASC',
			'no_found_rows'          => true,


			'update_post_meta_cache' => PostTypes::DESIGN === $type,
			'update_post_term_cache' => false,
		);


		$out = array();
		foreach ( get_posts( $args ) as $p ) {

			$code          = PostTypes::DESIGN === $type ? (string) get_post_meta( $p->ID, D::CODE, true ) : '';
			$out[ $p->ID ] = ( '' !== $code ? $code . ' · ' : '' ) . get_the_title( $p );
		}
		return $out;
	}







	public static function term_choices( string $taxonomy ): array {
		$terms = get_terms(
			array(
				'taxonomy'   => $taxonomy,
				'hide_empty' => false,
			)
		);
		$out   = array();
		foreach ( is_array( $terms ) ? $terms : array() as $t ) {
			$out[ $t->slug ] = $t->name;
		}
		return $out;
	}






	public static function school_years(): array {
		$out  = array();
		$year = (int) gmdate( 'Y' ) + ( (int) gmdate( 'n' ) >= 9 ? 1 : 0 );
		for ( $y = $year; $y >= 2013; $y-- ) {
			$out[ ( $y - 1 ) . '-' . $y ] = ( $y - 1 ) . '-' . $y;
		}
		return $out;
	}








	public static function table_html( string $type, array $posts ): string {
		if ( array() === $posts ) {
			return '<div class="card card-body text-secondary">No hay resultados con estos filtros.</div>';
		}
		$columns = self::columns( $type );


		$leading = array_intersect_key( $columns, array_flip( self::LEADING ) );
		$columns = array_diff_key( $columns, $leading );
		$cell    = static function ( $value ): string {

			if ( is_array( $value ) ) {
				return '<td>' . $value['html'] . '</td>';
			}
			$lines = array_map( 'esc_html', explode( "\n", (string) $value ) );
			$first = (string) array_shift( $lines );
			$lines = array_filter( $lines, 'strlen' );
			return '<td>' . $first . ( $lines ? '<div class="small text-secondary">' . implode( '</div><div class="small text-secondary">', $lines ) . '</div>' : '' ) . '</td>';
		};
		$out     = '<div class="card fmc-table"><div class="table-responsive"><table class="table table-hover align-middle mb-0"><thead><tr>';
		foreach ( array_merge( array_keys( $leading ), array( get_post_type_object( $type )->labels->singular_name ), array_keys( $columns ) ) as $h ) {
			$out .= self::th( $type, $h );
		}
		$out .= '<th scope="col" class="text-end"><span class="visually-hidden">Acciones</span></th></tr></thead><tbody>';
		foreach ( $posts as $post ) {
			$cells = static fn( array $some ): string => implode( '', array_map( static fn( callable $read ): string => $cell( $read( $post ) ), $some ) );
			$thumb = PostTypes::DESIGN === $type && has_post_thumbnail( $post ) ? get_the_post_thumbnail( $post, array( 48, 48 ), array( 'class' => 'fmc-thumb' ) ) : '';

			$gone = str_repeat( ' is-cancelled', (int) ( 'cancelled' === A::situation( $post->ID ) ) );

			$name = 'trash' === $post->post_status ? '<span class="fw-semibold">' . esc_html( self::title( $post ) ) . '</span>' : '<a class="fw-semibold fmc-abre-panel' . $gone . '" href="' . esc_url( Screen::url( array( Screen::ARG_EDIT => $post->ID ) ) ) . '">' . esc_html( self::title( $post ) ) . '</a>';




			$file = str_repeat( nl2br( esc_html( A::file_numbers( $post->ID, true ) ) ), (int) ! isset( $leading['Expediente interno'] ) );

			$link = $thumb . $name . self::badge( $post, true ) . preg_replace( '/^(.+)$/s', '<div class="small text-secondary">$1</div>', $file );

			$row  = PostTypes::ACTION === $post->post_type && 'draft' === $post->post_status ? '<tr class="table-warning">' : '<tr>';
			$out .= $row . $cells( $leading ) . '<td class="fmc-col-title">' . $link . '</td>' . $cells( $columns ) . '<td class="text-end text-nowrap">' . self::row_buttons( $post ) . '</td></tr>';
		}
		return $out . '</tbody></table></div></div>';
	}








	private static function th( string $type, string $heading ): string {
		$key = self::SORTABLE[ $type ][ $heading ] ?? '';
		if ( '' === $key ) {
			return '<th scope="col">' . esc_html( $heading ) . '</th>';
		}
		list( $current, $dir ) = self::sort_of( $type );
		$active                = $key === $current;
		$start                 = in_array( $key, self::DESCENDING, true ) ? 'desc' : 'asc';
		$args                  = array(
			Screen::ARG_TAB => Screen::tab_of( $type ),
			'fmc_sort'      => $key,

			'fmc_dir'       => $active ? ( 'asc' === $dir ? 'desc' : 'asc' ) : $start,
		);
		$icon                  = $active ? ( 'asc' === $dir ? 'bi-sort-up' : 'bi-sort-down' ) : 'bi-arrow-down-up';
		return '<th scope="col"' . ( $active ? ' aria-sort="' . ( 'asc' === $dir ? 'ascending' : 'descending' ) . '"' : '' ) . '><a class="fmc-sort' . ( $active ? ' is-active' : '' ) . '" href="' . esc_url( Screen::url( array_merge( self::current_filters(), $args ) ) ) . '">' . esc_html( $heading ) . ' <i class="bi ' . $icon . '" aria-hidden="true"></i></a></th>';
	}












	public static function csv( string $type ): void {

		if ( PostTypes::SPEAKER === $type ) {
			return;
		}
		$args                   = self::query_args( $type );
		$args['posts_per_page'] = 5000; 


		$args['fmc_not_cancelled'] = 'cancelled' !== self::arg( 'fmc_situation' );
		$args['no_found_rows']     = true;



		$view = self::arg( 'fmc_cal' );
		$from = self::arg( 'fmc_from' );
		$to   = self::arg( 'fmc_to' );
		if ( PostTypes::ACTION === $type && in_array( $view, array( 'month', 'week', 'day' ), true ) && preg_match( '/^\d{4}-\d{2}-\d{2}\|\d{4}-\d{2}-\d{2}$/', $from . '|' . $to ) ) {
			$ids                = Calendar::ids( $view, $from, $to );
			$args['post__in']   = $ids ? $ids : array( 0 );
			$args['meta_query'] = array_values( array_filter( $args['meta_query'], static fn( $c ) => ( $c['key'] ?? '' ) !== A::START ) ); 
		}
		$fields = array_filter( Fields::all( $type ), static fn( $f ) => 'docs' !== $f['w'] );


		$titled = ! isset( $fields['post_title'] );
		$head   = array_merge( array( 'ID', 'Estado de la ficha' ), $titled ? array( 'Título' ) : array() );
		foreach ( $fields as $f ) {
			$head[] = $f['label'];
		}
		if ( PostTypes::ACTION === $type ) {
			$head = array_merge( $head, array( 'Tipo de formación', 'Curso escolar', 'Horas totales', 'Situación' ) );
		}

		nocache_headers();
		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename="' . sanitize_file_name( 'formacion-' . Screen::tab_of( $type ) . '-' . gmdate( 'Y-m-d' ) . '.csv' ) . '"' );
		$out = fopen( 'php://output', 'w' ); 
		fwrite( $out, "\xEF\xBB\xBF" ); 
		fputcsv( $out, $head, ';' );
		foreach ( get_posts( $args + array( 'suppress_filters' => false ) ) as $post ) {
			$state = PostTypes::ACTION === $type ? ( A::DELIVERY[ A::delivery( $post ) ] ?? $post->post_status ) : ( get_post_status_object( $post->post_status )->label ?? $post->post_status );
			$row   = array_merge( array( $post->ID, $state ), $titled ? array( get_the_title( $post ) ) : array() );
			foreach ( $fields as $key => $f ) {
				$row[] = self::plain( $post, $key, $f );
			}
			if ( PostTypes::ACTION === $type ) {
				$n         = static fn( string $k ): float => (float) get_post_meta( $post->ID, $k, true );
				$row[]     = D::TYPES[ (string) get_post_meta( (int) get_post_meta( $post->ID, A::DESIGN_ID, true ), D::TYPE, true ) ] ?? '';
				$row[]     = SchoolYear::of( (string) get_post_meta( $post->ID, A::START, true ) );
				$situation = A::situation( $post->ID );

				$row[] = 'cancelled' === $situation ? 0 : ( $n( A::HOURS_ONSITE ) + $n( A::HOURS_ONLINE ) ) * max( 1, (int) $n( A::REPLICAS ) );
				$row[] = A::SITUATIONS[ $situation ] ?? '';
			}
			fputcsv( $out, $row, ';' );
		}
		fclose( $out ); 
	}









	public static function plain( \WP_Post $post, string $key, array $f ): string {
		$value = Editor::value( $post, $key );
		switch ( $f['w'] ) {
			case 'checkbox':
				return $value ? 'Sí' : 'No';
			case 'select':
			case 'radio':
			case 'checks':


				$chosen = array_filter( array_map( 'strval', (array) $value ), 'strlen' );
				return implode( ', ', array_map( static fn( $v ) => $f['choices'][ $v ] ?? $v, $chosen ) );
			case 'term':
			case 'terms':
				return implode( ', ', array_map( static fn( $id ) => get_term( (int) $id )->name ?? '', (array) $value ) );
			case 'design':
			case 'designs':
				return implode( ', ', self::design_titles( (array) $value ) );
			case 'speakers':
				return implode( ', ', array_map( 'get_the_title', array_filter( array_map( 'intval', (array) $value ) ) ) );
			case 'adviser':
				return $value ? (string) get_the_author_meta( 'display_name', (int) $value ) : '';
			case 'centre':
				return CentreCatalogue::label( (string) $value, (string) get_post_meta( $post->ID, A::VENUE_CENTRE, true ) );
			case 'sessions':
				return implode( '; ', array_map( array( Sessions::class, 'label' ), Sessions::clean( $value ) ) );
			case 'rich':
			case 'textarea':
				return trim( wp_strip_all_tags( (string) $value ) );
			default:
				return is_array( $value ) ? implode( ', ', $value ) : (string) $value;
		}
	}











	public static function columns( string $type ): array {
		$m = static fn( \WP_Post $p, string $key ): string => (string) get_post_meta( $p->ID, $key, true );
		switch ( $type ) {
			case PostTypes::ACTION:
				return ( PostTypes::is_training_service() ? array(
					'Expediente interno'              => static fn( $p ) => $m( $p, A::INTERNAL_REF ),
					'Expediente de perfeccionamiento' => static fn( $p ) => '' !== $m( $p, A::FILE_NUMBER ) ? $m( $p, A::FILE_NUMBER ) : '—',
				) : array() ) + array(

					'Fechas'          => static function ( $p ) use ( $m ) {
						$sessions = Sessions::summary( Sessions::clean( get_post_meta( $p->ID, A::SESSIONS, true ) ) );
						return self::dates( $m( $p, A::START ), $m( $p, A::END ) ) . "\n" . ( '' !== $sessions ? $sessions : wp_trim_words( $m( $p, A::SCHEDULE ), 12 ) );
					},
					'Ámbito y centro' => static fn( $p ) => self::terms( $p->ID, 'fmc_scope' ) . "\n" . $m( $p, A::VENUE_CENTRE ),
					'Ponentes'        => static fn( $p ) => implode( "\n", array_map( 'get_the_title', array_filter( array_map( 'intval', (array) get_post_meta( $p->ID, A::SPEAKERS, true ) ) ) ) ),
					'Tipo y horas'    => static fn( $p ) => ( D::TYPES[ (string) get_post_meta( (int) $m( $p, A::DESIGN_ID ), D::TYPE, true ) ] ?? '' ) . "\n" . trim( ( D::MODALITIES[ $m( $p, A::MODALITY ) ] ?? '' ) . ' · ' . self::hours( $m( $p, A::HOURS_ONSITE ), $m( $p, A::HOURS_ONLINE ) ), ' ·' ),
					'Estado'          => static fn( $p ) => ( A::DELIVERY[ A::delivery( $p ) ] ?? '' ) . "\n" . SchoolYear::of( $m( $p, A::START ) ),
				);
			case PostTypes::DESIGN:
				return array(
					'Código'    => static fn( $p ) => $m( $p, D::CODE ),
					'Tipo'      => static fn( $p ) => ( D::TYPES[ $m( $p, D::TYPE ) ] ?? '' ) . "\n" . ( D::MODALITIES[ $m( $p, D::MODALITY ) ] ?? '' ),
					'Horas'     => static fn( $p ) => self::hours( $m( $p, D::HOURS_ONSITE ), $m( $p, D::HOURS_ONLINE ) ),
					'Temática'  => static fn( $p ) => self::terms( $p->ID, 'fmc_topic' ),
					'Programas' => static fn( $p ) => self::terms( $p->ID, 'fmc_programme' ),
				);
			case PostTypes::SPEAKER:
				if ( self::speaker_trash() ) {
					return array(
						'Baja'   => static fn( $p ) => $m( $p, S::TRASHED_AT ) . "\n" . get_the_author_meta( 'display_name', (int) $m( $p, S::TRASHED_BY ) ),
						'Motivo' => static fn( $p ) => $m( $p, S::TRASH_REASON ),
					);
				}
				$stats = self::speaker_stats();
				return array(
					'Contacto'         => static fn( $p ) => $m( $p, S::EMAIL ) . "\n" . $m( $p, S::PHONE ),
					'Isla o zona'      => static fn( $p ) => self::terms( $p->ID, Taxonomies::ZONE ),
					'Ha impartido'     => static fn( $p ) => isset( $stats[ $p->ID ] ) ? array( 'html' => self::given_html( $p->ID, $stats[ $p->ID ] ) ) : '—',
					'Recomendado para' => static fn( $p ) => implode( "\n", array_slice( self::design_titles( (array) get_post_meta( $p->ID, S::RECOMMENDED, true ) ), 0, 3 ) ),
				);
			default:
				return array(

					'Tipo'          => static function ( $p ) use ( $m ) {
						$moved = '' !== $m( $p, I::NEW_START ) ? trim( self::dates( $m( $p, I::OLD_START ), $m( $p, I::OLD_END ) ) . ' → ' . self::dates( $m( $p, I::NEW_START ), $m( $p, I::NEW_END ) ), ' →' ) : '';
						return ( I::KINDS[ $m( $p, I::REQUEST ) ] ?? '—' ) . "\n" . $moved;
					},
					'Expediente'    => static fn( $p ) => ( $p->post_parent ? implode( "\n", array_filter( array( (string) get_post_meta( $p->post_parent, A::FILE_NUMBER, true ), (string) get_post_meta( $p->post_parent, A::INTERNAL_REF, true ), self::terms( $p->post_parent, 'fmc_scope' ) ), 'strlen' ) ) : '' ),
					'Creada'        => static fn( $p ) => get_the_date( 'd/m/Y', $p ) . "\n" . get_the_author_meta( 'display_name', (int) $p->post_author ),
					'Justificación' => static fn( $p ) => wp_trim_words( $m( $p, I::REASON ), 24 ),
				);
		}
	}










	private static function design_titles( array $ids ): array {
		$out = array();
		foreach ( array_filter( array_map( 'intval', $ids ) ) as $id ) {
			$post = get_post( $id );
			if ( ! $post instanceof \WP_Post || PostTypes::DESIGN !== $post->post_type || ! current_user_can( 'read_post', $id ) ) {
				continue;
			}
			$status = PostTypes::design_status( $post->post_status );
			$out[]  = get_the_title( $post ) . ( 'publish' !== $status && isset( self::DESIGN_STATUSES[ $status ] ) ? ' (' . self::DESIGN_STATUSES[ $status ][0] . ')' : '' );
		}
		return $out;
	}














	private static function given_html( int $speaker, array $totals ): string {
		$all   = Screen::url(
			array(
				Screen::ARG_TAB => 'actions',
				'fmc_view'      => 'list',
				'fmc_speaker'   => $speaker,
			)
		);
		$rows  = Speakers::given( $speaker, self::arg( 'fmc_given' ), self::arg( 'fmc_file' ), self::arg( 'fmc_from' ) );
		$shown = array_slice( $rows, 0, self::GIVEN_MENU );
		$out   = '<div class="dropdown fmc-given"><a class="dropdown-toggle fmc-given-toggle" href="' . esc_url( $all ) . '" role="button" data-bs-toggle="dropdown" data-bs-popper-config="' . esc_attr( '{"strategy":"fixed"}' ) . '" aria-expanded="false">' . esc_html( Screen::counted( (int) $totals['actions'], 'acción', 'acciones' ) ) . '</a>';
		$out  .= '<div class="small text-secondary">' . esc_html( ( $totals['hours'] + 0 ) . ' h' ) . '</div>';
		$out  .= '<div class="dropdown-menu fmc-given-menu"><div class="dropdown-header">' . esc_html( count( $rows ) > count( $shown ) ? sprintf( 'Las %1$d más recientes de %2$d', count( $shown ), count( $rows ) ) : 'Acciones que ha impartido' ) . '</div>';
		foreach ( $shown as $row ) {
			$out .= '<a class="dropdown-item fmc-abre-panel" title="' . esc_attr( $row['title'] ) . '" href="' . esc_url( Screen::url( array( Screen::ARG_EDIT => $row['id'] ) ) ) . '"><span class="fmc-given-date">' . esc_html( self::dates( $row['start'], '' ) ) . '</span> ' . esc_html( '' !== $row['title'] ? $row['title'] : '(sin título)' ) . '</a>';
		}
		$out .= '<div class="dropdown-divider"></div><a class="dropdown-item" href="' . esc_url( $all ) . '">Ver todas sus acciones en el listado</a></div></div>';
		return $out;
	}












	public static function row_buttons( \WP_Post $post ): string {
		if ( 'trash' === $post->post_status ) {
			return '<a class="btn btn-sm btn-outline-secondary" href="' . esc_url( admin_url( 'edit.php?post_status=trash&post_type=' . $post->post_type ) ) . '">Recuperar en el escritorio</a>';
		}


		$edit  = current_user_can( 'edit_post', $post->ID );
		$label = ( $edit ? 'Editar' : 'Ver' ) . ' «' . self::title( $post ) . '»';
		$out   = '<a class="btn btn-sm btn-outline-primary fmc-icon fmc-abre-panel" title="' . esc_attr( $edit ? 'Editar' : 'Ver' ) . '" aria-label="' . esc_attr( $label ) . '" href="' . esc_url( Screen::url( array( Screen::ARG_EDIT => $post->ID ) ) ) . '"><i class="bi ' . ( $edit ? 'bi-pencil' : 'bi-eye' ) . '" aria-hidden="true"></i></a>';

		if ( PostTypes::ACTION === $post->post_type && Editor::can_open_incident( $post->ID ) ) {
			$out .= ' <a class="btn btn-sm btn-outline-secondary fmc-icon fmc-abre-panel" title="Abrir una incidencia" aria-label="' . esc_attr( 'Abrir una incidencia sobre «' . self::title( $post ) . '»' ) . '" href="' . esc_url(
				Screen::url(
					array(
						Screen::ARG_NEW    => PostTypes::INCIDENT,
						Screen::ARG_PARENT => $post->ID,
					)
				)
			) . '"><i class="bi bi-exclamation-triangle" aria-hidden="true"></i></a>';
		}
		if ( PostTypes::SPEAKER !== $post->post_type && Screen::can_delete( $post ) ) {
			$out .= ' ' . Screen::delete_form( $post, 'btn-sm', true );
		}
		return $out;
	}







	public static function title( \WP_Post $post ): string {
		$title = get_the_title( $post );
		return '' !== $title ? $title : '(sin título)';
	}












	public static function badge( \WP_Post $post, bool $in_list = false ): string {
		if ( PostTypes::ACTION === $post->post_type ) {
			$s = A::situation( $post->ID );
			return ( 'draft' === $post->post_status ? ' <span class="badge rounded-pill text-bg-warning">Borrador</span>' : '' )
				. ( isset( A::SITUATIONS[ $s ] ) ? ' <span class="badge rounded-pill text-bg-' . esc_attr( self::SITUATION_COLOURS[ $s ] ) . '">' . esc_html( A::SITUATIONS[ $s ] ) . '</span>' : '' ) . self::incident_badge( $post->ID );
		}
		if ( PostTypes::DESIGN === $post->post_type && $in_list && 'publish' === $post->post_status ) {
			return '';
		}
		if ( PostTypes::DESIGN === $post->post_type && isset( self::DESIGN_STATUSES[ PostTypes::design_status( $post->post_status ) ] ) ) {
			list( $label, $colour ) = self::DESIGN_STATUSES[ PostTypes::design_status( $post->post_status ) ];
			return ' <span class="badge rounded-pill text-bg-' . esc_attr( $colour ) . '">' . esc_html( $label ) . '</span>';
		}
		if ( PostTypes::SPEAKER === $post->post_type ) {
			return ( get_post_meta( $post->ID, S::UNAVAILABLE, true ) ? ' <span class="badge rounded-pill text-bg-secondary">No disponible</span>' : '' ) . self::note( (string) get_post_meta( $post->ID, S::NOTES, true ) );
		}
		return '';
	}











	private static function note( string $notes ): string {
		$notes = trim( $notes );
		if ( '' === $notes ) {
			return '';
		}
		return ' <button type="button" class="btn btn-link btn-sm p-0 fmc-note" data-bs-toggle="tooltip" title="' . esc_attr( wp_trim_words( $notes, 40 ) ) . '" aria-label="' . esc_attr( 'Observaciones: ' . $notes ) . '" data-fmc-note="' . esc_attr( $notes ) . '"><i class="bi bi-chat-left-text" aria-hidden="true"></i></button>';
	}











	public static function incident_badge( int $action ): string {
		static $cache = array();
		$changed      = wp_cache_get_last_changed( 'posts' );
		$cache        = isset( $cache[ $changed ] ) ? $cache : array( $changed => self::incidents() );
		$c            = $cache[ $changed ][ $action ] ?? null;
		if ( ! $c ) {
			return '';
		}
		$kind = '' !== $c['last'] ? ': ' . mb_strtolower( I::KINDS[ $c['last'] ] ) : '';
		return ' <span class="badge rounded-pill fmc-inc">' . esc_html( $c['total'] > 1 ? sprintf( 'Incidencias (%d)', $c['total'] ) : 'Incidencia' . $kind ) . '</span>';
	}








	private static function pager_html( int $page, int $pages ): string {
		if ( $pages < 2 ) {
			return '';
		}
		$link = static function ( int $p, string $text, bool $disabled = false ): string {
			$args = array_merge(
				self::current_filters(),
				array(
					Screen::ARG_TAB => self::arg( Screen::ARG_TAB ),
					'fmc_page'      => $p,
				)
			);
			return '<li class="page-item' . ( $disabled ? ' disabled' : '' ) . '"><a class="page-link" href="' . esc_url( Screen::url( $args ) ) . '">' . esc_html( $text ) . '</a></li>';
		};
		$out  = '<nav class="mt-3" aria-label="Páginas"><ul class="pagination justify-content-center">';
		$out .= $link( max( 1, $page - 1 ), '‹ Anterior', 1 === $page );
		$out .= '<li class="page-item disabled"><span class="page-link">' . esc_html( sprintf( 'Página %1$d de %2$d', $page, $pages ) ) . '</span></li>';
		$out .= $link( min( $pages, $page + 1 ), 'Siguiente ›', $page === $pages );
		return $out . '</ul></nav>';
	}








	public static function dates( string $start, string $end ): string {
		$fmt = static function ( string $d ): string {
			return preg_match( '/^(\d{4})-(\d{2})-(\d{2})$/', $d, $m ) ? $m[3] . '/' . $m[2] . '/' . $m[1] : '';
		};
		return trim( $fmt( $start ) . ( '' !== $end && $end !== $start ? ' – ' . $fmt( $end ) : '' ) );
	}








	public static function hours( string $onsite, string $online ): string {
		$a = (float) $onsite;
		$b = (float) $online;
		if ( $a > 0 && $b > 0 ) {
			return ( $a + 0 ) . ' + ' . ( $b + 0 ) . ' h';
		}
		return ( $a + $b ) > 0 ? ( $a + $b + 0 ) . ' h' : '';
	}








	public static function terms( int $post_id, string $taxonomy ): string {


		$terms = get_the_terms( $post_id, $taxonomy );
		return is_array( $terms ) ? implode( ', ', wp_list_pluck( $terms, 'name' ) ) : '';
	}
}
}








namespace Fmc\PublicFront;

use Fmc\Domain\SchoolYear;
use Fmc\Domain\Sessions;
use Fmc\Meta\ActionMetaKeys as A;
use Fmc\PostType\PostTypes;













if ( ! class_exists( 'Fmc\PublicFront\Calendar', false ) ) {
final class Calendar {




	public const FUNDER_COLOURS = array(
		'centre'  => '#d63384',
		'area'    => '#6f42c1',
		'service' => '#0d6efd',
		'none'    => '#adb5bd',
	);




	public const MONTHS = array( '', 'enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre' );




	public const WEEKDAYS = array( 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado', 'Domingo' );






	public static function month(): string {
		$m = Lists::arg( 'fmc_month' );
		if ( preg_match( '/^(\d{4})-(0[1-9]|1[0-2])$/', $m ) ) {
			return self::in_year( $m . '-01' );
		}

		return self::in_year( substr( self::day(), 0, 8 ) . '01' );
	}












	private static function in_year( string $date ): string {



		$year = isset( $_GET['fmc_year'] ) ? Lists::arg( 'fmc_year' ) : '';
		if ( ! preg_match( '/^(\d{4})-\d{4}$/', $year, $m ) || SchoolYear::of( $date ) === $year ) {
			return $date;
		}
		return $m[1] . '-09-01';
	}






	public static function today(): string {
		return gmdate( 'Y-m-d', (int) current_time( 'timestamp' ) ); 
	}




	public const VIEWS = array(
		'month' => 'Mes',
		'week'  => 'Semana',
		'day'   => 'Día',
		'list'  => 'Lista',
	);






	public static function view(): string {
		$view = Lists::arg( 'fmc_view' );
		return isset( self::VIEWS[ $view ] ) ? $view : self::default_view();
	}







	public static function default_view(): string {
		return PostTypes::is_training_service() ? 'list' : 'month';
	}







	public static function day(): string {
		$d = Lists::arg( 'fmc_day' );
		if ( preg_match( '/^\d{4}-\d{2}-\d{2}$/', $d ) && strtotime( $d ) ) {
			return self::in_year( $d );
		}

		$m = Lists::arg( 'fmc_month' );
		return self::in_year( preg_match( '/^(\d{4})-(0[1-9]|1[0-2])$/', $m ) && substr( self::today(), 0, 7 ) !== $m ? $m . '-01' : self::today() );
	}







	public static function by_day( string $first ): array {
		return self::by_range( $first, gmdate( 'Y-m-t', (int) strtotime( $first ) ) );
	}










	private static function actions( array $ids ): array {
		if ( ! $ids ) {
			return array();
		}
		$args                   = Lists::query_args( PostTypes::ACTION );
		$args['posts_per_page'] = -1; 
		$args['post__in']       = $ids;
		$args['no_found_rows']  = true;
		$args['orderby']        = 'title';
		$args['order']          = 'ASC';
		unset( $args['fmc_order_meta'] );

		$args['meta_query'] = array_values(
			array_filter(
				$args['meta_query'],
				static fn( $c ) => ( $c['key'] ?? '' ) !== A::START
			)
		);


		return get_posts( $args + array( 'suppress_filters' => false ) );
	}
















	private static function in_period( string $from, string $to ): array {
		global $wpdb;

		$ids = $wpdb->get_col(
			$wpdb->prepare(
				"SELECT s.post_id FROM $wpdb->postmeta s
				WHERE s.meta_key = %s AND s.meta_value BETWEEN %s AND %s
				UNION SELECT e.post_id FROM $wpdb->postmeta e
				INNER JOIN $wpdb->postmeta s ON s.post_id = e.post_id AND s.meta_key = %s AND s.meta_value <= %s
				WHERE e.meta_key = %s AND e.meta_value >= %s
				UNION SELECT x.post_id FROM $wpdb->postmeta x
				INNER JOIN $wpdb->postmeta s ON s.post_id = x.post_id AND s.meta_key = %s AND s.meta_value <= %s
				LEFT JOIN $wpdb->postmeta e ON e.post_id = x.post_id AND e.meta_key = %s
				WHERE x.meta_key = %s AND ( e.post_id IS NULL OR e.meta_value = '' )",
				A::START,
				$from,
				$to,
				A::START,
				$to,
				A::END,
				$from,
				A::START,
				$to,
				A::END,
				A::SESSIONS
			)
		);
		return array_map( 'intval', $ids );
	}








	public static function by_range( string $from, string $to ): array {
		return self::period( $from, $to )['by'];
	}














	private static function period( string $from, string $to ): array {
		$by      = array();
		$running = array();
		foreach ( self::actions( self::in_period( $from, $to ) ) as $post ) {
			$start    = (string) get_post_meta( $post->ID, A::START, true );
			$end      = (string) get_post_meta( $post->ID, A::END, true );
			$sessions = Sessions::clean( get_post_meta( $post->ID, A::SESSIONS, true ) );
			$days     = $sessions ? array_keys( Sessions::by_day( $sessions ) ) : array( $start );
			$placed   = false;
			foreach ( $days as $day ) {
				if ( $day >= $from && $day <= $to ) {
					$by[ $day ][] = $post;
					$placed       = true;
				}
			}

			$last = '' !== $end ? $end : ( $sessions ? (string) end( $days ) : '' );
			if ( ! $placed && $last >= $from ) {
				$running[] = $post;
			}
		}
		ksort( $by );
		return array(
			'by'      => $by,
			'running' => $running,
		);
	}











	public static function ids( string $view, string $from, string $to ): array {
		$period = self::period( $from, $to );
		$posts  = array_merge( array_merge( array(), ...array_values( $period['by'] ) ), 'month' === $view ? array() : $period['running'] );
		return array_values( array_unique( wp_list_pluck( $posts, 'ID' ) ) );
	}







	private static function distinct( array $by ): int {
		$ids = array();
		foreach ( $by as $posts ) {
			foreach ( $posts as $post ) {
				$ids[ $post->ID ] = true;
			}
		}
		return count( $ids );
	}







	public static function weeks( string $first ): array {
		$ts    = (int) strtotime( $first );
		$days  = (int) gmdate( 't', $ts );
		$blank = (int) gmdate( 'N', $ts ) - 1;
		$cells = array_merge( array_fill( 0, $blank, '' ), array_map( static fn( $d ) => gmdate( 'Y-m-', $ts ) . sprintf( '%02d', $d ), range( 1, $days ) ) );
		$pad   = ( 7 - count( $cells ) % 7 ) % 7;
		$cells = array_merge( $cells, array_fill( 0, $pad, '' ) );
		return array_chunk( $cells, 7 );
	}






	public static function screen(): array {
		$view   = self::view();
		$period = 'week' === $view || 'day' === $view ? self::days_screen( $view ) : self::month_screen();
		$object = get_post_type_object( PostTypes::ACTION );
		$add    = current_user_can( $object->cap->create_posts ) ? ' <a class="btn btn-primary fmc-abre-panel" href="' . esc_url( Screen::url( array( Screen::ARG_NEW => PostTypes::ACTION ) ) ) . '">+ ' . esc_html( Lists::ADD_LABELS[ PostTypes::ACTION ] ) . '</a>' : '';


		$csv = array(
			'fmc_csv'  => '1',
			'fmc_cal'  => $view,
			'fmc_from' => $period['from'],
			'fmc_to'   => $period['to'],
		);


		return array(
			'tab'      => 'actions',
			'title'    => Screen::TITLES['actions'],
			'subtitle' => '',
			'actions'  => self::views_html( $view ) . $add . ' ' . self::nav_link( $csv, 'Exportar CSV' ),
			'body'     => Lists::filters_html( 'actions', PostTypes::ACTION ) . self::period_html( $period ) . self::legend() . $period['body'],
		);
	}











	private static function nav_link( array $args, string $text, string $css = 'btn btn-outline-secondary', array $attr = array(), bool $year = false ): string {
		$more = '';
		foreach ( $attr as $name => $value ) {
			$more .= ' ' . $name . '="' . esc_attr( $value ) . '"';
		}
		return '<a class="' . esc_attr( $css ) . '" href="' . esc_url( Screen::url( array_merge( self::filters( $year ), array( Screen::ARG_TAB => 'actions' ), $args ) ) ) . '"' . $more . '>' . esc_html( $text ) . '</a>';
	}







	public static function views_html( string $current ): string {
		$out = '<nav class="fmc-views" aria-label="Vista">';
		foreach ( self::VIEWS as $view => $label ) {
			$anchor = 'week' === $view || 'day' === $view ? array( 'fmc_day' => self::day() ) : array( 'fmc_month' => substr( self::month(), 0, 7 ) );

			$out .= self::nav_link( array( 'fmc_view' => self::default_view() === $view ? '' : $view ) + $anchor, $label, 'fmc-view', $view === $current ? array( 'aria-current' => 'true' ) : array(), true );
		}
		return $out . '</nav>';
	}










	private static function period_html( array $period ): string {
		return '<div class="fmc-period"><div class="fmc-period-nav" role="group" aria-label="Navegar por fechas">'
			. self::nav_link( $period['prev'], '‹', 'btn btn-light', array( 'title' => 'Periodo anterior' ) )
			. self::nav_link( $period['next'], '›', 'btn btn-light', array( 'title' => 'Periodo siguiente' ) )
			. self::nav_link( $period['today'], 'Hoy', 'fmc-period-hoy' )
			. '</div><h2 class="fmc-period-title">' . esc_html( $period['title'] ) . '</h2><span class="fmc-period-count">' . esc_html( $period['count'] ) . '</span></div>';
	}






	private static function month_screen(): array {
		$first  = self::month();
		$ts     = (int) strtotime( $first );
		$by_day = self::by_day( $first );
		return array(
			'title' => ucfirst( self::MONTHS[ (int) gmdate( 'n', $ts ) ] ) . ' de ' . gmdate( 'Y', $ts ),
			'count' => Screen::counted( self::distinct( $by_day ), 'acción', 'acciones' ) . ' este mes.',
			'prev'  => array( 'fmc_month' => gmdate( 'Y-m', (int) strtotime( '-1 month', $ts ) ) ),
			'next'  => array( 'fmc_month' => gmdate( 'Y-m', (int) strtotime( '+1 month', $ts ) ) ),
			'today' => array( 'fmc_month' => substr( self::today(), 0, 7 ) ),
			'from'  => $first,
			'to'    => gmdate( 'Y-m-t', $ts ),
			'body'  => self::grid( $first, $by_day ),
		);
	}








	private static function grid( string $first, array $by_day ): string {


		$weekend = array() !== array_filter( array_keys( $by_day ), static fn( $d ) => (int) gmdate( 'N', (int) strtotime( $d ) ) > 5 );
		$body    = '<div class="fmc-cal card' . ( $weekend ? '' : ' no-weekend' ) . '"><div class="fmc-cal-head">';
		foreach ( self::WEEKDAYS as $i => $d ) {
			$body .= '<div' . ( $i > 4 ? ' class="is-weekend"' : '' ) . '>' . esc_html( $d ) . '</div>';
		}
		$body .= '</div>';
		$today = self::today();
		foreach ( self::weeks( $first ) as $week ) {
			$body .= '<div class="fmc-cal-week">';
			foreach ( $week as $i => $day ) {
				$class = 'fmc-cal-day' . ( $i > 4 ? ' is-weekend' : '' ) . ( '' === $day ? ' is-out' : '' ) . ( $day === $today ? ' is-today' : '' );
				$body .= '<div class="' . esc_attr( $class ) . '">';
				if ( '' !== $day ) {
					$body .= '<div class="fmc-cal-num">' . esc_html( (string) (int) substr( $day, 8 ) ) . '</div>';
					foreach ( $by_day[ $day ] ?? array() as $post ) {
						$body .= self::card( $post, $day );
					}
				}
				$body .= '</div>';
			}
			$body .= '</div>';
		}
		return $body . '</div>';
	}









	private static function day_html( string $day, array $actions, bool $today ): string {
		$weekday = self::WEEKDAYS[ (int) gmdate( 'N', (int) strtotime( $day ) ) - 1 ];
		$out     = '<section class="fmc-days-col' . ( $today ? ' is-today' : '' ) . '"><h2 class="fmc-days-h">' . self::nav_link(
			array(
				'fmc_view' => 'day',
				'fmc_day'  => $day,
			),
			$weekday . ' ' . (int) substr( $day, 8 ),
			'fmc-days-a'
		) . '</h2>';
		foreach ( $actions as $post ) {
			$out .= self::card( $post, $day );
		}
		return $out . ( $actions ? '' : '<p class="small text-secondary mb-0">Ninguna.</p>' ) . '</section>';
	}







	private static function running_html( array $running ): string {
		if ( ! $running ) {
			return '';
		}
		$out = '<h2 class="h6 mt-4">Siguen en curso</h2><div class="fmc-running">';
		foreach ( $running as $post ) {
			$out .= self::card( $post );
		}
		return $out . '</div>';
	}








	public static function days_of( string $view, string $day ): array {
		if ( 'week' !== $view ) {
			return array( $day );
		}
		$monday = (int) strtotime( '-' . ( (int) gmdate( 'N', (int) strtotime( $day ) ) - 1 ) . ' days', (int) strtotime( $day ) );
		return array_map( static fn( $i ) => gmdate( 'Y-m-d', (int) strtotime( "+$i days", $monday ) ), range( 0, 6 ) );
	}







	private static function days_screen( string $view ): array {
		$day   = self::day();
		$ts    = (int) strtotime( $day );
		$days  = self::days_of( $view, $day );
		$from  = $days[0];
		$to    = (string) end( $days );
		$step  = 'week' === $view ? '7 days' : '1 day';
		$shown = self::period( $from, $to );
		$by    = $shown['by'];
		$today = self::today();

		$body = '<div class="fmc-days card' . ( 'day' === $view ? ' is-one' : '' ) . '">';
		foreach ( $days as $d ) {
			$body .= self::day_html( $d, $by[ $d ] ?? array(), $d === $today );
		}
		$body   .= '</div>';
		$running = $shown['running'];
		$body   .= self::running_html( $running );

		$label = (int) substr( $from, 8 ) . ' de ' . self::MONTHS[ (int) gmdate( 'n', (int) strtotime( $from ) ) ] . ' de ' . gmdate( 'Y', (int) strtotime( $from ) );
		return array(
			'title' => 'week' === $view ? 'Semana del ' . $label : self::WEEKDAYS[ (int) gmdate( 'N', $ts ) - 1 ] . ' ' . $label,

			'count' => Screen::counted( self::distinct( $by ), 'acción', 'acciones' ) . ( 'week' === $view ? ' esta semana.' : ' este día.' ) . str_repeat( ' Además, ' . Screen::counted( count( $running ), 'sigue', 'siguen' ) . ' en curso.', (int) (bool) $running ),
			'prev'  => array(
				'fmc_view' => $view,
				'fmc_day'  => gmdate( 'Y-m-d', (int) strtotime( '-' . $step, $ts ) ),
			),
			'next'  => array(
				'fmc_view' => $view,
				'fmc_day'  => gmdate( 'Y-m-d', (int) strtotime( '+' . $step, $ts ) ),
			),
			'today' => array(
				'fmc_view' => $view,
				'fmc_day'  => $today,
			),
			'from'  => $from,
			'to'    => $to,
			'body'  => $body,
		);
	}













	private static function filters( bool $year = false ): array {
		$out = Lists::current_filters();
		unset( $out['fmc_month'], $out['fmc_view'] );
		if ( ! $year ) {
			unset( $out['fmc_year'] );
		}
		return $out;
	}






	private static function legend(): string {


		$here = array_filter(
			array(
				'fmc_view'  => Lists::arg( 'fmc_view' ),
				'fmc_month' => Lists::arg( 'fmc_month' ),
				'fmc_day'   => Lists::arg( 'fmc_day' ),
			),
			'strlen'
		);
		$chip = static function ( string $arg, string $value, string $css, string $html ) use ( $here ): string {

			list( $state, $more, $next ) = array(
				array( '', ' title="Ver solo estas"', $value ),
				array( ' is-active', ' aria-current="true" title="Quitar este filtro"', '' ),
			)[ (int) ( Lists::arg( $arg ) === $value ) ];
			$args                        = array_merge( self::filters( true ), array( Screen::ARG_TAB => 'actions' ), $here, array( $arg => $next ) );
			return '<a class="fmc-chip ' . esc_attr( $css ) . $state . '" href="' . esc_url( Screen::url( $args ) ) . '"' . $more . '>' . $html . '</a>';
		};
		$out  = '<div class="fmc-legend mb-3"><strong class="small me-2">Leyenda:</strong>';
		foreach ( A::SITUATIONS as $key => $label ) {
			$out .= $chip( 'fmc_situation', $key, 'fmc-sit-' . $key, esc_html( $label ) );
		}
		foreach ( A::funders() as $key => $label ) {
			if ( 'none' === $key ) {
				continue;
			}
			$out .= '<span class="fmc-chip"><i class="fmc-dot" style="background:' . esc_attr( self::FUNDER_COLOURS[ $key ] ) . '"></i>Asume: ' . esc_html( mb_strtolower( $label ) ) . '</span>';
		}
		$out .= '<span class="fmc-chip"><span class="fmc-ribbon">×2</span> Desdoble</span>';
		$out .= $chip( 'fmc_status', 'draft', 'is-draft', 'Borrador' );
		$out .= $chip( 'fmc_status', 'publish', '', '<span class="fmc-ribbon is-warn">!</span> Sin expediente' );
		return $out . '</div>';
	}








	public static function card( \WP_Post $post, string $day = '' ): string {
		$m         = static fn( string $key ): string => (string) get_post_meta( $post->ID, $key, true );
		$situation = A::situation( $post->ID );
		$funded    = $m( A::FUNDED_BY );
		$replicas  = (int) $m( A::REPLICAS );



		$waiting = 'publish' === A::delivery( $post );

		$dot = isset( self::FUNDER_COLOURS[ $funded ] ) && 'none' !== $funded ? '<i class="fmc-dot" style="background:' . esc_attr( self::FUNDER_COLOURS[ $funded ] ) . '" title="' . esc_attr( 'Asume: ' . A::funders()[ $funded ] ) . '"></i>' : '';
		$out = '<a class="fmc-ev fmc-abre-panel fmc-sit-' . esc_attr( '' !== $situation ? $situation : 'none' ) . ( 'draft' === $post->post_status ? ' is-draft' : '' ) . '" href="' . esc_url( Screen::url( array( Screen::ARG_EDIT => $post->ID ) ) ) . '" title="' . esc_attr( get_the_title( $post ) ) . '">';
		if ( $replicas > 1 ) {
			$out .= '<span class="fmc-ribbon">×' . esc_html( (string) $replicas ) . '</span>';
		}
		if ( $waiting ) {
			$out .= '<span class="fmc-ribbon is-warn" title="Sin expediente de perfeccionamiento">!</span>';
		}
		$out  .= '<span class="fmc-ev-title">' . esc_html( get_the_title( $post ) ) . '</span>';
		$today = '' !== $day ? Sessions::by_day( Sessions::clean( get_post_meta( $post->ID, A::SESSIONS, true ) ) )[ $day ] ?? array() : array();
		if ( $today ) {
			$out .= '<span class="fmc-ev-meta fmc-ev-time">' . esc_html( implode( ' · ', array_map( static fn( $s ) => $s['from'] . '–' . $s['to'], $today ) ) ) . '</span>';
		}

		if ( 'draft' === $post->post_status ) {
			$out .= '<span class="fmc-ev-meta">Borrador, sin entregar</span>';
		}


		foreach ( array_filter(
			array(
				array( 'fmc-ev-meta fmc-ev-ref', $m( A::INTERNAL_REF ) ),
				array( 'fmc-ev-meta fmc-ev-ref', $m( A::FILE_NUMBER ) ),
				array( 'fmc-ev-meta', Lists::terms( $post->ID, 'fmc_scope' ) ),
			),
			static fn( array $line ): bool => '' !== $line[1]
		) as $line ) {
			$out .= '<span class="' . esc_attr( $line[0] ) . '">' . esc_html( $line[1] ) . '</span>';
		}
		$venue = $m( A::VENUE_CENTRE );
		if ( '' !== $venue && false === strpos( $venue, Lists::terms( $post->ID, 'fmc_scope' ) ) ) {
			$out .= '<span class="fmc-ev-meta">En: ' . esc_html( $venue ) . '</span>';
		}


		$programmes = Lists::terms( $post->ID, 'fmc_programme' );
		if ( '' !== $dot || '' !== $programmes ) {
			$out .= '<span class="fmc-ev-meta">' . $dot . esc_html( trim( ( A::funders()[ $funded ] ?? '' ) . ( '' !== $programmes ? ' · ' . $programmes : '' ), ' ·' ) ) . '</span>';
		}
		return $out . Lists::incident_badge( $post->ID ) . '</a>';
	}
}
}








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










if ( ! class_exists( 'Fmc\PublicFront\Editor', false ) ) {
final class Editor {





	public const LEGACY_ADVISER = '_fmc_legacy_adviser';




	public const CODE_OPTION = 'fmc_design_code_last';




	public const ARCHIVED_META = '_fmc_replaced_archived';




	public const INCIDENT_WARNING = 'Una vez enviada no se puede modificar. Si es una cancelación o un cambio de fechas, se aplica a la acción en el momento.';




	public const INCIDENT_REMINDER = 'Recuerde que debe hacer también el trámite correspondiente en el sistema de gestión del servicio de perfeccionamiento.';








	public static function nonce_action( string $type, int $id ): string {
		return 'fmc_save_' . $type . '_' . $id;
	}













	public static function can_view( \WP_Post $post ): bool {
		if ( current_user_can( 'edit_post', $post->ID ) ) {
			return true;
		}
		switch ( $post->post_type ) {
			case PostTypes::DESIGN:
				return 'publish' === $post->post_status && current_user_can( 'read_post', $post->ID );
			case PostTypes::ACTION:

				return 'publish' === $post->post_status && ( current_user_can( 'read_private_fmc_actions' ) || current_user_can( 'edit_fmc_actions' ) );
			case PostTypes::INCIDENT:


				return current_user_can( PostTypes::CAP_RESOLVE ) || current_user_can( 'read_post', $post->ID );
			case PostTypes::SPEAKER:
				return 'publish' === $post->post_status && current_user_can( 'edit_fmc_speakers' );
		}
		return false;
	}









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






	private static function denied(): array {
		return array(
			'tab'   => '',
			'title' => 'No disponible',
			'body'  => '<div class="alert alert-warning">No existe o no tiene permiso para verlo.</div>',
		);
	}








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










	public static function render( string $type, ?\WP_Post $post, array $values, array $errors ): array {
		$id       = $post ? $post->ID : 0;
		$object   = get_post_type_object( $type );
		$tab      = Screen::tab_of( $type );
		$writable = false;
		$parent   = $post ? (int) $post->post_parent : absint( $values['_parent'] ?? Lists::arg( Screen::ARG_PARENT ) );





		$from = Lists::arg( Screen::ARG_DESIGN );
		if ( PostTypes::ACTION === $type && '' !== $from && ( ! absint( $from ) || ( PostTypes::DESIGN === get_post_type( absint( $from ) ) && 'publish' === get_post_status( absint( $from ) ) ) ) ) {
			$values += array( A::DESIGN_ID => absint( $from ) );
		}




		if ( ! $post && PostTypes::ACTION === $type ) {
			$me = get_current_user_id();
			if ( isset( Advisers::choices()[ $me ] ) ) {
				$values += array( A::ADVISER => $me );
				$scope   = Advisers::scope( $me );
				$values += $scope ? array( 'tax:' . Taxonomies::SCOPE => array( $scope ) ) : array();
			}
		}




		if ( PostTypes::ACTION === $type && '' !== Lists::arg( Screen::ARG_SCOPE ) ) {
			$chosen                               = absint( Lists::arg( Screen::ARG_SCOPE ) );
			$values[ 'tax:' . Taxonomies::SCOPE ] = $chosen ? array( $chosen ) : array();
		}


		if ( PostTypes::ACTION === $type && '' !== Lists::arg( Screen::ARG_VENUE ) ) {
			$values[ A::VENUE_CODE ] = '0' === Lists::arg( Screen::ARG_VENUE ) ? '' : Lists::arg( Screen::ARG_VENUE );
		}
		if ( PostTypes::ACTION === $type && '' !== Lists::arg( Screen::ARG_VIDEO ) ) {
			$values[ A::VIDEOCONFERENCE ] = '1' === Lists::arg( Screen::ARG_VIDEO );
		}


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




		$leave = PostTypes::SPEAKER === $type && $post && Screen::can_delete( $post );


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


			'subtitle' => $post && PostTypes::ACTION === $type ? A::file_numbers( $post->ID ) : '',
			'badges'   => $badges,
			'actions'  => self::header_actions( $type, $post ),
			'body'     => $body,
		);
	}










	public static function privacy_notice(): string {
		$text = (string) apply_filters(
			'fmc_privacy_notice',
			'<strong>Datos personales.</strong> Registre solo a quien imparte o va a impartir formación, y solo los datos que se piden aquí. Asegúrese de que la persona sabe que sus datos constan en este aplicativo para gestionar la formación. Si pide que se borren, dé de baja su ficha e indique el motivo.'
		);
		return '' !== $text ? '<div class="alert alert-info fmc-privacy" role="note">' . wp_kses_post( $text ) . '</div>' : '';
	}














	public static function incident_reminder(): string {
		return trim( wp_strip_all_tags( (string) apply_filters( 'fmc_incident_reminder', self::INCIDENT_REMINDER ) ) );
	}











	public static function next_code(): string {


		global $wpdb;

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

			if ( Catalogue::is_listed( $post ) ) {
				$out .= '<a class="btn btn-outline-primary btn-sm" href="' . esc_url( Catalogue::public_url( $post->ID ) ) . '" target="_blank" rel="noopener">Ver en el catálogo</a> ';
			}
		}


		if ( PostTypes::SPEAKER !== $type && ! self::trashes_draft( $type, $post ) && Screen::can_delete( $post ) ) {
			$out .= Screen::delete_form( $post, 'btn-sm' );
		}
		return $out;
	}








	private static function trashes_draft( string $type, ?\WP_Post $post ): bool {
		return PostTypes::ACTION === $type && $post && 'draft' === $post->post_status && Screen::can_delete( $post );
	}










	private static function buttons( string $type, ?\WP_Post $post ): string {
		$button = static fn( string $status, string $label, string $css ): string => '<button class="btn ' . $css . '" type="submit" name="fmc_status" value="' . esc_attr( $status ) . '">' . esc_html( $label ) . '</button> ';
		if ( PostTypes::INCIDENT === $type && ! $post ) {
			return $button( 'publish', 'Enviar la incidencia', 'btn-primary' );
		}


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



				$label = '<span class="form-label d-none d-md-block" aria-hidden="true">&nbsp;</span>';
				break;
			case 'select':
			case 'term':
			case 'design':
			case 'adviser':
			case 'centre':
				$choices = self::choices( $f, $key );
				$current = is_array( $value ) ? (string) ( $value[0] ?? '' ) : (string) $value;


				if ( ! empty( $f['closed'] ) && '' !== $current && ! isset( $choices[ $current ] ) && (string) ( $f['stored'] ?? '' ) === $current ) {
					$choices[ $current ] = $current . ' — ya no se usa';
				}



				$kept = absint( $current );
				if ( 'design' === $f['w'] && $kept && ! isset( $choices[ $kept ] ) && absint( $f['stored'] ?? 0 ) === $kept && PostTypes::DESIGN === get_post_type( $kept ) ) {
					$choices[ $kept ] = self::design_label( get_post( $kept ) );
				}

				$search = count( $choices ) > 10 ? ' data-fmc-ts data-placeholder="Escriba para buscar…"' : '';

				$hints = 0 === strpos( $key, 'tax:' ) ? self::term_hints( substr( $key, 4 ) ) : array();



				$urls = array();
				if ( 'design' === $f['w'] ) {
					$hints = self::design_hints( array_keys( $choices ) );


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



				$links  = ( ! empty( $f['sets'] ) ? ' data-fmc-sets="f[' . esc_attr( (string) $f['sets'] ) . ']"' : '' ) . self::refreshes( $f );
				$scopes = 'adviser' === $f['w'] && ! empty( $f['sets'] ) ? Advisers::scopes() : array();



				$gone  = 'adviser' === $f['w'] && '' !== $current && ! isset( Advisers::choices()[ (int) $current ] ) ? $current : '';
				$input = '<select class="form-select' . $invalid . '" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '"' . $search . $links . ( $hints ? ' data-fmc-hints' : '' ) . $disabled . '><option value="">—</option>';
				foreach ( $choices as $v => $text ) {
					$sets  = isset( $scopes[ (int) $v ] ) ? ' data-fmc-value="' . (int) $scopes[ (int) $v ] . '"' : '';
					$sets .= '' !== $gone && (string) $v === $gone ? ' data-fmc-gone="1"' : '';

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



				$choices = self::choices( $f, $key );
				$current = array_map( 'strval', array_filter( (array) $value ) );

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



		$out .= '<span data-fmc-sessions-online' . ( $online > 0 ? '' : ' hidden' ) . '>' . esc_html( self::online_note( $hours, $online ) ) . '</span></span>';
		return $out . '</div>';
	}








	private static function online_note( float $hours, float $online ): string {
		return $online > 0 ? ' + ' . ( $online + 0 ) . ' h en línea = ' . ( round( $hours + $online, 2 ) + 0 ) . ' h. Las horas en línea vienen del diseño: no se apuntan como sesión.' : '';
	}








	public static function shown( array $f, callable $read ): bool {
		foreach ( (array) ( $f['show'] ?? array() ) as $other => $wanted ) {
			if ( ! array_intersect( array_map( 'strval', (array) $read( $other ) ), $wanted ) ) {
				return false;
			}
		}
		return true;
	}














	private static function docs( ?\WP_Post $post, bool $can ): string {
		$current = Documents::of( $post ? $post->ID : 0 );
		$legacy  = array(
			'image'    => D::IMAGE,
			'design'   => D::DESIGN_FILE,
			'sessions' => D::SESSIONS_FILE,
			'support'  => D::SUPPORT_FILE,
		);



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



			if ( $can && ( $def['multiple'] || ! $current[ $kind ] ) ) {
				$out .= self::drop_zone( $kind, $def );
			}
			$out .= '</div>';
		}
		return $out . '</div>';
	}






	private static function post_max(): int {
		return (int) wp_convert_hr_to_bytes( (string) ini_get( 'post_max_size' ) );
	}












	private static function file_max( array $def ): int {
		$max = (int) $def['max_mb'] * MB_IN_BYTES;
		$php = (int) wp_convert_hr_to_bytes( (string) ini_get( 'upload_max_filesize' ) );
		return $php > 0 ? min( $max, $php ) : $max;
	}







	private static function file_rules( array $def ): string {
		$exts = explode( '|', implode( '|', array_keys( $def['mimes'] ) ) );
		$max  = self::file_max( $def );
		return ' accept="' . esc_attr( '.' . implode( ',.', $exts ) ) . '" data-fmc-exts="' . esc_attr( implode( ',', $exts ) ) . '" data-fmc-max="' . esc_attr( (string) $max ) . '"';
	}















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







	private static function icon( string $name ): string {
		$paths = array(
			'x'        => '<path d="M6 6l12 12M18 6L6 18"/>',
			'replace'  => '<path d="M4 9h13l-3-3M20 15H7l3 3"/>',
			'upload'   => '<path d="M12 16V4M7 9l5-5 5 5M5 20h14"/>',
			'download' => '<path d="M12 4v12M7 11l5 5 5-5M5 20h14"/>',
		);
		return '<svg class="fmc-icon" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $paths[ $name ] . '</svg>';
	}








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


		$query = self::posts_query( $type, ! empty( $f['active'] ) || 'design' === $f['w'] );
		if ( PostTypes::SPEAKER === $type ) {
			return self::speaker_choices( get_posts( $query ), (int) ( $f['design'] ?? 0 ), (string) ( $f['island'] ?? '' ) );
		}
		$out = array();
		foreach ( get_posts( $query ) as $p ) {
			$out[ $p->ID ] = self::design_label( $p );
		}

		unset( $out[ (int) ( $f['post'] ?? 0 ) ] );
		return $out;
	}















	private static function adviser_choices( int $stored, int $action = 0 ): array {
		$choices = Advisers::choices();
		if ( ! $stored || isset( $choices[ $stored ] ) ) {
			return $choices;
		}


		$user               = get_user_by( 'id', $stored );
		$name               = $user instanceof \WP_User ? $user->display_name : (string) get_post_meta( $action, A::ADVISER_NAME, true );
		$choices[ $stored ] = ( '' !== $name ? $name : 'Cuenta ' . $stored ) . ' — ya no es asesoría';

		return $choices;
	}

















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














	private static function centre_choices( string $stored, int $action, int $scope = 0 ): array {
		$centre = self::scope_centre( $scope );
		$out    = array();
		foreach ( CentreCatalogue::active_options( (string) ( $centre['code'] ?? '' ), (string) ( $centre['island'] ?? '' ) ) as $code => $name ) {
			$out[ $code ] = CentreCatalogue::label( (string) $code, $name );
		}
		if ( '' !== $stored && ! isset( $out[ $stored ] ) ) {


			$suffix         = CentreCatalogue::is_active( $stored ) ? ' — fuera del ámbito elegido' : ' — ya no está activo';
			$out[ $stored ] = CentreCatalogue::label( $stored, (string) get_post_meta( $action, A::VENUE_CENTRE, true ) ) . $suffix;
		}
		return $out;
	}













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













	private static function centre_help( int $action, string $code, bool $can, int $scope = 0 ): string {
		$help   = '';
		$centre = self::scope_centre( $scope );
		if ( $can && null !== $centre ) {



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










	private static function kept_label( int $id ): string {
		$post = get_post( $id );
		if ( ! $post instanceof \WP_Post || PostTypes::DESIGN !== $post->post_type || ! current_user_can( 'read_post', $id ) ) {
			return 'Un diseño que ya no se ofrece';
		}
		return self::design_label( $post );
	}







	private static function design_label( \WP_Post $p ): string {
		$code  = (string) get_post_meta( $p->ID, D::CODE, true );
		$kind  = D::TYPES[ (string) get_post_meta( $p->ID, D::TYPE, true ) ] ?? '';
		$notes = array_filter( array( $kind, 'publish' !== $p->post_status ? Lists::DESIGN_STATUSES[ PostTypes::design_status( $p->post_status ) ][0] ?? '' : '' ) );
		return ( '' !== $code ? $code . ' · ' : '' ) . get_the_title( $p ) . ( $notes ? ' (' . implode( ', ', $notes ) . ')' : '' );
	}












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

			$rank[ $p->ID ] = array( (int) $off, (int) ! isset( $recommended[ $p->ID ] ), $reach ? $reach : PHP_INT_MAX, $had );
			$details        = self::speaker_details( $p->ID, null !== $hours ? $had : null, $given, $off );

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







	private static function programme_hours( int $design ): ?array {
		$terms = $design ? wp_get_object_terms( $design, Taxonomies::PROGRAMME, array( 'fields' => 'ids' ) ) : array();
		if ( ! is_array( $terms ) || ! $terms ) {
			return null;
		}
		return Speakers::hours_in( array_map( 'intval', $terms ), SchoolYear::of( current_time( 'Y-m-d' ) ) );
	}







	private static function hours_label( float $hours ): string {
		return str_replace( '.', ',', (string) round( $hours, 1 ) ) . ' h';
	}












	private static function refreshes( array $f ): string {
		$names = array_map( static fn( $key ) => 'f[' . $key . ']', (array) ( $f['refreshes'] ?? array() ) );
		return ( $names ? ' data-fmc-refreshes="' . esc_attr( implode( ',', $names ) ) . '"' : '' ) . ( ! empty( $f['arg'] ) ? ' data-fmc-arg="' . esc_attr( (string) $f['arg'] ) . '"' : '' );
	}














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













	private static function digcomp_field( string $id, bool $can, string $value ): string {
		$out = '';
		if ( $can ) {
			$out .= '<div class="mt-2"><button type="button" class="btn btn-outline-primary btn-sm" data-fmc-tool="' . esc_attr( $id ) . '" data-fmc-tool-url="' . esc_url( self::digcomp_tool() ) . '">Elegir los indicadores en elidd</button></div>';
		}
		return $out . ( '' !== $value ? self::digcomp( $value ) : '' );
	}






	public static function digcomp_tool(): string {
		return (string) apply_filters( 'fmc_digcomp_tool', DigComp::TOOL );
	}







	public static function digcomp( string $url ): string {
		$profile = DigComp::profile( $url );
		if ( array() === $profile ) {
			return '<div class="form-text text-warning">En esa dirección no se ha encontrado ninguna competencia.</div>';
		}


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







	private static function action_summary( \WP_Post $post ): string {
		$m        = static fn( string $k ): float => (float) get_post_meta( $post->ID, $k, true );
		$hours    = $m( A::HOURS_ONSITE ) + $m( A::HOURS_ONLINE );
		$replicas = max( 1, (int) $m( A::REPLICAS ) );

		$items = array(

			'Estado'        => A::DELIVERY[ A::delivery( $post ) ] ?? '',
			'Curso escolar' => \Fmc\Domain\SchoolYear::of( (string) get_post_meta( $post->ID, A::START, true ) ),

			'Modalidad'     => D::MODALITIES[ (string) get_post_meta( $post->ID, A::MODALITY, true ) ] ?? '',

			'Horas totales' => 'cancelled' === A::situation( $post->ID ) ? 'Cancelada' : ( $hours ? ( $hours + 0 ) . ' h' . ( $replicas > 1 ? ' (' . ( $hours * $replicas + 0 ) . ' h con el desdoble)' : '' ) : '' ),
			'Ponentes'      => (string) count( array_filter( (array) get_post_meta( $post->ID, A::SPEAKERS, true ) ) ),
		);
		$out   = '<div class="fmc-counters mb-4">';
		foreach ( $items as $label => $value ) {
			$out .= '<div class="fmc-counter"><strong>' . esc_html( '' !== $value ? $value : '—' ) . '</strong><span>' . esc_html( $label ) . '</span></div>';
		}
		return $out . '</div>';
	}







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






	public static function save(): void {

		$type = isset( $_POST['fmc_type'] ) ? sanitize_key( wp_unslash( $_POST['fmc_type'] ) ) : '';
		$id   = isset( $_POST['fmc_id'] ) ? absint( $_POST['fmc_id'] ) : 0;

		if ( ! isset( PostTypes::definitions()[ $type ] ) ) {
			Screen::leave( Screen::url( array( Screen::ARG_NOTICE => 'denied' ) ) );
		}
		check_admin_referer( self::nonce_action( $type, $id ), '_fmc_nonce' );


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

		$was_start     = $post ? (string) get_post_meta( $post->ID, A::START, true ) : '';
		$was_situation = $post ? (string) get_post_meta( $post->ID, A::SITUATION, true ) : '';
		$was_venue     = $post ? (string) get_post_meta( $post->ID, A::VENUE_CODE, true ) : '';

		$archiving = PostTypes::DESIGN === $type && PostTypes::ARCHIVED === self::next_status( $type, $post, $status );


		$drafting = PostTypes::DESIGN === $type && 'draft' === self::next_status( $type, $post, $status );
		$sessions = array();
		foreach ( $fields as $key => $f ) {
			if ( in_array( $f['w'], array( 'docs', 'legacy' ), true ) || ! self::can_write( $type, $key, $id ) ) {
				continue;
			}
			$writable[ $key ] = true;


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


		$read = static function ( string $k ) use ( &$values, $post ) {
			return array_key_exists( $k, $values ) ? $values[ $k ] : self::value( $post, $k );
		};
		foreach ( $values as $key => $value ) {
			$f = $fields[ $key ];
			if ( ! self::shown( $f, $read ) ) {



				if ( $post && 'tax:' . Taxonomies::PROGRAMME === $key && (string) self::value( $post, A::FUNDED_BY ) === (string) $read( A::FUNDED_BY ) ) {
					unset( $values[ $key ] );
					continue;
				}

				$values[ $key ] = is_array( $value ) ? array() : '';
				continue;
			}
			if ( isset( $errors[ $key ] ) ) {
				continue;
			}
			$empty = '' === $value || array() === $value;

			$missing = $empty || ( 'number' === $f['w'] && ! isset( $f['min'] ) && (float) $value <= 0 );
			if ( ! empty( $f['req'] ) && $missing && ! $archiving && ! ( $drafting && 'post_title' !== $key ) && ! ( 'post_title' === $key && PostTypes::ACTION === $type ) ) {
				$errors[ $key ] = 'Falta rellenar «' . $f['label'] . '».';
				continue;
			}
			if ( ! $empty && 'number' === $f['w'] && ( ( isset( $f['min'] ) && (float) $value < $f['min'] ) || ( isset( $f['max'] ) && (float) $value > $f['max'] ) ) ) {
				$errors[ $key ] = '«' . $f['label'] . '» tiene que estar entre ' . (int) ( $f['min'] ?? 0 ) . ' y ' . (int) $f['max'] . '.';
				continue;
			}

			$others = PostTypes::DESIGN === $type ? array_map( 'intval', (array) $read( D::REPLACES ) ) : array();
			if ( ! $empty && ! empty( $f['unique'] ) && ! $archiving && self::taken( $type, $key, (string) $value, $id, $others ) ) {
				$errors[ $key ] = 'Ya hay otro con ese valor en «' . $f['label'] . '».';
			}
		}



		if ( PostTypes::ACTION === $type && ! empty( $values[ A::SESSIONS ] ) && ! isset( $errors[ A::SESSIONS ] ) ) {
			$outside = Sessions::outside( $values[ A::SESSIONS ], (string) $read( A::START ), (string) $read( A::END ) );
			if ( '' !== $outside ) {
				$errors[ A::SESSIONS ] = $outside;
			}
		}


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


		if ( PostTypes::ACTION === $type && ! empty( $values[ A::DESIGN_ID ] ) && ( ! $post || '' === trim( $post->post_title ) || (int) get_post_meta( $post->ID, A::DESIGN_ID, true ) !== (int) $values[ A::DESIGN_ID ] ) ) {
			$postarr['post_title'] = get_the_title( (int) $values[ A::DESIGN_ID ] );
		}


		if ( PostTypes::ACTION === $type && ( ! $post || '' === (string) get_post_meta( $post->ID, A::INTERNAL_REF, true ) ) ) {
			$values[ A::INTERNAL_REF ] = A::internal_ref( get_current_user_id() );
		}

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

			if ( '' === $value || array() === $value ) {
				delete_post_meta( $id, $key );
				continue;
			}
			update_post_meta( $id, $key, $value );
		}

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




















	private static function incident_effect( int $incident, int $action ): void {
		$m       = static fn( int $id, string $key ): string => (string) get_post_meta( $id, $key, true );
		$request = $m( $incident, I::REQUEST );
		$start   = $m( $incident, I::NEW_START );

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

		foreach ( array_filter( $was, 'strlen' ) as $key => $value ) {
			update_post_meta( $incident, $key, $value );
		}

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














	private static function venue_name( int $action, string $code, string $was ): void {
		$centre = CentreCatalogue::find( $code );
		if ( null !== $centre ) {
			update_post_meta( $action, A::VENUE_CENTRE, $centre['name'] );
		} elseif ( '' === $code && '' !== $was ) {
			delete_post_meta( $action, A::VENUE_CENTRE );
		}
	}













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











	private static function hint_html( string $text, string $url ): string {
		$out = esc_html( $text );
		if ( '' !== $text && '' !== $url ) {
			$out .= ' <a href="' . esc_url( $url ) . '" target="_blank" rel="noopener">Ver la ficha del diseño</a>';
		}
		return $out;
	}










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















	private static function check_choices( array $fields, array &$values, ?\WP_Post $post ): array {
		$errors = array();
		foreach ( $values as $key => $value ) {
			$w     = $fields[ $key ]['w'];
			$error = self::check_account( $w, $value, $post, (string) $key );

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











	public static function taken( string $type, string $key, string $value, int $id, array $others = array() ): bool {

		$args = array(
			'post_type'      => $type,
			'post_status'    => array( 'publish', 'pending', 'draft', 'private' ),
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'no_found_rows'  => true,
			'post__not_in'   => array_merge( array( $id ), $others ), 
		);
		if ( 'post_title' === $key ) {
			$args['title'] = $value;
		} else {
			$args['meta_query'] = array( 
				array(
					'key'   => $key,
					'value' => $value,
				),
			);
		}
		return array() !== get_posts( $args );
	}









	public static function next_status( string $type, ?\WP_Post $post, string $requested ): string {
		$current = $post ? $post->post_status : '';
		if ( PostTypes::DESIGN === $type ) {

			$current = PostTypes::design_status( $current );

			$moves = in_array( $requested, array( 'publish', PostTypes::ARCHIVED ), true ) || ( PostTypes::ARCHIVED === $current && '' !== $requested );
			if ( $moves && ! current_user_can( 'publish_fmc_designs' ) ) {
				return '' !== $current ? $current : 'draft';
			}
			return in_array( $requested, array( 'draft', 'publish', PostTypes::ARCHIVED ), true ) ? $requested : ( '' !== $current ? $current : 'draft' );
		}
		if ( PostTypes::ACTION === $type ) {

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

		return (bool) wp_mail( $to, 'Incidencia' . ( '' !== $kind ? ' (' . mb_strtolower( $kind ) . ')' : '' ) . ': ' . wp_strip_all_tags( get_the_title( $action ) ), implode( "\n", $lines ) );
	}












	public static function can_open_incident( int $action ): bool {
		if ( PostTypes::ACTION !== get_post_type( $action ) || ( 'publish' !== get_post_status( $action ) && ! current_user_can( 'edit_post', $action ) ) ) {
			return false;
		}
		$me = get_current_user_id();
		return current_user_can( 'edit_fmc_incidents' )
			&& ( current_user_can( 'edit_post', $action ) || (int) get_post_field( 'post_author', $action ) === $me || PostTypes::same_scope( $me, $action ) );
	}
}
}








namespace Fmc\PublicFront;

use Fmc\Meta\SpeakerMetaKeys;
use Fmc\PostType\PostTypes;









if ( ! class_exists( 'Fmc\PublicFront\Screen', false ) ) {
final class Screen {

	public const ARG_TAB    = 'fmc_tab';
	public const ARG_EDIT   = 'fmc_edit';
	public const ARG_NEW    = 'fmc_new';
	public const ARG_PARENT = 'fmc_parent';





	public const ARG_DESIGN = 'fmc_diseno';





	public const ARG_SCOPE = 'fmc_ambito';





	public const ARG_VENUE = 'fmc_centro';
	public const ARG_VIDEO = 'fmc_video';

	public const ARG_NOTICE = 'fmc_notice';




	private const DONE = array(
		PostTypes::DESIGN   => array( 'Diseño guardado.', 'Diseño creado.' ),
		PostTypes::ACTION   => array( 'Acción guardada.', 'Acción creada.' ),
		PostTypes::SPEAKER  => array( 'Ponente guardado.', 'Ponente creado.' ),
		PostTypes::INCIDENT => array( 'Incidencia guardada.', 'Incidencia creada.' ),
	);




	public const ARG_FRAME = 'fmc_marco';




	public const APP_NAME = 'Planificador de formación';







	public const TITLES = array(
		'actions'   => 'Planificación de acciones formativas',
		'designs'   => 'Diseño de acciones formativas',
		'speakers'  => 'Ponentes',
		'incidents' => 'Incidencias',
	);




	public const BOOTSTRAP = array(
		'css'     => 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css',
		'css_sri' => 'sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX',
		'js'      => 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js',
		'js_sri'  => 'sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu',
	);




	public const BOOTSTRAP_ICONS = array(
		'css'     => 'https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css',
		'css_sri' => 'sha384-nWN3KqaaVcbEsCjLSV+2jMjh62Iny/+mN3srM8TZeM8N6aj7eDl5wwYggjAJ4/sJ',
	);




	public const SWEETALERT = array(
		'js'     => 'https://cdn.jsdelivr.net/npm/sweetalert2@11.26.25/dist/sweetalert2.all.min.js',
		'js_sri' => 'sha384-nLoOnA/BDh8A/jxqtckg4DumuCGOBYUnNJLZdQz/zfYNp3wcjGSoWTAzgko06G/2',
	);






	public const TOM_SELECT = array(
		'js'      => 'https://cdn.jsdelivr.net/npm/tom-select@2.6.2/dist/js/tom-select.complete.min.js',
		'js_sri'  => 'sha384-1mYKSrq1Nu5YJmWrIU9cvwWQlUyyukJJM9XMkAxY03nb/T69CK+Sn7rjFxVU3SSM',
		'css'     => 'https://cdn.jsdelivr.net/npm/tom-select@2.6.2/dist/css/tom-select.bootstrap5.min.css',
		'css_sri' => 'sha384-qNqaCnsmyTrYVwmqv4/4PcwMK8ZFAQnYPpVjWor+6cX6rKsPhebzu8vO2J3s+VZg',
	);






	public static function register(): void {
		add_action( 'template_redirect', array( self::class, 'route' ), 1 );
		add_filter( 'login_redirect', array( self::class, 'login_redirect' ), 10, 2 );
		add_filter( 'show_admin_bar', array( self::class, 'show_admin_bar' ), 100 );
	}













	public static function show_admin_bar( $show = false ): bool {
		unset( $show );
		if ( self::framed() || ! is_user_logged_in() ) {
			return false;
		}
		if ( current_user_can( 'manage_options' ) ) {
			return true;
		}
		$key = 'wpfront_ure_user_switching_stack_' . COOKIEHASH;
		if ( ! class_exists( '\\WPFront\\URE\\WPFront_User_Role_Editor_Utils' ) || ! isset( $_COOKIE[ $key ] ) || ! is_string( $_COOKIE[ $key ] ) ) {
			return false;
		}

		$stack = explode( '-', (string) \WPFront\URE\WPFront_User_Role_Editor_Utils::decrypt( sanitize_text_field( wp_unslash( $_COOKIE[ $key ] ) ) ), 4 );
		if ( count( $stack ) < 3 || COOKIEHASH !== $stack[0] || ! ctype_digit( $stack[1] ) ) {
			return false;
		}
		$age   = time() - (int) $stack[1];
		$users = explode( ',', $stack[2] );
		return $age >= 0 && $age <= 12 * HOUR_IN_SECONDS && ctype_digit( $users[0] ) && user_can( (int) $users[0], 'manage_options' );
	}








	public static function login_redirect( $redirect_to, $requested ) {
		if ( '' === (string) $requested || admin_url() === (string) $requested ) {
			return home_url( '/' );
		}
		return (string) $redirect_to;
	}






	public static function tabs(): array {
		$tabs    = array();
		$actions = current_user_can( 'edit_fmc_actions' ) || current_user_can( 'read_private_fmc_actions' );
		if ( $actions ) {
			$tabs['actions'] = array(
				'label' => self::TITLES['actions'],
				'type'  => PostTypes::ACTION,
			);
		}
		$tabs['designs'] = array(
			'label' => self::TITLES['designs'],
			'type'  => PostTypes::DESIGN,
		);
		if ( current_user_can( 'edit_fmc_speakers' ) ) {
			$tabs['speakers'] = array(
				'label' => self::TITLES['speakers'],
				'type'  => PostTypes::SPEAKER,
			);
		}
		if ( current_user_can( 'edit_fmc_incidents' ) || current_user_can( 'read_private_fmc_incidents' ) ) {
			$tabs['incidents'] = array(
				'label' => self::TITLES['incidents'],
				'type'  => PostTypes::INCIDENT,
			);
		}
		return $tabs;
	}







	public static function tab_of( string $type ): string {
		$map = array(
			PostTypes::ACTION   => 'actions',
			PostTypes::DESIGN   => 'designs',
			PostTypes::SPEAKER  => 'speakers',
			PostTypes::INCIDENT => 'incidents',
		);
		return $map[ $type ] ?? 'designs';
	}







	public static function url( array $args = array() ): string {

		if ( self::framed() && ! array_key_exists( self::ARG_FRAME, $args ) ) {
			$args[ self::ARG_FRAME ] = '1';
		}
		return add_query_arg( array_filter( $args, static fn( $v ) => '' !== $v && null !== $v ), home_url( '/' ) );
	}









	public static function counted( int $n, string $one, string $many ): string {
		return number_format_i18n( $n ) . ' ' . ( 1 === $n ? $one : $many );
	}






	public static function framed(): bool {



		$mode = isset( $_SERVER['HTTP_SEC_FETCH_MODE'] ) ? sanitize_key( wp_unslash( $_SERVER['HTTP_SEC_FETCH_MODE'] ) ) : '';

		return 'navigate' !== $mode && isset( $_REQUEST[ self::ARG_FRAME ] ) && '1' === $_REQUEST[ self::ARG_FRAME ];
	}






	public static function route(): void {
		if ( ! is_front_page() ) {
			return;
		}


		if ( '' !== Lists::arg( Documents::ARG ) ) {
			Documents::serve();
			return;
		}

		if ( Catalogue::asked() ) {
			nocache_headers();

			echo self::document( Catalogue::screen() );
			exit;
		}
		if ( ! is_user_logged_in() ) {
			wp_safe_redirect( wp_login_url( home_url( '/' ) ) );
			exit;
		}
		nocache_headers();


		if ( isset( $_POST['fmc_delete'] ) ) {
			self::delete( absint( $_POST['fmc_delete'] ) ); 
			return;
		}

		if ( isset( $_POST['fmc_save'] ) ) {
			Editor::save();
			return;
		}


		$edit = isset( $_GET[ self::ARG_EDIT ] ) ? absint( $_GET[ self::ARG_EDIT ] ) : 0;
		$new  = isset( $_GET[ self::ARG_NEW ] ) ? sanitize_key( wp_unslash( $_GET[ self::ARG_NEW ] ) ) : '';
		$tab  = isset( $_GET[ self::ARG_TAB ] ) ? sanitize_key( wp_unslash( $_GET[ self::ARG_TAB ] ) ) : '';


		$tabs = self::tabs();


		if ( '' !== Lists::arg( 'fmc_csv' ) && isset( $tabs[ $tab ] ) && PostTypes::SPEAKER !== $tabs[ $tab ]['type'] ) {
			Lists::csv( $tabs[ $tab ]['type'] );
			exit;
		}
		if ( $edit || '' !== $new ) {
			$screen = Editor::screen( $edit, $new );
		} elseif ( Help::asked() && Help::available() ) {
			$screen = Help::screen();
		} else {
			if ( ! isset( $tabs[ $tab ] ) ) {
				$tab = (string) array_key_first( $tabs );
			}

			$screen = 'actions' === $tab && 'list' !== Calendar::view() ? Calendar::screen() : Lists::screen( $tab, $tabs[ $tab ]['type'] );
		}


		echo self::document( $screen );
		exit;
	}















	public static function deployment_chrome(): array {
		$chrome = (array) apply_filters(
			'fmc_chrome',
			array(
				'head'   => '',
				'brand'  => '',
				'footer' => '',
			)
		);
		return array(
			'head'   => (string) ( $chrome['head'] ?? '' ),
			'brand'  => (string) ( $chrome['brand'] ?? '' ),
			'footer' => (string) ( $chrome['footer'] ?? '' ),
		);
	}







	public static function document( array $screen ): string {
		if ( self::framed() ) {
			return self::fragment( $screen );
		}
		$chrome = self::deployment_chrome();
		$out    = '<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">';
		$out   .= '<title>' . esc_html( $screen['title'] . ' · ' . self::APP_NAME ) . '</title>';


		$out .= '<link rel="stylesheet" href="' . esc_url( self::BOOTSTRAP['css'] ) . '" integrity="' . esc_attr( self::BOOTSTRAP['css_sri'] ) . '" crossorigin="anonymous">';

		$out .= '<link rel="stylesheet" href="' . esc_url( self::BOOTSTRAP_ICONS['css'] ) . '" integrity="' . esc_attr( self::BOOTSTRAP_ICONS['css_sri'] ) . '" crossorigin="anonymous">';


		$out .= '<link rel="stylesheet" href="' . esc_url( self::TOM_SELECT['css'] ) . '" integrity="' . esc_attr( self::TOM_SELECT['css_sri'] ) . '" crossorigin="anonymous">';
		$bar  = self::admin_bar();
		$out .= '<style>' . Assets::css() . '</style>' . $bar['head'] . $chrome['head'] . '</head><body class="fmc' . ( '' !== $bar['body'] ? ' admin-bar' : '' ) . '">' . $bar['body'];
		$out .= empty( $screen['public'] ) ? self::chrome( $screen['tab'], $chrome['brand'] ) : self::public_chrome( $chrome['brand'] );





		$tabs = empty( $screen['public'] ) ? self::tabs() : array();
		$echo = (string) ( $tabs[ $screen['tab'] ]['label'] ?? '' ) === $screen['title'] && empty( $screen['back'] ) && empty( $screen['badges'] );
		$bare = $echo && empty( $screen['subtitle'] );
		$out .= '<div class="fmc-head' . ( $bare ? ' is-bare' : '' ) . '"><div class="container d-flex flex-wrap align-items-start gap-3">';
		$out .= '<div class="me-auto">' . ( $screen['back'] ?? '' ) . '<h1 class="' . ( $echo ? 'visually-hidden' : 'fmc-h1' ) . '">' . esc_html( $screen['title'] ) . ( $screen['badges'] ?? '' ) . '</h1>';
		if ( ! empty( $screen['subtitle'] ) ) {
			$out .= '<p class="fmc-sub">' . esc_html( $screen['subtitle'] ) . '</p>';
		}
		$out .= '</div>' . ( $screen['actions'] ?? '' ) . '</div></div>';

		$out .= '<main class="container py-4">' . self::notice() . $screen['body'] . '</main>';


		$out .= '<footer class="fmc-foot"><div class="container">' . $chrome['footer'] . '</div></footer>';


		$out .= '<script src="' . esc_url( self::BOOTSTRAP['js'] ) . '" integrity="' . esc_attr( self::BOOTSTRAP['js_sri'] ) . '" crossorigin="anonymous"></script>';

		$out .= '<script src="' . esc_url( self::TOM_SELECT['js'] ) . '" integrity="' . esc_attr( self::TOM_SELECT['js_sri'] ) . '" crossorigin="anonymous"></script>';

		$out .= '<script src="' . esc_url( self::SWEETALERT['js'] ) . '" integrity="' . esc_attr( self::SWEETALERT['js_sri'] ) . '" crossorigin="anonymous"></script>';


		$out .= '<script src="' . esc_url( includes_url( 'js/tinymce/tinymce.min.js' ) ) . '"></script>';
		$out .= '<script>window.fmcTinymceBase = ' . wp_json_encode( includes_url( 'js/tinymce' ) ) . ';</script>';
		$out .= '<script>' . Assets::contents( 'js/fmc-app.js' ) . '</script>';
		$out .= $bar['foot'] . '</body></html>';
		return $out;
	}












	private static function admin_bar(): array {
		global $wp_admin_bar;
		$none = array(
			'head' => '',
			'body' => '',
			'foot' => '',
		);
		if ( ! is_admin_bar_showing() || ! is_object( $wp_admin_bar ) ) {
			return $none;
		}
		ob_start();
		wp_print_styles( array( 'admin-bar' ) );
		$head = (string) ob_get_clean() . '<style>html{margin-top:32px!important}@media screen and (max-width:782px){html{margin-top:46px!important}}</style>';
		ob_start();
		wp_admin_bar_render();
		$body = (string) ob_get_clean();
		ob_start();
		wp_print_scripts( array( 'admin-bar' ) );
		return array(
			'head' => $head,
			'body' => $body,
			'foot' => (string) ob_get_clean(),
		);
	}










	public static function fragment( array $screen ): string {
		$out = '<div class="fmc-fragment" data-fmc-title="' . esc_attr( $screen['title'] ) . '">';
		if ( ! empty( $screen['badges'] ) || ! empty( $screen['actions'] ) ) {
			$out .= '<div class="d-flex flex-wrap align-items-center gap-2 mb-3">' . ( $screen['badges'] ?? '' ) . '<span class="ms-auto">' . ( $screen['actions'] ?? '' ) . '</span></div>';
		}
		return $out . self::notice() . $screen['body'] . '</div>';
	}












	private static function chrome( string $current, string $brand = '' ): string {
		$user = wp_get_current_user();
		$name = (string) $user->display_name;
		$out  = '<header class="fmc-top"><div class="container fmc-top-in">' . $brand;
		$out .= '<a class="fmc-brand" href="' . esc_url( home_url( '/' ) ) . '">' . esc_html( self::APP_NAME ) . '</a>';
		$out .= '<details class="fmc-yo"><summary><span class="fmc-avatar" aria-hidden="true">' . esc_html( strtoupper( mb_substr( $name, 0, 1 ) ) ) . '</span>';
		$out .= '<span class="fmc-yo-txt"><strong>' . esc_html( $name ) . '</strong><small>' . esc_html( self::role_label( $user ) ) . '</small></span></summary><div class="fmc-yo-menu">';
		if ( current_user_can( 'manage_options' ) ) {
			$out .= '<a href="' . esc_url( admin_url() ) . '">Escritorio</a>';
		}

		if ( current_user_can( 'switch_users' ) ) {
			$out .= '<a href="' . esc_url( admin_url( 'users.php' ) ) . '">Ver como otro usuario</a>';
		}
		$out .= '<a href="' . esc_url( wp_logout_url( home_url( '/' ) ) ) . '">Salir</a></div></details>';
		$out .= '</div></header>';

		$out .= '<nav class="fmc-nav" aria-label="Secciones"><div class="container"><ul class="nav">';
		foreach ( self::tabs() as $key => $tab ) {
			$active = $key === $current;
			$out   .= '<li class="nav-item"><a class="nav-link' . ( $active ? ' active' : '' ) . '"' . ( $active ? ' aria-current="page"' : '' ) . ' href="' . esc_url( self::url( array( self::ARG_TAB => $key ) ) ) . '">' . esc_html( $tab['label'] ) . '</a></li>';
		}
		$out .= Help::tab( Help::TAB === $current );
		$out .= '</ul></div></nav>';
		return $out;
	}







	private static function public_chrome( string $brand ): string {
		$in = is_user_logged_in()
			? '<a class="btn btn-outline-primary btn-sm" href="' . esc_url( home_url( '/' ) ) . '">Ir al aplicativo</a>'
			: '<a class="btn btn-outline-primary btn-sm" href="' . esc_url( wp_login_url( home_url( '/' ) ) ) . '">Entrar</a>';
		return '<header class="fmc-top"><div class="container fmc-top-in">' . $brand . '<a class="fmc-brand" href="' . esc_url( Catalogue::url() ) . '">' . esc_html( self::APP_NAME ) . '</a><span class="ms-auto">' . $in . '</span></div></header>';
	}







	public static function role_label( \WP_User $user ): string {
		$names = wp_roles()->role_names;
		foreach ( array( 'administrator', 'fmc_curator', 'fmc_adviser', 'fmc_training_service' ) as $role ) {
			if ( in_array( $role, (array) $user->roles, true ) ) {
				return 'administrator' === $role ? 'Administración' : translate_user_role( $names[ $role ] ?? $role );
			}
		}
		return '';
	}






	private static function notice(): string {



		$type  = isset( $_GET[ self::ARG_EDIT ] ) ? (string) get_post_type( absint( wp_unslash( $_GET[ self::ARG_EDIT ] ) ) ) : '';
		$done  = self::DONE[ $type ] ?? array( 'Guardado.', 'Creado.' );
		$texts = array(
			'saved'   => array( 'success', $done[0] ),
			'created' => array( 'success', $done[1] ),
			'denied'  => array( 'danger', 'No tiene permiso para hacer eso.' ),
			'trashed' => array( 'success', 'Enviado a la papelera. Se puede recuperar desde el escritorio.' ),
			'reason'  => array( 'warning', 'Para dar de baja a un ponente hay que indicar el motivo.' ),
		);

		$key = isset( $_GET[ self::ARG_NOTICE ] ) ? sanitize_key( wp_unslash( $_GET[ self::ARG_NOTICE ] ) ) : '';
		$out = isset( $texts[ $key ] ) ? '<div class="alert alert-' . esc_attr( $texts[ $key ][0] ) . '" role="status">' . esc_html( $texts[ $key ][1] ) . '</div>' : '';


		$problems = get_transient( 'fmc_problems_' . get_current_user_id() );
		if ( is_array( $problems ) && $problems ) {
			delete_transient( 'fmc_problems_' . get_current_user_id() );
			$out .= '<div class="alert alert-warning" role="alert"><strong>Algunos documentos no se han subido:</strong><ul class="mb-0">';
			foreach ( $problems as $problem ) {
				$out .= '<li>' . esc_html( (string) $problem ) . '</li>';
			}
			$out .= '</ul></div>';
		}
		return $out;
	}
















	public static function can_delete( \WP_Post $post ): bool {
		if ( PostTypes::SPEAKER === $post->post_type && 'trash' !== $post->post_status ) {
			return current_user_can( 'delete_post', $post->ID );
		}
		if ( PostTypes::ACTION === $post->post_type ) {


			if ( 'draft' === $post->post_status || current_user_can( 'delete_others_fmc_actions' ) ) {
				return current_user_can( 'delete_post', $post->ID );
			}
		}
		return current_user_can( 'manage_options' ) && current_user_can( 'delete_post', $post->ID );
	}












	public static function trash_form( \WP_Post $post ): string {
		return '<form id="fmc-baja-' . esc_attr( (string) $post->ID ) . '" method="post" action="' . esc_url( home_url( '/' ) ) . '" data-fmc-reason data-fmc-confirm="' . esc_attr( '¿Dar de baja a «' . get_the_title( $post ) . '»?' ) . '" data-fmc-confirm-text="Su ficha pasa a la papelera y deja de verse en el aplicativo. Se guarda quién la dio de baja, cuándo y por qué." data-fmc-confirm-button="Dar de baja">'
			. wp_nonce_field( 'fmc_delete_' . $post->ID, '_fmc_nonce', true, false )
			. '<input type="hidden" name="fmc_delete" value="' . esc_attr( (string) $post->ID ) . '">'
			. '<input type="hidden" name="fmc_reason" value="">'
			. '<noscript><div class="mt-3"><label class="form-label fw-semibold" for="fmc-reason">Motivo de la baja <span class="text-danger" aria-hidden="true">*</span></label><input class="form-control" id="fmc-reason" name="fmc_reason" required maxlength="500"></div></noscript>'
			. '</form>';
	}







	public static function trash_button( \WP_Post $post ): string {
		return '<button class="btn btn-outline-danger ms-auto" type="submit" form="fmc-baja-' . esc_attr( (string) $post->ID ) . '"><i class="bi bi-person-x" aria-hidden="true"></i> Dar de baja</button>';
	}










	public static function delete_form( \WP_Post $post, string $size = '', bool $icon = false, string $id = '' ): string {
		$title = get_the_title( $post );

		return '<form class="d-inline"' . ( '' !== $id ? ' id="' . esc_attr( $id ) . '"' : '' ) . ' method="post" action="' . esc_url( home_url( '/' ) ) . '" data-fmc-confirm="' . esc_attr( '¿Enviar «' . $title . '» a la papelera?' ) . '" data-fmc-confirm-text="Dejará de verse en el aplicativo. Se puede recuperar desde el escritorio." data-fmc-confirm-button="Enviar a la papelera">'
			. wp_nonce_field( 'fmc_delete_' . $post->ID, '_fmc_nonce', true, false )
			. '<input type="hidden" name="fmc_delete" value="' . esc_attr( (string) $post->ID ) . '">'
			. ( '' !== $id ? '' : ( $icon
				? '<button class="btn btn-outline-danger fmc-icon ' . esc_attr( $size ) . '" type="submit" title="Borrar" aria-label="' . esc_attr( 'Borrar «' . $title . '»' ) . '"><i class="bi bi-trash3" aria-hidden="true"></i></button>'
				: '<button class="btn btn-outline-danger ' . esc_attr( $size ) . '" type="submit">Borrar</button>' ) )
			. '</form>';
	}








	public static function trash_icon( \WP_Post $post, string $form ): string {
		return '<button class="btn btn-outline-danger fmc-icon ms-auto" type="submit" form="' . esc_attr( $form ) . '" title="Enviar a la papelera" aria-label="' . esc_attr( 'Enviar «' . get_the_title( $post ) . '» a la papelera' ) . '"><i class="bi bi-trash3" aria-hidden="true"></i></button>';
	}







	public static function delete( int $id ): void {
		check_admin_referer( 'fmc_delete_' . $id, '_fmc_nonce' );
		$post = get_post( $id );
		if ( ! $post instanceof \WP_Post || ! isset( PostTypes::definitions()[ $post->post_type ] ) || ! self::can_delete( $post ) ) {
			self::leave( self::url( array( self::ARG_NOTICE => 'denied' ) ) );
		}
		if ( PostTypes::SPEAKER === $post->post_type ) {

			$reason = isset( $_POST['fmc_reason'] ) ? sanitize_textarea_field( wp_unslash( $_POST['fmc_reason'] ) ) : '';
			if ( '' === trim( $reason ) ) {
				self::leave(
					self::url(
						array(
							self::ARG_EDIT   => $id,
							self::ARG_NOTICE => 'reason',
						)
					)
				);
			}
			update_post_meta( $id, SpeakerMetaKeys::TRASH_REASON, $reason );
			update_post_meta( $id, SpeakerMetaKeys::TRASHED_BY, get_current_user_id() );
			update_post_meta( $id, SpeakerMetaKeys::TRASHED_AT, current_time( 'mysql' ) );
		}
		wp_trash_post( $id );
		self::leave(
			self::url(
				array(
					self::ARG_FRAME  => '',
					self::ARG_TAB    => self::tab_of( $post->post_type ),
					self::ARG_NOTICE => 'trashed',
				)
			)
		);
	}







	public static function leave( string $url ): void {
		wp_safe_redirect( $url );
		exit;
	}
}
}








namespace Fmc\PublicFront;

use Fmc\Domain\DigComp;
use Fmc\Meta\DesignMetaKeys as D;
use Fmc\PostType\PostTypes;










if ( ! class_exists( 'Fmc\PublicFront\Catalogue', false ) ) {
final class Catalogue {




	public const ARG_LIST = 'fmc_catalogo';




	public const ARG_SHEET = 'fmc_curso';




	public const PER_PAGE = 24;




	public const PUBLIC_FIELDS = array( 'post_content', D::AUDIENCE, D::OBJECTIVES, D::CONTENTS );






	public static function register(): void {
		add_action( 'template_redirect', array( self::class, 'redirect_single' ) );
	}










	public static function redirect_single(): void {
		if ( is_singular( PostTypes::DESIGN ) ) {
			wp_safe_redirect( self::url( (int) get_queried_object_id() ), 301 );
			exit;
		}
	}







	public static function url( int $design = 0 ): string {
		return add_query_arg( $design ? array( self::ARG_SHEET => $design ) : array( self::ARG_LIST => '1' ), home_url( '/' ) );
	}













	public static function public_url( int $design = 0 ): string {
		$own = self::url( $design );
		$url = esc_url_raw( (string) apply_filters( 'fmc_catalogue_url', $own, $design ) );
		return '' !== $url ? $url : $own;
	}












	public static function query( array $filters ): \WP_Query {
		$recent = 'recent' === ( $filters['order'] ?? '' );
		$args   = array(
			'post_type'      => PostTypes::DESIGN,
			'post_status'    => 'publish',
			'posts_per_page' => min( 100, max( 1, (int) ( $filters['per_page'] ?? self::PER_PAGE ) ) ),
			'paged'          => max( 1, (int) ( $filters['page'] ?? 1 ) ),
			'orderby'        => $recent ? 'date' : 'title',
			'order'          => $recent ? 'DESC' : 'ASC',

			'fmc_text'       => (string) ( $filters['s'] ?? '' ),
			'fmc_text_keys'  => array( D::CODE ),
		);
		foreach ( array(
			'type'     => array( D::TYPE, D::TYPES ),
			'modality' => array( D::MODALITY, D::MODALITIES ),
		) as $filter => list( $key, $choices ) ) {
			$value = (string) ( $filters[ $filter ] ?? '' );
			if ( isset( $choices[ $value ] ) ) {
				$args['meta_query'][] = array(
					'key'   => $key,
					'value' => $value,
				);
			}
		}
		foreach ( array(
			'topic'     => 'fmc_topic',
			'programme' => 'fmc_programme',
		) as $filter => $taxonomy ) {
			$slugs = array_values( array_filter( array_map( 'sanitize_title', (array) ( $filters[ $filter ] ?? array() ) ), 'strlen' ) );
			if ( $slugs ) {

				$args['tax_query'][] = array(
					'taxonomy' => $taxonomy,
					'field'    => 'slug',
					'terms'    => $slugs,
				);
			}
		}
		return new \WP_Query( $args );
	}







	public static function image( int $design ): string {
		$images = Documents::of( $design )['image'];
		return $images ? Documents::url( $images[0]->ID ) : '';
	}






	public static function asked(): bool {
		return '' !== Lists::arg( self::ARG_LIST ) || '' !== Lists::arg( self::ARG_SHEET );
	}







	public static function is_listed( \WP_Post $post ): bool {
		return PostTypes::DESIGN === $post->post_type && 'publish' === $post->post_status;
	}






	public static function screen(): array {
		$id = absint( Lists::arg( self::ARG_SHEET ) );
		return ( $id ? self::sheet( $id ) : self::list_screen() ) + array(
			'public' => true,
			'tab'    => '',
		);
	}






	private static function list_screen(): array {
		$page = max( 1, (int) Lists::arg( 'fmc_page' ) );
		$q    = self::query(
			array(
				's'         => Lists::arg( 'fmc_s' ),
				'type'      => Lists::arg( 'fmc_type' ),
				'modality'  => Lists::arg( 'fmc_modality' ),
				'topic'     => Lists::arg( 'fmc_topic' ),
				'programme' => Lists::arg( 'fmc_programme' ),
				'page'      => $page,
			)
		);

		$body = self::filters_html() . '<p class="fmc-found">' . esc_html( Screen::counted( (int) $q->found_posts, 'curso', 'cursos' ) ) . '</p>';
		if ( ! $q->posts ) {
			$body .= '<div class="card card-body text-secondary">No hay cursos con estos filtros.</div>';
		}
		$body .= '<div class="fmc-courses">';
		foreach ( $q->posts as $post ) {
			$body .= self::card( $post );
		}
		$body .= '</div>' . self::pager( $page, (int) $q->max_num_pages );

		return array(
			'title'    => 'Catálogo de formación',
			'subtitle' => 'Abra un curso para ver de qué trata, a quién va dirigido y qué competencias trabaja.',
			'body'     => $body,
		);
	}






	private static function filters_html(): string {
		$out  = '<form class="card card-body mb-3 fmc-filters" method="get" action="' . esc_url( home_url( '/' ) ) . '"><input type="hidden" name="' . esc_attr( self::ARG_LIST ) . '" value="1"><div class="row g-2 align-items-end">';
		$out .= '<div class="col-12 col-md-4"><label class="form-label small fw-semibold" for="fmc_s">Buscar</label><div class="input-group"><input class="form-control" id="fmc_s" name="fmc_s" type="search" value="' . esc_attr( Lists::arg( 'fmc_s' ) ) . '" placeholder="Título o código…">' . Lists::SEARCH_BUTTON . '</div></div>';
		$out .= Lists::select( 'fmc_type', 'Tipo', D::TYPES, 'Todos' );
		$out .= Lists::select( 'fmc_modality', 'Modalidad', D::MODALITIES, 'Todas' );
		$out .= Lists::select( 'fmc_topic', 'Temática', Lists::term_choices( 'fmc_topic' ), 'Todas' );


		$programmes = Lists::term_choices( 'fmc_programme' );
		if ( $programmes ) {
			$out .= Lists::select( 'fmc_programme', 'Programa', $programmes, 'Todos' );
		}
		$out .= '<div class="col-auto"><a class="btn btn-link" href="' . esc_url( self::url() ) . '">Quitar filtros</a></div>';
		return $out . '</div></form>';
	}







	private static function facts( \WP_Post $post ): string {
		$m = static fn( string $key ): string => (string) get_post_meta( $post->ID, $key, true );
		return implode(
			' · ',
			array_filter(
				array(
					$m( D::CODE ),
					D::TYPES[ $m( D::TYPE ) ] ?? '',
					D::MODALITIES[ $m( D::MODALITY ) ] ?? '',
					Lists::hours( $m( D::HOURS_ONSITE ), $m( D::HOURS_ONLINE ) ),
				),
				'strlen'
			)
		);
	}







	private static function card( \WP_Post $post ): string {
		$topics = wp_get_post_terms( $post->ID, 'fmc_topic', array( 'fields' => 'names' ) );
		$image  = self::image( $post->ID );

		$out  = '<article class="card fmc-course">' . ( '' !== $image ? '<a class="fmc-course-img" href="' . esc_url( self::url( $post->ID ) ) . '" tabindex="-1" aria-hidden="true"><img src="' . esc_url( $image ) . '" alt="" loading="lazy"></a>' : '' );
		$out .= '<div class="card-body"><h2 class="h6 mb-1"><a href="' . esc_url( self::url( $post->ID ) ) . '">' . esc_html( get_the_title( $post ) ) . '</a></h2>';
		$out .= '<p class="small text-secondary mb-2">' . esc_html( self::facts( $post ) ) . '</p>';
		$out .= '<p class="small mb-2">' . esc_html( wp_trim_words( wp_strip_all_tags( $post->post_content ), 30 ) ) . '</p>';
		foreach ( is_array( $topics ) ? $topics : array() as $name ) {
			$out .= '<span class="fmc-chip">' . esc_html( (string) $name ) . '</span>';
		}
		return $out . '</div></article>';
	}








	private static function pager( int $page, int $pages ): string {
		if ( $pages < 2 ) {
			return '';
		}
		$out = '<nav class="d-flex justify-content-center align-items-center gap-3 mt-3" aria-label="Páginas">';
		if ( $page > 1 ) {
			$out .= '<a class="btn btn-outline-secondary" href="' . esc_url( add_query_arg( 'fmc_page', $page - 1 ) ) . '">‹ Anterior</a>';
		}
		$out .= '<span class="small text-secondary">' . esc_html( sprintf( 'Página %1$d de %2$d', $page, $pages ) ) . '</span>';
		if ( $page < $pages ) {
			$out .= '<a class="btn btn-outline-secondary" href="' . esc_url( add_query_arg( 'fmc_page', $page + 1 ) ) . '">Siguiente ›</a>';
		}
		return $out . '</nav>';
	}











	private static function sheets( int $design ): string {
		$docs = Documents::of( $design );
		$out  = '';
		foreach ( Documents::PUBLIC_KINDS as $kind ) {
			if ( ! $docs[ $kind ] ) {
				continue;
			}
			$out .= '<section class="card fmc-section mb-3"><div class="card-body"><h2 class="h5">' . esc_html( Documents::kinds()[ $kind ]['label'] ) . '</h2><ul class="list-unstyled mb-0">';
			foreach ( $docs[ $kind ] as $doc ) {
				$out .= '<li><a href="' . esc_url( Documents::url( $doc->ID ) ) . '">' . esc_html( Documents::name( $doc->ID ) ) . '</a></li>';
			}
			$out .= '</ul></div></section>';
		}
		return $out;
	}







	private static function sheet( int $id ): array {
		$back = '<a class="small" href="' . esc_url( self::url() ) . '">← Catálogo de formación</a>';
		$post = get_post( $id );
		if ( ! $post instanceof \WP_Post || ! self::is_listed( $post ) ) {
			status_header( 404 );
			return array(
				'back'  => $back,
				'title' => 'Este curso no está en el catálogo',
				'body'  => '<div class="card card-body">Puede que ya no se ofrezca o que la dirección no sea correcta. <a href="' . esc_url( self::url() ) . '">Ver todos los cursos</a>.</div>',
			);
		}

		$terms = static fn( string $taxonomy ): string => implode( ', ', (array) wp_get_post_terms( $post->ID, $taxonomy, array( 'fields' => 'names' ) ) );
		$about = array_filter(
			array(
				'Programas' => $terms( 'fmc_programme' ),
				'Temática'  => $terms( 'fmc_topic' ),
			),
			'strlen'
		);
		$body  = $about ? '<dl class="fmc-about card card-body mb-3">' : '';
		foreach ( $about as $label => $value ) {
			$body .= '<dt>' . esc_html( $label ) . '</dt><dd>' . esc_html( $value ) . '</dd>';
		}
		$body  .= $about ? '</dl>' : '';
		$fields = Fields::all( PostTypes::DESIGN );
		foreach ( self::PUBLIC_FIELDS as $key ) {
			$value = 'post_content' === $key ? $post->post_content : (string) get_post_meta( $post->ID, $key, true );
			if ( '' !== trim( $value ) ) {
				$body .= '<section class="card fmc-section mb-3"><div class="card-body"><h2 class="h5">' . esc_html( $fields[ $key ]['label'] ) . '</h2>' . wp_kses_post( wpautop( $value ) ) . '</div></section>';
			}
		}
		$url = (string) get_post_meta( $post->ID, D::DIGCOMP_URL, true );
		if ( '' !== $url && array() !== DigComp::summary( $url ) ) {
			$body .= '<section class="card fmc-section mb-3"><div class="card-body"><h2 class="h5">Competencia digital</h2>' . Editor::digcomp( $url ) . '</div></section>';
		}

		$body .= self::sheets( $post->ID );

		return array(
			'back'     => $back,
			'title'    => get_the_title( $post ),
			'subtitle' => self::facts( $post ),
			'body'     => $body,
		);
	}
}
}








namespace Fmc\PublicFront;

use Fmc\Domain\DigComp;
use Fmc\Meta\DesignMetaKeys as D;
use Fmc\PostType\PostTypes;














if ( ! class_exists( 'Fmc\PublicFront\CatalogueFeed', false ) ) {
final class CatalogueFeed {




	public const REST_NAMESPACE = 'fmc/v1';




	public const MAX_AGE = 300;




	public const EXCERPT = 200;






	public static function register(): void {
		add_action( 'rest_api_init', array( self::class, 'routes' ) );
	}






	public static function routes(): void {
		$text = array(
			'type'              => 'string',
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
		);
		register_rest_route(
			self::REST_NAMESPACE,
			'/catalogue',
			array(
				'methods'             => \WP_REST_Server::READABLE,
				'callback'            => array( self::class, 'index' ),

				'permission_callback' => '__return_true',
				'args'                => array(
					's'         => $text,
					'type'      => $text,
					'modality'  => $text,

					'topic'     => $text,
					'programme' => $text,
					'order'     => $text,
					'page'      => array(
						'type'              => 'integer',
						'default'           => 1,
						'sanitize_callback' => 'absint',
					),
					'per_page'  => array(
						'type'              => 'integer',
						'default'           => Catalogue::PER_PAGE,
						'sanitize_callback' => 'absint',
					),
				),
			)
		);
		register_rest_route(
			self::REST_NAMESPACE,
			'/catalogue/(?P<id>\d+)',
			array(
				'methods'             => \WP_REST_Server::READABLE,
				'callback'            => array( self::class, 'show' ),
				'permission_callback' => '__return_true',
			)
		);
	}







	public static function index( \WP_REST_Request $request ): \WP_REST_Response {
		$slugs = static fn( string $value ): array => array_values( array_filter( array_map( 'trim', explode( ',', $value ) ), 'strlen' ) );
		$query = Catalogue::query(
			array(
				's'         => (string) $request['s'],
				'type'      => (string) $request['type'],
				'modality'  => (string) $request['modality'],
				'topic'     => $slugs( (string) $request['topic'] ),
				'programme' => $slugs( (string) $request['programme'] ),
				'order'     => (string) $request['order'],
				'page'      => (int) $request['page'],
				'per_page'  => (int) $request['per_page'],
			)
		);
		return self::cached(
			array(
				'total'    => (int) $query->found_posts,
				'pages'    => (int) $query->max_num_pages,
				'page'     => max( 1, (int) $request['page'] ),
				'courses'  => array_map( static fn( \WP_Post $post ): array => self::course( $post ), $query->posts ),
				'filters'  => array(
					'types'      => D::TYPES,
					'modalities' => D::MODALITIES,
					'topics'     => Lists::term_choices( 'fmc_topic' ),
					'programmes' => Lists::term_choices( 'fmc_programme' ),
				),
				'homepage' => Catalogue::url(),
			)
		);
	}







	public static function show( \WP_REST_Request $request ) {
		$post = get_post( absint( $request['id'] ) );
		if ( ! $post instanceof \WP_Post || ! Catalogue::is_listed( $post ) ) {
			return new \WP_Error( 'fmc_not_in_catalogue', 'Este curso no está en el catálogo.', array( 'status' => 404 ) );
		}
		return self::cached( self::course( $post, true ) );
	}







	private static function cached( array $data ): \WP_REST_Response {
		$response = new \WP_REST_Response( $data );
		$response->header( 'Cache-Control', 'public, max-age=' . self::MAX_AGE );
		return $response;
	}










	public static function excerpt( string $html ): string {
		$text = html_entity_decode( wp_strip_all_tags( $html ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );
		$text = trim( (string) preg_replace( '/[\s\x{00A0}]+/u', ' ', $text ) );
		return mb_strlen( $text ) > self::EXCERPT ? rtrim( mb_substr( $text, 0, self::EXCERPT ) ) . '…' : $text;
	}








	public static function course( \WP_Post $post, bool $full = false ): array {
		$m      = static fn( string $key ): string => (string) get_post_meta( $post->ID, $key, true );
		$names  = static function ( string $taxonomy ) use ( $post ): array {
			$terms = wp_get_post_terms( $post->ID, $taxonomy, array( 'fields' => 'names' ) );
			return is_array( $terms ) ? array_values( array_map( 'strval', $terms ) ) : array();
		};
		$course = array(
			'id'             => $post->ID,
			'code'           => $m( D::CODE ),
			'title'          => get_the_title( $post ),
			'url'            => Catalogue::url( $post->ID ),
			'image'          => Catalogue::image( $post->ID ),
			'excerpt'        => self::excerpt( $post->post_content ),
			'date'           => mysql2date( 'Y-m-d', $post->post_date ),
			'type'           => $m( D::TYPE ),
			'type_label'     => D::TYPES[ $m( D::TYPE ) ] ?? '',
			'modality'       => $m( D::MODALITY ),
			'modality_label' => D::MODALITIES[ $m( D::MODALITY ) ] ?? '',
			'hours_onsite'   => (float) $m( D::HOURS_ONSITE ),
			'hours_online'   => (float) $m( D::HOURS_ONLINE ),
			'topics'         => $names( 'fmc_topic' ),
			'programmes'     => $names( 'fmc_programme' ),
		);
		if ( ! $full ) {
			return $course;
		}

		$keys = array(
			'post_content' => 'description',
			D::AUDIENCE    => 'audience',
			D::OBJECTIVES  => 'objectives',
			D::CONTENTS    => 'contents',
		);
		foreach ( Catalogue::PUBLIC_FIELDS as $key ) {
			$value                   = 'post_content' === $key ? $post->post_content : $m( $key );
			$course[ $keys[ $key ] ] = '' !== trim( $value ) ? wp_kses_post( wpautop( $value ) ) : '';
		}

		$course['digcomp_url'] = esc_url_raw( DigComp::tool_link( $m( D::DIGCOMP_URL ), Editor::digcomp_tool() ) );


		$course['digcomp']   = DigComp::profile( $m( D::DIGCOMP_URL ) );
		$course['documents'] = array();
		$documents           = Documents::of( $post->ID );
		foreach ( Documents::PUBLIC_KINDS as $kind ) {
			foreach ( $documents[ $kind ] as $doc ) {
				$course['documents'][] = array(
					'kind' => Documents::kinds()[ $kind ]['label'],
					'name' => Documents::name( $doc->ID ),
					'url'  => Documents::url( $doc->ID ),
				);
			}
		}
		return $course;
	}
}
}








namespace Fmc\PublicFront;










if ( ! class_exists( 'Fmc\PublicFront\Help', false ) ) {
final class Help {




	public const ARG = 'fmc_ayuda';




	public const TAB = 'help';




	public const TITLE = 'Ayuda';






	public static function available(): bool {
		return function_exists( 'fmc_help_html' );
	}






	public static function asked(): bool {
		return '' !== Lists::arg( self::ARG );
	}






	public static function url(): string {
		return Screen::url( array( self::ARG => '1' ) );
	}






	public static function screen(): array {
		return array(
			'tab'      => self::TAB,
			'title'    => self::TITLE,
			'subtitle' => 'Cómo se usa el planificador, paso a paso.',
			'body'     => self::available() ? '<div class="fmc-help">' . (string) \fmc_help_html() . '</div>' : '',
		);
	}







	public static function tab( bool $active ): string {
		if ( ! self::available() ) {
			return '';
		}
		return '<li class="nav-item ms-auto"><a class="nav-link' . ( $active ? ' active' : '' ) . '"' . ( $active ? ' aria-current="page"' : '' ) . ' href="' . esc_url( self::url() ) . '"><i class="bi bi-question-circle me-1" aria-hidden="true"></i>' . esc_html( self::TITLE ) . '</a></li>';
	}
}
}








namespace Fmc;

use Fmc\Centre\CentreCatalogueSync;
use Fmc\Centre\CentreSettings;
use Fmc\Meta\MetaRegistration;
use Fmc\PostType\PostTypes;
use Fmc\PublicFront\Catalogue;
use Fmc\PublicFront\CatalogueFeed;
use Fmc\PublicFront\Documents;
use Fmc\PublicFront\Lists;
use Fmc\PublicFront\Screen;
use Fmc\Taxonomy\Taxonomies;
use Fmc\User\AdviserImport;
use Fmc\User\Advisers;









if ( ! class_exists( 'Fmc\App', false ) ) {
final class App {






	public static function boot(): void {
		static $booted = false;
		if ( $booted ) {
			return;
		}
		$booted = true;

		add_action( 'init', array( Taxonomies::class, 'register' ), 9 );
		Taxonomies::hooks();
		Advisers::hooks();

		CentreCatalogueSync::register_cron();
		CentreSettings::register();
		AdviserImport::register();
		add_action( 'init', array( PostTypes::class, 'register' ), 10 );
		add_action( 'init', array( PostTypes::class, 'grant_caps_to_roles' ), 11 );
		add_filter( 'map_meta_cap', array( PostTypes::class, 'lock_archived' ), 10, 4 );
		add_filter( 'map_meta_cap', array( PostTypes::class, 'hide_unfinished' ), 10, 4 );
		add_filter( 'map_meta_cap', array( PostTypes::class, 'own_incidents' ), 10, 4 );
		add_filter( 'map_meta_cap', array( PostTypes::class, 'scope_actions' ), 10, 4 );
		add_filter( 'map_meta_cap', array( PostTypes::class, 'lock_completed' ), 10, 4 );

		MetaRegistration::register();


		Lists::register();
		Screen::register();
		Catalogue::register();

		CatalogueFeed::register();

		Documents::register();
	}
}
}


\Fmc\PublicFront\Assets::set_inline( array (
  'css/fmc-app.css' => '/* Aplicativo de formación: la piel de los aplicativos hermanos (eventos y
   registro de visitas), con los mismos colores, cabecera, pestañas y pie. */

.fmc {
	--fmc-brand: #1b4f8a;
	--fmc-brand-cont: #e3ecf7;
	--fmc-line: #e4e7eb;
	--fmc-soft: #f7f8fa;
	--fmc-sup-2: #f4f6f9;
	--fmc-text: #1c2024;
	--fmc-text-2: #5a6672;
	--fmc-foot-bg: #05395c;
	--fmc-ok: #1f6b45;
	--fmc-ok-cont: #e4f0e8;
	--fmc-wait: #8a5a12;
	--fmc-wait-cont: #f9efe0;
	--fmc-bad: #a8342c;
	--fmc-bad-cont: #fae9e7;
	--fmc-e1: 0 1px 2px rgba(16, 24, 40, .05), 0 1px 3px rgba(16, 24, 40, .07);
	--fmc-e2: 0 2px 4px rgba(16, 24, 40, .05), 0 4px 12px rgba(16, 24, 40, .09);
	--fmc-r: 12px;
	--fmc-width: 1200px;
	--bs-primary: #1b4f8a;
	--bs-primary-rgb: 27, 79, 138;
	--bs-link-color: #1b4f8a;
	--bs-link-color-rgb: 27, 79, 138;
	--bs-link-hover-color: #123a68;
	background: var(--fmc-soft);
	color: var(--fmc-text);
	/* El pie, abajo del todo aunque haya poco contenido. */
	min-height: 100vh;
	display: flex;
	flex-direction: column;
}
.fmc main { flex: 1 0 auto; }
.fmc .container { max-width: var(--fmc-width); }

/* Cabecera: marca del despliegue (si la hay), nombre del aplicativo y la cuenta */
.fmc-top { background: #fff; border-bottom: 1px solid var(--fmc-line); }
.fmc-top-in { display: flex; align-items: center; gap: 14px; min-height: 72px; flex-wrap: wrap; padding-top: 10px; padding-bottom: 10px; }
.fmc-brand { color: var(--fmc-brand); font-weight: 700; font-size: 18px; letter-spacing: -.02em; text-decoration: none; }
.fmc-yo { margin-left: auto; position: relative; }
.fmc-yo > summary { list-style: none; display: flex; align-items: center; gap: 10px; cursor: pointer; border-radius: 12px; padding: 4px 6px; }
.fmc-yo > summary::-webkit-details-marker { display: none; }
.fmc-yo > summary:hover, .fmc-yo[open] > summary { background: var(--fmc-sup-2); }
.fmc-avatar { display: grid; place-items: center; width: 36px; height: 36px; border-radius: 50%; background: var(--fmc-brand-cont); color: var(--fmc-brand); font-size: 13px; font-weight: 700; }
.fmc-yo-txt { display: flex; flex-direction: column; line-height: 1.25; }
.fmc-yo-txt strong { font-size: 14px; font-weight: 600; }
.fmc-yo-txt small { font-size: 12.5px; color: var(--fmc-text-2); }
.fmc-yo-menu { position: absolute; right: 0; top: calc(100% + 6px); min-width: 12rem; padding: 6px; background: #fff; border: 1px solid var(--fmc-line); border-radius: 12px; box-shadow: var(--fmc-e2); z-index: 1050; display: grid; }
.fmc-yo-menu a { padding: 10px 12px; border-radius: 8px; color: var(--fmc-text); text-decoration: none; font-size: 14px; }
.fmc-yo-menu a:hover { background: var(--fmc-sup-2); color: var(--fmc-brand); }

/* Pestañas */
.fmc-nav { background: #fff; border-bottom: 1px solid var(--fmc-line); }
.fmc-nav .nav { flex-wrap: nowrap; overflow-x: auto; gap: 4px; }
.fmc-nav .nav-link { display: flex; align-items: center; min-height: 48px; padding: 0 16px; font-size: 14.5px; color: var(--fmc-text-2); border-bottom: 3px solid transparent; white-space: nowrap; }
.fmc-nav .nav-link:hover { color: var(--fmc-brand); }
.fmc-nav .nav-link.active { color: var(--fmc-brand); font-weight: 700; border-bottom-color: var(--fmc-brand); }

/* Título de la pantalla */
.fmc-head { padding: 28px 0 4px; }
/* Sin título a la vista —lo dice la pestaña activa— la banda solo lleva los
   botones de la pantalla, y no necesita tanto aire. */
.fmc-head.is-bare { padding: 14px 0 0; }
.fmc-h1 { font-size: 27px; font-weight: 700; letter-spacing: -.02em; margin: 0 0 4px; }
.fmc-h1 .badge { font-size: .75rem; vertical-align: middle; margin-left: .35rem; }
.fmc-sub { margin: 0; color: var(--fmc-text-2); font-size: 14.5px; white-space: pre-line; }

/* La casilla que acompaña a otro campo en su fila: a la altura del campo, no
   pegada a la etiqueta. La línea en blanco que lleva encima la baja hasta la
   fila de los campos; esto la centra con ellos. */
.fmc-check-aligned { padding-top: 7px; }

/* Lo que sigue guardado pero ya no se elige: se lee, pero no parece una
   opción de ahora. */
.fmc-gone { font-style: italic; color: var(--fmc-text-2); }

/* Pie */
/* El pie, como en los aplicativos hermanos: quién está detrás, a la izquierda;
   los enlaces legales, a la derecha. El contenido lo pone quien despliega con
   `fmc_chrome` (ADR-0002) y usa dos clases de aquí: `fmc-foot-legal` para el
   grupo de enlaces y `fmc-foot-credit` para el crédito de quien lo desarrolla. */
.fmc-foot { background: var(--fmc-foot-bg); color: #fff; font-size: 13px; padding: 18px 0; }
.fmc-foot .container { display: flex; flex-wrap: wrap; gap: 8px 24px; align-items: baseline; }
.fmc-foot a { color: #fff; text-decoration: underline; }
.fmc-foot a:hover { color: #fff; text-decoration: none; }
.fmc-foot-credit { color: rgba(255, 255, 255, 0.72); }
.fmc-foot-legal { margin-left: auto; display: flex; flex-wrap: wrap; gap: 8px 18px; }

/* Bootstrap con los colores del aplicativo: botones en píldora y tarjetas suaves */
.fmc .btn { border-radius: 999px; font-weight: 600; }
.fmc .btn-primary { --bs-btn-bg: var(--fmc-brand); --bs-btn-border-color: var(--fmc-brand); --bs-btn-hover-bg: #163f6f; --bs-btn-hover-border-color: #163f6f; --bs-btn-active-bg: #163f6f; --bs-btn-active-border-color: #163f6f; --bs-btn-disabled-bg: var(--fmc-brand); --bs-btn-disabled-border-color: var(--fmc-brand); }
.fmc .btn-outline-primary { --bs-btn-color: var(--fmc-brand); --bs-btn-border-color: var(--fmc-brand); --bs-btn-hover-bg: var(--fmc-brand); --bs-btn-hover-border-color: var(--fmc-brand); --bs-btn-active-bg: var(--fmc-brand); }
.fmc .card { border-color: var(--fmc-line); border-radius: var(--fmc-r); box-shadow: var(--fmc-e1); }
.fmc .form-control, .fmc .form-select { border-color: #d3d8de; }
/* La lupa de «Buscar» es parte de su caja: recta como ella y con su mismo
   borde, no la píldora de los demás botones. */
.fmc .input-group > .btn { border-radius: 0 var(--bs-border-radius) var(--bs-border-radius) 0; --bs-btn-color: var(--fmc-text-2); --bs-btn-bg: #fff; --bs-btn-border-color: #d3d8de; --bs-btn-hover-color: var(--fmc-text); --bs-btn-hover-bg: var(--fmc-soft); --bs-btn-hover-border-color: #d3d8de; --bs-btn-active-color: var(--fmc-text); --bs-btn-active-bg: var(--fmc-soft); --bs-btn-active-border-color: #d3d8de; }

@media (max-width: 640px) {
	/* Envuelto, el grupo de enlaces ocupa su propia línea: sin empujarlo a la derecha. */
	.fmc-foot-legal { margin-left: 0; }
	.fmc-yo-txt { display: none; }
	.fmc-h1 { font-size: 23px; }
}

/* Contadores: cada uno filtra el listado */
.fmc-counters { display: grid; grid-template-columns: repeat(auto-fit, minmax(9.5rem, 1fr)); gap: .75rem; }
.fmc-counter { display: block; background: #fff; border: 1px solid var(--fmc-line); border-radius: var(--fmc-r); box-shadow: var(--fmc-e1); padding: .85rem 1rem; color: inherit; text-decoration: none; }
.fmc-counter strong { display: block; font-size: 1.6rem; line-height: 1.1; }
.fmc-counter span { color: #6c757d; font-size: .875rem; }
a.fmc-counter:hover, .fmc-counter.is-active { border-color: var(--fmc-brand); box-shadow: inset 0 0 0 1px var(--fmc-brand); }

.fmc-filters { border-radius: var(--fmc-r); }
/* Los filtros se aplican al cambiarlos: mientras llega la página, se atenúan. */
.fmc-filters[aria-busy="true"] { opacity: .6; transition: opacity .15s; }
/* Los accesos de la asesoría —las mías, las de mi centro—, a la altura de los campos. */
.fmc-filters .fmc-mine { margin-bottom: .2rem; }
.fmc-table { border-radius: var(--fmc-r); overflow: hidden; }
/* Los listados. La cabecera, en minúscula y sin gritar; la fila, con aire; el
   título manda sin subrayado; las chapas, suaves, y solo para lo que se sale
   de lo normal; los botones de la fila, sin cerco hasta que se pasa por ellos. */
.fmc-table th { font-size: .8rem; font-weight: 600; color: var(--fmc-text-2); background: var(--fmc-sup-2); white-space: nowrap; }
.fmc-table td { font-size: .9rem; }
.fmc-table .table > :not(caption) > * > * { padding: .7rem .75rem; }
/* Lo primero de la fila —el código, las fechas, un expediente— son cifras: alineadas y con peso. */
.fmc-table tbody td:first-child:not(.fmc-col-title) { font-weight: 600; font-variant-numeric: tabular-nums; }
.fmc-table td .small { font-weight: 400; }
.fmc-col-title a.fw-semibold { color: var(--fmc-text); text-decoration: none; }
.fmc-col-title a.fw-semibold:hover, .fmc-col-title a.fw-semibold:focus-visible { color: var(--fmc-brand); text-decoration: underline; }
/* El ojo del catálogo, junto al título del diseño finalizado. */
.fmc-table .fmc-icon { width: 2.25rem; height: 2.25rem; border-radius: .5rem; --bs-btn-color: var(--fmc-text-2); --bs-btn-border-color: transparent; --bs-btn-hover-color: var(--fmc-brand); --bs-btn-hover-bg: var(--fmc-sup-2); --bs-btn-hover-border-color: transparent; --bs-btn-active-color: var(--fmc-brand); --bs-btn-active-bg: var(--fmc-brand-cont); --bs-btn-active-border-color: transparent; }
.fmc-table .btn-outline-danger.fmc-icon { --bs-btn-hover-color: var(--fmc-bad); --bs-btn-hover-bg: var(--fmc-bad-cont); --bs-btn-active-color: var(--fmc-bad); --bs-btn-active-bg: var(--fmc-bad-cont); }

/* Las chapas de estado, con los colores suaves del calendario: dicen lo mismo aquí y allí. */
.fmc .badge.rounded-pill { border-radius: .4rem; font-weight: 600; }
.fmc .badge.text-bg-primary { background-color: #e4eeff !important; color: #0b3d91 !important; }
.fmc .badge.text-bg-success { background-color: #e6f3ec !important; color: #0f5132 !important; }
.fmc .badge.text-bg-warning { background-color: #fff3cd !important; color: #664d03 !important; }
.fmc .badge.text-bg-danger { background-color: #fde7e9 !important; color: #842029 !important; }
.fmc .badge.text-bg-secondary, .fmc .badge.text-bg-dark { background-color: #eef1f4 !important; color: #4d5863 !important; }
/* El borrador, hueco y a trazos, como en el calendario. */
.fmc .badge.text-bg-light.border { background-color: transparent !important; border: 1px dashed #8b96a3 !important; color: #4d5863 !important; }

/* Fichas de edición: una tarjeta por sección */
.fmc-section { border-radius: var(--fmc-r); padding-top: .25rem; }
.fmc-section-title { float: none; width: auto; margin: 0 0 -.75rem 1rem; padding: 0 .4rem; background: var(--fmc-soft); font-size: 1rem; font-weight: 700; position: relative; top: -.85rem; }
.fmc-checks.is-long { max-height: 14rem; overflow: auto; border: 1px solid var(--fmc-line); border-radius: .4rem; padding: .5rem .75rem; background: #fff; }
.fmc-savebar { position: sticky; bottom: 0; background: var(--fmc-soft); padding: .75rem 0; border-top: 1px solid var(--fmc-line); z-index: 2; }
.fmc-form :disabled { background-color: #f8f9fa; }

/* Leyenda y colores de la situación.
   Cada situación tiene un fondo suave y una tinta: con ellos se pinta la acción
   en el calendario y su muestra en la leyenda, que por eso se parecen. Sin
   bordes de color: el color va en la banda entera, y lo demás es texto. */
.fmc-sit-running { --sit: #0d6efd; --sit-bg: #e4eeff; --sit-ink: #0b3d91; }
.fmc-sit-done { --sit: #198754; --sit-bg: #e6f3ec; --sit-ink: #0f5132; }
.fmc-sit-postponed { --sit: #e0a800; --sit-bg: #fff3cd; --sit-ink: #664d03; }
.fmc-sit-cancelled { --sit: #dc3545; --sit-bg: #fde7e9; --sit-ink: #842029; }
.fmc-sit-none { --sit: #8b96a3; --sit-bg: #eef1f4; --sit-ink: var(--fmc-text); }
.fmc-legend { display: flex; flex-wrap: wrap; align-items: center; gap: .3rem .5rem; font-size: .8rem; color: var(--fmc-text-2); }
.fmc-legend > strong { font-weight: 600; }
.fmc-chip { display: inline-flex; align-items: center; gap: .35rem; padding: .2rem .55rem; border-radius: .45rem; font-size: .8rem; color: var(--fmc-text-2); }
.fmc-chip[class*="fmc-sit-"] { background: var(--sit-bg); color: var(--sit-ink); font-weight: 600; }
a.fmc-chip { text-decoration: none; }
a.fmc-chip:not([class*="fmc-sit-"]) { color: var(--fmc-text); }
a.fmc-chip:hover, a.fmc-chip:focus-visible { box-shadow: inset 0 0 0 1px var(--sit, var(--fmc-text-2)); }
a.fmc-chip.is-active { box-shadow: inset 0 0 0 2px var(--sit, var(--fmc-text)); }
a.fmc-chip.is-active::after { content: "×"; font-weight: 700; }

/* Calendario: una rejilla de días y, en cada día, sus acciones como bandas. */
.fmc-cal { border-radius: var(--fmc-r); overflow: clip; }
.fmc-cal-head, .fmc-cal-week { display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)) repeat(2, minmax(0, .55fr)); }
/* Los días de la semana no se pierden al bajar por un mes largo. */
.fmc-cal-head { position: sticky; top: 0; z-index: 3; }
.fmc-cal-head div { padding: .55rem .65rem; font-size: .8rem; font-weight: 600; color: var(--fmc-text-2); border-bottom: 1px solid var(--fmc-line); background: #fff; }
.fmc-cal-day { min-height: 6.5rem; padding: .35rem; border-right: 1px solid var(--fmc-line); border-bottom: 1px solid var(--fmc-line); background: #fff; display: flex; flex-direction: column; gap: .25rem; min-width: 0; }
.fmc-cal-week > .fmc-cal-day:last-child { border-right: 0; }
.fmc-cal-week:last-child > .fmc-cal-day { border-bottom: 0; }
.fmc-cal-day.is-weekend { background: #fbfcfd; }
.fmc-cal-day.is-out { background: var(--fmc-soft); }
/* Sin fin de semana a la vista, la semana que solo trae sábado o domingo del mes se queda vacía: no se pinta. */
.fmc-cal.no-weekend .fmc-cal-week:not(:has(.fmc-cal-day:not(.is-out):not(.is-weekend))) { display: none; }
.fmc-cal-day.is-today { background: #f3f7fd; }
.fmc-cal-num { align-self: flex-start; min-width: 1.6rem; height: 1.6rem; padding: 0 .3rem; border-radius: 1rem; font-size: .8rem; font-weight: 700; line-height: 1.6rem; text-align: center; color: var(--fmc-text-2); }
.fmc-cal-day.is-today .fmc-cal-num { background: var(--fmc-brand); color: #fff; }

/* Una acción en su día. La banda dice la situación; dentro, el título manda y
   lo demás —expedientes, ámbito, quién asume— va más pequeño y más claro. */
.fmc-ev { position: relative; display: block; padding: .3rem .45rem .35rem; border-radius: .45rem; background: var(--sit-bg); color: var(--fmc-text); font-size: .75rem; line-height: 1.25; text-decoration: none; transition: background-color .12s ease; }
.fmc-ev:hover { background: color-mix(in srgb, var(--sit) 24%, #fff); color: var(--fmc-text); }
.fmc-ev:focus-visible { outline: 2px solid var(--fmc-brand); outline-offset: 1px; }
.fmc-ev-title { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; margin-bottom: .1rem; font-size: .78rem; font-weight: 600; color: var(--sit-ink); }
.fmc-ev-meta { display: block; overflow: hidden; color: #4d5863; white-space: nowrap; text-overflow: ellipsis; }
/* Los expedientes son cifras: alineadas, y un punto más pequeñas que el resto. */
.fmc-ev-ref { font-size: .7rem; font-variant-numeric: tabular-nums; }
.fmc-ev.fmc-sit-cancelled .fmc-ev-title { text-decoration: line-through; }
.fmc-ev.fmc-sit-cancelled .fmc-ev-meta { opacity: .75; }
/* El borrador aún no está entregado: amarillo rayado, con el contorno a trazos,
   para no confundirlo con una aplazada, que es amarilla lisa. */
.fmc-ev.is-draft, .fmc-chip.is-draft { background: repeating-linear-gradient(135deg, #fff8d6 0 6px, #ffefb0 6px 12px); outline: 1px dashed #c79100; outline-offset: -1px; color: #664d03; }
.fmc-ev.is-draft:hover { background: #ffe69c; }
.fmc-dot { display: inline-block; width: .5rem; height: .5rem; border-radius: 50%; margin-right: .3rem; }
.fmc-ribbon { float: right; margin-left: .3rem; padding: 0 .35rem; border-radius: .3rem; background: #ffe69c; color: #664d03; font-size: .65rem; font-weight: 700; line-height: 1.5; }
.fmc-ribbon.is-warn { background: #dc3545; color: #fff; }

@media (max-width: 767px) {
	.fmc-cal-head { display: none; }
	.fmc-cal-week { grid-template-columns: 1fr; }
	.fmc-cal-day.is-out, .fmc-cal-day:not(:has(.fmc-ev)) { display: none; }
	.fmc-cal-day { min-height: 0; }
	.fmc-cal-num { align-self: flex-start; }
}

/* Cabeceras que ordenan: la flecha, tenue hasta que se ordena por ellas */
.fmc-sort { color: inherit; text-decoration: none; white-space: nowrap; }
.fmc-sort:hover { color: var(--fmc-brand); }
.fmc-sort .bi { opacity: .35; }
.fmc-sort.is-active { color: var(--fmc-brand); }
.fmc-sort.is-active .bi { opacity: 1; }

/* Los botones de icono de cada fila: cuadrados y del mismo tamaño */
.fmc-icon { display: inline-flex; align-items: center; justify-content: center; width: 2rem; height: 2rem; padding: 0; border-radius: .5rem; }
.fmc-table .fmc-col-title { min-width: 16rem; }

/* El perfil de competencia digital, como la tabla que genera elidd: por
   áreas, con sus colores, y el nivel más alto de cada competencia */
.fmc-digcomp-table { width: 100%; border-collapse: collapse; font-size: .78rem; text-align: center; }
.fmc-digcomp-table th, .fmc-digcomp-table td { border: 2px solid #fff; padding: .3rem .2rem; }
.fmc-digcomp-table thead th { font-weight: 600; }
.fmc-digcomp-table td { font-weight: 700; height: 2.1rem; }
.fmc-area-1 { background: #f9d2bf; }
.fmc-area-2 { background: #9dd3b3; }
.fmc-area-3 { background: #9fb9e7; }
.fmc-area-4 { background: #7adad0; }
.fmc-area-5 { background: #c8a6c2; }
.fmc-area-6 { background: #eda8b6; }

/* elidd incrustada en un diálogo nativo: por encima de todo, panel incluido */
dialog.fmc-tool { width: min(1400px, 96vw); height: min(900px, 92vh); padding: 0; border: 0; border-radius: var(--fmc-r); box-shadow: var(--fmc-e2); }
dialog.fmc-tool[open] { display: flex; flex-direction: column; }
dialog.fmc-tool::backdrop { background: rgba(16, 24, 40, .55); }
.fmc-tool-head { display: flex; align-items: center; gap: .75rem; padding: .75rem 1rem; border-bottom: 1px solid var(--fmc-line); }
.fmc-tool iframe { flex: 1; width: 100%; border: 0; }

/* Catálogo público: tarjetas de curso y los datos de la ficha */
.fmc-courses { display: grid; grid-template-columns: repeat(auto-fill, minmax(18rem, 1fr)); gap: 1rem; }
.fmc-course { border-radius: var(--fmc-r); box-shadow: var(--fmc-e1); }
.fmc-course { overflow: hidden; }
.fmc-course-img { display: block; aspect-ratio: 16 / 10; background: var(--fmc-soft); }
.fmc-course-img img { width: 100%; height: 100%; object-fit: cover; display: block; }
.fmc-course h2 a { text-decoration: none; }
.fmc-course h2 a:hover { text-decoration: underline; }
.fmc-about { display: grid; grid-template-columns: max-content 1fr; gap: .25rem 1rem; }
.fmc-about dt { font-weight: 600; }
.fmc-about dd { margin: 0; }

/* Cuántos ponentes salen, en una línea encima de la tabla */
.fmc-found { margin: 0 0 .5rem; color: var(--fmc-text-2); font-size: .9rem; }

/* Las listas con buscador de los filtros, en una línea: un título largo no
   descuadra la fila. El desplegable lo enseña entero. */
.fmc-filters .ts-wrapper.single .ts-control { flex-wrap: nowrap; }
.fmc-filters .ts-wrapper.single .ts-control > .item { min-width: 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }

/* Tom Select dentro de las fichas */
.fmc-form .ts-wrapper.multi .ts-control > .item { background: #e7f0fb; border: 1px solid #b6cff0; border-radius: .3rem; color: #1a4f8b; }
.fmc-form .ts-wrapper.disabled .ts-control { background-color: #f8f9fa; }

/* Panel lateral: el offcanvas de Bootstrap con la ficha dentro */
body.has-panel { overflow: hidden; }
.fmc-panel.offcanvas { --bs-offcanvas-width: min(880px, 100vw); --bs-offcanvas-zindex: 100001; z-index: 100001; background: var(--fmc-soft); }
/* Por encima de la barra de WordPress (z-index 99999), que tapa como tapa la
   página; y los avisos de SweetAlert2, por encima del panel. */
.fmc-panel-backdrop { z-index: 100000; }
.fmc .swal2-container { z-index: 100002; }
/* El aviso puede traer dos párrafos: lo que pasa y lo que hay que recordar. */
.fmc .swal2-html-container { white-space: pre-line; }
/* Y los tooltips de las observaciones, que también salen dentro del panel. */
.fmc .tooltip { --bs-tooltip-zindex: 100003; z-index: 100003; }
.fmc-panel .offcanvas-header { background: #fff; }
.fmc-panel .offcanvas-body { padding: 1.25rem; }
.fmc-panel .offcanvas-body[aria-busy="true"] { opacity: .5; pointer-events: none; }
.fmc-panel .fmc-section { margin-bottom: 1rem !important; }
.fmc-panel .fmc-savebar { bottom: -1.25rem; margin: 0 -1.25rem -1.25rem; padding: .75rem 1.25rem; }
.fmc-panel .fmc-counters { grid-template-columns: repeat(auto-fit, minmax(7.5rem, 1fr)); }
.fmc-panel .fmc-counter strong { font-size: 1.25rem; }

/* Documentos del diseño: cada uno, una ficha con su tipo, su nombre, su tamaño,
   «Reemplazar» y el aspa; marcado para quitar, una barra oscura con «Deshacer».
   El aspa y «Deshacer» son etiquetas de la misma casilla, que va entre la
   ficha y la barra (así el tabulador sigue el orden que se ve): sin guion el
   CSS ya enseña una cosa u otra. Debajo, la zona para añadir, que es
   el propio campo de fichero, transparente y estirado encima. */
.fmc-docs .fmc-icon { flex: none; width: 1rem; height: 1rem; }
.fmc-doc-kind + .fmc-doc-kind { border-top: 1px dashed var(--fmc-line); padding-top: 1rem; margin-top: 1rem; }
.fmc-doc-head { display: flex; flex-wrap: wrap; align-items: baseline; column-gap: .5rem; margin-bottom: .5rem; }
.fmc-doc-list { list-style: none; margin: 0; padding: 0; display: grid; grid-template-columns: minmax(0, 1fr); gap: .5rem; }
.fmc-doc-list:empty { display: none; }
.fmc-doc-list:not(:empty) + .fmc-drop-wrap, .fmc-drop + .fmc-drop-list:not(:empty) { margin-top: .5rem; }
.fmc-doc-none { color: var(--fmc-text-2); font-size: .875rem; }
.fmc-doc-card { display: flex; align-items: center; gap: .75rem; padding: 12px; background: var(--fmc-soft); border: 1px solid var(--fmc-line); border-radius: var(--fmc-r); min-width: 0; }
.fmc-doc-type { flex: 0 0 auto; display: inline-flex; align-items: center; justify-content: center; width: 44px; height: 44px; border-radius: 8px; font-size: .7rem; font-weight: 700; letter-spacing: .02em; background: var(--fmc-sup-2); color: var(--fmc-text-2); border: 1px solid var(--fmc-line); }
.fmc-doc-type[data-family="pdf"] { background: var(--fmc-bad-cont); color: var(--fmc-bad); border-color: transparent; }
.fmc-doc-type[data-family="text"] { background: var(--fmc-brand-cont); color: var(--fmc-brand); border-color: transparent; }
.fmc-doc-type[data-family="slides"] { background: var(--fmc-wait-cont); color: var(--fmc-wait); border-color: transparent; }
.fmc-doc-type[data-family="image"] { background: var(--fmc-ok-cont); color: var(--fmc-ok); border-color: transparent; }
.fmc-doc-thumb { flex: 0 0 auto; width: 44px; height: 44px; object-fit: cover; border-radius: 8px; border: 1px solid var(--fmc-line); background: #fff; }
.fmc-doc-main { flex: 1 1 auto; min-width: 0; display: flex; flex-wrap: wrap; align-items: baseline; column-gap: .75rem; row-gap: .15rem; }
.fmc-doc-name { flex: 0 1 auto; min-width: 0; max-width: 100%; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; font-weight: 600; }
.fmc-doc-meta { font-family: var(--bs-font-monospace); font-size: .75rem; color: var(--fmc-text-2); white-space: nowrap; }
.fmc-doc-replace, .fmc-doc-link { flex-basis: 100%; display: inline-flex; align-items: center; gap: .3rem; width: max-content; max-width: 100%; margin: 0; padding: 0; border: 0; background: none; font-size: .8125rem; font-weight: 600; color: var(--fmc-brand); cursor: pointer; text-decoration: underline; text-underline-offset: 2px; text-decoration-color: transparent; }
.fmc-doc-replace:hover, .fmc-doc-link:hover { text-decoration-color: currentColor; }
.fmc-doc-link { flex-basis: auto; }
.fmc-file:focus-visible + .fmc-doc-replace, .fmc-doc-link:focus-visible { outline: 2px solid var(--fmc-brand); outline-offset: 2px; border-radius: 4px; }
.fmc-doc-pending { flex-basis: 100%; margin: .25rem 0 0; padding: .35rem .6rem; border-radius: 8px; background: var(--fmc-brand-cont); color: var(--fmc-brand); font-size: .8125rem; overflow-wrap: anywhere; }
.fmc-doc-pending[hidden] { display: none; }
.fmc-doc-get { flex: 0 0 auto; display: inline-flex; align-items: center; gap: .35rem; white-space: nowrap; }
.fmc-doc-x { flex: 0 0 auto; display: inline-flex; align-items: center; justify-content: center; width: 2.25rem; height: 2.25rem; margin: 0; border-radius: 50%; color: var(--fmc-text-2); background: transparent; border: 0; cursor: pointer; transition: background-color .15s, color .15s; }
.fmc-docs .fmc-doc-x .fmc-icon { width: 1.25rem; height: 1.25rem; }
.fmc-doc-x:hover { background: var(--fmc-bad-cont); color: var(--fmc-bad); }
.fmc-doc:has(> .fmc-doc-rm:focus-visible) .fmc-doc-x, .fmc-doc-x:focus-visible { outline: 2px solid var(--fmc-brand); outline-offset: 2px; }
.fmc-doc-gone { display: none; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: .5rem 1rem; padding: 10px 12px; border-radius: var(--fmc-r); background: var(--fmc-text); color: #fff; font-size: .875rem; min-width: 0; }
.fmc-doc-gone-text { min-width: 0; overflow-wrap: anywhere; }
.fmc-doc-undo { margin: 0; padding: .3rem .9rem; border: 1px solid #fff; border-radius: 999px; font-weight: 600; cursor: pointer; color: #fff; }
.fmc-doc-undo:hover { background: #fff; color: var(--fmc-text); }
.fmc-doc:has(> .fmc-doc-rm:checked) > .fmc-doc-card { display: none; }
.fmc-doc-rm:checked ~ .fmc-doc-gone { display: flex; }
.fmc-doc-rm:focus-visible ~ .fmc-doc-gone .fmc-doc-undo { outline: 2px solid #fff; outline-offset: 2px; }
.fmc-doc.is-new .fmc-doc-card { background: #fff; border-style: dashed; }
.fmc-doc-new { flex-basis: 100%; font-size: .8125rem; color: var(--fmc-brand); font-weight: 600; }
.fmc-doc.is-bad .fmc-doc-card { border-color: var(--fmc-bad); background: var(--fmc-bad-cont); }
.fmc-doc.is-bad .fmc-doc-new, .fmc-doc-problem { color: var(--fmc-bad); }
.fmc-doc-pending.is-bad { background: var(--fmc-bad-cont); }
.fmc-doc.is-over .fmc-doc-card { border-color: var(--fmc-brand); background: var(--fmc-brand-cont); }
.fmc-doc-replaces { font-size: .8125rem; color: var(--fmc-text-2); }
.fmc-doc-alert[hidden] { display: none; }

.fmc-drop { position: relative; display: flex; flex-direction: column; align-items: center; gap: .25rem; margin: 0; padding: 1rem; text-align: center; border: 2px dashed #b9c2cc; border-radius: var(--fmc-r); background: var(--fmc-soft); color: var(--fmc-text-2); cursor: pointer; transition: border-color .15s, background-color .15s; }
.fmc-drop-input { position: absolute; inset: 0; width: 100%; height: 100%; opacity: 0; cursor: pointer; }
.fmc-drop:hover, .fmc-drop:focus-within { border-color: var(--fmc-brand); background: var(--fmc-brand-cont); }
.fmc-drop:has(.fmc-drop-input:focus-visible) { outline: 2px solid var(--fmc-brand); outline-offset: 2px; }
.fmc-drop.is-over { border-style: solid; border-color: var(--fmc-brand); background: var(--fmc-brand-cont); }
.fmc-drop-badge { display: inline-flex; align-items: center; justify-content: center; width: 2.5rem; height: 2.5rem; border-radius: 50%; background: #fff; color: var(--fmc-brand); box-shadow: var(--fmc-e1); }
.fmc-docs .fmc-drop-badge .fmc-icon { width: 1.25rem; height: 1.25rem; }
.fmc-drop-text { color: var(--fmc-text); }
.fmc-drop-text strong { color: var(--fmc-brand); }
.fmc-drop-limit { font-size: .8125rem; }

/* Vistas y periodo, con los colores del registro de visitas: la vista activa,
   en blanco sobre gris; debajo, las flechas, «Hoy», el periodo y su recuento.
   La vista activa no cambia de grosor, para que el selector no baile. */
.fmc-views { display: inline-flex; padding: .2rem; background: var(--fmc-sup-2); border: 1px solid var(--fmc-line); border-radius: .5rem; }
.fmc-views a { display: inline-flex; align-items: center; min-height: 2.1rem; padding: 0 .8rem; border-radius: .4rem; text-decoration: none; font-size: .85rem; font-weight: 600; color: var(--fmc-brand); }
.fmc-views a:hover { background: #fff8; }
.fmc-views a[aria-current] { background: #fff; box-shadow: 0 1px 3px #0003; }
.fmc-period { display: flex; flex-wrap: wrap; align-items: center; gap: .75rem 1rem; margin: 0 0 1rem; }
.fmc-period-nav { display: flex; align-items: center; gap: .4rem; }
.fmc-period-nav .btn { min-width: 2.5rem; min-height: 2.5rem; border: 1px solid var(--fmc-line); border-radius: .5rem; background: #fff; color: var(--fmc-brand); font-weight: 700; }
.fmc-period-hoy { display: inline-flex; align-items: center; min-height: 2.5rem; padding: 0 .9rem; border: 1px solid var(--fmc-brand); border-radius: 999px; color: var(--fmc-brand); font-weight: 700; font-size: .85rem; text-decoration: none; }
.fmc-period-hoy:hover { background: var(--fmc-brand-cont); }
.fmc-period-title { margin: 0; font-size: 1.15rem; font-weight: 700; letter-spacing: -.01em; }
.fmc-period-count { margin-left: auto; padding: .35rem .7rem; border-radius: 999px; background: var(--fmc-sup-2); color: var(--fmc-text-2); font-size: .85rem; }
@media (max-width: 575.98px) {
	.fmc-views { display: flex; width: 100%; }
	.fmc-views a { flex: 1 1 0; justify-content: center; }
	.fmc-period-count { margin-left: 0; }
}

/* Calendario de lunes a viernes cuando el fin de semana está vacío */
.fmc-cal.no-weekend .fmc-cal-head, .fmc-cal.no-weekend .fmc-cal-week { grid-template-columns: repeat(5, minmax(0, 1fr)); }
.fmc-cal.no-weekend .is-weekend { display: none; }

/* Listados: miniatura del diseño y detalle bajo cada dato */
.fmc-thumb { width: 40px; height: 40px; object-fit: cover; border-radius: .5rem; margin-right: .6rem; float: left; }
.fmc-col-title { min-width: 16rem; }
.fmc-table td .small { line-height: 1.25; }

/* Filtros: que quepan todos sin cortar el texto de los desplegables */
.fmc-filters .row > [class*="col-md"]:not(.col-md-2):not(.col-md-3) { flex: 1 0 9rem; max-width: 100%; }

/* Calendario por semana y por día: una columna por día, con lo que empieza.
   El fin de semana sin acciones se estrecha: casi siempre está vacío. */
/* `.card` de Bootstrap apila: aquí los días van en fila. */
.fmc-days { display: flex; flex-direction: row; overflow: clip; }
.fmc-days-col { flex: 1 1 0; padding: .5rem; border-right: 1px solid var(--fmc-line); min-height: 12rem; display: flex; flex-direction: column; gap: .35rem; min-width: 0; }
.fmc-days-col:last-child { border-right: 0; }
.fmc-days:not(.is-one) > .fmc-days-col:nth-child(n+6):not(:has(.fmc-ev)) { flex-grow: .5; background: #fbfcfd; }
.fmc-days-col.is-today { background: #f3f7fd; }
.fmc-days-h { margin: 0 0 .3rem; font-size: .8rem; font-weight: 600; }
.fmc-days-a { color: var(--fmc-text-2); text-decoration: none; }
.fmc-days-a:hover { color: var(--fmc-brand); }
.fmc-days-col.is-today .fmc-days-a { color: var(--fmc-brand); font-weight: 700; }
/* Un día sin acciones lo dice bajito: en una semana se repite cinco veces. */
.fmc-days-col > p { font-size: .75rem; opacity: .75; }
.fmc-days.is-one .fmc-days-col { display: grid; grid-template-columns: repeat(auto-fill, minmax(16rem, 1fr)); align-content: start; }
.fmc-days.is-one .fmc-days-h { grid-column: 1 / -1; }
.fmc-running { display: grid; grid-template-columns: repeat(auto-fill, minmax(14rem, 1fr)); gap: .4rem; }
@media (max-width: 767px) {
	.fmc-days { flex-direction: column; }
	.fmc-days-col { border-right: 0; border-bottom: 1px solid var(--fmc-line); min-height: 0; }
}

/* Incidencias de una acción: ámbar si alguna espera, verde si están resueltas */
.fmc-inc { font-weight: 600; background: var(--fmc-wait-cont); color: var(--fmc-wait); }
.fmc-col-title a.is-cancelled { text-decoration: line-through; }
.fmc-ev .fmc-inc { display: inline-block; margin-top: .15rem; font-size: .65rem; }

/* Resumen del perfil de competencia digital */
.fmc-digcomp { background: var(--fmc-sup-2); box-shadow: none; }
.fmc-digcomp td { font-size: .85rem; }

/* Ponentes: el no disponible, en gris pero elegible; las observaciones, en un bocadillo. */
.fmc .fmc-off, .fmc .ts-dropdown .option.fmc-off { opacity: .55; }
.fmc .fmc-note, .fmc .fmc-note-icon { color: var(--fmc-text-2); }
.fmc .fmc-note { line-height: 1; vertical-align: baseline; text-decoration: none; }
.fmc .fmc-note:hover, .fmc .fmc-note:focus { color: var(--fmc-brand); }
.fmc .fmc-note-icon { margin-left: .35em; cursor: help; }
.fmc .fmc-person { line-height: 1.35; }
.fmc .fmc-star { color: #d4a106; margin-right: .3em; }
.fmc .tooltip-inner { max-width: 320px; text-align: left; white-space: pre-line; }
.fmc .fmc-rec { background: #fff3cd; color: #7a5a00; font-weight: 600; }

/* «Ha impartido» del ponente: el recuento abre un menú con sus acciones. La
   posición es fija para que la tabla, que recorta lo que sobresale, no lo corte. */
.fmc .fmc-given-toggle { text-decoration: none; white-space: nowrap; }
.fmc .fmc-given-toggle:hover, .fmc .fmc-given-toggle:focus { text-decoration: underline; }
.fmc .fmc-given-menu { min-width: 20rem; max-width: min(32rem, 90vw); max-height: 60vh; overflow-y: auto; font-size: .9rem; }
.fmc .fmc-given-menu .dropdown-item { white-space: normal; }
.fmc .fmc-given-date { color: var(--fmc-text-2); font-variant-numeric: tabular-nums; margin-right: .35em; }

/* Lo que significa un término, debajo del elegido: cada parte en su línea. */
.fmc .fmc-hint { white-space: pre-line; }

/* Ayuda: una columna de lectura, con el índice a la izquierda en pantallas anchas
   y las capturas enmarcadas como una ventana. */
.fmc-help { display: grid; gap: 2rem; max-width: 1100px; }
@media (min-width: 992px) {
	.fmc-help { grid-template-columns: 240px minmax(0, 1fr); align-items: start; }
	.fmc-help-toc { position: sticky; top: 1rem; }
}
.fmc-help-toc { border-radius: var(--fmc-r); border-color: var(--fmc-line); box-shadow: var(--fmc-e1); font-size: 14px; }
.fmc-help-toc-title { font-weight: 700; margin-bottom: .5rem; }
.fmc-help-toc ol { margin: 0; padding-left: 1.2rem; }
.fmc-help-toc li { margin: .25rem 0; }
.fmc-help-body { min-width: 0; }
.fmc-help-section { max-width: 820px; scroll-margin-top: 1rem; }
.fmc-help-section + .fmc-help-section { margin-top: 2rem; }
.fmc-help-section h2 { font-size: 1.35rem; font-weight: 700; margin-bottom: .75rem; display: flex; align-items: center; gap: .5rem; flex-wrap: wrap; }
.fmc-help-who { font-size: .72rem; font-weight: 600; border: 1px solid var(--fmc-line); }
.fmc-help-section li { margin-bottom: .35rem; }
.fmc-help figure { margin: 1.25rem 0 1.5rem; }
.fmc-help figure img { display: block; width: 100%; height: auto; border: 1px solid var(--fmc-line); border-radius: 10px; box-shadow: var(--fmc-e2); background: #fff; }
.fmc-help figcaption { margin-top: .5rem; color: var(--fmc-text-2); font-size: 14px; }
.fmc-help details { border: 1px solid var(--fmc-line); border-radius: 10px; background: #fff; padding: .75rem 1rem; margin-bottom: .5rem; }
.fmc-help details summary { font-weight: 600; cursor: pointer; }
.fmc-help details p { margin: .6rem 0 0; }

/* Sesiones de una acción: una fila por sesión, estrecha, y el total al lado
   del botón de añadir (ADR-0027). */
.fmc-sessions table { max-width: 520px; }
.fmc-sessions th { font-size: 13px; font-weight: 600; color: var(--fmc-text-2); }
.fmc-sessions td { padding-left: 0; }
.fmc-sessions.is-invalid table { outline: 1px solid var(--fmc-bad); outline-offset: 4px; border-radius: 4px; }
.fmc-legacy { white-space: normal; background: var(--fmc-sup-2); border: 1px dashed var(--fmc-line); border-radius: 8px; padding: .5rem .75rem; color: var(--fmc-text-2); }
.fmc-ev-time { font-weight: 600; color: var(--fmc-text); }

/* Un guiño escondido (tres clics en la inicial del perfil): un adorno por
   encima de todo, que no se puede pulsar y se quita solo. */
.fmc-yo .fmc-avatar { user-select: none; }
.fmc-party { position: fixed; inset: 0; z-index: 100004; overflow: hidden; pointer-events: none; }
.fmc-party span { position: absolute; top: -4rem; line-height: 1; animation: fmc-party-fall linear both; }
@keyframes fmc-party-fall { to { transform: translateY(calc(100vh + 8rem)) rotate(1turn); } }

',
  'js/fmc-app.js' => '/**
 * Formación: los dos comportamientos del lado del navegador.
 *
 * 1. Los `select[data-fmc-ts]` se convierten en Tom Select: buscador, y cada
 *    elegido como una etiqueta con su «×» cuando se pueden elegir varios.
 * 3. Los `a.fmc-abre-panel` abren su ficha en un panel lateral de Bootstrap
 *    (offcanvas): se pide la ficha sola (`fmc_marco=1`), se pinta dentro y se
 *    guarda desde ahí sin salir. Cerrarlo recarga la vista de debajo solo si
 *    se guardó algo. Sin guion, el enlace abre la ficha en su página.
 * 4. Los campos con `data-fmc-show` se ven solo si otro campo tiene uno de
 *    los valores de `data-fmc-show-values` (las horas según la modalidad, por
 *    ejemplo). El servidor aplica la misma regla al guardar.
 * 5. Los documentos del diseño: lo elegido para subir o para reemplazar se
 *    enseña antes de guardar, cada fichero nuevo con su aspa para no subirlo;
 *    la zona para añadir se resalta al arrastrar encima. Quitar y «Deshacer»
 *    no necesitan guion: son etiquetas de la casilla `fmc_remove[]`.
 * 6. Los `textarea[data-fmc-rich]` llevan el TinyMCE que trae WordPress,
 *    con lo justo: negrita, cursiva y listas. Sin él, se quedan como cuadro
 *    de texto y el HTML se guarda igual.
 * 7. Los `button[data-fmc-tool]` abren elidd incrustada en un diálogo: su
 *    «Guardar» devuelve los indicadores elegidos, que se escriben en el campo
 *    del perfil como su dirección. Sin guion, la dirección se pega a mano.
 *    Los `a[data-fmc-tool-view]` —«Abrir en elidd»— la abren en el mismo
 *    diálogo para ver el perfil; sin guion, son un enlace a otra pestaña.
 * 2. Los `form[data-fmc-confirm]` piden confirmación antes de enviarse, en
 *    tres escalones como en eventos: SweetAlert2 si ha cargado; si no, el
 *    `confirm()` del navegador; y sin JavaScript el formulario se envía tal
 *    cual, porque el servidor vuelve a comprobar el permiso y el nonce.
 */
( function () {
	\'use strict\';

	function initSelects( root ) {
		if ( ! window.TomSelect ) {
			return 0;
		}
		let n = 0;
		( root || document ).querySelectorAll( \'select[data-fmc-ts]\' ).forEach( function ( s ) {
			if ( s.tomselect ) {
				return;
			}
			const settings = {
				maxOptions: null,
				allowEmptyOption: ! s.multiple,
				hidePlaceholder: true,
				placeholder: s.dataset.placeholder || \'\',
				plugins: s.multiple ? [ \'remove_button\' ] : [ \'dropdown_input\' ],
			};
			if ( s.dataset.fmcSpeakers ) {
				settings.render = { option: speakerHtml, item: speakerItem };
				// Las opciones se repintan: un tooltip abierto se quedaría huérfano.
				settings.onDropdownClose = hideTips;
			}
			if ( s.hasAttribute( \'data-fmc-hints\' ) ) {
				settings.render = { option: hintHtml };
			}
			if ( ! settings.render && s.querySelector( \'option[data-fmc-gone]\' ) ) {
				settings.render = { option: goneHtml, item: goneHtml };
			}
			// eslint-disable-next-line no-new
			new window.TomSelect( s, settings );
			n++;
		} );
		return n;
	}

	// Lo que sigue guardado pero ya no se elige —una asesoría que dejó de
	// serlo— se lee en cursiva: está en la lista porque la ficha es antigua.
	function goneHtml( data, escape ) {
		const set = ( data.$option && data.$option.dataset ) || {};
		return \'<div\' + ( set.fmcGone ? \' class="fmc-gone"\' : \'\' ) + \'>\' + escape( data.text ) + \'</div>\';
	}

	// Un ponente en la lista, en dos líneas: el nombre con sus etiquetas
	// (recomendado, no disponible, el bocadillo de las observaciones) y,
	// debajo, isla, si se desplaza, cargo, horas en el programa y lo que ha
	// impartido. Recomendado es lo que dice el texto de la opción, que el
	// servidor pone según el diseño y vuelve a pintar al cambiarlo.
	function speakerParts( data, escape ) {
		const set = ( data.$option && data.$option.dataset ) || {};
		const recommended = /^★ /.test( data.text );
		return {
			set: set,
			name: escape( set.fmcName || data.text.replace( /^★ /, \'\' ) ),
			// El documento, con tres asteriscos: distingue a dos que se llaman igual.
			doc: set.fmcDoc ? \' <span class="small text-secondary fmc-doc">\' + escape( set.fmcDoc ) + \'</span>\' : \'\',
			star: recommended ? \'<i class="bi bi-star-fill fmc-star" title="Recomendado para este diseño" aria-label="Recomendado"></i> \' : \'\',
			tags: ( recommended ? \' <span class="badge fmc-rec">Recomendado</span>\' : \'\' ) + ( set.fmcMentor ? \' <span class="badge text-bg-info">Mentoría</span>\' : \'\' ) + ( set.fmcOff ? \' <span class="badge text-bg-secondary">No disponible</span>\' : \'\' ),
			note: set.fmcNote ? \' <i class="bi bi-chat-left-text fmc-note-icon" data-bs-toggle="tooltip" title="\' + escape( set.fmcNote ) + \'" aria-label="\' + escape( \'Observaciones: \' + set.fmcNote ) + \'"></i>\' : \'\',
			facts: [ set.fmcZone, set.fmcTravel, set.fmcRole, set.fmcHours, set.fmcGiven ].filter( Boolean ).map( escape ).join( \' · \' ),
		};
	}

	function speakerHtml( data, escape ) {
		const p = speakerParts( data, escape );
		return \'<div class="fmc-person\' + ( p.set.fmcOff ? \' fmc-off\' : \'\' ) + \'"><div>\' + p.star + \'<strong>\' + p.name + \'</strong>\' + p.doc + p.tags + p.note + \'</div>\'
			+ ( p.facts ? \'<div class="small text-secondary">\' + p.facts + \'</div>\' : \'\' ) + \'</div>\';
	}

	// El elegido, en la caja: solo la estrella, el nombre y el bocadillo.
	function speakerItem( data, escape ) {
		const p = speakerParts( data, escape );
		return \'<div\' + ( p.set.fmcOff ? \' class="fmc-off"\' : \'\' ) + \'>\' + p.star + p.name + p.doc + p.note + \'</div>\';
	}

	// Un término con lo que significa: el nombre, y al pasar por él, su
	// descripción (`data-fmc-hint`), como un bocadillo del navegador.
	function hintHtml( data, escape ) {
		const hint = ( data.$option && data.$option.dataset && data.$option.dataset.fmcHint ) || \'\';
		return \'<div\' + ( hint ? \' title="\' + escape( hint ) + \'"\' : \'\' ) + \'>\' + escape( data.text ) + \'</div>\';
	}

	// Debajo del elegido, lo que significa; cambia al elegir otro.
	function showHint( select ) {
		const box = select.id ? document.querySelector( \'.fmc-hint[data-fmc-hint-for="\' + select.id + \'"]\' ) : null;
		if ( ! box ) {
			return;
		}
		const option = select.options[ select.selectedIndex ];
		const hint = ( option && option.dataset.fmcHint ) || \'\';
		box.textContent = hint;
		// El diseño de una acción enlaza además a su ficha, en otra pestaña para
		// no perder la que se está rellenando (#57). Igual que Editor::hint_html().
		const url = ( option && option.dataset.fmcHintUrl ) || \'\';
		if ( hint && url ) {
			const link = document.createElement( \'a\' );
			link.href = url;
			link.target = \'_blank\';
			link.rel = \'noopener\';
			link.textContent = \'Ver la ficha del diseño\';
			box.append( \' \', link );
		}
	}

	// Un solo tooltip de Bootstrap, delegado: vale para lo que se pinte después,
	// como las opciones de Tom Select o la ficha del panel lateral.
	function initTips() {
		if ( ! window.bootstrap || ! window.bootstrap.Tooltip || document.body.dataset.fmcTips ) {
			return false;
		}
		document.body.dataset.fmcTips = \'1\';
		// eslint-disable-next-line no-new
		new window.bootstrap.Tooltip( document.body, { selector: \'[data-bs-toggle="tooltip"]\', container: \'body\' } );
		return true;
	}

	function hideTips() {
		document.querySelectorAll( \'.tooltip\' ).forEach( function ( tip ) {
			tip.remove();
		} );
	}

	function onNoteClick( event ) {
		const button = event.target.closest ? event.target.closest( \'button[data-fmc-note]\' ) : null;
		if ( ! button ) {
			return;
		}
		event.preventDefault();
		if ( window.Swal ) {
			window.Swal.fire( { title: \'Observaciones\', text: button.dataset.fmcNote, confirmButtonText: \'Cerrar\' } );
		}
	}

	function valuesOf( form, name ) {
		const out = [];
		form.querySelectorAll( \'[name="\' + name + \'"], [name="\' + name + \'[]"]\' ).forEach( function ( input ) {
			if ( \'SELECT\' === input.tagName ) {
				Array.prototype.forEach.call( input.selectedOptions, function ( o ) {
					out.push( o.value );
				} );
			} else if ( \'checkbox\' === input.type || \'radio\' === input.type ) {
				if ( input.checked ) {
					out.push( input.value );
				}
			} else if ( \'hidden\' !== input.type ) {
				out.push( input.value );
			}
		} );
		return out;
	}

	function applyShow( root ) {
		( root || document ).querySelectorAll( \'[data-fmc-show]\' ).forEach( function ( el ) {
			const form = el.closest( \'form\' );
			if ( ! form ) {
				return;
			}
			const wanted = ( el.dataset.fmcShowValues || \'\' ).split( \',\' );
			const shown = valuesOf( form, el.dataset.fmcShow ).some( function ( v ) {
				return wanted.indexOf( v ) !== -1;
			} );
			el.classList.toggle( \'d-none\', ! shown );
		} );
	}

	// La asesoría elegida pone el ámbito de su centro de referencia: lo trae
	// la propia opción. Después se puede cambiar a mano, que es lo que pasa
	// cuando la acción la organiza otro ámbito.
	function setFromOption( select ) {
		const form = select.form;
		const target = form && form.querySelector( \'[name="\' + select.dataset.fmcSets + \'"]\' );
		const option = select.options[ select.selectedIndex ];
		const value = option && option.dataset ? option.dataset.fmcValue : \'\';
		if ( ! target || ! value || target.value === value ) {
			return false;
		}
		if ( target.tomselect ) {
			target.tomselect.setValue( value, true );
		}
		target.value = value;
		target.dispatchEvent( new Event( \'change\', { bubbles: true } ) );
		return true;
	}

	// Lo que ofrecen unos campos lo decide el servidor con lo que hay en otros:
	// los centros, con el ámbito; el orden de los ponentes, con el diseño, el
	// ámbito, el centro y la videoconferencia. Al cambiar uno se vuelve a pedir
	// la ficha con lo que hay puesto en todos ellos (`data-fmc-arg`) y se
	// cambian solo los que dependen de él, con su línea de ayuda. Sin guion,
	// manda lo guardado, como siempre.
	function refreshField( select ) {
		const form = select.form;
		const targets = ( select.dataset.fmcRefreshes || \'\' ).split( \',\' ).map( function ( name ) {
			const target = form && name && form.querySelector( \'select[name="\' + name + \'"], select[name="\' + name + \'[]"]\' );
			return target && target.closest( \'[class*="col-"]\' ) ? target : null;
		} ).filter( Boolean );
		if ( ! targets.length ) {
			return null;
		}
		const url = withFrame( form.getAttribute( \'action\' ) || window.location.href );
		const id = ( form.querySelector( \'[name="fmc_id"]\' ) || {} ).value;
		if ( parseInt( id, 10 ) > 0 ) {
			url.searchParams.set( \'fmc_edit\', id );
		} else {
			url.searchParams.set( \'fmc_new\', ( form.querySelector( \'[name="fmc_type"]\' ) || {} ).value || \'\' );
		}
		// «0» es «nada»: sin valor, el servidor usaría lo guardado.
		form.querySelectorAll( \'[data-fmc-arg]\' ).forEach( function ( input ) {
			const value = \'checkbox\' === input.type ? ( input.checked ? \'1\' : \'\' ) : input.value;
			url.searchParams.set( input.dataset.fmcArg, value || \'0\' );
		} );
		const columns = targets.map( function ( target ) {
			const column = target.closest( \'[class*="col-"]\' );
			column.setAttribute( \'aria-busy\', \'true\' );
			return column;
		} );
		const done = function () {
			columns.forEach( function ( column ) {
				column.removeAttribute( \'aria-busy\' );
			} );
		};
		return window.fetch( url, { credentials: \'same-origin\' } )
			.then( function ( response ) {
				return response.text();
			} )
			.then( function ( html ) {
				const doc = new window.DOMParser().parseFromString( html, \'text/html\' );
				targets.forEach( function ( target ) {
					const fresh = doc.querySelector( \'select[name="\' + target.name + \'"]\' );
					const fresher = fresh && fresh.closest( \'[class*="col-"]\' );
					if ( ! fresher ) {
						return;
					}
					// Lo ya elegido se queda si la lista nueva lo ofrece. En una
					// de varios, también lo quitado: si no, volvería lo guardado.
					const keep = Array.prototype.map.call( target.selectedOptions, function ( o ) {
						return o.value;
					} ).filter( Boolean );
					const offered = keep.some( function ( value ) {
						return fresh.querySelector( \'option[value="\' + value + \'"]\' );
					} );
					if ( target.multiple || offered ) {
						Array.prototype.forEach.call( fresh.options, function ( o ) {
							o.selected = keep.indexOf( o.value ) !== -1;
						} );
					}
					if ( target.tomselect ) {
						target.tomselect.destroy();
					}
					target.closest( \'[class*="col-"]\' ).replaceWith( fresher );
					initSelects( fresher );
				} );
				done();
			} )
			.catch( done );
	}

	// Documentos: la familia de un fichero por su extensión, como la pinta el
	// servidor en la ficha de cada documento guardado.
	const DOC_FAMILIES = {
		pdf: \'pdf\',
		doc: \'text\',
		docx: \'text\',
		odt: \'text\',
		rtf: \'text\',
		txt: \'text\',
		ppt: \'slides\',
		pptx: \'slides\',
		odp: \'slides\',
		jpg: \'image\',
		jpeg: \'image\',
		png: \'image\',
		gif: \'image\',
		webp: \'image\',
	};

	const ICON_X = \'<svg class="fmc-icon" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M6 6l12 12M18 6L6 18"/></svg>\';

	// Lo ya elegido en cada zona que admite varios: una elección nueva se suma.
	const pickedBefore = new WeakMap();

	function extensionOf( name ) {
		const match = /\\.([^.]+)$/.exec( name || \'\' );
		return match ? match[ 1 ].toLowerCase() : \'\';
	}

	function docBadge( name ) {
		const ext = extensionOf( name );
		const badge = document.createElement( \'span\' );
		badge.className = \'fmc-doc-type\';
		badge.dataset.family = DOC_FAMILIES[ ext ] || \'other\';
		badge.setAttribute( \'aria-hidden\', \'true\' );
		badge.textContent = ext ? ext.slice( 0, 4 ).toUpperCase() : \'FICH\';
		return badge;
	}

	// Same units and rounding as WordPress\'s size_format(): binary units, no decimals.
	function humanSize( bytes ) {
		if ( \'number\' !== typeof bytes || bytes < 0 ) {
			return \'\';
		}
		const units = [ [ \'TB\', 1099511627776 ], [ \'GB\', 1073741824 ], [ \'MB\', 1048576 ], [ \'KB\', 1024 ] ];
		for ( let i = 0; i < units.length; i++ ) {
			if ( bytes >= units[ i ][ 1 ] ) {
				return Math.round( bytes / units[ i ][ 1 ] ) + \' \' + units[ i ][ 0 ];
			}
		}
		return bytes + \' B\';
	}

	// Lo mismo que comprueba el servidor al guardar: el formato y el tamaño.
	function fileProblem( input, file ) {
		const exts = ( input.dataset.fmcExts || \'\' ).split( \',\' ).filter( Boolean );
		const ext = extensionOf( file.name );
		if ( exts.length && -1 === exts.indexOf( ext ) ) {
			return ext ? \'No se admite el formato \' + ext.toUpperCase() : \'No se admite un fichero sin extensión\';
		}
		const max = parseInt( input.dataset.fmcMax, 10 );
		if ( max && file.size > max ) {
			return \'Pasa de \' + humanSize( max );
		}
		return \'\';
	}

	function fileKey( file ) {
		return file.name + \'|\' + file.size + \'|\' + file.lastModified;
	}

	// Rewrites the files of an input; false where the browser does not allow it.
	function setFiles( input, files ) {
		try {
			const transfer = new window.DataTransfer();
			files.forEach( function ( file ) {
				transfer.items.add( file );
			} );
			input.files = transfer.files;
			return true;
		} catch ( error ) {
			return false;
		}
	}

	function canSetFiles() {
		try {
			return !! new window.DataTransfer();
		} catch ( error ) {
			return false;
		}
	}

	// Lo que se dice a un lector de pantalla cuando cambia algo de la lista.
	function docStatus( el, text ) {
		const docs = el.closest( \'.fmc-docs\' );
		const region = docs && docs.querySelector( \'[data-fmc-doc-status]\' );
		if ( region ) {
			region.textContent = text;
		}
	}

	// Una elección nueva en una zona que admite varios se suma a la anterior,
	// sin repetir ficheros. Los cambios que hace el propio guion (quitar uno,
	// cancelar) llevan `fmcQuiet` y no se suman.
	function mergePicked( input ) {
		if ( ! input.multiple ) {
			return;
		}
		const quiet = \'fmcQuiet\' in input.dataset;
		delete input.dataset.fmcQuiet;
		const before = pickedBefore.get( input ) || [];
		const now = Array.prototype.slice.call( input.files || [] );
		if ( ! quiet && before.length ) {
			const all = before.slice();
			const keys = all.map( fileKey );
			now.forEach( function ( file ) {
				if ( -1 === keys.indexOf( fileKey( file ) ) ) {
					all.push( file );
					keys.push( fileKey( file ) );
				}
			} );
			if ( all.length !== now.length ) {
				setFiles( input, all );
			}
		}
		pickedBefore.set( input, Array.prototype.slice.call( input.files || [] ) );
	}

	function pendingCard( input, file, index ) {
		const problem = fileProblem( input, file );
		const item = document.createElement( \'li\' );
		item.className = \'fmc-doc is-new\' + ( problem ? \' is-bad\' : \'\' );
		const card = document.createElement( \'div\' );
		card.className = \'fmc-doc-card\';
		const main = document.createElement( \'div\' );
		main.className = \'fmc-doc-main\';
		const name = document.createElement( \'span\' );
		name.className = \'fmc-doc-name\';
		name.title = file.name;
		name.textContent = file.name;
		main.append( name );
		const size = humanSize( file.size );
		if ( size ) {
			const meta = document.createElement( \'span\' );
			meta.className = \'fmc-doc-meta\';
			meta.textContent = size;
			main.append( meta );
		}
		const note = document.createElement( \'span\' );
		note.className = \'fmc-doc-new\';
		note.textContent = problem ? problem + \': no se subirá. Quítelo de la lista.\' : \'Se subirá al guardar\';
		main.append( note );
		const drop = document.createElement( \'button\' );
		drop.type = \'button\';
		drop.className = \'fmc-doc-x\';
		drop.title = \'No subir\';
		drop.dataset.fmcUnpick = input.id;
		drop.dataset.fmcIndex = String( index );
		drop.setAttribute( \'aria-label\', \'No subir: \' + file.name );
		drop.innerHTML = ICON_X;
		card.append( docBadge( file.name ), main, drop );
		item.append( card );
		return item;
	}

	// Lo elegido en un campo de fichero se enseña antes de guardar: en un
	// documento guardado, «Se reemplazará al guardar por…»; en la zona para
	// añadir, una ficha por fichero, «Se subirá al guardar», cada una con su
	// aspa para no subirlo. Lo que el servidor no va a admitir se dice ya.
	function showPicked( input ) {
		const box = document.querySelector( \'[data-fmc-picked="\' + input.id + \'"]\' );
		if ( ! box ) {
			return;
		}
		const files = Array.prototype.slice.call( input.files || [] );
		if ( \'UL\' !== box.tagName ) {
			const problem = files.length ? fileProblem( input, files[ 0 ] ) : \'\';
			const name = box.querySelector( \'[data-fmc-picked-name]\' );
			if ( name ) {
				name.textContent = files.length ? files[ 0 ].name : \'\';
			}
			let why = box.querySelector( \'[data-fmc-picked-problem]\' );
			if ( ! why ) {
				why = document.createElement( \'span\' );
				why.className = \'fmc-doc-problem\';
				why.dataset.fmcPickedProblem = \'\';
				box.insertBefore( why, box.querySelector( \'button\' ) );
			}
			why.textContent = problem ? \' \' + problem + \': no se puede guardar así.\' : \'\';
			box.classList.toggle( \'is-bad\', !! problem );
			box.hidden = ! files.length || input.disabled;
			docStatus( input, files.length ? \'Se reemplazará al guardar por: \' + files[ 0 ].name + ( problem ? \'. \' + problem : \'\' ) : \'\' );
			return;
		}
		box.textContent = \'\';
		files.forEach( function ( file, index ) {
			box.append( pendingCard( input, file, index ) );
		} );
		if ( input.multiple && files.length && ! canSetFiles() ) {
			const note = document.createElement( \'li\' );
			note.className = \'fmc-doc-replaces\';
			note.textContent = \'Si vuelve a elegir, la nueva elección sustituye a esta.\';
			box.append( note );
		}
		const fine = files.filter( function ( file ) {
			return ! fileProblem( input, file );
		} );
		let text = \'\';
		if ( 1 === fine.length ) {
			text = \'Se subirá al guardar: \' + fine[ 0 ].name;
		} else if ( fine.length ) {
			text = \'Se subirán al guardar \' + fine.length + \' ficheros\';
		}
		if ( fine.length < files.length ) {
			text += ( text ? \'. \' : \'\' ) + ( files.length - fine.length ) + \' no se pueden subir\';
		}
		docStatus( input, text );
	}

	// Lo que impide guardar los documentos: un fichero que el servidor no
	// admite, o que entre todos pasen de lo que PHP acepta en un envío, que
	// entonces tira el formulario entero sin decir nada.
	function docsProblem( form ) {
		const docs = form && form.querySelector ? form.querySelector( \'.fmc-docs\' ) : null;
		if ( ! docs ) {
			return \'\';
		}
		let total = 0;
		const bad = [];
		form.querySelectorAll( \'input.fmc-file\' ).forEach( function ( input ) {
			if ( input.disabled ) {
				return;
			}
			Array.prototype.forEach.call( input.files || [], function ( file ) {
				total += file.size || 0;
				if ( fileProblem( input, file ) ) {
					bad.push( \'«\' + file.name + \'»\' );
				}
			} );
		} );
		if ( bad.length ) {
			return \'No se puede guardar: \' + bad.join( \', \' ) + ( 1 === bad.length ? \' no se puede subir. Quítelo\' : \' no se pueden subir. Quítelos\' ) + \' de la lista o elija otro.\';
		}
		const max = parseInt( docs.dataset.fmcPostMax, 10 );
		if ( max && total > max ) {
			return \'No se puede guardar: los ficheros elegidos suman \' + humanSize( total ) + \' y el máximo por guardado es \' + humanSize( max ) + \'. Quite alguno y súbalo después.\';
		}
		return \'\';
	}

	function showDocsProblem( form, focus ) {
		const text = docsProblem( form );
		const alert = form && form.querySelector ? form.querySelector( \'[data-fmc-doc-alert]\' ) : null;
		if ( alert ) {
			alert.textContent = text;
			alert.hidden = ! text;
			if ( text && focus ) {
				alert.focus();
			}
		}
		return text;
	}

	// Antes que cualquier otro envío (va en captura): con un problema en los
	// documentos no sale nada, ni a la página ni al panel.
	function onDocSubmit( event ) {
		if ( showDocsProblem( event.target, true ) ) {
			event.preventDefault();
			event.stopImmediatePropagation();
		}
	}

	// Quitar un fichero de los elegidos: se rehace la lista sin él; donde el
	// navegador no deja, se vacía la elección entera.
	function unpick( input, index ) {
		const keep = Array.prototype.slice.call( input.files || [] ).filter( function ( file, i ) {
			return i !== index;
		} );
		input.dataset.fmcQuiet = \'\';
		if ( ! keep.length || ! setFiles( input, keep ) ) {
			input.value = \'\';
		}
		input.dispatchEvent( new Event( \'change\', { bubbles: true } ) );
	}

	function onDocClick( event ) {
		if ( ! event.target.closest ) {
			return;
		}
		const clear = event.target.closest( \'button[data-fmc-file-clear]\' );
		const drop = event.target.closest( \'button[data-fmc-unpick]\' );
		if ( ! clear && ! drop ) {
			return;
		}
		const input = document.getElementById( clear ? clear.dataset.fmcFileClear : drop.dataset.fmcUnpick );
		if ( ! input ) {
			return;
		}
		event.preventDefault();
		if ( clear ) {
			const box = input.closest( \'.fmc-doc\' ) ? input.closest( \'.fmc-doc\' ).querySelector( \'.fmc-doc-rm\' ) : null;
			input.dataset.fmcQuiet = \'\';
			input.value = \'\';
			input.dispatchEvent( new Event( \'change\', { bubbles: true } ) );
			docStatus( input, \'Se mantiene: \' + ( box ? box.dataset.fmcDocName : \'\' ) );
			input.focus();
			return;
		}
		const index = parseInt( drop.dataset.fmcIndex, 10 ) || 0;
		const file = ( input.files || [] )[ index ];
		unpick( input, index );
		if ( file ) {
			docStatus( input, \'No se subirá: \' + file.name );
		}
		// El foco, a la ficha que queda en su sitio, o a la zona si no queda ninguna.
		const left = document.querySelectorAll( \'button[data-fmc-unpick="\' + input.id + \'"]\' );
		const next = left[ Math.min( index, left.length - 1 ) ];
		( next || input ).focus();
	}

	// Marcar o desmarcar un documento para quitar: lo enseña el CSS; aquí se
	// dice en voz alta, el foco se queda en la casilla —su anillo se pinta en
	// «Deshacer» o en el aspa, la que se vea— y el reemplazo que hubiera
	// elegido se apaga, para que no se suba un documento que se quita.
	function onDocRemove( box ) {
		const name = box.dataset.fmcDocName || \'\';
		const item = box.closest( \'.fmc-doc\' );
		const replace = item ? item.querySelector( \'input.fmc-file\' ) : null;
		if ( replace ) {
			replace.disabled = box.checked;
			const note = document.querySelector( \'[data-fmc-picked="\' + replace.id + \'"]\' );
			if ( note ) {
				note.hidden = box.checked || ! ( replace.files && replace.files.length );
			}
		}
		docStatus( box, box.checked ? \'Se quitará al guardar: \' + name : \'Se mantiene: \' + name );
		showDocsProblem( box.form, false );
		box.focus();
	}

	function carriesFiles( event ) {
		const types = event.dataTransfer ? event.dataTransfer.types : null;
		return !! types && -1 !== Array.prototype.indexOf.call( types, \'Files\' );
	}

	// Arrastrar ficheros: la zona para añadir se resalta y el propio campo los
	// recibe; sobre la ficha de un documento guardado, el fichero lo
	// reemplaza; en cualquier otro sitio de la ficha no se deja soltar, porque
	// el navegador abriría el fichero y se perdería lo que no se ha guardado.
	function onDrag( event ) {
		if ( ! carriesFiles( event ) || ! document.querySelector( \'.fmc-docs\' ) ) {
			return;
		}
		const target = event.target && event.target.closest ? event.target : document.documentElement;
		const over = \'dragenter\' === event.type || \'dragover\' === event.type;
		const zone = target.closest( \'.fmc-drop\' );
		if ( zone ) {
			zone.classList.toggle( \'is-over\', over );
			return;
		}
		const item = target.closest( \'.fmc-doc\' );
		const replace = item ? item.querySelector( \'input.fmc-file:not([disabled])\' ) : null;
		if ( \'dragleave\' !== event.type ) {
			event.preventDefault();
		}
		if ( ! replace ) {
			event.dataTransfer.dropEffect = \'none\';
			return;
		}
		item.classList.toggle( \'is-over\', over );
		event.dataTransfer.dropEffect = \'copy\';
		const file = \'drop\' === event.type && event.dataTransfer.files ? event.dataTransfer.files[ 0 ] : null;
		if ( file && setFiles( replace, [ file ] ) ) {
			replace.dispatchEvent( new Event( \'change\', { bubbles: true } ) );
		}
	}

	// Los filtros de un listado se aplican al cambiarlos, sin botón: un
	// desplegable o una fecha, en el momento. Lo que se escribe espera a Intro
	// o a la lupa: al salir de la casilla para elegir otro filtro se recargaría
	// la página a medio camino, y ese otro filtro ya lo envía todo.
	function filterForm( field ) {
		return field && field.form && field.form.matches && field.form.matches( \'form.fmc-filters\' ) ? field.form : null;
	}

	// Una fecha a medio teclear ya es una fecha —el año «0002»—: se espera a
	// que el año tenga sus cuatro cifras.
	function filterReady( field ) {
		if ( \'date\' === field.type ) {
			return \'\' === field.value || Number( field.value.slice( 0, 4 ) ) > 999;
		}
		return \'SELECT\' === field.tagName || \'checkbox\' === field.type;
	}

	function applyFilters( form ) {
		if ( form.dataset.fmcSent ) {
			return;
		}
		if ( form.requestSubmit ) {
			form.requestSubmit();
		} else {
			form.submit();
		}
	}

	// El primer envío deja la tarjeta «cargando»; otro igual mientras tanto
	// —Intro después de elegir— no hace falta, y se para.
	function onFilterSubmit( event ) {
		const form = event.target;
		if ( ! form || ! form.matches || ! form.matches( \'form.fmc-filters\' ) ) {
			return;
		}
		if ( form.dataset.fmcSent ) {
			event.preventDefault();
			return;
		}
		form.dataset.fmcSent = \'1\';
		form.setAttribute( \'aria-busy\', \'true\' );
	}

	// El aspa de una caja de búsqueda la vacía sin pasar por Intro.
	function onSearch( event ) {
		const form = filterForm( event.target );
		if ( form && \'\' === event.target.value ) {
			applyFilters( form );
		}
	}

	// Al volver atrás, el navegador devuelve la página como se dejó: enviada.
	function onPageShow() {
		document.querySelectorAll( \'form.fmc-filters\' ).forEach( function ( form ) {
			delete form.dataset.fmcSent;
			form.removeAttribute( \'aria-busy\' );
		} );
	}

	function onChange( event ) {
		const target = event.target;
		if ( ! target || ! target.closest ) {
			return;
		}
		const filters = filterForm( target );
		if ( filters ) {
			if ( filterReady( target ) ) {
				applyFilters( filters );
			}
			return;
		}
		if ( target.classList && target.classList.contains( \'fmc-file\' ) ) {
			mergePicked( target );
			showPicked( target );
			showDocsProblem( target.form, false );
		}
		if ( target.classList && target.classList.contains( \'fmc-doc-rm\' ) ) {
			onDocRemove( target );
		}
		if ( target.hasAttribute && target.hasAttribute( \'data-fmc-hints\' ) ) {
			showHint( target );
		}
		if ( target.dataset && target.dataset.fmcSets ) {
			setFromOption( target );
		}
		if ( target.dataset && target.dataset.fmcRefreshes ) {
			refreshField( target );
		}
		onDesignChange( target );
		const form = target.closest( \'form\' );
		if ( form ) {
			applyShow( form );
		}
	}

	function richInside( root ) {
		if ( ! window.tinymce || ! window.tinymce.editors ) {
			return [];
		}
		return Array.prototype.filter.call( window.tinymce.editors, function ( ed ) {
			return ed.targetElm && root.contains( ed.targetElm );
		} );
	}

	function removeRich( root ) {
		richInside( root || document ).forEach( function ( ed ) {
			ed.remove();
		} );
	}

	function saveRich() {
		if ( window.tinymce && window.tinymce.triggerSave ) {
			window.tinymce.triggerSave();
		}
	}

	function initRich( root ) {
		if ( ! window.tinymce || ! window.tinymce.init ) {
			return 0;
		}
		if ( window.fmcTinymceBase ) {
			window.tinymce.baseURL = window.fmcTinymceBase;
			window.tinymce.suffix = \'.min\';
		}
		let n = 0;
		( root || document ).querySelectorAll( \'textarea[data-fmc-rich]\' ).forEach( function ( area ) {
			if ( area.dataset.fmcRichOn ) {
				return;
			}
			area.dataset.fmcRichOn = \'1\';
			window.tinymce.init( {
				target: area,
				menubar: false,
				statusbar: false,
				branding: false,
				plugins: \'lists paste\',
				toolbar: \'bold italic | bullist numlist | undo redo\',
				height: 200,
				readonly: area.disabled ? 1 : 0,
				setup: function ( ed ) {
					ed.on( \'change\', function () {
						ed.save();
					} );
				},
			} );
			n++;
		} );
		return n;
	}

	// Una ficha (`form.fmc-form`) se vuelve a enviar como lo haría su botón:
	// `submit()` se saltaría el guardado dentro del panel y no mandaría el
	// botón pulsado. Lo demás, como siempre.
	function send( form, submitter ) {
		form.dataset.fmcConfirmed = \'1\';
		if ( form.matches( \'form.fmc-form\' ) && form.requestSubmit ) {
			form.requestSubmit( submitter && submitter.form === form ? submitter : undefined );
			delete form.dataset.fmcConfirmed;
			return;
		}
		form.submit();
	}

	// Dar de baja a un ponente: el motivo se pide en el mismo aviso, y sin
	// motivo no se envía (el servidor tampoco lo admite, ADR-0011).
	function askReason( form, question ) {
		const field = form.querySelector( \'input[name="fmc_reason"]\' );
		if ( window.Swal && window.Swal.fire ) {
			return window.Swal.fire( {
				title: question,
				text: form.dataset.fmcConfirmText || \'\',
				icon: \'warning\',
				input: \'textarea\',
				inputLabel: \'Motivo\',
				inputPlaceholder: \'Por ejemplo: ha pedido que se borren sus datos.\',
				inputAttributes: { maxlength: \'500\', \'aria-label\': \'Motivo de la baja\' },
				inputValidator: function ( value ) {
					return value && value.trim() ? null : \'Indique el motivo de la baja.\';
				},
				showCancelButton: true,
				confirmButtonText: form.dataset.fmcConfirmButton || \'Dar de baja\',
				cancelButtonText: \'Cancelar\',
				confirmButtonColor: \'#dc3545\',
			} ).then( function ( result ) {
				if ( result && result.isConfirmed ) {
					field.value = String( result.value ).trim();
					send( form );
				}
			} );
		}
		const reason = window.prompt( question + \' Motivo:\' );
		if ( reason && reason.trim() ) {
			field.value = reason.trim();
			send( form );
		}
	}

	function onSubmit( event ) {
		const form = event.target;
		if ( ! form || ! form.matches || ! form.matches( \'form[data-fmc-confirm]\' ) || form.dataset.fmcConfirmed ) {
			return;
		}
		event.preventDefault();
		// Que el aviso no deje pasar a los demás oyentes: el del panel
		// guardaría la ficha antes de que nadie conteste.
		event.stopImmediatePropagation();
		const question = form.dataset.fmcConfirm;
		const submitter = event.submitter;
		if ( \'fmcReason\' in form.dataset ) {
			return askReason( form, question );
		}
		// Con su propio icono —un recordatorio, una advertencia— no es un
		// borrado: sin rojo, y con el foco en seguir.
		const icon = form.dataset.fmcConfirmIcon;
		const calm = !! icon;
		if ( window.Swal && window.Swal.fire ) {
			return window.Swal.fire( {
				title: question,
				text: form.dataset.fmcConfirmText || \'\',
				icon: icon || \'warning\',
				showCancelButton: true,
				focusCancel: ! calm,
				confirmButtonText: form.dataset.fmcConfirmButton || \'Sí\',
				cancelButtonText: \'Cancelar\',
				confirmButtonColor: calm ? \'#0d6efd\' : \'#dc3545\',
			} ).then( function ( result ) {
				if ( result && result.isConfirmed ) {
					send( form, submitter );
				}
			} );
		}
		const text = form.dataset.fmcConfirmText ? \'\\n\\n\' + form.dataset.fmcConfirmText : \'\';
		if ( window.confirm( question + ( calm ? text : \'\' ) ) ) {
			send( form, submitter );
		}
	}

	function reload() {
		window.location.reload();
	}

	function panelParts() {
		return {
			panel: document.querySelector( \'.fmc-panel\' ),
			backdrop: document.querySelector( \'.fmc-panel-backdrop\' ),
		};
	}

	function closePanel() {
		const p = panelParts();
		if ( ! p.panel ) {
			return false;
		}
		const saved = \'saved\' in p.panel.dataset;
		removeRich( p.panel );
		const reduced = window.matchMedia && window.matchMedia( \'(prefers-reduced-motion: reduce)\' ).matches;
		p.panel.classList.remove( \'show\' );
		if ( p.backdrop ) {
			p.backdrop.classList.remove( \'show\' );
		}
		window.setTimeout( function () {
			[ p.panel, p.backdrop ].forEach( function ( el ) {
				if ( el ) {
					el.remove();
				}
			} );
			document.body.classList.remove( \'has-panel\' );
			// Solo si se guardó algo: la vista de debajo tiene que enseñarlo.
			if ( saved ) {
				window.fmcApp.reload();
			}
		}, reduced ? 0 : 300 );
		return true;
	}

	function withFrame( url ) {
		const target = new URL( url, window.location.href );
		target.searchParams.set( \'fmc_marco\', \'1\' );
		return target;
	}

	// Pinta en el panel la ficha que devuelve el servidor, y la deja viva:
	// buscadores de Tom Select y enlaces que siguen dentro del panel.
	function fill( panel, html ) {
		const body = panel.querySelector( \'.offcanvas-body\' );
		removeRich( body );
		body.innerHTML = html;
		const fragment = body.querySelector( \'.fmc-fragment\' );
		if ( fragment && fragment.dataset.fmcTitle ) {
			panel.querySelector( \'.offcanvas-title\' ).textContent = fragment.dataset.fmcTitle;
		}
		if ( body.querySelector( \'.alert-success\' ) ) {
			panel.dataset.saved = \'1\';
		}
		initSelects( body );
		applyShow( body );
		initRich( body );
		const first = body.querySelector( \'.is-invalid, input:not([type=hidden]):not([disabled]), textarea:not([disabled]), select:not([disabled])\' );
		if ( first && first.focus ) {
			first.focus();
		}
	}

	function load( panel, request ) {
		panel.querySelector( \'.offcanvas-body\' ).setAttribute( \'aria-busy\', \'true\' );
		return window.fetch( request.url, { method: request.method || \'GET\', body: request.body, credentials: \'same-origin\' } )
			.then( function ( response ) {
				return response.text();
			} )
			.then( function ( html ) {
				panel.querySelector( \'.offcanvas-body\' ).removeAttribute( \'aria-busy\' );
				fill( panel, html );
			} )
			.catch( function () {
				// Sin respuesta, se abre la ficha en la página entera.
				window.location.assign( request.fallback );
			} );
	}

	function openPanel( url, title ) {
		const target = withFrame( url );
		if ( target.origin !== window.location.origin ) {
			return false;
		}
		let panel = panelParts().panel;
		if ( ! panel ) {
			const backdrop = document.createElement( \'div\' );
			backdrop.className = \'offcanvas-backdrop fade fmc-panel-backdrop\';
			backdrop.addEventListener( \'click\', closePanel );

			panel = document.createElement( \'div\' );
			panel.className = \'offcanvas offcanvas-end fmc-panel\';
			panel.setAttribute( \'role\', \'dialog\' );
			panel.setAttribute( \'aria-modal\', \'true\' );
			panel.setAttribute( \'aria-labelledby\', \'fmc-panel-title\' );
			panel.tabIndex = -1;
			panel.innerHTML = \'<div class="offcanvas-header border-bottom"><h2 class="offcanvas-title h5" id="fmc-panel-title"></h2><a class="small ms-auto me-3 fmc-panel-out"></a><button type="button" class="btn-close" aria-label="Cerrar"></button></div><div class="offcanvas-body"><div class="text-center text-secondary py-5"><div class="spinner-border" role="status"></div><div class="mt-2">Cargando…</div></div></div>\';
			panel.querySelector( \'.btn-close\' ).addEventListener( \'click\', closePanel );
			document.body.append( backdrop, panel );
			document.body.classList.add( \'has-panel\' );
			// Un fotograma para que Bootstrap anime la entrada.
			window.requestAnimationFrame( function () {
				backdrop.classList.add( \'show\' );
				panel.classList.add( \'showing\', \'show\' );
			} );
		}
		panel.querySelector( \'.offcanvas-title\' ).textContent = title;
		const out = panel.querySelector( \'.fmc-panel-out\' );
		out.href = url;
		out.textContent = \'Abrir en página completa\';
		load( panel, { url: target.toString(), fallback: url } );
		return true;
	}

	function onClick( event ) {
		if ( event.metaKey || event.ctrlKey || event.shiftKey || event.button || ! event.target.closest ) {
			return;
		}
		// Dentro del panel, los enlaces del aplicativo llevan `fmc_marco=1`
		// (`Screen::url()`): siguen en el panel aunque no lleven la clase, porque
		// si el navegador los siguiera pintaría el fragmento suelto, sin estilos.
		const link = event.target.closest( \'a.fmc-abre-panel, .fmc-panel a[href*="fmc_marco=1"]\' );
		if ( ! link ) {
			return;
		}
		const title = ( link.getAttribute( \'title\' ) || link.textContent || \'\' ).trim().replace( /^\\+\\s*/, \'\' );
		if ( openPanel( link.href, title ) ) {
			event.preventDefault();
		}
	}

	// Guardar dentro del panel: se envía sin salir de él y se pinta la respuesta.
	function onPanelSubmit( event ) {
		const form = event.target;
		const panel = form && form.closest ? form.closest( \'.fmc-panel\' ) : null;
		if ( ! panel || ! form.matches( \'form.fmc-form\' ) || event.defaultPrevented ) {
			return;
		}
		event.preventDefault();
		saveRich();
		const data = new window.FormData( form );
		if ( event.submitter && event.submitter.name ) {
			data.set( event.submitter.name, event.submitter.value );
		}
		load( panel, { url: form.action, method: \'POST\', body: data, fallback: window.location.href } );
	}

	// Una selección de elidd: indicadores `1.1.A1.2` separados por `|`, o nada.
	const SELECTION = /^(\\d\\.\\d\\.[ABC][12]\\.\\d+(\\|\\d\\.\\d\\.[ABC][12]\\.\\d+)*)?$/;

	// La ventana en que se incrusta elidd, para elegir un perfil o para verlo.
	function toolDialog( src, hint ) {
		const dialog = document.createElement( \'dialog\' );
		dialog.className = \'fmc-tool\';
		dialog.setAttribute( \'aria-label\', \'Perfil de competencia digital\' );
		dialog.innerHTML = \'<div class="fmc-tool-head"><strong>Perfil de competencia digital</strong><span class="small text-secondary"></span><button type="button" class="btn-close ms-auto" aria-label="Cerrar"></button></div><iframe title="elidd"></iframe>\';
		dialog.querySelector( \'span\' ).textContent = hint;
		const frame = dialog.querySelector( \'iframe\' );
		frame.src = src;

		// Sin `<dialog>` nativo (navegadores viejos), se cierra a mano.
		function close() {
			if ( dialog.close ) {
				dialog.close();
			} else {
				dialog.removeAttribute( \'open\' );
				dialog.dispatchEvent( new Event( \'close\' ) );
			}
		}

		dialog.addEventListener( \'close\', function () {
			dialog.remove();
		} );
		dialog.querySelector( \'.btn-close\' ).addEventListener( \'click\', close );
		document.body.append( dialog );
		if ( dialog.showModal ) {
			dialog.showModal();
		} else {
			dialog.setAttribute( \'open\', \'\' );
		}
		return { dialog: dialog, frame: frame, close: close };
	}

	function openTool( button ) {
		const field = document.getElementById( button.dataset.fmcTool );
		let tool;
		try {
			tool = new URL( button.dataset.fmcToolUrl );
		} catch ( error ) {
			return null;
		}
		if ( ! field || ! /^https?:$/.test( tool.protocol ) ) {
			return null;
		}
		const base = tool.origin + tool.pathname;
		const src = new URL( base );
		src.searchParams.set( \'embed\', \'1\' );
		src.searchParams.set( \'origin\', window.location.origin );
		// Lo ya elegido viene en la dirección del campo, sea de esta copia o de otra.
		let current = \'\';
		try {
			current = field.value ? new URL( field.value ).searchParams.get( \'c\' ) || \'\' : \'\';
		} catch ( error ) {
			current = \'\';
		}
		if ( current ) {
			src.searchParams.set( \'c\', current );
		}

		const opened = toolDialog( src.toString(), \'Marque los indicadores y pulse «Guardar».\' );
		const dialog = opened.dialog;
		const frame = opened.frame;
		const close = opened.close;

		// Solo se acepta lo que manda elidd desde este marco, y con su formato.
		function onMessage( event ) {
			const data = event.data || {};
			if ( event.origin !== tool.origin || event.source !== frame.contentWindow || \'elidd:seleccion\' !== data.type || \'string\' !== typeof data.c || ! SELECTION.test( data.c ) ) {
				return;
			}
			field.value = data.c ? base + \'?c=\' + data.c : \'\';
			field.dispatchEvent( new Event( \'change\', { bubbles: true } ) );
			const note = field.parentNode.querySelector( \'.fmc-tool-note\' ) || document.createElement( \'div\' );
			note.className = \'form-text fmc-tool-note\';
			note.textContent = data.c ? \'Elegidos \' + data.c.split( \'|\' ).length + \' indicadores. Guarde la ficha para ver la tabla.\' : \'Sin indicadores. Guarde la ficha para quitar el perfil.\';
			field.after( note );
			close();
		}
		window.addEventListener( \'message\', onMessage );
		dialog.addEventListener( \'close\', function () {
			window.removeEventListener( \'message\', onMessage );
		} );
		return dialog;
	}

	// «Abrir en elidd»: el perfil se ve en la misma ventana, sin salir de la
	// página. Es la herramienta tal cual, sin «Guardar»: no hay nada que devolver.
	function openView( link ) {
		let url;
		try {
			url = new URL( link.href );
		} catch ( error ) {
			return null;
		}
		if ( ! /^https?:$/.test( url.protocol ) ) {
			return null;
		}
		return toolDialog( url.toString(), \'Pulse «Generar» para ver el resumen con sus indicadores.\' ).dialog;
	}

	function onToolClick( event ) {
		const button = event.target.closest ? event.target.closest( \'button[data-fmc-tool]\' ) : null;
		if ( button && openTool( button ) ) {
			event.preventDefault();
			return;
		}
		// El enlace sigue siendo un enlace: con Ctrl, con el botón central o en
		// una pantalla estrecha —donde la ventana no cabe— abre su pestaña.
		const link = event.target.closest ? event.target.closest( \'a[data-fmc-tool-view]\' ) : null;
		const aside = event.button || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey;
		const narrow = window.matchMedia && window.matchMedia( \'(max-width: 767px)\' ).matches;
		if ( link && ! aside && ! narrow && openView( link ) ) {
			event.preventDefault();
		}
	}

	// Las sesiones de una acción (ADR-0027): «+ Añadir sesión» saca una fila
	// de la plantilla con un índice nuevo, «×» quita la suya, y el total de
	// horas se pone al día con cada cambio. El servidor pinta lo mismo.
	function sessionHours( box ) {
		let minutes = 0;
		box.querySelectorAll( \'tbody tr[data-fmc-session]\' ).forEach( function ( row ) {
			const from = row.querySelector( \'input[name$="[from]"]\' );
			const to = row.querySelector( \'input[name$="[to]"]\' );
			const a = /^(\\d{1,2}):(\\d{2})$/.exec( from ? from.value : \'\' );
			const b = /^(\\d{1,2}):(\\d{2})$/.exec( to ? to.value : \'\' );
			if ( a && b ) {
				const span = ( +b[ 1 ] * 60 + +b[ 2 ] ) - ( +a[ 1 ] * 60 + +a[ 2 ] );
				minutes += span > 0 ? span : 0;
			}
		} );
		return Math.round( minutes / 60 * 100 ) / 100;
	}

	function updateSessions( box ) {
		const hours = sessionHours( box );
		const total = box.querySelector( \'[data-fmc-sessions-total]\' );
		if ( total ) {
			total.textContent = hours + \' h\';
		}
		// Las horas en línea del diseño no son una sesión, pero cuentan: igual
		// que Editor::online_note().
		const note = box.querySelector( \'[data-fmc-sessions-online]\' );
		const online = parseFloat( box.dataset.fmcOnline ) || 0;
		if ( note ) {
			note.hidden = online <= 0;
			note.textContent = online > 0 ? \' + \' + online + \' h en línea = \' + Math.round( ( hours + online ) * 100 ) / 100 + \' h. Las horas en línea vienen del diseño: no se apuntan como sesión.\' : \'\';
		}
	}

	// Al cambiar el diseño de la acción, sus horas en línea.
	function onDesignChange( target ) {
		if ( \'f[fmc_design_id]\' !== target.name || ! target.form ) {
			return;
		}
		const option = target.options ? target.options[ target.selectedIndex ] : null;
		target.form.querySelectorAll( \'[data-fmc-sessions]\' ).forEach( function ( box ) {
			box.dataset.fmcOnline = ( option && option.dataset.fmcOnline ) || \'0\';
			updateSessions( box );
		} );
	}

	function onSessionClick( event ) {
		if ( ! event.target.closest ) {
			return;
		}
		const add = event.target.closest( \'button[data-fmc-session-add]\' );
		const remove = event.target.closest( \'button[data-fmc-session-remove]\' );
		const box = ( add || remove ) ? ( add || remove ).closest( \'[data-fmc-sessions]\' ) : null;
		if ( ! box ) {
			return;
		}
		event.preventDefault();
		if ( add ) {
			const template = box.querySelector( \'template[data-fmc-session-template]\' );
			const next = parseInt( box.dataset.fmcNext || \'0\', 10 ) || 0;
			box.dataset.fmcNext = String( next + 1 );
			const holder = document.createElement( \'tbody\' );
			holder.innerHTML = template.innerHTML.replace( /__i__/g, String( next ) );
			const row = holder.firstElementChild;
			box.querySelector( \'tbody\' ).append( row );
			const first = row.querySelector( \'input\' );
			if ( first && first.focus ) {
				first.focus();
			}
		} else {
			remove.closest( \'tr\' ).remove();
		}
		updateSessions( box );
	}

	function onSessionInput( event ) {
		const box = event.target.closest ? event.target.closest( \'[data-fmc-sessions]\' ) : null;
		if ( box ) {
			updateSessions( box );
		}
	}

	// Un guiño escondido: tres clics seguidos en el círculo de la inicial, en
	// el perfil, y llueven hamburguesas. No toca nada: es un adorno por encima
	// de la página, que no se puede pulsar y se quita solo; quien ha pedido
	// menos movimiento no lo ve.
	function party() {
		if ( window.matchMedia && window.matchMedia( \'(prefers-reduced-motion: reduce)\' ).matches ) {
			return;
		}
		if ( document.querySelector( \'.fmc-party\' ) ) {
			return;
		}
		const box = document.createElement( \'div\' );
		box.className = \'fmc-party\';
		box.setAttribute( \'aria-hidden\', \'true\' );
		for ( let i = 0; i < 36; i++ ) {
			const bit = document.createElement( \'span\' );
			bit.textContent = \'🍔\';
			bit.style.left = ( Math.random() * 100 ) + \'%\';
			bit.style.fontSize = ( 1.4 + Math.random() * 1.6 ) + \'rem\';
			bit.style.animationDuration = ( 2.5 + Math.random() * 2.5 ) + \'s\';
			bit.style.animationDelay = ( Math.random() * 1.5 ) + \'s\';
			box.appendChild( bit );
		}
		document.body.appendChild( box );
		window.setTimeout( function () {
			box.remove();
		}, 8000 );
	}

	function onPartyClick( event ) {
		if ( 3 === event.detail && event.target.closest && event.target.closest( \'.fmc-yo .fmc-avatar\' ) ) {
			party();
		}
	}

	function onKey( event ) {
		if ( \'Escape\' === event.key ) {
			closePanel();
		}
	}

	document.addEventListener( \'submit\', onSubmit );
	document.addEventListener( \'submit\', onPanelSubmit );
	document.addEventListener( \'click\', onClick );
	document.addEventListener( \'click\', onToolClick );
	document.addEventListener( \'click\', onNoteClick );
	document.addEventListener( \'keydown\', onKey );
	document.addEventListener( \'change\', onChange );
	document.addEventListener( \'submit\', onFilterSubmit );
	document.addEventListener( \'search\', onSearch );
	document.addEventListener( \'click\', onPartyClick );
	window.addEventListener( \'pageshow\', onPageShow );
	document.addEventListener( \'click\', onSessionClick );
	document.addEventListener( \'input\', onSessionInput );
	document.addEventListener( \'click\', onDocClick );
	document.addEventListener( \'submit\', onDocSubmit, true );
	[ \'dragenter\', \'dragover\', \'dragleave\', \'drop\' ].forEach( function ( type ) {
		document.addEventListener( type, onDrag );
	} );
	if ( \'loading\' === document.readyState ) {
		document.addEventListener( \'DOMContentLoaded\', function () {
			initSelects();
			applyShow();
			initRich();
			initTips();
		} );
	} else {
		initSelects();
		applyShow();
		initRich();
		initTips();
	}

	window.fmcApp = {
		initSelects: initSelects,
		onSubmit: onSubmit,
		onClick: onClick,
		onPanelSubmit: onPanelSubmit,
		onKey: onKey,
		onChange: onChange,
		onFilterSubmit: onFilterSubmit,
		onSearch: onSearch,
		onPartyClick: onPartyClick,
		setFromOption: setFromOption,
		refreshField: refreshField,
		applyShow: applyShow,
		initRich: initRich,
		removeRich: removeRich,
		openPanel: openPanel,
		openTool: openTool,
		openView: openView,
		onToolClick: onToolClick,
		onNoteClick: onNoteClick,
		speakerHtml: speakerHtml,
		goneHtml: goneHtml,
		hintHtml: hintHtml,
		speakerItem: speakerItem,
		initTips: initTips,
		hideTips: hideTips,
		closePanel: closePanel,
		reload: reload,
		onSessionClick: onSessionClick,
		onSessionInput: onSessionInput,
		sessionHours: sessionHours,
		updateSessions: updateSessions,
		onDocClick: onDocClick,
		onDocSubmit: onDocSubmit,
		humanSize: humanSize,
		onDrag: onDrag,
		showPicked: showPicked,
	};
} )();
',
) );

if ( \class_exists( \Fmc\App::class ) ) {
	\Fmc\App::boot();
}

// phpcs:enable
