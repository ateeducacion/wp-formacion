<?php
/**
 * Month calendar of the training actions, with a colour code.
 *
 * @package Fmc
 */

namespace Fmc\PublicFront;

use Fmc\Domain\SchoolYear;
use Fmc\Domain\Sessions;
use Fmc\Meta\ActionMetaKeys as A;
use Fmc\PostType\PostTypes;

/**
 * El calendario que se usa a diario.
 *
 * Es lo primero que se ve de las acciones formativas: por mes, semana o día,
 * como el registro de visitas; su vista «Lista» es el listado de siempre
 * (`Lists`), con sus contadores y su paginación. Cada acción cae en el día
 * de cada sesión, o en su fecha de inicio si no tiene; en la semana y el día
 * se ven aparte las que siguen en curso sin salir en ningún día. De un vistazo: el color es la
 * situación, el borde de puntos dice quién la paga y las cintas marcan el
 * desdoble y los datos incompletos. Menos texto que el calendario anterior,
 * que es lo que se pidió.
 */
final class Calendar {

	/**
	 * Colour of each funder, for the dotted border.
	 */
	public const FUNDER_COLOURS = array(
		'centre'  => '#d63384',
		'area'    => '#6f42c1',
		'service' => '#0d6efd',
		'none'    => '#adb5bd',
	);

	/**
	 * Month names, by number.
	 */
	public const MONTHS = array( '', 'enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre' );

	/**
	 * Weekday names, Monday first.
	 */
	public const WEEKDAYS = array( 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado', 'Domingo' );

	/**
	 * First day of the month being shown, Y-m-01.
	 *
	 * @return string
	 */
	public static function month(): string {
		$m = Lists::arg( 'fmc_month' );
		if ( preg_match( '/^(\d{4})-(0[1-9]|1[0-2])$/', $m ) ) {
			return self::in_year( $m . '-01' );
		}
		// Desde la semana o el día, el mes de ese día.
		return self::in_year( substr( self::day(), 0, 8 ) . '01' );
	}

	/**
	 * The day, moved into the school year chosen in the filters.
	 *
	 * Elegir un curso y seguir viendo el mes en curso es lo que hace pensar
	 * que el filtro no hace nada: el calendario enseña un mes, y si el mes que
	 * está viendo no es de ese curso, se va a septiembre, que es por donde
	 * empieza. Después, las flechas mandan: no llevan el curso consigo.
	 *
	 * @param string $date Y-m-d.
	 * @return string
	 */
	private static function in_year( string $date ): string {
		// Solo manda el curso que se elige: el que vale de serie es el de hoy,
		// y moverse al mes de hoy no es lo que ha pedido nadie.
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- filtro de lectura.
		$year = isset( $_GET['fmc_year'] ) ? Lists::arg( 'fmc_year' ) : '';
		if ( ! preg_match( '/^(\d{4})-\d{4}$/', $year, $m ) || SchoolYear::of( $date ) === $year ) {
			return $date;
		}
		return $m[1] . '-09-01';
	}

	/**
	 * Today, Y-m-d, in the site's time zone.
	 *
	 * @return string
	 */
	public static function today(): string {
		return gmdate( 'Y-m-d', (int) current_time( 'timestamp' ) ); // phpcs:ignore WordPress.DateTime.CurrentTimeTimestamp.Requested -- día local.
	}

	/**
	 * Views of the calendar, as in the visits register: month, week, day, list.
	 */
	public const VIEWS = array(
		'month' => 'Mes',
		'week'  => 'Semana',
		'day'   => 'Día',
		'list'  => 'Lista',
	);

	/**
	 * The view asked for; when none, the one the user works with.
	 *
	 * @return string
	 */
	public static function view(): string {
		$view = Lists::arg( 'fmc_view' );
		return isset( self::VIEWS[ $view ] ) ? $view : self::default_view();
	}

	/**
	 * The view the actions open in: the month, or the list for the training
	 * service, which goes through them one by one to give them a file number.
	 *
	 * @return string
	 */
	public static function default_view(): string {
		return PostTypes::is_training_service() ? 'list' : 'month';
	}

	/**
	 * The day the week and day views show, Y-m-d: `fmc_day`; from another
	 * month, its first day; else today.
	 *
	 * @return string
	 */
	public static function day(): string {
		$d = Lists::arg( 'fmc_day' );
		if ( preg_match( '/^\d{4}-\d{2}-\d{2}$/', $d ) && strtotime( $d ) ) {
			return self::in_year( $d );
		}
		// Del mes a la semana: la de hoy si es este mes; si no, la primera del mes.
		$m = Lists::arg( 'fmc_month' );
		return self::in_year( preg_match( '/^(\d{4})-(0[1-9]|1[0-2])$/', $m ) && substr( self::today(), 0, 7 ) !== $m ? $m . '-01' : self::today() );
	}

	/**
	 * Actions of the month, by the day they show on.
	 *
	 * @param string $first Y-m-01.
	 * @return array<string, \WP_Post[]> Y-m-d => posts.
	 */
	public static function by_day( string $first ): array {
		return self::by_range( $first, gmdate( 'Y-m-t', (int) strtotime( $first ) ) );
	}

	/**
	 * Actions with the filters of the request, among some IDs.
	 *
	 * Las fechas ya las ha mirado `in_period()`: aquí se quitan las del
	 * listado y se aplican los demás filtros, con el permiso de cada uno.
	 *
	 * @param int[] $ids Candidate IDs.
	 * @return \WP_Post[]
	 */
	private static function actions( array $ids ): array {
		if ( ! $ids ) {
			return array();
		}
		$args                   = Lists::query_args( PostTypes::ACTION );
		$args['posts_per_page'] = -1; // phpcs:ignore WordPress.WP.PostsPerPage.posts_per_page_posts_per_page -- ya acotadas al periodo.
		$args['post__in']       = $ids;
		$args['no_found_rows']  = true;
		$args['orderby']        = 'title';
		$args['order']          = 'ASC';
		unset( $args['fmc_order_meta'] );
		// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- los demás filtros del listado.
		$args['meta_query'] = array_values(
			array_filter(
				$args['meta_query'],
				static fn( $c ) => ( $c['key'] ?? '' ) !== A::START
			)
		);
		// Sin `suppress_filters`, get_posts() se salta `fmc_visible` y la asesoría
		// vería en el calendario los borradores ajenos que el listado le esconde.
		return get_posts( $args + array( 'suppress_filters' => false ) );
	}

	/**
	 * IDs of the actions whose dates cross a period.
	 *
	 * Lo que empieza en él, lo que acaba después de su primer día y, sin fecha
	 * de fin, lo que tiene sesiones, que luego se miran una a una. Es una
	 * consulta escrita a mano porque la de `meta_query`, con un `OR` entre
	 * claves, une la tabla de metadatos consigo misma sin filtrar por clave, y
	 * con unos miles de acciones tardaba un segundo. Va en tres partes unidas
	 * para que cada una use el índice de `meta_key`; el tipo de contenido lo
	 * vuelve a mirar `actions()`.
	 *
	 * @param string $from Y-m-d.
	 * @param string $to   Y-m-d.
	 * @return int[]
	 */
	private static function in_period( string $from, string $to ): array {
		global $wpdb;
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- una consulta por pantalla, con los datos al día.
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

	/**
	 * Actions between two days, by the day they show on.
	 *
	 * @param string $from Y-m-d.
	 * @param string $to   Y-m-d.
	 * @return array<string, \WP_Post[]> Y-m-d => posts.
	 */
	public static function by_range( string $from, string $to ): array {
		return self::period( $from, $to )['by'];
	}

	/**
	 * What a period shows: the actions of each day, and those running without one.
	 *
	 * Una acción con sesiones sale el día de cada sesión que cae en el
	 * periodo; una sin sesiones —lo migrado, lo que se escribió a mano—, el día
	 * que empieza, como siempre (ADR-0027). La que está entre sus fechas y no
	 * sale ningún día del periodo sigue en curso: la semana o el día la
	 * enseñan aparte, para que no desaparezca.
	 *
	 * @param string $from Y-m-d.
	 * @param string $to   Y-m-d.
	 * @return array{by: array<string, \WP_Post[]>, running: \WP_Post[]}
	 */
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
			// Sin fecha de fin, una acción con sesiones acaba en la última.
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

	/**
	 * IDs of the actions a view shows in a period, for its CSV.
	 *
	 * El mes enseña los días; la semana y el día, además, lo que sigue en curso.
	 *
	 * @param string $view `month`, `week` or `day`.
	 * @param string $from Y-m-d.
	 * @param string $to   Y-m-d.
	 * @return int[]
	 */
	public static function ids( string $view, string $from, string $to ): array {
		$period = self::period( $from, $to );
		$posts  = array_merge( array_merge( array(), ...array_values( $period['by'] ) ), 'month' === $view ? array() : $period['running'] );
		return array_values( array_unique( wp_list_pluck( $posts, 'ID' ) ) );
	}

	/**
	 * How many different actions a period shows: one with three sessions is one.
	 *
	 * @param array<string, \WP_Post[]> $by Actions by day.
	 * @return int
	 */
	private static function distinct( array $by ): int {
		$ids = array();
		foreach ( $by as $posts ) {
			foreach ( $posts as $post ) {
				$ids[ $post->ID ] = true;
			}
		}
		return count( $ids );
	}

	/**
	 * Weeks of the month grid, Monday first; days outside the month are ''.
	 *
	 * @param string $first Y-m-01.
	 * @return list<list<string>>
	 */
	public static function weeks( string $first ): array {
		$ts    = (int) strtotime( $first );
		$days  = (int) gmdate( 't', $ts );
		$blank = (int) gmdate( 'N', $ts ) - 1;
		$cells = array_merge( array_fill( 0, $blank, '' ), array_map( static fn( $d ) => gmdate( 'Y-m-', $ts ) . sprintf( '%02d', $d ), range( 1, $days ) ) );
		$pad   = ( 7 - count( $cells ) % 7 ) % 7;
		$cells = array_merge( $cells, array_fill( 0, $pad, '' ) );
		return array_chunk( $cells, 7 );
	}

	/**
	 * The calendar screen, in the view asked for.
	 *
	 * @return array<string, string>
	 */
	public static function screen(): array {
		$view   = self::view();
		$period = 'week' === $view || 'day' === $view ? self::days_screen( $view ) : self::month_screen();
		$object = get_post_type_object( PostTypes::ACTION );
		$add    = current_user_can( $object->cap->create_posts ) ? ' <a class="btn btn-primary fmc-abre-panel" href="' . esc_url( Screen::url( array( Screen::ARG_NEW => PostTypes::ACTION ) ) ) . '">+ ' . esc_html( Lists::ADD_LABELS[ PostTypes::ACTION ] ) . '</a>' : '';
		// El CSV, de lo que se ve en el periodo, con los filtros: `fmc_cal`
		// dice de qué vista, y `Lists::csv()` le pide aquí las acciones.
		$csv = array(
			'fmc_csv'  => '1',
			'fmc_cal'  => $view,
			'fmc_from' => $period['from'],
			'fmc_to'   => $period['to'],
		);
		// La cabecera es la de la lista, así que al cambiar de vista no se mueve
		// nada; el periodo, con sus flechas, va abajo, junto a lo que se ve.
		return array(
			'tab'      => 'actions',
			'title'    => Screen::TITLES['actions'],
			'subtitle' => '',
			'actions'  => self::views_html( $view ) . $add . ' ' . self::nav_link( $csv, 'Exportar CSV' ),
			'body'     => Lists::filters_html( 'actions', PostTypes::ACTION ) . self::period_html( $period ) . self::legend() . $period['body'],
		);
	}

	/**
	 * A link of the calendar that keeps the filters.
	 *
	 * @param array<string, string> $args Calendar args.
	 * @param string                $text Text.
	 * @param string                $css  Classes.
	 * @param array<string, string> $attr More attributes.
	 * @param bool                  $year Whether the school year chosen travels with it.
	 * @return string
	 */
	private static function nav_link( array $args, string $text, string $css = 'btn btn-outline-secondary', array $attr = array(), bool $year = false ): string {
		$more = '';
		foreach ( $attr as $name => $value ) {
			$more .= ' ' . $name . '="' . esc_attr( $value ) . '"';
		}
		return '<a class="' . esc_attr( $css ) . '" href="' . esc_url( Screen::url( array_merge( self::filters( $year ), array( Screen::ARG_TAB => 'actions' ), $args ) ) ) . '"' . $more . '>' . esc_html( $text ) . '</a>';
	}

	/**
	 * Buttons to switch view, on the same day or month; the list is `Lists`.
	 *
	 * @param string $current View shown.
	 * @return string
	 */
	public static function views_html( string $current ): string {
		$out = '<nav class="fmc-views" aria-label="Vista">';
		foreach ( self::VIEWS as $view => $label ) {
			$anchor = 'week' === $view || 'day' === $view ? array( 'fmc_day' => self::day() ) : array( 'fmc_month' => substr( self::month(), 0, 7 ) );
			// Cambiar de vista no cambia lo que se está filtrando: tampoco el curso.
			$out .= self::nav_link( array( 'fmc_view' => self::default_view() === $view ? '' : $view ) + $anchor, $label, 'fmc-view', $view === $current ? array( 'aria-current' => 'true' ) : array(), true );
		}
		return $out . '</nav>';
	}

	/**
	 * The period shown, its arrows and today; how many actions, on the right.
	 *
	 * Las flechas van delante del título para que no salten cuando el título
	 * cambia de largo.
	 *
	 * @param array<string, mixed> $period Period: title, count, and prev, next and today args.
	 * @return string
	 */
	private static function period_html( array $period ): string {
		return '<div class="fmc-period"><div class="fmc-period-nav" role="group" aria-label="Navegar por fechas">'
			. self::nav_link( $period['prev'], '‹', 'btn btn-light', array( 'title' => 'Periodo anterior' ) )
			. self::nav_link( $period['next'], '›', 'btn btn-light', array( 'title' => 'Periodo siguiente' ) )
			. self::nav_link( $period['today'], 'Hoy', 'fmc-period-hoy' )
			. '</div><h2 class="fmc-period-title">' . esc_html( $period['title'] ) . '</h2><span class="fmc-period-count">' . esc_html( $period['count'] ) . '</span></div>';
	}

	/**
	 * The month grid.
	 *
	 * @return array<string, mixed>
	 */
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

	/**
	 * The month grid, Monday first.
	 *
	 * @param string                    $first  Y-m-01.
	 * @param array<string, \WP_Post[]> $by_day Actions by start day.
	 * @return string
	 */
	private static function grid( string $first, array $by_day ): string {
		// De lunes a viernes, como el calendario de siempre: el fin de semana solo
		// se enseña si ese mes hay alguna acción que caiga en él.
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

	/**
	 * One day of the week or day view, with the actions that show on it.
	 *
	 * @param string     $day     Y-m-d.
	 * @param \WP_Post[] $actions Actions starting that day.
	 * @param bool       $today   Whether it is today.
	 * @return string
	 */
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

	/**
	 * The actions that are running in the period without showing on any of its days.
	 *
	 * @param \WP_Post[] $running Actions.
	 * @return string
	 */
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

	/**
	 * The days a view shows: the day, or Monday to Sunday of its week.
	 *
	 * @param string $view `week` or `day`.
	 * @param string $day  Y-m-d.
	 * @return string[]
	 */
	public static function days_of( string $view, string $day ): array {
		if ( 'week' !== $view ) {
			return array( $day );
		}
		$monday = (int) strtotime( '-' . ( (int) gmdate( 'N', (int) strtotime( $day ) ) - 1 ) . ' days', (int) strtotime( $day ) );
		return array_map( static fn( $i ) => gmdate( 'Y-m-d', (int) strtotime( "+$i days", $monday ) ), range( 0, 6 ) );
	}

	/**
	 * A week or a day: what starts each day, and what is already running.
	 *
	 * @param string $view `week` or `day`.
	 * @return array<string, mixed>
	 */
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
			// Las que empezaron antes y siguen abiertas se cuentan aparte, y solo si las hay.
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

	/**
	 * Filters applied, to keep them when moving between months and views.
	 *
	 * Todos los del listado, que es de donde sale la tarjeta de filtros: con
	 * una lista propia más corta, cambiar de vista perdía la asesoría, el
	 * estado y las fechas. El periodo y la vista los pone cada enlace. El
	 * curso escolar viaja al cambiar de vista, pero no con las flechas: ahí
	 * manda el mes.
	 *
	 * @param bool $year Whether to keep the school year chosen.
	 * @return array<string, string>
	 */
	private static function filters( bool $year = false ): array {
		$out = Lists::current_filters();
		unset( $out['fmc_month'], $out['fmc_view'] );
		if ( ! $year ) {
			unset( $out['fmc_year'] );
		}
		return $out;
	}

	/**
	 * What the colours mean.
	 *
	 * @return string
	 */
	private static function legend(): string {
		// Lo que filtra se puede pulsar: cada situación, y lo que espera el
		// expediente del servicio. Pulsar la que ya filtra la quita.
		$here = array_filter(
			array(
				'fmc_view'  => Lists::arg( 'fmc_view' ),
				'fmc_month' => Lists::arg( 'fmc_month' ),
				'fmc_day'   => Lists::arg( 'fmc_day' ),
			),
			'strlen'
		);
		$chip = static function ( string $arg, string $value, string $css, string $html ) use ( $here ): string {
			// Sin filtrar, y filtrando por ella: la clase, lo que dice y a dónde lleva.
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

	/**
	 * One action in its day.
	 *
	 * @param \WP_Post $post Action.
	 * @param string   $day  Y-m-d it shows on: its sessions that day say their hours.
	 * @return string
	 */
	public static function card( \WP_Post $post, string $day = '' ): string {
		$m         = static fn( string $key ): string => (string) get_post_meta( $post->ID, $key, true );
		$situation = A::situation( $post->ID );
		$funded    = $m( A::FUNDED_BY );
		$replicas  = (int) $m( A::REPLICAS );
		// Entregada y sin el expediente del servicio de perfeccionamiento: lo
		// que le falta para estar completada. Las plazas ya no se piden aquí,
		// así que no pueden ser lo que la deja incompleta.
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
		// Un borrador solo lo ve quien lo escribe y quien gestiona: que se note que no está entregado.
		if ( 'draft' === $post->post_status ) {
			$out .= '<span class="fmc-ev-meta">Borrador, sin entregar</span>';
		}
		// Los dos expedientes y el ámbito, cada uno en su línea: el interno es
		// largo. Los expedientes llevan su clase, para pintarlos como cifras.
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
		// Quién asume el coste y de qué programa: lo que el calendario anterior
		// escribía entero en cada acción, aquí en una línea.
		$programmes = Lists::terms( $post->ID, 'fmc_programme' );
		if ( '' !== $dot || '' !== $programmes ) {
			$out .= '<span class="fmc-ev-meta">' . $dot . esc_html( trim( ( A::funders()[ $funded ] ?? '' ) . ( '' !== $programmes ? ' · ' . $programmes : '' ), ' ·' ) ) . '</span>';
		}
		return $out . Lists::incident_badge( $post->ID ) . '</a>';
	}
}
