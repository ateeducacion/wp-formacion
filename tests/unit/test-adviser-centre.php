<?php
/**
 * Tests for the adviser's centre of reference and what follows from it.
 *
 * @package Fmc
 */

use Fmc\Centre\CentreCatalogue;
use Fmc\Meta\ActionMetaKeys as A;
use Fmc\Meta\MetaRegistration;
use Fmc\PostType\PostTypes;
use Fmc\PublicFront\Editor;
use Fmc\PublicFront\Screen;
use Fmc\PublicFront\Lists;
use Fmc\Taxonomy\Taxonomies;
use Fmc\User\Advisers;

/**
 * La asesoría pertenece a un centro, solo ve sus incidencias, estrena la
 * acción con su ámbito y su nombre puestos, y mantiene cualquier ponente
 * (ADR-0022).
 */
class Test_Adviser_Centre extends WP_UnitTestCase {

	/**
	 * A centre of the catalogue, and its scope term.
	 */
	public const CODE = '38000001';

	/**
	 * Its name, the same in the catalogue and in the scope term.
	 */
	public const NAME = 'Centro de formación Norte';

	/**
	 * Roles, caps, meta and a catalogue with one centre.
	 */
	public function set_up() {
		parent::set_up();
		fmc_register_roles();
		PostTypes::grant_caps_to_roles();
		MetaRegistration::register_meta();
		update_option(
			CentreCatalogue::OPTION_CATALOGUE,
			array(
				self::CODE => array(
					'code'         => self::CODE,
					'name'         => self::NAME,
					'island'       => 'Isla Norte',
					'municipality' => 'Villa Norte',
					'type'         => 'Centro de formación',
					'active'       => true,
				),
			)
		);
	}

	/**
	 * Undo the faked request.
	 */
	public function tear_down() {
		$_GET  = array();
		$_POST = array();
		delete_option( CentreCatalogue::OPTION_CATALOGUE );
		parent::tear_down();
	}

	/**
	 * An adviser of the centre, logged in.
	 *
	 * @param string $centre Centre code, '' for none.
	 * @return int
	 */
	private function adviser( string $centre = self::CODE ): int {
		$id = self::factory()->user->create( array( 'role' => 'fmc_adviser' ) );
		if ( '' !== $centre ) {
			update_user_option( $id, Advisers::CENTRE, $centre );
		}
		wp_set_current_user( $id );
		return $id;
	}

	/**
	 * An action with its adviser.
	 *
	 * @param int    $adviser Adviser.
	 * @param int    $scope   Scope term, 0 for none.
	 * @param string $status  Post status.
	 * @return int
	 */
	private function action( int $adviser, int $scope = 0, string $status = 'publish' ): int {
		$id = self::factory()->post->create(
			array(
				'post_type'   => PostTypes::ACTION,
				'post_status' => $status,
				'post_author' => $adviser,
			)
		);
		update_post_meta( $id, A::ADVISER, $adviser );
		if ( $scope ) {
			wp_set_object_terms( $id, array( $scope ), Taxonomies::SCOPE );
		}
		return $id;
	}

	/**
	 * The scope term named like the centre of reference.
	 *
	 * @return int Term ID.
	 */
	private function scope_term(): int {
		return (int) self::factory()->term->create(
			array(
				'taxonomy' => Taxonomies::SCOPE,
				'name'     => self::NAME,
			)
		);
	}

	/**
	 * An incident on an action.
	 *
	 * @param int $action Action.
	 * @param int $author Who opened it.
	 * @return int
	 */
	private function incident( int $action, int $author ): int {
		return self::factory()->post->create(
			array(
				'post_type'   => PostTypes::INCIDENT,
				'post_status' => 'publish',
				'post_author' => $author,
				'post_parent' => $action,
			)
		);
	}

	/**
	 * Only a centre of the catalogue is kept.
	 */
	public function test_centre_comes_from_the_catalogue() {
		$id = $this->adviser();
		$this->assertSame( self::CODE, Advisers::centre( $id ) );

		update_user_option( $id, Advisers::CENTRE, '99999999' );
		$this->assertSame( '', Advisers::centre( $id ), 'Un código que no está en el catálogo no vale.' );
	}

	/**
	 * The scope is the term named like the centre; without it, none.
	 */
	public function test_scope_is_the_term_named_like_the_centre() {
		$id = $this->adviser();
		$this->assertSame( 0, Advisers::scope( $id ), 'Sin término, no hay ámbito que proponer.' );

		$term = self::factory()->term->create(
			array(
				'taxonomy' => Taxonomies::SCOPE,
				'name'     => self::NAME,
			)
		);
		$this->assertSame( (int) $term, Advisers::scope( $id ) );
	}

	/**
	 * A new action opens with the adviser and their scope already chosen.
	 */
	public function test_new_action_proposes_the_adviser_and_their_scope() {
		$id   = $this->adviser();
		$term = self::factory()->term->create(
			array(
				'taxonomy' => Taxonomies::SCOPE,
				'name'     => self::NAME,
			)
		);

		$screen = Editor::render( PostTypes::ACTION, null, array(), array() );

		$this->assertStringContainsString( 'value="' . $id . '" selected', $screen['body'], 'La asesoría que la crea sale elegida.' );
		$this->assertStringContainsString( 'value="' . $term . '" selected', $screen['body'], 'Y el ámbito de su centro.' );
	}

	/**
	 * What comes proposed is a proposal: the field is writable.
	 */
	public function test_the_proposal_can_be_changed() {
		$this->adviser();
		$screen = Editor::render( PostTypes::ACTION, null, array(), array() );
		$this->assertStringNotContainsString( 'name="fmc[' . A::ADVISER . ']" disabled', $screen['body'] );
	}

	/**
	 * Without a centre, nothing is proposed as scope.
	 */
	public function test_without_a_centre_there_is_no_scope() {
		$this->adviser( '' );
		self::factory()->term->create(
			array(
				'taxonomy' => Taxonomies::SCOPE,
				'name'     => self::NAME,
			)
		);
		$screen = Editor::render( PostTypes::ACTION, null, array(), array() );

		preg_match( '#<select[^>]*id="f-tax-fmc_scope".*?</select>#s', $screen['body'], $m );
		$this->assertNotEmpty( $m, 'La ficha trae su campo de ámbito.' );
		$this->assertStringNotContainsString( 'selected', $m[0], 'Sin centro, el ámbito se queda por elegir.' );
	}

	/**
	 * An adviser reads the incidents of their actions, and no others.
	 */
	public function test_an_adviser_only_reads_their_own_incidents() {
		$other  = self::factory()->user->create( array( 'role' => 'fmc_adviser' ) );
		$theirs = $this->incident( $this->action( $other ), $other );

		$mine = $this->adviser();
		$own  = $this->incident( $this->action( $mine ), $mine );

		$this->assertTrue( current_user_can( 'read_post', $own ), 'La incidencia de su acción, sí.' );
		$this->assertFalse( current_user_can( 'read_post', $theirs ), 'La de otra asesoría, no.' );
		$this->assertFalse( Editor::can_view( get_post( $theirs ) ), 'Ni por el enlace directo.' );
	}

	/**
	 * The list shows the same ones the capability allows.
	 */
	public function test_the_list_only_brings_their_own_incidents() {
		$other  = self::factory()->user->create( array( 'role' => 'fmc_adviser' ) );
		$theirs = $this->incident( $this->action( $other ), $other );

		$mine = $this->adviser();
		$own  = $this->incident( $this->action( $mine ), $mine );

		$query = new WP_Query( Lists::query_args( PostTypes::INCIDENT ) );
		$ids   = wp_list_pluck( $query->posts, 'ID' );

		$this->assertContains( $own, $ids );
		$this->assertNotContains( $theirs, $ids );
	}

	/**
	 * Who resolves them reads every incident.
	 */
	public function test_the_service_reads_every_incident() {
		$adviser = self::factory()->user->create( array( 'role' => 'fmc_adviser' ) );
		$id      = $this->incident( $this->action( $adviser ), $adviser );

		wp_set_current_user( self::factory()->user->create( array( 'role' => 'fmc_training_service' ) ) );
		$this->assertTrue( current_user_can( 'read_post', $id ) );
		$this->assertTrue( Editor::can_view( get_post( $id ) ) );

		$query = new WP_Query( Lists::query_args( PostTypes::INCIDENT ) );
		$this->assertContains( $id, wp_list_pluck( $query->posts, 'ID' ) );
	}

	/**
	 * An incident of the centre is the business of its whole advisory team.
	 */
	public function test_an_adviser_reads_the_incidents_of_their_centre() {
		$scope     = $this->scope_term();
		$colleague = self::factory()->user->create( array( 'role' => 'fmc_adviser' ) );
		$ours      = $this->incident( $this->action( $colleague, $scope ), $colleague );
		$stranger  = self::factory()->user->create( array( 'role' => 'fmc_adviser' ) );
		$theirs    = $this->incident( $this->action( $stranger ), $stranger );

		$this->adviser();

		$this->assertTrue( current_user_can( 'read_post', $ours ), 'La de una acción de su centro, sí.' );
		$this->assertTrue( Editor::can_view( get_post( $ours ) ) );
		$this->assertFalse( current_user_can( 'read_post', $theirs ), 'La de otro centro, no.' );
	}

	/**
	 * And the list brings the same ones.
	 */
	public function test_the_list_brings_the_incidents_of_their_centre() {
		$scope     = $this->scope_term();
		$colleague = self::factory()->user->create( array( 'role' => 'fmc_adviser' ) );
		$ours      = $this->incident( $this->action( $colleague, $scope ), $colleague );
		$stranger  = self::factory()->user->create( array( 'role' => 'fmc_adviser' ) );
		$theirs    = $this->incident( $this->action( $stranger ), $stranger );

		$this->adviser();
		$query = new WP_Query( Lists::query_args( PostTypes::INCIDENT ) );
		$ids   = wp_list_pluck( $query->posts, 'ID' );

		$this->assertContains( $ours, $ids );
		$this->assertNotContains( $theirs, $ids );
	}

	/**
	 * An action of the centre is edited by the centre, not only by who typed it.
	 */
	public function test_an_adviser_edits_the_draft_actions_of_their_centre() {
		$scope     = $this->scope_term();
		$colleague = self::factory()->user->create( array( 'role' => 'fmc_adviser' ) );
		$ours      = $this->action( $colleague, $scope, 'draft' );
		$stranger  = self::factory()->user->create( array( 'role' => 'fmc_adviser' ) );
		$theirs    = $this->action( $stranger, 0, 'draft' );

		$this->adviser();

		$this->assertTrue( current_user_can( 'read_post', $ours ), 'El borrador de su centro se lee.' );
		$this->assertTrue( current_user_can( 'edit_post', $ours ), 'Y se edita.' );
		$this->assertFalse( current_user_can( 'edit_post', $theirs ), 'El de otro centro, no.' );
	}

	/**
	 * The centre edits a delivered action until it is completed (ADR-0020 addendum).
	 */
	public function test_a_delivered_action_of_the_centre_is_edited_until_completed() {
		$scope     = $this->scope_term();
		$colleague = self::factory()->user->create( array( 'role' => 'fmc_adviser' ) );
		$ours      = $this->action( $colleague, $scope );

		$this->adviser();

		$this->assertTrue( current_user_can( 'edit_post', $ours ), 'Entregada, se edita.' );
		$this->assertTrue( Editor::can_open_incident( $ours ), 'Y admite incidencias.' );

		update_post_meta( $ours, A::FILE_NUMBER, 'EXP-1' );
		$this->assertFalse( current_user_can( 'edit_post', $ours ), 'Con expediente, ya no.' );
		$this->assertTrue( Editor::can_open_incident( $ours ), 'Se cambia por incidencia.' );
	}

	/**
	 * The venue list only offers the centres of the scope's centre of teachers.
	 */
	public function test_the_venue_centres_are_the_ones_of_the_scope_cep() {
		$catalogue                      = get_option( CentreCatalogue::OPTION_CATALOGUE );
		$catalogue[ self::CODE ]['cep'] = self::CODE;
		$catalogue['38000004']          = array(
			'code'         => '38000004',
			'name'         => 'CEIP del ámbito',
			'island'       => 'Isla Norte',
			'municipality' => 'Villa Norte',
			'type'         => 'CEIP',
			'cep'          => self::CODE,
			'active'       => true,
		);
		$catalogue['38000005']          = array(
			'code'         => '38000005',
			'name'         => 'CEIP del otro ámbito',
			'island'       => 'Isla Norte',
			'municipality' => 'Villa Norte',
			'type'         => 'CEIP',
			'cep'          => '38000099',
			'active'       => true,
		);
		update_option( CentreCatalogue::OPTION_CATALOGUE, $catalogue );
		$this->scope_term();
		$this->adviser();

		$screen = Editor::render( PostTypes::ACTION, null, array(), array() );

		$this->assertStringContainsString( 'value="38000004"', $screen['body'], 'Un centro del ámbito, sí.' );
		$this->assertStringNotContainsString( 'value="38000005"', $screen['body'], 'Uno de otro ámbito de la misma isla, no.' );
		$this->assertStringContainsString( 'value="' . self::CODE . '"', $screen['body'], 'Y el centro del profesorado mismo, también.' );
		$this->assertStringContainsString( 'Solo salen los centros de ' . self::NAME, $screen['body'], 'Y se dice por qué.' );
	}

	/**
	 * La asesoría trae su ámbito en la propia opción, y el ámbito que se elige
	 * en el formulario manda sobre el guardado al volver a pedir la ficha.
	 */
	public function test_the_adviser_option_carries_its_scope_and_the_form_scope_rules() {
		$catalogue                      = get_option( CentreCatalogue::OPTION_CATALOGUE );
		$catalogue[ self::CODE ]['cep'] = self::CODE;
		$catalogue['38000004']          = array(
			'code'         => '38000004',
			'name'         => 'CEIP del ámbito',
			'island'       => 'Isla Norte',
			'municipality' => 'Villa Norte',
			'type'         => 'CEIP',
			'cep'          => self::CODE,
			'active'       => true,
		);
		$catalogue['38000099']          = array(
			'code'         => '38000099',
			'name'         => 'Centro de formación Sur',
			'island'       => 'Isla Sur',
			'municipality' => 'Villa Sur',
			'type'         => 'Centro de formación',
			'cep'          => '38000099',
			'active'       => true,
		);
		update_option( CentreCatalogue::OPTION_CATALOGUE, $catalogue );
		$scope = $this->scope_term();
		$other = (int) self::factory()->term->create(
			array(
				'taxonomy' => Taxonomies::SCOPE,
				'name'     => 'Centro de formación Sur',
			)
		);
		$me    = $this->adviser();

		$this->assertSame( array( $me => $scope ), Advisers::scopes() );

		$body = Editor::render( PostTypes::ACTION, null, array(), array() )['body'];
		$this->assertStringContainsString( 'data-fmc-sets="f[tax:fmc_scope]"', $body );
		$this->assertStringContainsString( 'value="' . $me . '" selected=\'selected\' data-fmc-value="' . $scope . '"', $body );
		$this->assertStringContainsString( 'data-fmc-refreshes="f[' . A::VENUE_CODE . '],f[' . A::SPEAKERS . ']" data-fmc-arg="' . Screen::ARG_SCOPE . '"', $body );
		$this->assertStringContainsString( 'value="38000004"', $body );

		// El ámbito que llega por la dirección es el que acota los centros.
		$_GET[ Screen::ARG_SCOPE ] = (string) $other;
		$body                      = Editor::render( PostTypes::ACTION, null, array(), array() )['body'];
		$this->assertStringNotContainsString( 'value="38000004"', $body, 'Ese centro no es del ámbito elegido.' );
		$this->assertStringContainsString( 'value="' . $other . '" selected=\'selected\'', $body, 'Y el ámbito elegido sale puesto.' );
	}

	/**
	 * Quien dejó de ser asesoría sigue saliendo en la acción que ya la tenía,
	 * con el aviso de que ya no lo es, para que guardar no la borre.
	 */
	public function test_an_adviser_who_is_no_longer_one_is_still_offered_marked() {
		$this->scope_term();
		$me     = $this->adviser();
		$was    = self::factory()->user->create(
			array(
				'role'         => 'fmc_adviser',
				'display_name' => 'Quien se fue',
			)
		);
		$action = $this->action( $was );
		wp_set_current_user( $me );

		// Mientras es asesoría, sale como una más.
		$body = Editor::render( PostTypes::ACTION, get_post( $action ), array(), array() )['body'];
		$this->assertStringContainsString( '>Quien se fue</option>', $body );
		$this->assertStringNotContainsString( 'data-fmc-gone', $body );

		// Deja de serlo: se queda, marcada, y elegida.
		get_user_by( 'id', $was )->remove_role( 'fmc_adviser' );
		$body = Editor::render( PostTypes::ACTION, get_post( $action ), array(), array() )['body'];

		$this->assertStringContainsString( 'data-fmc-gone="1"', $body );
		$this->assertStringContainsString( '>Quien se fue — ya no es asesoría</option>', $body );
		$this->assertMatchesRegularExpression( '/value="' . $was . '" selected=\'selected\'/', $body );
	}

	/**
	 * La cuenta borrada tampoco se pierde: la acción dice de quién era, porque
	 * guardó su nombre al elegirla (ADR-0024).
	 */
	public function test_a_deleted_account_is_still_named_by_the_action() {
		$this->scope_term();
		$was    = self::factory()->user->create(
			array(
				'role'         => 'fmc_adviser',
				'display_name' => 'Quien se fue',
			)
		);
		$action = $this->action( $was );
		update_post_meta( $action, A::ADVISER_NAME, 'Quien se fue' );
		$me = $this->adviser();
		// Al borrar la cuenta, sus entradas se le pasan a quien queda: lo que
		// se pierde es el nombre, no la acción.
		wp_delete_user( $was, $me );

		$body = Editor::render( PostTypes::ACTION, get_post( $action ), array(), array() )['body'];

		$this->assertStringContainsString( '>Quien se fue — ya no es asesoría</option>', $body );
	}

	/**
	 * Lo migrado no trae cuenta, solo el nombre que escribió el sistema
	 * anterior: se enseña debajo del campo mientras no se elija una.
	 */
	public function test_the_adviser_of_the_previous_system_is_shown_under_the_field() {
		$this->scope_term();
		$me     = $this->adviser();
		$action = $this->action( 0 );
		delete_post_meta( $action, A::ADVISER );
		update_post_meta( $action, Editor::LEGACY_ADVISER, 'Francisco David León Medina' );

		$body = Editor::render( PostTypes::ACTION, get_post( $action ), array(), array() )['body'];

		$this->assertStringContainsString( 'Asesoría en el sistema anterior: «Francisco David León Medina».', $body );

		// Al elegir una cuenta, el aviso sobra.
		update_post_meta( $action, A::ADVISER, $me );
		$this->assertStringNotContainsString( 'Asesoría en el sistema anterior', Editor::render( PostTypes::ACTION, get_post( $action ), array(), array() )['body'] );
	}

	/**
	 * While the stored copy does not say the CEP, the island still scopes the list.
	 */
	public function test_the_venue_centres_fall_back_to_the_scope_island() {
		$catalogue             = get_option( CentreCatalogue::OPTION_CATALOGUE );
		$catalogue['38000002'] = array(
			'code'         => '38000002',
			'name'         => 'CEIP del Norte',
			'island'       => 'Isla Norte',
			'municipality' => 'Villa Norte',
			'type'         => 'CEIP',
			'active'       => true,
		);
		$catalogue['38000003'] = array(
			'code'         => '38000003',
			'name'         => 'CEIP del Sur',
			'island'       => 'Isla Sur',
			'municipality' => 'Villa Sur',
			'type'         => 'CEIP',
			'active'       => true,
		);
		update_option( CentreCatalogue::OPTION_CATALOGUE, $catalogue );
		$this->scope_term();
		$this->adviser();

		$screen = Editor::render( PostTypes::ACTION, null, array(), array() );

		$this->assertStringContainsString( 'value="38000002"', $screen['body'], 'Un centro de la isla del ámbito, sí.' );
		$this->assertStringNotContainsString( 'value="38000003"', $screen['body'], 'Uno de otra isla, no.' );
		$this->assertStringContainsString( 'Solo salen los centros de Isla Norte', $screen['body'], 'Y se dice por qué.' );
	}

	/**
	 * Speakers are a shared directory: any adviser keeps any file up to date.
	 */
	public function test_an_adviser_edits_any_speaker() {
		$other   = self::factory()->user->create( array( 'role' => 'fmc_adviser' ) );
		$speaker = self::factory()->post->create(
			array(
				'post_type'   => PostTypes::SPEAKER,
				'post_status' => 'publish',
				'post_author' => $other,
			)
		);

		$this->adviser();
		$this->assertTrue( current_user_can( 'edit_post', $speaker ) );
		$this->assertTrue( Editor::can_view( get_post( $speaker ) ) );
	}

	/**
	 * La asesoría tiene a un clic sus acciones y las de su centro: son los
	 * filtros de asesoría y de ámbito, ya puestos. Pulsado otra vez, se quita.
	 */
	public function test_an_adviser_has_shortcuts_to_their_actions_and_their_centres() {
		$scope = $this->scope_term();
		$slug  = get_term( $scope, Taxonomies::SCOPE )->slug;
		$me    = $this->adviser();
		$mine  = $this->action( $me, $scope );
		$this->action( self::factory()->user->create( array( 'role' => 'fmc_adviser' ) ) );
		$card = static fn(): string => Lists::filters_html( 'actions', PostTypes::ACTION );
		$ids  = static fn(): array => array_map( 'intval', wp_list_pluck( ( new WP_Query( Lists::query_args( PostTypes::ACTION ) ) )->posts, 'ID' ) );

		// Sin fechas no son de ningún curso: se miran todos.
		$_GET['fmc_year'] = 'all';

		$html = $card();
		$this->assertMatchesRegularExpression( '/<a class="btn btn-sm fmc-mine btn-outline-dark" href="[^"]*fmc_adviser=' . $me . '[^"]*" title="[^"]+">Las mías<\/a>/', $html );
		$this->assertMatchesRegularExpression( '/<a class="btn btn-sm fmc-mine btn-outline-dark" href="[^"]*fmc_scope=' . $slug . '[^"]*" title="[^"]+">Las de mi centro<\/a>/', $html );
		$this->assertCount( 2, $ids(), 'sin pulsar nada, todas' );

		// Puesto, se ve pulsado, filtra, y el enlace lo quita sin llevarse lo demás.
		$_GET['fmc_adviser']   = (string) $me;
		$_GET['fmc_situation'] = 'cancelled';
		$this->assertMatchesRegularExpression( '/<a class="btn btn-sm fmc-mine btn-dark" href="(?![^"]*fmc_adviser=)[^"]*fmc_situation=cancelled[^"]*" title="[^"]+" aria-current="true">Las mías<\/a>/', $card() );
		unset( $_GET['fmc_situation'] );
		$this->assertSame( array( $mine ), $ids() );
		unset( $_GET['fmc_adviser'] );
		$_GET['fmc_scope'] = $slug;
		$this->assertSame( array( $mine ), $ids(), 'las de mi centro' );
		$this->assertMatchesRegularExpression( '/fmc-mine btn-dark"[^>]*>Las de mi centro</', $card() );

		// Sin centro de referencia no hay «de mi centro»; y quien no es asesoría no tiene accesos.
		$_GET = array();
		$this->adviser( '' );
		$this->assertStringNotContainsString( 'Las de mi centro', $card() );
		$this->assertStringContainsString( '>Las mías</a>', $card() );
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'fmc_curator' ) ) );
		$this->assertStringNotContainsString( 'fmc-mine', $card() );
	}
}
