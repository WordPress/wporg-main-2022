<?php
/**
 * Test the latest WP-CLI release shown on the /cli/ page.
 */

declare( strict_types = 1 );

use function WordPressdotorg\Theme\Main_2022\get_wp_cli_latest_release;
use function WordPressdotorg\Theme\Main_2022\parse_wp_cli_release;
use const WordPressdotorg\Theme\Main_2022\WP_CLI_RELEASE_CACHE;

require_once dirname( __DIR__, 3 ) . '/themes/wporg-main-2022/inc/wp-cli-latest-release.php';

/**
 * Tests for fetching, validating and caching the latest WP-CLI release.
 */
class WP_CLI_Latest_Release_Test extends WP_UnitTestCase {
	/**
	 * How many requests went to GitHub.
	 *
	 * @var int
	 */
	private int $requests = 0;

	/**
	 * Start each test with nothing cached.
	 */
	public function set_up(): void {
		parent::set_up();

		$this->requests = 0;
		delete_transient( WP_CLI_RELEASE_CACHE );
		delete_option( WP_CLI_RELEASE_CACHE );
	}

	/**
	 * Answer requests to GitHub with the given status and body.
	 *
	 * @param int   $status The response code.
	 * @param array $body   The release, as JSON.
	 */
	private function mock_github( int $status, array $body = array() ): void {
		add_filter(
			'pre_http_request',
			function () use ( $status, $body ) {
				++$this->requests;

				return array(
					'headers'  => array(),
					'body'     => wp_json_encode( $body ),
					'response' => array(
						'code'    => $status,
						'message' => '',
					),
					'cookies'  => array(),
				);
			}
		);
	}

	/**
	 * A stable tag gives its version and a link built from the tag.
	 */
	public function test_parses_stable_release(): void {
		$this->assertSame(
			array(
				'version' => '3.0.1',
				'url'     => 'https://github.com/wp-cli/wp-cli/releases/tag/v3.0.1',
			),
			parse_wp_cli_release(
				array(
					'tag_name' => 'v3.0.1',
					'html_url' => 'https://example.com/not-used',
				)
			)
		);
	}

	/**
	 * Drafts, pre-releases and unexpected tags are ignored.
	 */
	public function test_rejects_unstable_or_unexpected_releases(): void {
		$this->assertNull(
			parse_wp_cli_release(
				array(
					'tag_name'   => 'v3.1.0',
					'prerelease' => true,
				)
			)
		);
		$this->assertNull(
			parse_wp_cli_release(
				array(
					'tag_name' => 'v3.1.0',
					'draft'    => true,
				)
			)
		);
		$this->assertNull( parse_wp_cli_release( array( 'tag_name' => 'v3.1.0-beta1' ) ) );
		$this->assertNull( parse_wp_cli_release( array( 'tag_name' => '<script>' ) ) );
		$this->assertNull( parse_wp_cli_release( array() ) );
	}

	/**
	 * A successful answer is cached, so GitHub is asked once.
	 */
	public function test_caches_release(): void {
		$this->mock_github( 200, array( 'tag_name' => 'v3.0.1' ) );

		$this->assertSame( '3.0.1', get_wp_cli_latest_release()['version'] );
		$this->assertSame( '3.0.1', get_wp_cli_latest_release()['version'] );
		$this->assertSame( 1, $this->requests );
	}

	/**
	 * If GitHub fails, the last known release is shown and the failure is cached.
	 */
	public function test_falls_back_to_last_known_release(): void {
		update_option(
			WP_CLI_RELEASE_CACHE,
			array(
				'version' => '3.0.0',
				'url'     => 'https://github.com/wp-cli/wp-cli/releases/tag/v3.0.0',
			)
		);
		$this->mock_github( 403 );

		$this->assertSame( '3.0.0', get_wp_cli_latest_release()['version'] );
		$this->assertSame( '3.0.0', get_wp_cli_latest_release()['version'] );
		$this->assertSame( 1, $this->requests );
	}

	/**
	 * If GitHub fails and nothing was ever fetched, there's no release, and the failure is cached.
	 */
	public function test_no_release_when_never_fetched(): void {
		$this->mock_github( 500 );

		$this->assertNull( get_wp_cli_latest_release() );
		$this->assertNull( get_wp_cli_latest_release() );
		$this->assertSame( 1, $this->requests );
	}
}
