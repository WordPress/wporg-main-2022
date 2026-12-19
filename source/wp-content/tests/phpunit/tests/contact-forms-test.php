<?php
/**
 * Test the handling of Jetpack contact forms in synced page patterns.
 */

declare( strict_types = 1 );

use function WordPressdotorg\Theme\Main_2022\credit_contact_form_to_page;
use function WordPressdotorg\Theme\Main_2022\restore_contact_form_template;

require_once dirname( __DIR__, 3 ) . '/themes/wporg-main-2022/inc/contact-forms.php';

/**
 * Tests for crediting contact forms in page patterns to their page.
 */
class Contact_Forms_Test extends WP_UnitTestCase {
	/**
	 * Clean up the template Jetpack credits forms to.
	 */
	public function tear_down(): void {
		unset( $GLOBALS['grunion_block_template_id'] );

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
