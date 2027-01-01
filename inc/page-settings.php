<?php
/**
 * Page settings editors pick in the page sidebar.
 *
 * @package WordPressdotorg\Theme\Main_2022
 */

declare( strict_types = 1 );

namespace WordPressdotorg\Theme\Main_2022;

/**
 * Register the header and footer style setting, which the content sync reads through the REST API.
 */
function register_page_settings(): void {
	register_post_meta(
		'page',
		'_wporg_header_footer_style',
		array(
			'type'              => 'string',
			'single'            => true,
			'default'           => '',
			'revisions_enabled' => true, // Previews of published pages read the unsaved pick from the autosave.
			'show_in_rest'      => array(
				'schema' => array(
					'enum' => array( '', 'white-on-black', 'black-on-white' ),
				),
			),
			'auth_callback'     => '__return_true', // Protected meta; editing it still takes edit_post on the page.
		)
	);
}
add_action( 'init', __NAMESPACE__ . '\register_page_settings' );

/**
 * Add the page settings to the editor sidebar.
 */
function enqueue_page_settings(): void {
	$asset = require dirname( __DIR__ ) . '/build/page-settings/index.asset.php';

	wp_enqueue_script(
		'wporg-main-2022-page-settings',
		get_theme_file_uri( '/build/page-settings/index.js' ),
		$asset['dependencies'],
		$asset['version'],
		true
	);
	wp_set_script_translations( 'wporg-main-2022-page-settings', 'wporg' );
}
add_action( 'enqueue_block_editor_assets', __NAMESPACE__ . '\enqueue_page_settings' );

/**
 * Show the picked header and footer style on pages without their own template yet, and in previews.
 *
 * Once synced, the page's template has the style written in, and the live page shows that.
 *
 * @param array $block Parsed block.
 * @return array Parsed block.
 */
function apply_header_footer_style( array $block ): array {
	global $_wp_current_template_id;

	if (
		! in_array( $block['blockName'], array( 'wporg/global-header', 'wporg/global-footer' ), true ) ||
		! is_page() ||
		( ! is_preview() && get_stylesheet() . '//page' !== $_wp_current_template_id )
	) {
		return $block;
	}

	$style = get_post_meta( get_queried_object_id(), '_wporg_header_footer_style', true );
	if ( $style ) {
		$block['attrs'] = array( 'style' => $style );
	}

	return $block;
}
add_filter( 'render_block_data', __NAMESPACE__ . '\apply_header_footer_style', 5 ); // Before the global header turns the style into colors.
