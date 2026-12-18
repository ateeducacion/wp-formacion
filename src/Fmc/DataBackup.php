<?php
/**
 * The app's data as one JSON document, for the copy taken before a deploy.
 *
 * @package Fmc
 */

namespace Fmc;

use Fmc\PostType\PostTypes;
use Fmc\Taxonomy\Taxonomies;

/**
 * La copia de los datos antes de desplegar.
 *
 * El código ya se guarda con el `pull` del snippet; esto guarda lo que se
 * escribe en el sitio: las opciones `fmc_`, los diseños, las acciones, los
 * ponentes y las incidencias —en cualquier estado, también en la papelera— con
 * toda su meta y sus términos, las listas de las taxonomías y la meta `fmc_`
 * de las cuentas. `GET fmc/v1/backup`, solo para la administración y de solo
 * lectura; lo pide `npm run backup`.
 *
 * Las entradas van por páginas (`?page=N`, de {@see self::PER_PAGE}): miles de
 * acciones con toda su meta no caben de una vez en la memoria de PHP. Lo demás
 * va solo en la primera.
 */
final class DataBackup {

	/**
	 * Prefix of everything the app stores.
	 */
	public const PREFIX = 'fmc_';

	/**
	 * Posts per page of the backup.
	 */
	public const PER_PAGE = 250;

	/**
	 * Hook registration.
	 *
	 * @return void
	 */
	public static function register(): void {
		add_action( 'rest_api_init', array( self::class, 'routes' ) );
	}

	/**
	 * The route.
	 *
	 * @return void
	 */
	public static function routes(): void {
		register_rest_route(
			'fmc/v1',
			'/backup',
			array(
				'methods'             => \WP_REST_Server::READABLE,
				'callback'            => array( self::class, 'export' ),
				// Lleva datos personales de ponentes y cuentas: solo la administración.
				'permission_callback' => static fn(): bool => current_user_can( 'manage_options' ),
				'args'                => array(
					'page' => array(
						'type'    => 'integer',
						'default' => 1,
						'minimum' => 1,
					),
				),
			)
		);
	}

	/**
	 * One page of posts; the first one carries everything else too.
	 *
	 * @param \WP_REST_Request $request Request.
	 * @return \WP_REST_Response
	 */
	public static function export( \WP_REST_Request $request ): \WP_REST_Response {
		$page  = (int) $request['page'];
		$query = new \WP_Query(
			array(
				'post_type'        => array( PostTypes::DESIGN, PostTypes::ACTION, PostTypes::SPEAKER, PostTypes::INCIDENT ),
				'post_status'      => array_keys( get_post_stati() ),
				'posts_per_page'   => self::PER_PAGE,
				'paged'            => $page,
				'orderby'          => 'ID',
				'order'            => 'ASC',
				'suppress_filters' => true,
			)
		);
		$data  = array(
			'version'   => self::version(),
			'generated' => gmdate( 'c' ),
			'site'      => home_url( '/' ),
			'page'      => $page,
			'pages'     => max( 1, (int) $query->max_num_pages ),
			'total'     => (int) $query->found_posts,
			'posts'     => self::posts( $query->posts ),
		);
		if ( 1 === $page ) {
			$data['options']   = self::options();
			$data['terms']     = self::terms();
			$data['user_meta'] = self::user_meta();
		}
		$response = new \WP_REST_Response( $data );
		$response->header( 'Cache-Control', 'no-store' );
		return $response;
	}

	/**
	 * The version of the deployed bundle, from its header.
	 *
	 * @return string
	 */
	private static function version(): string {
		return defined( 'FMC_VERSION' ) ? (string) FMC_VERSION : '';
	}

	/**
	 * Options of the app, without transients or locks.
	 *
	 * @return array<string, mixed>
	 */
	private static function options(): array {
		global $wpdb;
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery -- a backup must not read through a cache.
		$rows = $wpdb->get_results( $wpdb->prepare( "SELECT option_name, option_value FROM $wpdb->options WHERE option_name LIKE %s ORDER BY option_name", $wpdb->esc_like( self::PREFIX ) . '%' ) );
		$out  = array();
		foreach ( $rows as $row ) {
			if ( str_ends_with( $row->option_name, '_lock' ) ) {
				continue;
			}
			$out[ $row->option_name ] = maybe_unserialize( $row->option_value );
		}
		return $out;
	}

	/**
	 * Posts with their meta and terms.
	 *
	 * @param \WP_Post[] $posts Posts of one page.
	 * @return array<int, array<string, mixed>>
	 */
	private static function posts( array $posts ): array {
		$out = array();
		foreach ( $posts as $post ) {
			$meta = array();
			foreach ( get_post_meta( $post->ID ) as $key => $values ) {
				$meta[ $key ] = array_map( 'maybe_unserialize', $values );
			}
			$terms = array();
			foreach ( self::taxonomies() as $taxonomy ) {
				// De la caché que ya llenó la consulta: sin una consulta por entrada.
				$found = get_the_terms( $post, $taxonomy );
				if ( is_array( $found ) ) {
					$terms[ $taxonomy ] = wp_list_pluck( $found, 'slug' );
				}
			}
			$out[] = array_merge(
				$post->to_array(),
				array(
					'meta'  => $meta,
					'terms' => $terms,
				)
			);
		}
		return $out;
	}

	/**
	 * The terms of every taxonomy of the app, with their meta.
	 *
	 * @return array<string, array<int, array<string, mixed>>>
	 */
	private static function terms(): array {
		$out = array();
		foreach ( self::taxonomies() as $taxonomy ) {
			$terms            = get_terms(
				array(
					'taxonomy'   => $taxonomy,
					'hide_empty' => false,
				)
			);
			$out[ $taxonomy ] = array();
			foreach ( is_array( $terms ) ? $terms : array() as $term ) {
				$out[ $taxonomy ][] = array_merge( $term->to_array(), array( 'meta' => get_term_meta( $term->term_id ) ) );
			}
		}
		return $out;
	}

	/**
	 * The app's taxonomies.
	 *
	 * @return string[]
	 */
	private static function taxonomies(): array {
		return array( Taxonomies::PROGRAMME, Taxonomies::TOPIC, Taxonomies::COMPETENCE, Taxonomies::SCOPE, Taxonomies::ZONE );
	}

	/**
	 * User meta of the app, by account.
	 *
	 * @return array<int, array<string, mixed>>
	 */
	private static function user_meta(): array {
		global $wpdb;
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery -- a backup must not read through a cache.
		$rows = $wpdb->get_results( $wpdb->prepare( "SELECT um.user_id, u.user_login, um.meta_key, um.meta_value FROM $wpdb->usermeta um JOIN $wpdb->users u ON u.ID = um.user_id WHERE um.meta_key LIKE %s ORDER BY um.user_id, um.meta_key", $wpdb->esc_like( self::PREFIX ) . '%' ) );
		$out  = array();
		foreach ( $rows as $row ) {
			$out[] = array(
				'user_id'    => (int) $row->user_id,
				'user_login' => $row->user_login,
				'meta_key'   => $row->meta_key, // phpcs:ignore WordPress.DB.SlowDBQuery
				'meta_value' => maybe_unserialize( $row->meta_value ), // phpcs:ignore WordPress.DB.SlowDBQuery
			);
		}
		return $out;
	}
}
