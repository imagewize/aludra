import { __ } from '@wordpress/i18n';
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import { PanelBody, SelectControl, ToggleControl } from '@wordpress/components';

/**
 * Edit component.
 *
 * The editor has no product to read images from, so it shows a placeholder
 * laid out like the chosen layout.
 */
export default function Edit( { attributes, setAttributes } ) {
	const { layout, showThumbnails } = attributes;
	const blockProps = useBlockProps( {
		className: `aludra-product-gallery aludra-product-gallery--${ layout }`,
	} );
	const count = layout === 'grid' ? 4 : 1;

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Gallery', 'aludra' ) }>
					<SelectControl
						label={ __( 'Layout', 'aludra' ) }
						value={ layout }
						options={ [
							{
								label: __( 'Slider with Prev / Next', 'aludra' ),
								value: 'slider',
							},
							{
								label: __( 'Grid of all images', 'aludra' ),
								value: 'grid',
							},
						] }
						onChange={ ( value ) =>
							setAttributes( { layout: value } )
						}
						__next40pxDefaultSize
						__nextHasNoMarginBottom
					/>
					{ layout === 'slider' && (
						<ToggleControl
							label={ __( 'Show thumbnails', 'aludra' ) }
							checked={ showThumbnails }
							onChange={ ( value ) =>
								setAttributes( { showThumbnails: value } )
							}
							__nextHasNoMarginBottom
						/>
					) }
				</PanelBody>
			</InspectorControls>
			<div { ...blockProps }>
				<div className="aludra-product-gallery__track">
					{ Array.from( { length: count } ).map( ( _, i ) => (
						<div
							key={ i }
							className="aludra-product-gallery__slide aludra-product-gallery__slide--placeholder"
						/>
					) ) }
				</div>
				<p className="aludra-product-gallery__note">
					{ __(
						"Shows the product's featured and gallery images on the front end.",
						'aludra'
					) }
				</p>
			</div>
		</>
	);
}
