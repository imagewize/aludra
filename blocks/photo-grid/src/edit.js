import { useBlockProps, useInnerBlocksProps } from '@wordpress/block-editor';

/**
 * Build a single square photo item.
 *
 * @return {Array} Block template tuple for InnerBlocks.
 */
const photoItem = () => [
	'core/image',
	{
		className: 'photo-grid__photo',
		url: '',
		alt: '',
		sizeSlug: 'large',
	},
];

const TEMPLATE = [
	[
		'core/heading',
		{
			level: 2,
			className: 'photo-grid__title',
			content: 'Follow the Studio',
			// Text alignment is a typography support, not an attribute — core
			// dropped `textAlign`/`align` from heading and paragraph, so the old
			// form is silently discarded by createBlock.
			style: { typography: { textAlign: 'center', fontWeight: '600' } },
		},
	],
	[
		'core/paragraph',
		{
			className: 'photo-grid__lead',
			content: 'Recent work and behind-the-scenes shots — @yourhandle',
			style: { typography: { textAlign: 'center' } },
		},
	],
	[
		'core/group',
		{ className: 'photo-grid__grid', layout: { type: 'default' } },
		[
			photoItem(),
			photoItem(),
			photoItem(),
			photoItem(),
			photoItem(),
			photoItem(),
		],
	],
];

export default function Edit() {
	const blockProps = useBlockProps( {
		className: 'wp-block-aludra-photo-grid',
	} );

	/* Not <InnerBlocks>: its two wrapper divs in the editor keep the
	   `> *` rules in style.scss from matching. */
	const innerBlocksProps = useInnerBlocksProps(
		{ className: 'photo-grid__content' },
		{ template: TEMPLATE, templateLock: false }
	);

	return (
		<div { ...blockProps }>
			<div { ...innerBlocksProps } />
		</div>
	);
}
