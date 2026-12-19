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
 * @param string[] $block_names Blocks allowed in exported content, where `*` matches any characters.
 * @return string[] Block names.
 */
function allow_contact_form_export( array $block_names ): array {
	return array_merge(
		$block_names,
		array( 'jetpack/contact-form', 'jetpack/field-*', 'jetpack/fieldset-*', 'jetpack/form-*', 'jetpack/input', 'jetpack/input-*', 'jetpack/label', 'jetpack/option', 'jetpack/options', 'jetpack/dropzone', 'jetpack/button' )
	);
}
add_filter( 'allow_raw_block_export', __NAMESPACE__ . '\allow_contact_form_export' );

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
