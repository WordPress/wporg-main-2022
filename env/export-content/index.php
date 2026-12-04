#!/usr/bin/php
<?php
// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped

namespace WordPress_org\Main_2022\ExportToPatterns;

use Exception;

require __DIR__ . '/includes/utils.php';

/**
 * CLI script for exporting post content from the working site to local pattern/template files.
 *
 * To be run via wp-cli. Expects a manifest file as the only argument.
 * ex: wp eval-file env/export-content/index.php env/page-manifest.json
 */

// This script should only be called in a CLI environment.
if ( 'cli' !== php_sapi_name() ) {
	die();
}

$theme_dir = dirname( __DIR__, 2 ) . '/wp-content/themes/wporg-main-2022'; // Docker env.

if ( ! is_dir( $theme_dir ) ) {
	$theme_dir = dirname( __DIR__, 2 ) . '/source/wp-content/themes/wporg-main-2022'; // Local env.
}

$rest_url      = 'https://wordpress.org/wp-json/wp/v2/pages?context=wporg_export&%s';
$pattern_path  = $theme_dir . '/patterns/%s';
$template_path = $theme_dir . '/templates/%s';

if ( ! isset( $args[0] ) || ! file_exists( $args[0] ) ) {
	throw new Exception( "No manifest provided.\n" );
}

$manifest_data  = file_get_contents( $args[0] );
$manifest_items = json_decode( $manifest_data );
if ( ! $manifest_data || ! $manifest_items ) {
	throw new Exception( esc_html( "Unable to read manifest from $args[0]\n" ) );
}

$failed_files = array();

foreach ( $manifest_items as $item ) {
	if ( $item->slug ) {
		$pattern  = $item->pattern ?? $item->slug . '.php';
		$template = $item->template ?? $item->slug . '.html';

		// Slugs aren't unique across parent pages, IDs are.
		$query = isset( $item->id ) ? 'include=' . (int) $item->id : 'slug=' . rawurlencode( $item->slug );

		try {
			// `"title": false` keeps designed pages without a visible title; `true` adds it where it can't be detected.
			$exported = generate_pattern( sprintf( $rest_url, $query ), sprintf( $pattern_path, $pattern ), $item->title ?? null, $item->slug );
			generate_template( $item->slug, sprintf( $template_path, $template ), $exported->meta->_wporg_header_footer_style ?? '' );
		} catch ( Exception $e ) {
			// The `::error::` prefix annotates the content sync's workflow run, which only shows one line.
			echo '::error::' . $item->slug . ': ' . preg_replace( '/\s+/', ' ', trim( $e->getMessage() ) ) . "\n";
			array_push( $failed_files, "patterns/{$pattern}", "templates/{$template}" );
		}
	}
}

// Theme-relative files of the pages that failed, for the content sync to keep their previous version. Its absence means the export didn't finish.
file_put_contents( dirname( __DIR__ ) . '/export-failures.txt', implode( "\n", $failed_files ) );

if ( $failed_files ) {
	echo "\nOne or more errors encountered.\n";

	// Signal that this process kinda failed.
	exit( 1 );
}
