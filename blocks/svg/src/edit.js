import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import {
	PanelBody,
	TextControl,
	TextareaControl,
	Placeholder,
} from '@wordpress/components';
import ServerSideRender from '@wordpress/server-side-render';

import './editor.scss';

function EmptyState() {
	return (
		<Placeholder
			icon="art"
			label={ __( 'Inline SVG', 'aludra' ) }
			instructions={ __(
				'Paste SVG markup or name a file in the theme in the block settings.',
				'aludra'
			) }
		/>
	);
}

export default function Edit( { attributes, setAttributes } ) {
	const { file, svg, label } = attributes;
	const blockProps = useBlockProps();

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'SVG', 'aludra' ) }>
					<TextControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __( 'Theme file', 'aludra' ) }
						help={ __(
							'Path inside the active theme, e.g. assets/svg/hero.svg. Used instead of the markup below when set.',
							'aludra'
						) }
						value={ file }
						onChange={ ( value ) =>
							setAttributes( { file: value } )
						}
					/>
					<TextareaControl
						__nextHasNoMarginBottom
						label={ __( 'SVG markup', 'aludra' ) }
						help={ __(
							'Scripts, event handlers, links and embedded images are removed when the page is rendered.',
							'aludra'
						) }
						rows={ 8 }
						value={ svg }
						onChange={ ( value ) =>
							setAttributes( { svg: value } )
						}
					/>
					<TextControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __( 'Accessible label', 'aludra' ) }
						help={ __(
							'Describe the drawing if it carries meaning. Leave empty for a decorative illustration.',
							'aludra'
						) }
						value={ label }
						onChange={ ( value ) =>
							setAttributes( { label: value } )
						}
					/>
				</PanelBody>
			</InspectorControls>
			<div { ...blockProps }>
				{ file || svg ? (
					<ServerSideRender
						block="aludra/svg"
						attributes={ attributes }
						httpMethod="POST"
						EmptyResponsePlaceholder={ EmptyState }
					/>
				) : (
					<EmptyState />
				) }
			</div>
		</>
	);
}
