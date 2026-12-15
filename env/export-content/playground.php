<?php
/**
 * Runs the pattern export in WordPress Playground, which has no WP-CLI for `wp eval-file`.
 *
 * Usage: npm run build:patterns
 * To export some pages only, pass a manifest with their entries as a path inside Playground:
 * npm run playground -- php -- /wordpress/env/export-content/playground.php /wordpress/env/<manifest>.json
 */

declare( strict_types = 1 );

require dirname( __DIR__, 2 ) . '/wp-load.php';

$args = array( $argv[1] ?? dirname( __DIR__ ) . '/page-manifest.json' );

require __DIR__ . '/index.php';
