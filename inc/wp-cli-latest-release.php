<?php
/**
 * The latest stable release of WP-CLI, for the /cli/ page.
 *
 * @package WordPressdotorg\Theme\Main_2022
 */

declare( strict_types = 1 );

namespace WordPressdotorg\Theme\Main_2022;

const WP_CLI_RELEASE_API_URL = 'https://api.github.com/repos/wp-cli/wp-cli/releases/latest';
const WP_CLI_RELEASES_URL    = 'https://github.com/wp-cli/wp-cli/releases';
const WP_CLI_RELEASE_CACHE   = 'wporg_wp_cli_latest_release';

/**
 * Get the latest stable WP-CLI release from GitHub.
 *
 * The answer is cached for 12 hours. The last good answer is also kept in an option,
 * so a GitHub outage or rate limit shows the previous version instead of nothing,
 * and a failed request is retried after an hour rather than on every page view.
 *
 * @return array|null The release, with `version` (ex, 3.0.1) and `url` (its release notes), or null if it has never been fetched.
 */
function get_wp_cli_latest_release(): ?array {
	$cached = get_transient( WP_CLI_RELEASE_CACHE );
	if ( false !== $cached ) {
		return $cached ? $cached : null;
	}

	$release = fetch_wp_cli_latest_release();

	if ( $release ) {
		update_option( WP_CLI_RELEASE_CACHE, $release, false );
		set_transient( WP_CLI_RELEASE_CACHE, $release, 12 * HOUR_IN_SECONDS );
		return $release;
	}

	$last_known = get_option( WP_CLI_RELEASE_CACHE );
	$last_known = is_array( $last_known ) ? $last_known : null;

	// Cache the failure too (an empty string, since `false` means "not cached").
	set_transient( WP_CLI_RELEASE_CACHE, $last_known ?? '', HOUR_IN_SECONDS );

	return $last_known;
}

/**
 * Request the latest WP-CLI release from the GitHub API.
 *
 * @return array|null The release, or null if the request failed or the answer isn't a stable version.
 */
function fetch_wp_cli_latest_release(): ?array {
	$response = wp_safe_remote_get(
		WP_CLI_RELEASE_API_URL,
		array(
			'timeout' => 3,
			'headers' => array(
				'Accept' => 'application/vnd.github+json',
			),
		)
	);

	if ( 200 !== wp_remote_retrieve_response_code( $response ) ) {
		return null;
	}

	$body = json_decode( wp_remote_retrieve_body( $response ), true );

	return parse_wp_cli_release( is_array( $body ) ? $body : array() );
}

/**
 * Turn a GitHub release into the version and release notes link to show.
 *
 * Only plain stable tags (ex, v3.0.1) are accepted, and the link is built from the tag
 * rather than taken from the response.
 *
 * @param array $release A release from the GitHub API.
 *
 * @return array|null The release, or null if it's a draft, a pre-release, or has an unexpected tag.
 */
function parse_wp_cli_release( array $release ): ?array {
	if ( ! empty( $release['draft'] ) || ! empty( $release['prerelease'] ) ) {
		return null;
	}

	$tag = $release['tag_name'] ?? '';
	if ( ! is_string( $tag ) || ! preg_match( '/^v?(\d+\.\d+\.\d+)$/', $tag, $matches ) ) {
		return null;
	}

	return array(
		'version' => $matches[1],
		'url'     => WP_CLI_RELEASES_URL . '/tag/' . $tag,
	);
}
