<?php
/**
 * Meta keys of a speaker.
 *
 * @package Fmc
 */

namespace Fmc\Meta;

/**
 * A speaker is a person, so every key here is personal data.
 *
 * Por eso el tipo no es público ni sale en REST, y quién lo lee lo decide la
 * capacidad del tipo, no la pantalla (ADR-0006).
 */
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

	/**
	 * A speaker who belongs to a programme's mentoring team.
	 *
	 * Lo marca solo la coordinación (MetaRegistration::guarded()): una persona
	 * no se apunta ella misma a la mentoría.
	 */
	public const MENTOR = 'fmc_mentor';

	/**
	 * Closed list of the speaker's position (ADR-0015).
	 *
	 * Corta a propósito: en el sistema anterior era texto libre y acabó con
	 * «Docente», «profesora», «Maestro» y «Profesor Secundaria jubilado» para
	 * decir lo mismo. Lo que importa al elegir es si está en activo, y en qué
	 * etapa, si se ha jubilado o si viene de fuera. `teacher` es el docente en
	 * activo del que no consta la etapa: el sistema anterior no la pedía.
	 */
	public const PROFESSIONS = array(
		'primary_teacher'    => 'Docente de infantil y primaria',
		'secondary_teacher'  => 'Docente de secundaria y bachillerato',
		'vocational_teacher' => 'Docente de formación profesional',
		'language_teacher'   => 'Docente de escuela oficial de idiomas',
		'teacher'            => 'Docente en activo, sin etapa indicada',
		'retired_teacher'    => 'Docente jubilado',
		'external'           => 'No docente o externo',
	);

	/**
	 * Why, who and when a speaker went to the trash (ADR-0011).
	 */
	public const TRASH_REASON = 'fmc_trash_reason';
	public const TRASHED_BY   = 'fmc_trashed_by';
	public const TRASHED_AT   = 'fmc_trashed_at';

	/**
	 * An identity document with three characters hidden, to tell people apart.
	 *
	 * Al elegir ponente se ve el documento con tres asteriscos por el medio,
	 * para distinguir a dos que se llaman igual sin enseñarlo entero. Siempre
	 * se ven el primer número y la letra final (en un NIE, también la letra
	 * inicial). Los asteriscos van en sitios al azar, pero fijos para cada
	 * ponente: si cambiaran en cada carga, recargar destaparía el documento.
	 *
	 * @param string $number Identity document as stored.
	 * @param int    $seed   What fixes the hidden places: the speaker ID.
	 * @return string
	 */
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

	/**
	 * Every key with its value type.
	 *
	 * @return array<string, string>
	 */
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
