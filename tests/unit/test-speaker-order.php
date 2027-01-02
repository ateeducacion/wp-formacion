<?php
/**
 * Tests for the order in which speakers are offered for an action.
 *
 * @package Fmc
 */

use Fmc\Centre\CentreCatalogue;
use Fmc\Meta\ActionMetaKeys as A;
use Fmc\Meta\MetaRegistration;
use Fmc\Meta\SpeakerMetaKeys as S;
use Fmc\PostType\PostTypes;
use Fmc\PublicFront\Editor;
use Fmc\PublicFront\Screen;
use Fmc\PublicFront\Speakers;
use Fmc\Taxonomy\Taxonomies;

/**
 * Al elegir ponentes, primero quien se ofreció a dar el diseño; después, quien
 * llega mejor a la isla donde se imparte y, a igualdad, quien menos horas
 * lleva este curso en el programa del diseño (ADR-0033).
 */
class Test_Speaker_Order extends WP_UnitTestCase {

	/**
	 * Cercanía de prueba: las islas son datos de cada despliegue.
	 *
	 * @var array<string, string[]>
	 */
	private const NEAR = array(
		'Isla Chica' => array( 'Isla Vecina', 'Isla Grande' ),
	);

	/**
	 * Roles, caps, meta, a catalogue with two centres and the nearby islands.
	 */
	public function set_up() {
		parent::set_up();
		fmc_register_roles();
		PostTypes::grant_caps_to_roles();
		MetaRegistration::register_meta();
		update_option(
			CentreCatalogue::OPTION_CATALOGUE,
			array(
				'38000001' => array(
					'code'   => '38000001',
					'name'   => 'CEIP Grande',
					'island' => 'ISLA GRANDE',
					'active' => true,
				),
				'38000002' => array(
					'code'   => '38000002',
					'name'   => 'Centro del profesorado Chica',
					'island' => 'Isla Chica',
					'active' => true,
				),
			)
		);
		add_filter( 'fmc_zone_near', array( $this, 'near' ) );
	}

	/**
	 * Undo the faked request, the catalogue and the filter.
	 */
	public function tear_down() {
		$_GET = array();
		delete_option( CentreCatalogue::OPTION_CATALOGUE );
		remove_filter( 'fmc_zone_near', array( $this, 'near' ) );
		parent::tear_down();
	}

	/**
	 * The `fmc_zone_near` of these tests.
	 *
	 * @return array<string, string[]>
	 */
	public function near(): array {
		return self::NEAR;
	}

	/**
	 * A speaker with an island, who may travel or not.
	 *
	 * @param string $name    Name.
	 * @param string $island  Island.
	 * @param bool   $travels Whether they can travel.
	 * @return int
	 */
	private function speaker( string $name, string $island, bool $travels = false ): int {
		$id = self::factory()->post->create(
			array(
				'post_type'   => PostTypes::SPEAKER,
				'post_status' => 'publish',
				'post_title'  => $name,
			)
		);
		wp_set_object_terms( $id, $island, Taxonomies::ZONE );
		update_post_meta( $id, S::TRAVELS, $travels );
		return $id;
	}

	/**
	 * An action of a design, started on a day, with some speakers.
	 *
	 * @param int    $design     Design ID.
	 * @param string $start      Y-m-d.
	 * @param float  $hours      On-site hours.
	 * @param int[]  $speakers   Speaker IDs.
	 * @param int[]  $programmes Programme term IDs.
	 * @return int
	 */
	private function action( int $design, string $start, float $hours, array $speakers, array $programmes ): int {
		$id = self::factory()->post->create(
			array(
				'post_type'   => PostTypes::ACTION,
				'post_status' => 'publish',
			)
		);
		update_post_meta( $id, A::DESIGN_ID, $design );
		update_post_meta( $id, A::START, $start );
		update_post_meta( $id, A::HOURS_ONSITE, $hours );
		update_post_meta( $id, A::SPEAKERS, $speakers );
		wp_set_object_terms( $id, $programmes, Taxonomies::PROGRAMME );
		return $id;
	}

	/**
	 * The text of each speaker offered in an action's screen, in order.
	 *
	 * @param int $action Action ID.
	 * @return string[]
	 */
	private function offered( int $action ): array {
		$dom = new DOMDocument();
		libxml_use_internal_errors( true );
		$dom->loadHTML( '<?xml encoding="UTF-8"><body>' . Editor::screen( $action, '' )['body'] . '</body>' );
		libxml_clear_errors();
		$out = array();
		foreach ( ( new DOMXPath( $dom ) )->query( '//select[@name="f[' . A::SPEAKERS . '][]"]/option' ) as $option ) {
			$out[] = $option->textContent; // phpcs:ignore WordPress.NamingConventions.ValidVariableName.UsedPropertyNotSnakeCase -- DOM.
		}
		return $out;
	}

	/**
	 * Just the star and the name of each speaker offered, in order.
	 *
	 * @param int $action Action ID.
	 * @return string[]
	 */
	private function names( int $action ): array {
		return array_map( static fn( $t ) => (string) preg_replace( '/ · .*/u', '', $t ), $this->offered( $action ) );
	}

	/**
	 * Su isla primero; después las cercanas por orden, si se desplaza; las
	 * islas sin lista llegan a todas; sin isla, todos igual.
	 */
	public function test_reach_follows_the_island_and_the_nearby_ones() {
		$this->assertSame( 1, Speakers::reach( 'Isla Chica', 'isla chica', false ), 'Sin distinguir mayúsculas.' );
		$this->assertSame( 2, Speakers::reach( 'Isla Chica', 'Isla Vecina', true ) );
		$this->assertSame( 3, Speakers::reach( 'Isla Chica', 'Isla Grande', true ) );
		$this->assertSame( 0, Speakers::reach( 'Isla Chica', 'Isla Lejana', true ), 'No está en su lista.' );
		$this->assertSame( 0, Speakers::reach( 'Isla Chica', 'Isla Vecina', false ), 'No se desplaza.' );
		$this->assertSame( 2, Speakers::reach( 'Isla Grande', 'Isla Lejana', true ), 'Sin lista, llega quien se desplaza.' );
		$this->assertSame( 0, Speakers::reach( 'Isla Grande', 'Isla Lejana', false ) );
		$this->assertSame( 1, Speakers::reach( '', 'Isla Lejana', false ), 'Sin isla no se ordena por isla.' );
	}

	/**
	 * Las horas son las de este curso escolar y de los programas pedidos.
	 */
	public function test_hours_count_this_school_year_in_the_programmes() {
		$code  = (int) self::factory()->term->create( array( 'taxonomy' => Taxonomies::PROGRAMME ) );
		$other = (int) self::factory()->term->create( array( 'taxonomy' => Taxonomies::PROGRAMME ) );
		$ana   = $this->speaker( 'Ana', 'Isla Grande' );
		$this->action( 0, '2026-10-05', 10, array( $ana ), array( $code ) );
		$this->action( 0, '2027-03-01', 2.5, array( $ana ), array( $code ) );
		$this->action( 0, '2026-03-01', 30, array( $ana ), array( $code ) );
		$this->action( 0, '2026-10-05', 40, array( $ana ), array( $other ) );

		$this->assertSame( array( $ana => 12.5 ), Speakers::hours_in( array( $code ), '2026-2027' ) );
		$this->assertSame( array(), Speakers::hours_in( array(), '2026-2027' ) );
	}

	/**
	 * La isla de la acción: la del centro; sin centro, la del ámbito; por
	 * videoconferencia, ninguna.
	 */
	public function test_the_island_comes_from_the_centre_or_the_scope() {
		$scope = (int) self::factory()->term->create(
			array(
				'taxonomy' => Taxonomies::SCOPE,
				'name'     => 'Centro del profesorado Chica',
			)
		);
		$this->assertSame( 'ISLA GRANDE', Speakers::island_of( '38000001', $scope, false ) );
		$this->assertSame( 'Isla Chica', Speakers::island_of( '', $scope, false ) );
		$this->assertSame( '', Speakers::island_of( '38000001', $scope, true ) );
		$this->assertSame( '', Speakers::island_of( '', 0, false ) );
	}

	/**
	 * El orden entero, como lo ve la asesoría, y cómo cambia con lo que
	 * tiene puesto en la ficha antes de guardar.
	 */
	public function test_speakers_are_offered_by_recommendation_island_and_hours() {
		$curator = self::factory()->user->create( array( 'role' => 'fmc_curator' ) );
		wp_set_current_user( $curator );
		$code   = (int) self::factory()->term->create( array( 'taxonomy' => Taxonomies::PROGRAMME ) );
		$design = self::factory()->post->create(
			array(
				'post_type'   => PostTypes::DESIGN,
				'post_status' => 'publish',
			)
		);
		wp_set_object_terms( $design, array( $code ), Taxonomies::PROGRAMME );

		$busy   = $this->speaker( 'Bruno', 'Isla Grande' );
		$free   = $this->speaker( 'Carla', 'Isla Grande' );
		$near   = $this->speaker( 'Dani', 'Isla Vecina', true );
		$stays  = $this->speaker( 'Eva', 'Isla Vecina' );
		$others = $this->speaker( 'Félix', 'Isla Grande' );
		foreach ( array( $busy, $free, $near, $stays ) as $id ) {
			update_post_meta( $id, S::RECOMMENDED, array( $design ) );
		}
		$this->action( $design, current_time( 'Y-m-d' ), 20, array( $busy ), array( $code ) );

		$action = self::factory()->post->create(
			array(
				'post_type'   => PostTypes::ACTION,
				'post_status' => 'draft',
				'post_author' => $curator,
			)
		);
		update_post_meta( $action, A::DESIGN_ID, $design );
		update_post_meta( $action, A::VENUE_CODE, '38000001' );

		// En la isla grande: los dos de allí, el que menos horas lleva primero;
		// los que no viven allí, detrás, y el no recomendado, al final.
		$this->assertSame(
			array(
				'★ Carla · Isla Grande · 0 h en el programa',
				'★ Bruno · Isla Grande · 20 h en el programa · 1 acción',
				'★ Dani · Isla Vecina · Se desplaza · 0 h en el programa',
				'★ Eva · Isla Vecina · 0 h en el programa',
				'Félix · Isla Grande · 0 h en el programa',
			),
			$this->offered( $action )
		);

		// La ficha cambia de centro a uno de la isla chica sin guardar: Dani,
		// de la isla vecina, llega; los de la isla grande no se desplazan.
		$_GET[ Screen::ARG_VENUE ] = '38000002';
		$this->assertSame( array( '★ Dani', '★ Carla', '★ Eva', '★ Bruno', 'Félix' ), $this->names( $action ) );

		// Por videoconferencia no cuenta la isla: solo las horas.
		$_GET[ Screen::ARG_VIDEO ] = '1';
		$this->assertSame( array( '★ Carla', '★ Dani', '★ Eva', '★ Bruno', 'Félix' ), $this->names( $action ) );

		// Sin diseño: ni recomendados ni horas, por nombre.
		$_GET[ Screen::ARG_DESIGN ] = '0';
		$this->assertSame( array( 'Bruno', 'Carla', 'Dani', 'Eva', 'Félix' ), $this->names( $action ) );
	}

	/**
	 * La mentoría la marca solo la coordinación.
	 */
	public function test_only_coordination_marks_the_mentoring() {
		$speaker = $this->speaker( 'Ana', 'Isla Grande' );
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'fmc_adviser' ) ) );
		$this->assertFalse( MetaRegistration::can_write( PostTypes::SPEAKER, S::MENTOR, $speaker ) );
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'fmc_curator' ) ) );
		$this->assertTrue( MetaRegistration::can_write( PostTypes::SPEAKER, S::MENTOR, $speaker ) );
	}
}
