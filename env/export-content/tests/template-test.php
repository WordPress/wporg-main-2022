<?php
/**
 * Test the page templates the export writes.
 */

declare( strict_types = 1 );

use function WordPress_org\Main_2022\ExportToPatterns\generate_template;

require_once dirname( __DIR__ ) . '/includes/utils.php';

/**
 * Tests for page templates.
 */
class Template_Test extends WP_UnitTestCase {
	/**
	 * Data provider for styles picked in the editor, and the header and footer lines that follow in a synced template.
	 *
	 * @return array
	 */
	public function data_styles(): array {
		return array(
			'picked'     => array( 'white-on-black', '{"style":"white-on-black"} ' ),
			'not picked' => array( '', '{"style":"black-on-white"} ' ),
			'unknown'    => array( '"} /--><!-- wp:html --><script>', '{"style":"black-on-white"} ' ),
		);
	}

	/**
	 * Test that the picked style replaces a synced template's header and footer, and other templates stay as they are.
	 *
	 * @dataProvider data_styles
	 *
	 * @param string $style    Style picked in the editor.
	 * @param string $expected Header and footer attributes.
	 */
	public function test_writes_picked_style( string $style, string $expected ): void {
		$file = wp_tempnam( 'template' );
		copy( dirname( __DIR__, 3 ) . '/wp-content/themes/wporg-main-2022/templates/page-7-1.html', $file );

		ob_start();
		try {
			generate_template( '7-1', $file, $style );
		} finally {
			ob_end_clean();
		}

		$template = (string) file_get_contents( $file );
		wp_delete_file( $file );

		$this->assertStringStartsWith( "<!-- wp:wporg/global-header {$expected}/-->\n", $template );
		$this->assertStringContainsString( '<!-- wp:pattern {"slug":"wporg-main-2022/7-1"} /-->', $template );
		$this->assertStringEndsWith( "<!-- wp:wporg/global-footer {$expected}/-->\n", $template );
	}
}
