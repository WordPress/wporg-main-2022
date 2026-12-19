<?php
/**
 * Shortcodes for the wordpress.org theme.
 */

namespace WordPressdotorg\Theme\Main_2022;

/**
 * Shortcode to display the Market Share number, including the Percent sign.
 */
add_shortcode(
	'market_share',
	function () {
		return number_format_i18n( defined( 'WP_MARKET_SHARE' ) ? WP_MARKET_SHARE : 43 ) . '%';
	}
);

/**
 * Shortcode to display the number of WordPress plugins.
 */
add_shortcode(
	'plugin_count',
	function () {
		return number_format_i18n( defined( 'WP_PLUGIN_COUNT' ) ? WP_PLUGIN_COUNT : 55000 );
	}
);

/**
 * Shortcode to display the recommended PHP version.
 */
add_shortcode(
	'recommended_php',
	function () {
		return defined( 'RECOMMENDED_PHP' ) ? RECOMMENDED_PHP : substr( phpversion(), 0, 3 );
	}
);

/**
 * Shortcode to display the minimum recommended PHP version.
 */
add_shortcode(
	'minimum_php',
	function () {
		return defined( 'MINIMUM_PHP' ) ? MINIMUM_PHP : '7.2.24';
	}
);

/**
 * Shortcode to display the recommended MySQL version.
 */
add_shortcode(
	'recommended_mysql',
	function () {
		return '8.4';
	}
);

/**
 * Shortcode to display the recommended MariaDB version.
 */
add_shortcode(
	'recommended_mariadb',
	function () {
		return '10.11';
	}
);

/**
 * Shortcode to display the latest released version of WordPress.
 */
add_shortcode(
	'latest_version',
	function () {
		global $wp_version;
		$latest_release = $wp_version;

		if ( defined( 'WP_CORE_LATEST_RELEASE' ) ) {
			$latest_release = WP_CORE_LATEST_RELEASE;
		}

		$rosetta_release = get_locale_latest_release();
		if ( $rosetta_release ) {
			$latest_release = $rosetta_release['version'];
		}

		return $latest_release;
	}
);

/**
 * Shortcode to display the current stable branch of WordPress (ex, 5.7, 6.0).
 */
add_shortcode(
	'stable_branch',
	function () {
		global $wp_version;
		$stable_branch = '';

		if ( defined( 'WP_CORE_STABLE_BRANCH' ) ) {
			$stable_branch = WP_CORE_STABLE_BRANCH;
		} elseif ( preg_match( '/[0-9]+\.[0-9]/', $wp_version, $matches ) ) {
			// Fallback if the constant is undefined. This isn't exactly correct,
			// but displays something for testing purposes.
			$stable_branch = $matches[0];
		}

		return $stable_branch;
	}
);

/**
 * Shortcode for a link to the latest version of WordPress.
 */
add_shortcode(
	'download_link',
	function ( $attrs = array() ) {
		$ext = ( ! empty( $attrs['type'] ) && 'tar.gz' === $attrs['type'] ) ? 'tar.gz' : 'zip';

		$link = "https://wordpress.org/latest.{$ext}";

		if ( get_locale_latest_release() ) {
			$link = home_url( 'latest-' . get_locale() . ".{$ext}" );
		}

		return $link;
	}
);

/**
 * Shortcode for a formatted date & time when the latest version was published.
 */
add_shortcode(
	'latest_version_date',
	function ( $attrs = array() ) {
		$format = $attrs['format'] ?? 'Y-m-d\TH:i:s\+00:00';

		$rosetta_release = get_locale_latest_release();
		$timestamp       = $rosetta_release ? $rosetta_release['builton'] : ( ( defined( 'WP_CORE_LATEST_RELEASE' ) ? get_english_release_date( WP_CORE_LATEST_RELEASE ) : null ) ?? time() );

		return esc_html( gmdate( $format, $timestamp ) );
	}
);

/**
 * Shortcode to display the latest stable version of WP-CLI (ex, 3.0.1).
 *
 * Empty if the version has never been fetched from GitHub.
 */
add_shortcode(
	'wp_cli_version',
	function () {
		$release = get_wp_cli_latest_release();

		return $release ? esc_html( $release['version'] ) : '';
	}
);

/**
 * Shortcode for a link to the release notes of the latest stable version of WP-CLI.
 *
 * Falls back to the latest release page on GitHub, which redirects to the same notes.
 */
add_shortcode(
	'wp_cli_release_url',
	function () {
		$release = get_wp_cli_latest_release();

		return esc_url( $release ? $release['url'] : WP_CLI_RELEASES_URL . '/latest' );
	}
);
