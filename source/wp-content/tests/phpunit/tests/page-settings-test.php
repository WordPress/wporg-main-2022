<?php
/**
 * Test the page settings editors pick in the page sidebar.
 */

declare( strict_types = 1 );

use function WordPressdotorg\Theme\Main_2022\apply_header_footer_style;
use function WordPressdotorg\Theme\Main_2022\register_page_settings;

require_once dirname( __DIR__, 3 ) . '/themes/wporg-main-2022/inc/page-settings.php';

/**
 * Tests for the header and footer style setting.
 */
class Page_Settings_Test extends WP_UnitTestCase {
	/**
	 * Register the setting, whose init hook ran before the theme file loaded.
	 */
	public function set_up(): void {
		parent::set_up();

		register_page_settings();
	}

	/**
	 * Clean up the current template.
	 */
	public function tear_down(): void {
		unset( $GLOBALS['_wp_current_template_id'] );

		parent::tear_down();
	}

	/**
	 * Test that an editor can save the style through the REST API, which the editor and the content sync use.
	 */
	public function test_editor_saves_style_through_rest_api(): void {
		$page_id = self::factory()->post->create( array( 'post_type' => 'page' ) );
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'editor' ) ) );

		$request = new WP_REST_Request( 'POST', "/wp/v2/pages/{$page_id}" );
		$request->set_param( 'meta', array( '_wporg_header_footer_style' => 'black-on-white' ) );
		$response = rest_do_request( $request );

		$this->assertSame( 200, $response->get_status() );
		$this->assertSame( 'black-on-white', $response->get_data()['meta']['_wporg_header_footer_style'] );
	}

	/**
	 * Data provider for templates rendering the page, and the header block attributes that follow.
	 *
	 * @return array
	 */
	public function data_templates(): array {
		return array(
			'not synced yet'    => array( 'page', false, array( 'style' => 'black-on-white' ) ),
			'synced'            => array( 'page-test', false, array( 'textColor' => 'white' ) ),
			'synced, previewed' => array( 'page-in-progress', true, array( 'style' => 'black-on-white' ) ),
		);
	}

	/**
	 * Test that the picked style shows on pages without their own template and in previews, while synced pages show their template's.
	 *
	 * @dataProvider data_templates
	 *
	 * @param string $template Slug of the template rendering the page.
	 * @param bool   $preview  Whether an editor previews the page.
	 * @param array  $expected Header block attributes.
	 */
	public function test_applies_style_until_synced( string $template, bool $preview, array $expected ): void {
		$page_id = self::factory()->post->create( array( 'post_type' => 'page' ) );
		update_post_meta( $page_id, '_wporg_header_footer_style', 'black-on-white' );
		$url = get_permalink( $page_id );
		$this->go_to( $preview ? add_query_arg( 'preview', 'true', $url ) : $url );
		$GLOBALS['_wp_current_template_id'] = get_stylesheet() . '//' . $template;

		$block = apply_header_footer_style(
			array(
				'blockName' => 'wporg/global-header',
				'attrs'     => array( 'textColor' => 'white' ),
			)
		);

		$this->assertSame( $expected, $block['attrs'] );
	}
}
