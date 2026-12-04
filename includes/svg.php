<?php
/**
 * Inline SVG for the aludra/svg block: sanitising and theme-file lookup.
 *
 * Since WordPress 7.1 a core/html block in a pattern loses its content in the
 * editor (its `content` attribute is `role: local`), so a pattern cannot carry
 * an inline SVG illustration that way (issue #87). aludra/svg stores the SVG in
 * a block attribute, or names a file in the active theme, and prints it from
 * render.php. Inline SVG, unlike an <img>, keeps the page's web fonts and
 * `currentColor`.
 *
 * Every render runs the markup through wp_kses with an SVG-only allowlist, so
 * an author without unfiltered_html cannot get script, event handlers,
 * foreignObject or external references onto the page through this block.
 *
 * @package Aludra
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Elements and attributes the SVG sanitiser keeps.
 *
 * Keys are lowercase because wp_kses matches element and attribute names
 * case-insensitively against this list. Deliberately absent: script, style,
 * foreignObject, image, use, a, animate*, set and every on* attribute. Filter
 * with `aludra_svg_allowed_html` to widen it on a site that needs more.
 *
 * @return array<string, array<string, bool>> Allowed elements and attributes.
 */
function aludra_svg_allowed_html() {
	$presentation = array_fill_keys(
		array(
			'id',
			'class',
			'transform',
			'fill',
			'fill-opacity',
			'fill-rule',
			'stroke',
			'stroke-width',
			'stroke-linecap',
			'stroke-linejoin',
			'stroke-dasharray',
			'stroke-dashoffset',
			'stroke-miterlimit',
			'stroke-opacity',
			'opacity',
			'clip-path',
			'clip-rule',
			'mask',
			'font-family',
			'font-size',
			'font-weight',
			'font-style',
			'letter-spacing',
			'text-anchor',
			'dominant-baseline',
			'vector-effect',
			'shape-rendering',
			'paint-order',
			'display',
			'visibility',
		),
		true
	);

	$with = static function ( $attributes ) use ( $presentation ) {
		return array_merge( $presentation, array_fill_keys( $attributes, true ) );
	};

	$allowed = array(
		'svg'            => $with( array( 'xmlns', 'viewbox', 'width', 'height', 'preserveaspectratio', 'role', 'aria-label', 'aria-hidden', 'aria-labelledby', 'focusable', 'version', 'x', 'y' ) ),
		'g'              => $with( array() ),
		'defs'           => $with( array() ),
		'symbol'         => $with( array( 'viewbox', 'preserveaspectratio' ) ),
		'title'          => $with( array() ),
		'desc'           => $with( array() ),
		'path'           => $with( array( 'd', 'pathlength' ) ),
		'rect'           => $with( array( 'x', 'y', 'width', 'height', 'rx', 'ry', 'pathlength' ) ),
		'circle'         => $with( array( 'cx', 'cy', 'r', 'pathlength' ) ),
		'ellipse'        => $with( array( 'cx', 'cy', 'rx', 'ry', 'pathlength' ) ),
		'line'           => $with( array( 'x1', 'y1', 'x2', 'y2', 'pathlength' ) ),
		'polyline'       => $with( array( 'points', 'pathlength' ) ),
		'polygon'        => $with( array( 'points', 'pathlength' ) ),
		'text'           => $with( array( 'x', 'y', 'dx', 'dy', 'rotate', 'textlength', 'lengthadjust' ) ),
		'tspan'          => $with( array( 'x', 'y', 'dx', 'dy', 'rotate', 'textlength', 'lengthadjust' ) ),
		'lineargradient' => $with( array( 'x1', 'y1', 'x2', 'y2', 'gradientunits', 'gradienttransform', 'spreadmethod' ) ),
		'radialgradient' => $with( array( 'cx', 'cy', 'r', 'fx', 'fy', 'fr', 'gradientunits', 'gradienttransform', 'spreadmethod' ) ),
		'stop'           => $with( array( 'offset', 'stop-color', 'stop-opacity' ) ),
		'clippath'       => $with( array( 'clippathunits' ) ),
		'mask'           => $with( array( 'x', 'y', 'width', 'height', 'maskunits', 'maskcontentunits' ) ),
		'pattern'        => $with( array( 'x', 'y', 'width', 'height', 'viewbox', 'patternunits', 'patterncontentunits', 'patterntransform', 'preserveaspectratio' ) ),
	);

	/**
	 * Filters the elements and attributes aludra/svg keeps.
	 *
	 * @param array $allowed Lowercase element => array of lowercase attribute => true.
	 */
	return apply_filters( 'aludra_svg_allowed_html', $allowed );
}

/**
 * Sanitise SVG markup for inline output.
 *
 * Drops the XML declaration, doctype and comments, and script, style and
 * foreignObject elements with their contents, then keeps only the allowlisted
 * elements and attributes. Returns an empty string unless the
 * result still starts with an <svg> element.
 *
 * @param string $svg Raw SVG markup.
 * @return string Safe SVG markup, or ''.
 */
function aludra_sanitize_svg( $svg ) {
	$svg = (string) $svg;
	$svg = preg_replace( '/<\?xml.*?\?>|<!DOCTYPE[^>]*>|<!--.*?-->/is', '', $svg );
	// Drop these elements with their contents: kses would keep the text inside them.
	$svg = preg_replace( '#<(script|style|foreignObject)\b[^>]*>.*?</\1\s*>|<(script|style|foreignObject)\b[^>]*/>#is', '', (string) $svg );
	$svg = trim( (string) $svg );

	if ( '' === $svg ) {
		return '';
	}

	// No protocols at all: the allowlist has no attribute that takes a URL.
	$svg = trim( wp_kses( $svg, aludra_svg_allowed_html(), array() ) );

	return 0 === stripos( $svg, '<svg' ) ? $svg : '';
}

/**
 * Whether a theme-relative SVG path is acceptable.
 *
 * Letters, digits, `_`, `-`, `.` and `/` only, ending in `.svg`, no `..`
 * segment and no leading slash, so it can only name a file inside a theme.
 *
 * @param string $file Theme-relative path, e.g. assets/svg/hero.svg.
 * @return bool
 */
function aludra_svg_valid_file_name( $file ) {
	$file = (string) $file;

	return 1 === preg_match( '#^[A-Za-z0-9_\-][A-Za-z0-9_\-./]*\.svg$#', $file )
		&& false === strpos( $file, '..' );
}

/**
 * Read an SVG file from the active theme (child theme first, then parent).
 *
 * The resolved path must stay inside the child or parent theme directory,
 * also after symlinks are resolved.
 *
 * @param string $file Theme-relative path, e.g. assets/svg/hero.svg.
 * @return string The file's contents (unsanitised), or ''.
 */
function aludra_svg_theme_file( $file ) {
	$file = trim( (string) $file );

	if ( ! aludra_svg_valid_file_name( $file ) ) {
		return '';
	}

	$real = realpath( get_theme_file_path( $file ) );

	if ( false === $real || ! is_file( $real ) || ! is_readable( $real ) ) {
		return '';
	}

	$inside = false;
	foreach ( array( get_stylesheet_directory(), get_template_directory() ) as $dir ) {
		$root = realpath( $dir );
		if ( false !== $root && 0 === strpos( $real, trailingslashit( $root ) ) ) {
			$inside = true;
			break;
		}
	}

	if ( ! $inside ) {
		return '';
	}

	$contents = file_get_contents( $real ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Local theme file, not a URL.

	return false === $contents ? '' : $contents;
}
