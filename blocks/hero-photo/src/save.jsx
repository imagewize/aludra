import { useBlockProps, InnerBlocks } from '@wordpress/block-editor';

export default function Save( { attributes } ) {
	const blockProps = useBlockProps.save( {
		className: `wp-block-aludra-hero-photo hero-photo--overlay-${ attributes.overlay }`,
	} );

	return (
		<div { ...blockProps }>
			<div className="hero-photo__inner">
				<InnerBlocks.Content />
			</div>
		</div>
	);
}
