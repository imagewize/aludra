<?php
/**
 * Server-side render for the Inline SVG block.
 *
 * A theme file (`file`) wins over pasted markup (`svg`). Either way the markup
 * is sanitised here, on every render, by aludra_sanitize_svg(). With a `label`
 * the SVG gets role="img" and that accessible name; without one it is marked
 * decorative (aria-hidden), which is right for most illustrations.
 *
 * @package Aludra
 *
 * @var array $attributes Block attributes.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

$aludra_svg_file   = isset( $attributes['file'] ) ? (string) $attributes['file'] : '';
$aludra_svg_markup = '' !== trim( $aludra_svg_file )
	? aludra_svg_theme_file( $aludra_svg_file )
	: ( isset( $attributes['svg'] ) ? (string) $attributes['svg'] : '' );
$aludra_svg_markup = aludra_sanitize_svg( $aludra_svg_markup );

if ( '' === $aludra_svg_markup ) {
	return;
}

$aludra_svg_label = isset( $attributes['label'] ) ? trim( (string) $attributes['label'] ) : '';
$aludra_svg_tags  = new WP_HTML_Tag_Processor( $aludra_svg_markup );

if ( $aludra_svg_tags->next_tag( 'svg' ) ) {
	if ( '' !== $aludra_svg_label ) {
		$aludra_svg_tags->set_attribute( 'role', 'img' );
		$aludra_svg_tags->set_attribute( 'aria-label', $aludra_svg_label );
		$aludra_svg_tags->remove_attribute( 'aria-hidden' );
	} else {
		$aludra_svg_tags->set_attribute( 'aria-hidden', 'true' );
		$aludra_svg_tags->remove_attribute( 'role' );
		$aludra_svg_tags->remove_attribute( 'aria-label' );
	}
	$aludra_svg_tags->set_attribute( 'focusable', 'false' );
	$aludra_svg_markup = $aludra_svg_tags->get_updated_html();
}
?>
<figure <?php echo wp_kses_data( get_block_wrapper_attributes() ); ?>>
	<?php
	// Sanitised by aludra_sanitize_svg() above; the tag processor only added escaped attributes.
	echo $aludra_svg_markup; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	?>
</figure>
