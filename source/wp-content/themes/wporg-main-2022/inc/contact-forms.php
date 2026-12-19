<?php
/**
 * Jetpack contact forms in the patterns of synced pages.
 *
 * @package WordPressdotorg\Theme\Main_2022
 */

declare( strict_types = 1 );

namespace WordPressdotorg\Theme\Main_2022;

/**
 * Let the content sync export pages with contact forms, which it otherwise receives as a notice.
 *
 * The export is public, so forms that say where responses go stay out of it: Jetpack only shows those settings
 * encrypted, and the post content to editors. The REST API sets up the post it exports.
 *
 * @param string[] $block_names Blocks allowed in exported content, where `*` matches any characters.
 * @return string[] Block names.
 */
function allow_contact_form_export( array $block_names ): array {
	$post = get_post();
	if ( ! $post || get_form_destination( parse_blocks( $post->post_content ) ) ) {
		return $block_names;
	}

	return array_merge(
		$block_names,
		array( 'jetpack/contact-form', 'jetpack/field-*', 'jetpack/fieldset-*', 'jetpack/form-*', 'jetpack/input', 'jetpack/input-*', 'jetpack/label', 'jetpack/option', 'jetpack/options', 'jetpack/phone-input', 'jetpack/dropzone', 'jetpack/button' )
	);
}
add_filter( 'allow_raw_block_export', __NAMESPACE__ . '\allow_contact_form_export' );

/**
 * Find a contact form setting that says where responses go, such as recipient addresses or webhooks.
 *
 * @param array $blocks Parsed blocks.
 * @return string The first such setting, or an empty string.
 */
function get_form_destination( array $blocks ): string {
	foreach ( $blocks as $block ) {
		if ( 'jetpack/contact-form' === $block['blockName'] ) {
			foreach ( array( 'to', 'notificationRecipients', 'webhooks', 'salesforceData', 'mailpoet', 'hostingerReach' ) as $name ) {
				// Unset values are stored as empty strings, nulls, false toggles, or objects of them.
				$values = (array) ( $block['attrs'][ $name ] ?? array() );
				$is_set = false;
				array_walk_recursive(
					$values,
					static function ( $value ) use ( &$is_set ): void {
						$is_set = $is_set || ! in_array( $value, array( null, '', false ), true );
					}
				);
				if ( $is_set ) {
					return $name;
				}
			}
		}

		$setting = get_form_destination( $block['innerBlocks'] );
		if ( $setting ) {
			return $setting;
		}
	}

	return '';
}

/**
 * Credit a contact form in a page's pattern to the page, as Jetpack does for forms in the page content.
 *
 * Jetpack credits forms that render while a block template is set to the template, which sends responses to the
 * site admin instead of the page author and doesn't list them with the page. Synced patterns come from the page,
 * so the template is unset while the form renders and restored afterwards.
 *
 * @param array $parsed_block The block being rendered.
 * @return array The block, carrying the template while it renders.
 */
function credit_contact_form_to_page( array $parsed_block ): array {
	if ( 'jetpack/contact-form' === $parsed_block['blockName'] && is_page() && isset( $GLOBALS['grunion_block_template_id'] ) ) {
		$parsed_block['wporgSuspendedTemplateId'] = $GLOBALS['grunion_block_template_id'];
		unset( $GLOBALS['grunion_block_template_id'] );
	}

	return $parsed_block;
}
add_filter( 'render_block_data', __NAMESPACE__ . '\credit_contact_form_to_page' );

/**
 * Restore the block template once a contact form credited to its page has rendered.
 *
 * @param string $block_content Rendered block.
 * @param array  $block         The block, as `credit_contact_form_to_page()` returned it.
 * @return string Rendered block.
 */
function restore_contact_form_template( string $block_content, array $block ): string {
	if ( isset( $block['wporgSuspendedTemplateId'] ) ) {
		$GLOBALS['grunion_block_template_id'] = $block['wporgSuspendedTemplateId'];
	}

	return $block_content;
}
add_filter( 'render_block', __NAMESPACE__ . '\restore_contact_form_template', 10, 2 );
