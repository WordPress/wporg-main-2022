<?php
/**
 * Test what page editors can do beyond their role's capabilities.
 */

declare( strict_types = 1 );

use function WordPressdotorg\Theme\Main_2022\add_or_update_designer_role;

require_once dirname( __DIR__, 3 ) . '/themes/wporg-main-2022/inc/capabilities.php';

/**
 * Tests for page editors' capabilities.
 */
class Capabilities_Test extends WP_UnitTestCase {
	/**
	 * Test that a designer, whose role lacks unfiltered HTML, gets the block CSS field and keeps the CSS they save.
	 */
	public function test_designer_keeps_block_css(): void {
		add_or_update_designer_role();
		$page_id = self::factory()->post->create( array( 'post_type' => 'page' ) );
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'designer' ) ) );

		$content = '<!-- wp:paragraph {"style":{"css":"\u0026 \u003e a:hover { color: red; }"}} -->' . "\n" . '<p>One.</p>' . "\n" . '<!-- /wp:paragraph -->';
		$request = new WP_REST_Request( 'POST', "/wp/v2/pages/{$page_id}" );
		$request->set_param( 'content', $content );
		$response = rest_do_request( $request );

		$settings = get_block_editor_settings( array(), new WP_Block_Editor_Context( array( 'post' => get_post( $page_id ) ) ) );

		$this->assertSame( 200, $response->get_status() );
		$this->assertSame( $content, get_post( $page_id )->post_content );
		$this->assertTrue( $settings['canEditCSS'] );
	}
}
