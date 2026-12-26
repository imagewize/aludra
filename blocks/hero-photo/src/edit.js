import { __ } from '@wordpress/i18n';
import {
	useBlockProps,
	useInnerBlocksProps,
	InspectorControls,
} from '@wordpress/block-editor';
import { PanelBody, SelectControl, ToggleControl } from '@wordpress/components';

import { heroPhotoClassName } from './save';

import './editor.scss';

/**
 * The photo is an ordinary core/image (first child), so alt text, srcset,
 * lazy-loading rules and the media library all work as usual. style.scss lifts
 * it out of the flow and stretches it behind the content with object-fit.
 */
const TEMPLATE = [
	[
		'core/image',
		{
			className: 'hero-photo__image',
			sizeSlug: 'full',
			linkDestination: 'none',
			alt: '',
		},
	],
	[
		'core/group',
		{ className: 'hero-photo__content', layout: { type: 'default' } },
		[
			[
				'core/paragraph',
				{ className: 'hero-photo__eyebrow', content: 'Eyebrow Label' },
			],
			[
				'core/heading',
				{
					level: 1,
					className: 'hero-photo__title',
					content: 'A Headline Over the Photo',
				},
			],
			[
				'core/paragraph',
				{
					className: 'hero-photo__lead',
					content:
						'One or two sentences that say what the visitor gets, short enough to stay readable over the image.',
				},
			],
			[
				'core/buttons',
				{
					className: 'hero-photo__ctas',
					layout: { type: 'flex', flexWrap: 'wrap' },
				},
				[
					[ 'core/button', { text: 'Primary Action', url: '#' } ],
					[
						'core/button',
						{
							text: 'Secondary Action',
							url: '#',
							className: 'is-style-outline',
						},
					],
				],
			],
		],
	],
];

export default function Edit( { attributes, setAttributes } ) {
	const blockProps = useBlockProps( {
		className: heroPhotoClassName( attributes ),
	} );

	/* Not <InnerBlocks>: that puts two wrapper divs around the photo in the
	   editor, and the photo would then fill the inner one, not the hero. */
	const innerBlocksProps = useInnerBlocksProps(
		{ className: 'hero-photo__inner' },
		{ template: TEMPLATE, templateLock: false }
	);

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Overlay', 'aludra' ) }>
					<SelectControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __( 'Overlay strength', 'aludra' ) }
						help={ __(
							'Darkens the photo so the light text stays readable. None leaves the photo as it is and makes the text dark, for light photos. Check the contrast on the real photo.',
							'aludra'
						) }
						value={ attributes.overlay }
						options={ [
							{ label: __( 'None', 'aludra' ), value: 'none' },
							{ label: __( 'Light', 'aludra' ), value: 'light' },
							{
								label: __( 'Medium', 'aludra' ),
								value: 'medium',
							},
							{
								label: __( 'Strong', 'aludra' ),
								value: 'strong',
							},
						] }
						onChange={ ( overlay ) => setAttributes( { overlay } ) }
					/>
				</PanelBody>
				<PanelBody title={ __( 'Small screens', 'aludra' ) }>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __( 'Text below the photo', 'aludra' ) }
						help={ __(
							'On phones and tablets, shows the whole photo first and the text under it, on the page background.',
							'aludra'
						) }
						checked={ attributes.stackOnMobile }
						onChange={ ( stackOnMobile ) =>
							setAttributes( { stackOnMobile } )
						}
					/>
				</PanelBody>
			</InspectorControls>
			<div { ...blockProps }>
				<div { ...innerBlocksProps } />
			</div>
		</>
	);
}
