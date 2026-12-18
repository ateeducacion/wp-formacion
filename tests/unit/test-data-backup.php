<?php
/**
 * Tests for the data backup endpoint.
 *
 * @package Fmc
 */

use Fmc\DataBackup;
use Fmc\PostType\PostTypes;

/**
 * Antes de desplegar se guarda una copia de los datos: la da `fmc/v1/backup`,
 * solo a la administración, con lo del aplicativo y nada más.
 */
class Test_Data_Backup extends WP_UnitTestCase {

	/**
	 * Ask the endpoint.
	 *
	 * @param int $page Page.
	 * @return \WP_REST_Response
	 */
	private function get( int $page = 1 ): \WP_REST_Response {
		$request = new \WP_REST_Request( 'GET', '/fmc/v1/backup' );
		$request->set_query_params( array( 'page' => $page ) );
		return rest_get_server()->dispatch( $request );
	}

	/**
	 * Sin sesión o sin ser administración, no hay copia.
	 */
	public function test_only_administrators_get_the_backup() {
		wp_set_current_user( 0 );
		$this->assertSame( 401, $this->get()->get_status() );
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'editor' ) ) );
		$this->assertSame( 403, $this->get()->get_status() );
	}

	/**
	 * La administración recibe las opciones, las entradas con su meta y sus
	 * términos —también en la papelera— y la meta de las cuentas del
	 * aplicativo; ni candados ni datos de otros.
	 */
	public function test_an_administrator_gets_the_app_data_and_nothing_else() {
		update_option( 'fmc_test_setting', array( 'a' => 1 ) );
		update_option( 'fmc_test_sync_lock', 123 );
		update_option( 'other_setting', 'x' );
		$zone   = self::factory()->term->create(
			array(
				'taxonomy' => 'fmc_zone',
				'name'     => 'Norte',
				'slug'     => 'norte',
			)
		);
		$design = self::factory()->post->create(
			array(
				'post_type'   => PostTypes::DESIGN,
				'post_status' => 'trash',
			)
		);
		update_post_meta( $design, 'fmc_code', 'X-1' );
		$speaker = self::factory()->post->create( array( 'post_type' => PostTypes::SPEAKER ) );
		wp_set_object_terms( $speaker, array( $zone ), 'fmc_zone' );
		$page  = self::factory()->post->create( array( 'post_type' => 'page' ) );
		$admin = self::factory()->user->create( array( 'role' => 'administrator' ) );
		update_user_meta( $admin, 'fmc_adviser_kind', 'tic' );
		update_user_meta( $admin, 'nickname_other', 'no' );
		wp_set_current_user( $admin );

		$response = $this->get();
		$data     = $response->get_data();

		$this->assertSame( 200, $response->get_status() );
		$this->assertArrayHasKey( 'version', $data );
		$this->assertNotEmpty( $data['generated'] );
		$this->assertSame( array( 'a' => 1 ), $data['options']['fmc_test_setting'] );
		$this->assertArrayNotHasKey( 'fmc_test_sync_lock', $data['options'] );
		$this->assertArrayNotHasKey( 'other_setting', $data['options'] );

		$posts = array_column( $data['posts'], null, 'ID' );
		$this->assertSame( array( $design, $speaker ), array_keys( $posts ) );
		$this->assertSame( 'trash', $posts[ $design ]['post_status'] );
		$this->assertSame( array( 'X-1' ), $posts[ $design ]['meta']['fmc_code'] );
		$this->assertSame( array( 'fmc_zone' => array( 'norte' ) ), $posts[ $speaker ]['terms'] );
		$this->assertArrayNotHasKey( $page, $posts );
		$this->assertSame( array( 'norte' ), wp_list_pluck( $data['terms']['fmc_zone'], 'slug' ) );

		$meta = wp_list_pluck( wp_list_filter( $data['user_meta'], array( 'user_id' => $admin ) ), 'meta_value', 'meta_key' );
		$this->assertSame( array( 'fmc_adviser_kind' => 'tic' ), $meta );
	}

	/**
	 * Las entradas van por páginas; lo demás, solo en la primera.
	 */
	public function test_posts_come_by_pages() {
		$ids = self::factory()->post->create_many( DataBackup::PER_PAGE + 1, array( 'post_type' => PostTypes::INCIDENT ) );
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator' ) ) );

		$first  = $this->get()->get_data();
		$second = $this->get( 2 )->get_data();

		$this->assertSame( array( 2, DataBackup::PER_PAGE + 1 ), array( $first['pages'], $first['total'] ) );
		$this->assertSame( $ids, array_merge( wp_list_pluck( $first['posts'], 'ID' ), wp_list_pluck( $second['posts'], 'ID' ) ) );
		$this->assertArrayHasKey( 'options', $first );
		$this->assertArrayNotHasKey( 'options', $second );
	}
}
