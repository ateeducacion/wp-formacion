<?php
/**
 * Tests for the local demo data.
 *
 * @package Fmc
 */

use Fmc\PostType\PostTypes;

/**
 * Repeated provisioning must reuse the demo posts.
 */
class Test_Seed_Demo extends WP_UnitTestCase {

	/**
	 * An incident is a child of an action, unlike the other demo posts.
	 */
	public function test_provisioning_keeps_the_existing_incident(): void {
		$action   = self::factory()->post->create(
			array(
				'post_type' => PostTypes::ACTION,
				'post_name' => 'demo-accion-ia-ambito-2',
			)
		);
		$incident = self::factory()->post->create(
			array(
				'post_type'   => PostTypes::INCIDENT,
				'post_name'   => 'demo-incidencia-aplazar',
				'post_parent' => $action,
			)
		);
		ob_start();
		try {
			require dirname( __DIR__, 2 ) . '/scripts/seed-demo.php';
		} finally {
			ob_end_clean();
		}
		$ids = get_posts(
			array(
				'post_type'   => PostTypes::INCIDENT,
				'post_parent' => $action,
				'fields'      => 'ids',
			)
		);
		$this->assertSame( array( $incident ), $ids );
	}
}
