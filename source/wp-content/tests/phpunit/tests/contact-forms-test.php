<?php
/**
 * Test the handling of Jetpack contact forms in synced page patterns.
 */

declare( strict_types = 1 );

use function WordPressdotorg\Theme\Main_2022\allow_contact_form_export;
use function WordPressdotorg\Theme\Main_2022\credit_contact_form_to_page;
use function WordPressdotorg\Theme\Main_2022\restore_contact_form_template;

require_once dirname( __DIR__, 3 ) . '/themes/wporg-main-2022/inc/contact-forms.php';

/**
 * Tests for exporting contact forms and crediting them to their page.
 */
class Contact_Forms_Test extends WP_UnitTestCase {
	/**
	 * Data provider for page content, and whether its form blocks may be exported.
	 *
	 * @return array
	 */
	public function data_form_export(): array {
		return array(
			'responses to page author' => array( '<!-- wp:jetpack/contact-form {"subject":"Hello","mailpoet":{"listId":null}} --><div class="wp-block-jetpack-contact-form"><!-- wp:jetpack/field-name --><div><!-- wp:jetpack/label {"label":"Name"} /--></div><!-- /wp:jetpack/field-name --></div><!-- /wp:jetpack/contact-form -->', true ),
			'integrations turned off'  => array( '<!-- wp:jetpack/contact-form {"salesforceData":{"organizationId":"","sendToSalesforce":false},"mailpoet":{"listId":null,"listName":null,"enabledForForm":false}} /-->', true ),
			'recipient'                => array( '<!-- wp:jetpack/contact-form {"to":"team@example.org"} /-->', false ),
			'nested webhook'           => array( '<!-- wp:group --><div class="wp-block-group"><!-- wp:jetpack/contact-form {"webhooks":[{"url":"https://example.org/hook"}]} /--></div><!-- /wp:group -->', false ),
		);
	}

	/**
	 * Test that the public export only gets forms that don't say where responses go.
	 *
	 * @dataProvider data_form_export
	 *
	 * @param string $content    Page content.
	 * @param bool   $is_allowed Whether the form blocks may be exported.
	 */
	public function test_form_export( string $content, bool $is_allowed ): void {
		$GLOBALS['post'] = self::factory()->post->create_and_get(
			array(
				'post_type'    => 'page',
				'post_content' => $content,
			)
		);

		$this->assertSame( $is_allowed, in_array( 'jetpack/contact-form', allow_contact_form_export( array( 'core/*' ) ), true ) );
	}

	/**
	 * Clean up the template Jetpack credits forms to.
	 */
	public function tear_down(): void {
		unset( $GLOBALS['grunion_block_template_id'], $GLOBALS['post'] );

		parent::tear_down();
	}

	/**
	 * Test that a form on a page renders without the template, which is restored afterwards.
	 */
	public function test_form_on_page_is_credited_to_page(): void {
		$this->go_to( get_permalink( self::factory()->post->create( array( 'post_type' => 'page' ) ) ) );
		$GLOBALS['grunion_block_template_id'] = 'wporg-main-2022//page-data-partnerships';

		$block = credit_contact_form_to_page( parse_blocks( '<!-- wp:jetpack/contact-form /-->' )[0] );

		$this->assertArrayNotHasKey( 'grunion_block_template_id', $GLOBALS );

		$this->assertSame( 'Form', restore_contact_form_template( 'Form', $block ) );
		$this->assertSame( 'wporg-main-2022//page-data-partnerships', $GLOBALS['grunion_block_template_id'] );
	}
}
