import { useBlockProps, InnerBlocks } from '@wordpress/block-editor';

/**
 * The block's own class names, shared by edit and save so they cannot drift.
 *
 * `hero-photo--stacked` is only written when the option is on, so markup saved
 * before the option existed stays valid.
 *
 * @param {Object}  attributes               Block attributes.
 * @param {string}  attributes.overlay       Overlay strength.
 * @param {boolean} attributes.stackOnMobile Whether the text goes below the photo on small screens.
 * @return {string} Class names.
 */
export function heroPhotoClassName( { overlay, stackOnMobile } ) {
	return [
		'wp-block-aludra-hero-photo',
		`hero-photo--overlay-${ overlay }`,
		stackOnMobile ? 'hero-photo--stacked' : '',
	]
		.filter( Boolean )
		.join( ' ' );
}

export default function Save( { attributes } ) {
	const blockProps = useBlockProps.save( {
		className: heroPhotoClassName( attributes ),
	} );

	return (
		<div { ...blockProps }>
			<div className="hero-photo__inner">
				<InnerBlocks.Content />
			</div>
		</div>
	);
}
