/**
 * WordPress dependencies
 */
import { RadioControl } from '@wordpress/components';
import { useEntityProp } from '@wordpress/core-data';
import { useSelect } from '@wordpress/data';
import { PluginDocumentSettingPanel, store as editorStore } from '@wordpress/editor';
import { __ } from '@wordpress/i18n';
import { registerPlugin } from '@wordpress/plugins';

const META_KEY = '_wporg_header_footer_style';

/**
 * Header and footer style picker for the current page.
 *
 * @return {Element} Panel.
 */
function HeaderFooterPanel() {
	const [ meta, setMeta ] = useEntityProp( 'postType', 'page', 'meta' );

	return (
		<PluginDocumentSettingPanel name="wporg-header-footer" title={ __( 'Global header and footer', 'wporg' ) }>
			{ /* Nothing selected until picked: unpicked pages keep their template's header and footer. */ }
			<RadioControl
				label={ __( 'Style', 'wporg' ) }
				hideLabelFromVision
				selected={ meta?.[ META_KEY ] || undefined }
				options={ [
					{ label: __( 'Dark', 'wporg' ), value: 'white-on-black' },
					{ label: __( 'Light', 'wporg' ), value: 'black-on-white' },
				] }
				onChange={ ( value ) => setMeta( { ...meta, [ META_KEY ]: value } ) }
				help={ __(
					'The site-wide header and footer around this page. They don’t show in the editor; preview the page to see them.',
					'wporg'
				) }
			/>
		</PluginDocumentSettingPanel>
	);
}

/**
 * Page settings, on pages only.
 *
 * @return {Element|null} Settings.
 */
function PageSettings() {
	const isPage = useSelect( ( select ) => 'page' === select( editorStore ).getCurrentPostType(), [] );

	return isPage ? <HeaderFooterPanel /> : null;
}

registerPlugin( 'wporg-page-settings', { render: PageSettings } );
